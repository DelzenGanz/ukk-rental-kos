<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Admin;
use App\Models\Property;
use App\Models\Facility;

class AdminController extends Controller
{
    private function requireLogin(): void
    {
        if (empty($_SESSION['admin'])) {
            header('Location: ?url=admin/login');
            exit;
        }
    }

    public function index(): void
    {
        // Redirect to dashboard if logged in, otherwise to login
        if (!empty($_SESSION['admin'])) {
            header('Location: ?url=admin/dashboard');
        } else {
            header('Location: ?url=admin/login');
        }
        exit;
    }

    public function login(): void
    {
        global $dbConfig;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $adminModel = new Admin($dbConfig);
            $admin = $adminModel->findByUsername($username);

            // Untuk level UKK: password disimpan biasa (tanpa hash)
            if ($admin && $password === $admin['password']) {
                $_SESSION['admin'] = [
                    'id' => $admin['id'],
                    'username' => $admin['username'],
                ];
                header('Location: ?url=admin/dashboard');
                exit;
            }

            $this->view('admin/login', [
                'pageTitle' => 'Login Admin',
                'error' => 'Username atau password salah',
            ]);
            return;
        }

        $this->view('admin/login', [
            'pageTitle' => 'Login Admin',
        ]);
    }

    public function logout(): void
    {
        unset($_SESSION['admin']);
        header('Location: ?url=admin/login');
        exit;
    }

    public function dashboard(): void
    {
        $this->requireLogin();
        global $dbConfig;
        $propertyModel = new Property($dbConfig);
        $properties = $propertyModel->getAll();

        $this->view('admin/dashboard', [
            'pageTitle' => 'Dashboard Admin',
            'properties' => $properties,
        ]);
    }

    public function propertyForm(?int $id = null): void
    {
        $this->requireLogin();
        global $dbConfig;
        $propertyModel = new Property($dbConfig);
        $facilityModel = new Facility($dbConfig);

        $property = null;
        $selectedFacilities = [];
        $existingPhotos = [];

        if ($id) {
            $property = $propertyModel->find($id);
            if (!$property) {
                header('Location: ?url=admin/dashboard');
                exit;
            }
            // Load existing photos
            $existingPhotos = $propertyModel->getPhotos($id);
        }

        $facilities = $facilityModel->getAll();

        $this->view('admin/property_form', [
            'pageTitle' => $id ? 'Edit Properti' : 'Tambah Properti',
            'property' => $property,
            'facilities' => $facilities,
            'selectedFacilities' => $selectedFacilities,
            'existingPhotos' => $existingPhotos,
        ]);
    }

    public function propertySave(): void
    {
        $this->requireLogin();
        global $dbConfig;
        $propertyModel = new Property($dbConfig);

        $id = isset($_POST['id']) ? (int)$_POST['id'] : null;

        $data = [
            'name' => $_POST['name'] ?? '',
            'city' => $_POST['city'] ?? '',
            'address' => $_POST['address'] ?? '',
            'price_month' => (int)($_POST['price_month'] ?? 0),
            'description' => $_POST['description'] ?? '',
            'property_type' => $_POST['property_type'] ?? 'kos',
            'available_from' => !empty($_POST['available_from']) ? $_POST['available_from'] : null,
        ];

        if ($id) {
            $propertyModel->update($id, $data);
        } else {
            $id = $propertyModel->create($data);
        }

        // Simpan fasilitas
        $facilityIds = $_POST['facility_ids'] ?? [];
        if (!is_array($facilityIds)) {
            $facilityIds = [];
        }
        $propertyModel->setFacilities($id, $facilityIds);

        // Upload foto - with detailed error handling
        $uploadErrors = [];
        $uploadSuccess = 0;
        
        if (isset($_FILES['photos']) && !empty($_FILES['photos']['name'][0])) {
            $uploadDir = __DIR__ . '/../../public/uploads/';
            
            // Ensure upload directory exists and is writable
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
                chmod($uploadDir, 0777);
            }
            
            // Check if directory is writable
            if (!is_writable($uploadDir)) {
                chmod($uploadDir, 0777);
            }

            $photoCount = $propertyModel->getPhotoCount($id);
            $totalFiles = count($_FILES['photos']['name']);

            for ($i = 0; $i < $totalFiles; $i++) {
                // Skip if no file or upload error
                if (empty($_FILES['photos']['name'][$i])) {
                    continue;
                }
                
                $error = $_FILES['photos']['error'][$i];
                
                // Check for upload errors
                if ($error !== UPLOAD_ERR_OK) {
                    $errorMessages = [
                        UPLOAD_ERR_INI_SIZE => 'File terlalu besar (melebihi upload_max_filesize)',
                        UPLOAD_ERR_FORM_SIZE => 'File terlalu besar (melebihi MAX_FILE_SIZE)',
                        UPLOAD_ERR_PARTIAL => 'File hanya terupload sebagian',
                        UPLOAD_ERR_NO_FILE => 'Tidak ada file yang diupload',
                        UPLOAD_ERR_NO_TMP_DIR => 'Folder temporary tidak ada',
                        UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file ke disk',
                        UPLOAD_ERR_EXTENSION => 'Upload dihentikan oleh ekstensi PHP',
                    ];
                    $uploadErrors[] = $_FILES['photos']['name'][$i] . ': ' . ($errorMessages[$error] ?? 'Unknown error');
                    continue;
                }

                $tmpName = $_FILES['photos']['tmp_name'][$i];
                $name = $_FILES['photos']['name'][$i];
                $ext = pathinfo($name, PATHINFO_EXTENSION);
                
                // Validate file type
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                if (!in_array(strtolower($ext), $allowedExtensions)) {
                    $uploadErrors[] = $name . ': Tipe file tidak diizinkan (hanya JPG, PNG, WEBP)';
                    continue;
                }
                
                $safeName = uniqid('p_', true) . '.' . strtolower($ext);
                $dest = $uploadDir . $safeName;

                // Try to move uploaded file
                if (move_uploaded_file($tmpName, $dest)) {
                    // Set proper permissions
                    chmod($dest, 0644);
                    
                    $isPrimary = $photoCount === 0;
                    $propertyModel->addPhoto($id, $safeName, $isPrimary);
                    $photoCount++;
                    $uploadSuccess++;
                } else {
                    $uploadErrors[] = $name . ': Gagal memindahkan file (periksa permission folder uploads)';
                }
            }
        }

        // Set session message for user feedback
        if ($uploadSuccess > 0) {
            $_SESSION['upload_message'] = "✅ Berhasil upload $uploadSuccess foto";
        }
        if (!empty($uploadErrors)) {
            $_SESSION['upload_errors'] = $uploadErrors;
        }

        header('Location: ?url=admin/dashboard');
        exit;
    }

    public function propertyDelete(int $id): void
    {
        $this->requireLogin();
        global $dbConfig;
        $propertyModel = new Property($dbConfig);
        $propertyModel->delete($id);
        header('Location: ?url=admin/dashboard');
        exit;
    }

    public function photoDelete(int $id): void
    {
        $this->requireLogin();
        global $dbConfig;
        $propertyModel = new Property($dbConfig);
        
        $success = $propertyModel->deletePhoto($id);
        
        // Return JSON response for AJAX
        header('Content-Type: application/json');
        echo json_encode(['success' => $success]);
        exit;
    }

    public function photoSetPrimary(): void
    {
        $this->requireLogin();
        global $dbConfig;
        
        $photoId = (int)($_POST['photo_id'] ?? 0);
        $propertyId = (int)($_POST['property_id'] ?? 0);
        
        $propertyModel = new Property($dbConfig);
        $success = $propertyModel->setPrimaryPhoto($photoId, $propertyId);
        
        // Return JSON response for AJAX
        header('Content-Type: application/json');
        echo json_encode(['success' => $success]);
        exit;
    }
}
