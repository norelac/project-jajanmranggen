<?php

namespace App\Models;

use CodeIgniter\Model;

class PhotoModel extends Model
{
    protected $table      = 'photos';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kuliner_id', 'filename', 'is_primary'];
    protected $useTimestamps = true;
}
