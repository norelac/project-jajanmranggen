<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KulinerModel;
use App\Models\CategoryModel;
use App\Models\UserModel;
use App\Models\PaymentModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $kulinerModel  = new KulinerModel();
        $categoryModel = new CategoryModel();
        $userModel     = new UserModel();
        $paymentModel  = new PaymentModel();

        // Get count stats
        $totalKuliner   = $kulinerModel->countAllResults();
        $pendingKuliner = $kulinerModel->where('status', 'pending')->countAllResults();
        $totalUsers     = $userModel->countAllResults();
        $totalCategories= $categoryModel->countAllResults();

        // Count users by role
        $contributors = $userModel->where('role', 'contributor')->countAllResults();
        $admins       = $userModel->where('role', 'admin')->countAllResults();

        // Get total success payments
        $successPayments = $paymentModel->where('status', 'success')->selectSum('amount')->first();
        $totalRevenue    = $successPayments['amount'] ?? 0;

        // Get recent kuliner list
        $recentKuliner = $kulinerModel->select('kuliner.*, categories.name as category_name, users.username')
                                     ->join('categories', 'categories.id = kuliner.category_id')
                                     ->join('users', 'users.id = kuliner.contributor_id')
                                     ->orderBy('kuliner.created_at', 'DESC')
                                     ->limit(5)
                                     ->findAll();

        $data = [
            'title'          => 'Admin Dashboard',
            'totalKuliner'   => $totalKuliner,
            'pendingKuliner' => $pendingKuliner,
            'totalUsers'     => $totalUsers,
            'totalCategories'=> $totalCategories,
            'contributors'   => $contributors,
            'admins'         => $admins,
            'totalRevenue'   => $totalRevenue,
            'recentKuliner'  => $recentKuliner,
        ];

        return view('admin/dashboard', $data);
    }
}
