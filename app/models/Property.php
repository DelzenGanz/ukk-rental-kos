<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Property
{
    private PDO $db;

    public function __construct(array $dbConfig)
    {
        $this->db = Database::getInstance($dbConfig)->getConnection();
    }

    public function getAll(array $filters = []): array
    {
        $sql = "SELECT p.*, GROUP_CONCAT(DISTINCT f.name SEPARATOR ', ') AS facilities, MIN(ph.filename) AS primary_photo
                FROM properties p
                LEFT JOIN property_facility pf ON pf.property_id = p.id
                LEFT JOIN facilities f ON f.id = pf.facility_id
                LEFT JOIN property_photos ph ON ph.property_id = p.id AND ph.is_primary = 1
                WHERE 1=1";
        $params = [];

        // Location filter
        if (!empty($filters['location'])) {
            $sql .= " AND (p.city LIKE :loc OR p.address LIKE :loc)";
            $params[':loc'] = '%' . $filters['location'] . '%';
        }

        // Price range filter
        if (!empty($filters['min_price'])) {
            $sql .= " AND p.price_month >= :min_price";
            $params[':min_price'] = $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $sql .= " AND p.price_month <= :max_price";
            $params[':max_price'] = $filters['max_price'];
        }

        // Property type filter (single value or array)
        if (!empty($filters['type'])) {
            if (is_array($filters['type'])) {
                $placeholders = [];
                foreach ($filters['type'] as $idx => $type) {
                    $key = ':type' . $idx;
                    $placeholders[] = $key;
                    $params[$key] = $type;
                }
                $sql .= " AND p.property_type IN (" . implode(',', $placeholders) . ")";
            } else {
                $sql .= " AND p.property_type = :type";
                $params[':type'] = $filters['type'];
            }
        }

        // Date availability filter
        if (!empty($filters['available_from'])) {
            $sql .= " AND (p.available_from IS NULL OR p.available_from <= :available_from)";
            $params[':available_from'] = $filters['available_from'];
        }

        $sql .= " GROUP BY p.id";

        // Facility filter - must have ALL selected facilities
        if (!empty($filters['facilities']) && is_array($filters['facilities'])) {
            $facilityCount = count($filters['facilities']);
            $sql .= " HAVING COUNT(DISTINCT pf.facility_id) >= :facility_count";
            $params[':facility_count'] = $facilityCount;
            
            // Add facility constraint in WHERE clause
            $facilityPlaceholders = [];
            foreach ($filters['facilities'] as $idx => $fid) {
                $key = ':fid' . $idx;
                $facilityPlaceholders[] = $key;
                $params[$key] = $fid;
            }
            // We need to filter before GROUP BY
            $sql = str_replace('WHERE 1=1', 'WHERE 1=1 AND (pf.facility_id IN (' . implode(',', $facilityPlaceholders) . ') OR pf.facility_id IS NULL)', $sql);
        }

        // Sorting
        $orderBy = 'p.created_at DESC'; // default: newest first
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'popular':
                    $orderBy = 'p.created_at DESC'; // Can be changed to view count if implemented
                    break;
                case 'newest':
                    $orderBy = 'p.created_at DESC';
                    break;
                case 'price_low':
                    $orderBy = 'p.price_month ASC';
                    break;
                case 'price_high':
                    $orderBy = 'p.price_month DESC';
                    break;
            }
        }
        $sql .= " ORDER BY " . $orderBy;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sql = "SELECT p.* FROM properties p WHERE p.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch();
        return $data ?: null;
    }

    public function getPhotos(int $propertyId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM property_photos WHERE property_id = :id ORDER BY is_primary DESC, id ASC");
        $stmt->execute([':id' => $propertyId]);
        return $stmt->fetchAll();
    }

    public function getFacilities(int $propertyId): array
    {
        $stmt = $this->db->prepare("SELECT f.* FROM facilities f JOIN property_facility pf ON pf.facility_id = f.id WHERE pf.property_id = :id");
        $stmt->execute([':id' => $propertyId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("INSERT INTO properties (name, city, address, price_month, description, property_type, available_from) VALUES (:name, :city, :address, :price_month, :description, :property_type, :available_from)");
        $stmt->execute([
            ':name' => $data['name'],
            ':city' => $data['city'],
            ':address' => $data['address'],
            ':price_month' => $data['price_month'],
            ':description' => $data['description'],
            ':property_type' => $data['property_type'],
            ':available_from' => $data['available_from'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("UPDATE properties SET name = :name, city = :city, address = :address, price_month = :price_month, description = :description, property_type = :property_type, available_from = :available_from WHERE id = :id");
        return $stmt->execute([
            ':name' => $data['name'],
            ':city' => $data['city'],
            ':address' => $data['address'],
            ':price_month' => $data['price_month'],
            ':description' => $data['description'],
            ':property_type' => $data['property_type'],
            ':available_from' => $data['available_from'] ?? null,
            ':id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM properties WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function setFacilities(int $propertyId, array $facilityIds): void
    {
        // hapus dulu relasi lama
        $stmt = $this->db->prepare("DELETE FROM property_facility WHERE property_id = :id");
        $stmt->execute([':id' => $propertyId]);

        if (empty($facilityIds)) {
            return;
        }

        $stmt = $this->db->prepare("INSERT INTO property_facility (property_id, facility_id) VALUES (:pid, :fid)");
        foreach ($facilityIds as $fid) {
            $stmt->execute([
                ':pid' => $propertyId,
                ':fid' => (int)$fid,
            ]);
        }
    }

    public function getPhotoCount(int $propertyId): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) AS c FROM property_photos WHERE property_id = :id");
        $stmt->execute([':id' => $propertyId]);
        $row = $stmt->fetch();
        return $row ? (int)$row['c'] : 0;
    }

    public function addPhoto(int $propertyId, string $filename, bool $isPrimary = false): void
    {
        if ($isPrimary) {
            $stmt = $this->db->prepare("UPDATE property_photos SET is_primary = 0 WHERE property_id = :id");
            $stmt->execute([':id' => $propertyId]);
        }

        $stmt = $this->db->prepare("INSERT INTO property_photos (property_id, filename, is_primary) VALUES (:pid, :filename, :primary)");
        $stmt->execute([
            ':pid' => $propertyId,
            ':filename' => $filename,
            ':primary' => $isPrimary ? 1 : 0,
        ]);
    }

    public function deletePhoto(int $photoId): bool
    {
        // Get photo info first to delete the file
        $stmt = $this->db->prepare("SELECT filename, property_id FROM property_photos WHERE id = :id");
        $stmt->execute([':id' => $photoId]);
        $photo = $stmt->fetch();

        if (!$photo) {
            return false;
        }

        // Delete the physical file
        $filePath = __DIR__ . '/../../public/uploads/' . $photo['filename'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Delete from database
        $stmt = $this->db->prepare("DELETE FROM property_photos WHERE id = :id");
        return $stmt->execute([':id' => $photoId]);
    }

    public function setPrimaryPhoto(int $photoId, int $propertyId): bool
    {
        // First, unset all primary photos for this property
        $stmt = $this->db->prepare("UPDATE property_photos SET is_primary = 0 WHERE property_id = :pid");
        $stmt->execute([':pid' => $propertyId]);

        // Then set the selected photo as primary
        $stmt = $this->db->prepare("UPDATE property_photos SET is_primary = 1 WHERE id = :id AND property_id = :pid");
        return $stmt->execute([
            ':id' => $photoId,
            ':pid' => $propertyId,
        ]);
    }
}
