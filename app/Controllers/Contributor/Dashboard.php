<?php

namespace App\Controllers\Contributor;

use App\Controllers\BaseController;
use App\Models\KulinerModel;
use App\Models\UserModel;
use App\Models\ReviewModel;

class Dashboard extends BaseController
{
    protected $kulinerModel;
    protected $userModel;
    protected $reviewModel;

    public function __construct()
    {
        $this->kulinerModel = new KulinerModel();
        $this->userModel    = new UserModel();
        $this->reviewModel  = new ReviewModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');

        $totalSubmitted = $this->kulinerModel->where('contributor_id', $userId)->countAllResults();
        $totalApproved  = $this->kulinerModel->where('contributor_id', $userId)->where('status', 'approved')->countAllResults();
        $totalPending   = $this->kulinerModel->where('contributor_id', $userId)->where('status', 'pending')->countAllResults();
        
        // Reviews on their culinary places
        $recentSubmissions = $this->kulinerModel->getForContributor($userId);

        $data = [
            'title'             => 'Contributor Dashboard',
            'totalSubmitted'    => $totalSubmitted,
            'totalApproved'     => $totalApproved,
            'totalPending'      => $totalPending,
            'recentSubmissions' => array_slice($recentSubmissions, 0, 5),
        ];

        return view('contributor/dashboard', $data);
    }

    public function profile()
    {
        $userId = session()->get('user_id');
        $user   = $this->userModel->find($userId);

        $data = [
            'title' => 'Profil Saya',
            'user'  => $user,
        ];

        return view('contributor/profile', $data);
    }

    public function updateProfile()
    {
        $userId = session()->get('user_id');
        $user   = $this->userModel->find($userId);

        $rules = [
            'username' => "required|min_length[3]|max_length[100]|is_unique[users.username,id,{$userId}]",
            'email'    => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'phone'    => 'permit_empty|max_length[20]',
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $rules['password'] = 'required|min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'phone'    => $this->request->getPost('phone'),
        ];

        if (!empty($password)) {
            $updateData['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $this->userModel->update($userId, $updateData);

        // Update session
        session()->set([
            'username' => $updateData['username'],
            'email'    => $updateData['email'],
            'phone'    => $updateData['phone'],
        ]);

        return redirect()->to('/contributor/profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
