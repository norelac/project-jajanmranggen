<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table      = 'payments';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id', 'kuliner_id', 'invoice_number',
        'amount', 'status', 'snap_token', 'payment_method',
    ];
    protected $useTimestamps = true;
}
