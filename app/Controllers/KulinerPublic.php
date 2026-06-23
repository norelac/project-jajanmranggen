<?php

namespace App\Controllers;

use App\Models\KulinerModel;
use App\Models\CategoryModel;
use App\Models\PhotoModel;
use App\Models\ReviewModel;
use App\Models\FavoriteModel;

class KulinerPublic extends BaseController
{
    protected $kulinerModel;
    protected $categoryModel;
    protected $photoModel;
    protected $reviewModel;
    protected $favoriteModel;

    public function __construct()
    {
        $this->kulinerModel  = new KulinerModel();
        $this->categoryModel = new CategoryModel();
        $this->photoModel    = new PhotoModel();
        $this->reviewModel   = new ReviewModel();
        $this->favoriteModel = new FavoriteModel();
    }

    public function index()
    {
        $lat      = $this->request->getGet('lat');
        $lng      = $this->request->getGet('lng');
        $radius   = $this->request->getGet('radius') ?: 5; // Default 5 km
        $category = $this->request->getGet('category');
        $query    = $this->request->getGet('q');

        $categories = $this->categoryModel->orderBy('name', 'ASC')->findAll();

        if (!empty($lat) && !empty($lng)) {
            // Proximity/radius search using Haversine formula
            $kulinerList = $this->kulinerModel->getNearby((float)$lat, (float)$lng, (float)$radius, $category);
        } else {
            // Standard search & listing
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
                        ->orLike('kuliner.address', $query)
                        ->groupEnd();
            }

            $kulinerList = $builder->orderBy('kuliner.is_promoted', 'DESC')
                                   ->orderBy('kuliner.average_rating', 'DESC')
                                   ->orderBy('kuliner.name', 'ASC')
                                   ->findAll();
        }

        $data = [
            'title'       => 'Daftar Kuliner Mranggen',
            'kulinerList' => $kulinerList,
            'categories'  => $categories,
            'query'       => $query,
            'category'    => $category,
            'lat'         => $lat,
            'lng'         => $lng,
            'radius'      => $radius,
        ];

        return view('public/kuliner_list', $data);
    }

    public function show($slug)
    {
        $kuliner = $this->kulinerModel->select('kuliner.*, categories.name as category_name')
                                      ->join('categories', 'categories.id = kuliner.category_id')
                                      ->where('kuliner.slug', $slug)
                                      ->first();

        if (!$kuliner) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Kuliner tidak ditemukan.");
        }

        // Get photos
        $photos = $this->photoModel->where('kuliner_id', $kuliner['id'])->findAll();

        // Get reviews
        $reviews = $this->reviewModel->getForKuliner($kuliner['id']);

        // Check if favorite (only if logged in)
        $isFavorite = false;
        if (session()->get('logged_in')) {
            $isFavorite = $this->favoriteModel->isFavorite(session()->get('user_id'), $kuliner['id']);
        }

        $data = [
            'title'      => $kuliner['name'],
            'kuliner'    => $kuliner,
            'photos'     => $photos,
            'reviews'    => $reviews,
            'isFavorite' => $isFavorite,
        ];

        return view('public/kuliner_detail', $data);
    }

    public function submitReview()
    {
        $userId    = session()->get('user_id');
        $kulinerId = $this->request->getPost('kuliner_id');
        $rating    = (int) $this->request->getPost('rating');
        $comment   = $this->request->getPost('comment');

        $rules = [
            'kuliner_id' => 'required|is_not_unique[kuliner.id]',
            'rating'     => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'comment'    => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Check if already reviewed (optional: one review per user per culinary, or allow multiple. Let's enforce one review per user per kuliner)
        $existing = $this->reviewModel->where('kuliner_id', $kulinerId)->where('user_id', $userId)->first();
        if ($existing) {
            // Update review
            $this->reviewModel->update($existing['id'], [
                'rating'  => $rating,
                'comment' => $comment,
            ]);
        } else {
            // Insert review
            $this->reviewModel->save([
                'kuliner_id' => $kulinerId,
                'user_id'    => $userId,
                'rating'     => $rating,
                'comment'    => $comment,
            ]);
        }

        // Update cached average rating in kuliner table
        $this->kulinerModel->updateAverageRating($kulinerId);

        return redirect()->back()->with('success', 'Ulasan Anda berhasil dikirim.');
    }

    public function toggleFavorite()
    {
        $userId    = session()->get('user_id');
        $kulinerId = $this->request->getPost('kuliner_id');

        if (empty($kulinerId)) {
            return redirect()->back();
        }

        $existing = $this->favoriteModel->where('user_id', $userId)->where('kuliner_id', $kulinerId)->first();

        if ($existing) {
            $this->favoriteModel->delete($existing['id']);
            $msg = 'Dihapus dari daftar favorit.';
        } else {
            $this->favoriteModel->save([
                'user_id'    => $userId,
                'kuliner_id' => $kulinerId,
            ]);
            $msg = 'Ditambahkan ke daftar favorit.';
        }

        return redirect()->back()->with('success', $msg);
    }
}
