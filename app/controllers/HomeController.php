<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Property;
use App\Models\Facility;

class HomeController extends Controller
{
    public function index(): void
    {
        global $dbConfig;
        $propertyModel = new Property($dbConfig);
        $facilityModel = new Facility($dbConfig);

        // Collect all filter parameters
        $filters = [
            'location' => $_GET['location'] ?? '',
            'available_from' => $_GET['available_from'] ?? '',
            'min_price' => $_GET['min_price'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'type' => $_GET['type'] ?? '',
            'facilities' => $_GET['facilities'] ?? [],
            'sort' => $_GET['sort'] ?? '',
        ];

        // Ensure facilities is always an array
        if (!is_array($filters['facilities'])) {
            $filters['facilities'] = $filters['facilities'] ? [$filters['facilities']] : [];
        }

        // Ensure type is array if multiple selected
        if (!is_array($filters['type']) && !empty($filters['type'])) {
            $filters['type'] = [$filters['type']];
        } elseif (is_array($filters['type'])) {
            // Already an array, no change needed
        }

        $properties = $propertyModel->getAll($filters);
        $allFacilities = $facilityModel->getAll();

        $this->view('home/index', [
            'pageTitle' => 'Cari Kos & Kontrakan',
            'properties' => $properties,
            'filters' => $filters,
            'allFacilities' => $allFacilities,
        ]);
    }
}
