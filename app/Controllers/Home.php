<?php

namespace App\Controllers;

use App\Models\KulinerModel;
use App\Models\CategoryModel;

class Home extends BaseController
{
    public function index()
    {
        $kulinerModel  = new KulinerModel();
        $categoryModel = new CategoryModel();

        // Get categories
        $categories = $categoryModel->orderBy('name', 'ASC')->findAll();

        // Get promoted/featured kuliner
        $featured = $kulinerModel->select('kuliner.*, categories.name as category_name, photos.filename as primary_photo')
                                 ->join('categories', 'categories.id = kuliner.category_id')
                                 ->join('photos', 'photos.kuliner_id = kuliner.id AND photos.is_primary = 1', 'left')
                                 ->where('kuliner.status', 'approved')
                                 ->where('kuliner.is_promoted', 1)
                                 ->orderBy('kuliner.average_rating', 'DESC')
                                 ->limit(6)
                                 ->findAll();

        // Get latest approved kuliner if featured is less than 6
        $latest = [];
        $needed = 6 - count($featured);
        if ($needed > 0) {
            $excludeIds = !empty($featured) ? array_column($featured, 'id') : [0];
            $latest = $kulinerModel->select('kuliner.*, categories.name as category_name, photos.filename as primary_photo')
                                   ->join('categories', 'categories.id = kuliner.category_id')
                                   ->join('photos', 'photos.kuliner_id = kuliner.id AND photos.is_primary = 1', 'left')
                                   ->where('kuliner.status', 'approved')
                                   ->whereNotIn('kuliner.id', $excludeIds)
                                   ->orderBy('kuliner.created_at', 'DESC')
                                   ->limit($needed)
                                   ->findAll();
        }

        $kulinerList = array_merge($featured, $latest);

        $data = [
            'title'       => 'JajanMranggen - Info Kuliner Mranggen',
            'categories'  => $categories,
            'kulinerList' => $kulinerList,
        ];

        return view('public/home', $data);
    }
}
