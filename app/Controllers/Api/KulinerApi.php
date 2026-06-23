<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\KulinerModel;

class KulinerApi extends BaseController
{
    protected $kulinerModel;

    public function __construct()
    {
        $this->kulinerModel = new KulinerModel();
    }

    public function index()
    {
        $lat      = $this->request->getGet('lat');
        $lng      = $this->request->getGet('lng');
        $radius   = $this->request->getGet('radius') ?: 5;
        $category = $this->request->getGet('category');
        $query    = $this->request->getGet('q');

        // Check if searching nearby
        if (!empty($lat) && !empty($lng)) {
            $kuliner = $this->kulinerModel->getNearby((float)$lat, (float)$lng, (float)$radius, $category);
        } else {
            $builder = $this->kulinerModel->select('kuliner.*, categories.name as category_name, photos.filename as primary_photo')
                                          ->join('categories', 'categories.id = kuliner.category_id')
                                          ->join('photos', 'photos.kuliner_id = kuliner.id AND photos.is_primary = 1', 'left')
                                          ->where('kuliner.status', 'approved');

            if (!empty($category)) {
                $builder->where('categories.slug', $category);
            }

            if (!empty($query)) {
                $builder->groupStart()
                        ->like('kuliner.name', $query)
                        ->orLike('kuliner.description', $query)
                        ->groupEnd();
            }

            $kuliner = $builder->orderBy('kuliner.is_promoted', 'DESC')
                               ->orderBy('kuliner.average_rating', 'DESC')
                               ->findAll();
        }

        // Format photo URL
        foreach ($kuliner as &$item) {
            if (!empty($item['primary_photo'])) {
                $item['primary_photo_url'] = base_url('uploads/' . $item['primary_photo']);
            } else {
                $item['primary_photo_url'] = base_url('assets/images/default_kuliner.png');
            }
        }

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $kuliner,
        ]);
    }
}
