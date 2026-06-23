<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KulinerModel;

class KulinerAdmin extends BaseController
{
    protected $kulinerModel;

    public function __construct()
    {
        $this->kulinerModel = new KulinerModel();
    }

    public function index()
    {
        $statusFilter = $this->request->getGet('status');
        
        $builder = $this->kulinerModel->select('kuliner.*, categories.name as category_name, users.username as contributor_name')
                                      ->join('categories', 'categories.id = kuliner.category_id')
                                      ->join('users', 'users.id = kuliner.contributor_id');
        
        if (!empty($statusFilter)) {
            $builder->where('kuliner.status', $statusFilter);
        }

        $kulinerList = $builder->orderBy('kuliner.created_at', 'DESC')->findAll();

        $data = [
            'title'        => 'Manajemen Kuliner',
            'kulinerList'  => $kulinerList,
            'statusFilter' => $statusFilter,
        ];

        return view('admin/kuliner/index', $data);
    }

    public function approve($id)
    {
        $kuliner = $this->kulinerModel->find($id);
        if (!$kuliner) {
            return redirect()->back()->with('error', 'Kuliner tidak ditemukan.');
        }

        $this->kulinerModel->update($id, ['status' => 'approved']);
        return redirect()->back()->with('success', 'Kuliner "' . $kuliner['name'] . '" berhasil disetujui.');
    }

    public function reject($id)
    {
        $kuliner = $this->kulinerModel->find($id);
        if (!$kuliner) {
            return redirect()->back()->with('error', 'Kuliner tidak ditemukan.');
        }

        $this->kulinerModel->update($id, ['status' => 'rejected']);
        return redirect()->back()->with('success', 'Kuliner "' . $kuliner['name'] . '" berhasil ditolak.');
    }

    public function close($id)
    {
        $kuliner = $this->kulinerModel->find($id);
        if (!$kuliner) {
            return redirect()->back()->with('error', 'Kuliner tidak ditemukan.');
        }

        $this->kulinerModel->update($id, ['status' => 'closed_permanent']);
        return redirect()->back()->with('success', 'Kuliner "' . $kuliner['name'] . '" ditandai sebagai tutup permanen.');
    }
}
