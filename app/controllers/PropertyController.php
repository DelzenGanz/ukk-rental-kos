<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Property;

class PropertyController extends Controller
{
    public function detail(int $id): void
    {
        global $dbConfig;
        $propertyModel = new Property($dbConfig);
        $property = $propertyModel->find($id);

        if (!$property) {
            http_response_code(404);
            echo 'Properti tidak ditemukan';
            return;
        }

        $photos = $propertyModel->getPhotos($id);
        $facilities = $propertyModel->getFacilities($id);

        $this->view('property/detail', [
            'pageTitle' => $property['name'] . ' - Detail Properti',
            'property' => $property,
            'photos' => $photos,
            'facilities' => $facilities,
        ]);
    }
}
