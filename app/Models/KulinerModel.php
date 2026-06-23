<?php

namespace App\Models;

use CodeIgniter\Model;

class KulinerModel extends Model
{
    protected $table      = 'kuliner';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'slug', 'description', 'address',
        'latitude', 'longitude', 'category_id', 'contributor_id',
        'status', 'average_rating', 'is_promoted', 'promoted_until',
    ];
    protected $useTimestamps = true;

    public function getWithCategory($status = 'approved', $limit = 20, $offset = 0)
    {
        return $this->select('kuliner.*, categories.name as category_name, photos.filename as primary_photo')
                    ->join('categories', 'categories.id = kuliner.category_id')
                    ->join('photos', 'photos.kuliner_id = kuliner.id AND photos.is_primary = 1', 'left')
                    ->where('kuliner.status', $status)
                    ->orderBy('kuliner.is_promoted', 'DESC')
                    ->orderBy('kuliner.average_rating', 'DESC')
                    ->limit($limit, $offset)
                    ->findAll();
    }

    public function getNearby($lat, $lng, $radius = 5, $categorySlug = null)
    {
        $haversine = "(6371 * acos(cos(radians($lat)) * cos(radians(latitude))
                      * cos(radians(longitude) - radians($lng))
                      + sin(radians($lat)) * sin(radians(latitude))))";

        $builder = $this->select("kuliner.*, categories.name as category_name, $haversine AS distance, photos.filename as primary_photo")
                        ->join('categories', 'categories.id = kuliner.category_id')
                        ->join('photos', 'photos.kuliner_id = kuliner.id AND photos.is_primary = 1', 'left')
                        ->where('kuliner.status', 'approved')
                        ->having("distance <=", $radius)
                        ->orderBy('distance', 'ASC');

        if ($categorySlug) {
            $builder->where('categories.slug', $categorySlug);
        }

        return $builder->findAll();
    }

    public function updateAverageRating($kuliner_id)
    {
        $avg = $this->db->table('reviews')
                        ->selectAvg('rating', 'avg_rating')
                        ->where('kuliner_id', $kuliner_id)
                        ->get()->getRow()->avg_rating;

        $this->update($kuliner_id, ['average_rating' => round($avg ?? 0, 2)]);
    }

    public function makeSlug($name)
    {
        $slug  = url_title($name, '-', true);
        $count = $this->where('slug', $slug)->countAllResults();
        return $count > 0 ? $slug . '-' . time() : $slug;
    }

    public function getForContributor($contributor_id)
    {
        return $this->select('kuliner.*, categories.name as category_name, photos.filename as primary_photo')
                    ->join('categories', 'categories.id = kuliner.category_id')
                    ->join('photos', 'photos.kuliner_id = kuliner.id AND photos.is_primary = 1', 'left')
                    ->where('kuliner.contributor_id', $contributor_id)
                    ->orderBy('kuliner.created_at', 'DESC')
                    ->findAll();
    }

    public function countByStatus()
    {
        return $this->select('status, COUNT(*) as total')
                    ->groupBy('status')
                    ->findAll();
    }
}
