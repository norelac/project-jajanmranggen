<?php

namespace App\Models;

use CodeIgniter\Model;

class FavoriteModel extends Model
{
    protected $table      = 'favorites';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'kuliner_id'];
    protected $useTimestamps = false;
    protected $useSoftDeletes = false;

    public function isFavorite($user_id, $kuliner_id): bool
    {
        return $this->where('user_id', $user_id)
                    ->where('kuliner_id', $kuliner_id)
                    ->countAllResults() > 0;
    }
}
