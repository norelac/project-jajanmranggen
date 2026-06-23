<?php

namespace App\Controllers\Contributor;

use App\Controllers\BaseController;
use App\Models\KulinerModel;
use App\Models\CategoryModel;
use App\Models\PhotoModel;

class KulinerContributor extends BaseController
{
    protected $kulinerModel;
    protected $categoryModel;
    protected $photoModel;

    public function __construct()
    {
        $this->kulinerModel  = new KulinerModel();
        $this->categoryModel = new CategoryModel();
        $this->photoModel    = new PhotoModel();
    }

    public function index()
    {
        $userId      = session()->get('user_id');
        $kulinerList = $this->kulinerModel->getForContributor($userId);

        $data = [
            'title'       => 'Daftar Kuliner Saya',
            'kulinerList' => $kulinerList,
        ];

        return view('contributor/kuliner/index', $data);
    }

    public function create()
    {
        $categories = $this->categoryModel->orderBy('name', 'ASC')->findAll();

        $data = [
            'title'      => 'Tambah Kuliner Baru',
            'categories' => $categories,
        ];

        return view('contributor/kuliner/create', $data);
    }

    public function store()
    {
        $userId = session()->get('user_id');

        $rules = [
            'name'          => 'required|min_length[3]|max_length[200]',
            'category_id'   => 'required|is_not_unique[categories.id]',
            'address'       => 'required',
            'latitude'      => 'required|decimal',
            'longitude'     => 'required|decimal',
            'description'   => 'permit_empty',
            'primary_photo' => 'uploaded[primary_photo]|max_size[2048]|is_image[primary_photo]|mime_in[primary_photo,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Insert Kuliner
        $name = $this->request->getPost('name');
        $slug = $this->kulinerModel->makeSlug($name);

        $kulinerId = $this->kulinerModel->insert([
            'name'           => $name,
            'slug'           => $slug,
            'description'    => $this->request->getPost('description'),
            'address'        => $this->request->getPost('address'),
            'latitude'       => $this->request->getPost('latitude'),
            'longitude'      => $this->request->getPost('longitude'),
            'category_id'    => $this->request->getPost('category_id'),
            'contributor_id' => $userId,
            'status'         => 'pending',
            'average_rating' => 0.00,
        ]);

        if (!$kulinerId) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data kuliner.');
        }

        // Handle Primary Photo Upload
        $primaryPhoto = $this->request->getFile('primary_photo');
        if ($primaryPhoto->isValid() && !$primaryPhoto->hasMoved()) {
            $newName = $primaryPhoto->getRandomName();
            // Ensure folder exists
            if (!is_dir(FCPATH . 'uploads')) {
                mkdir(FCPATH . 'uploads', 0777, true);
            }
            $primaryPhoto->move(FCPATH . 'uploads', $newName);
            
            $this->photoModel->save([
                'kuliner_id' => $kulinerId,
                'filename'   => $newName,
                'is_primary' => 1,
            ]);
        }

        // Handle Additional Photos Upload
        if ($additionalFiles = $this->request->getFiles()) {
            if (isset($additionalFiles['additional_photos'])) {
                foreach ($additionalFiles['additional_photos'] as $file) {
                    if ($file->isValid() && !$file->hasMoved()) {
                        $newName = $file->getRandomName();
                        $file->move(FCPATH . 'uploads', $newName);

                        $this->photoModel->save([
                            'kuliner_id' => $kulinerId,
                            'filename'   => $newName,
                            'is_primary' => 0,
                        ]);
                    }
                }
            }
        }

        return redirect()->to('/contributor/kuliner')->with('success', 'Kuliner baru berhasil diajukan dan sedang menunggu persetujuan Admin.');
    }

    public function edit($id)
    {
        $userId  = session()->get('user_id');
        $kuliner = $this->kulinerModel->find($id);

        if (!$kuliner || $kuliner['contributor_id'] != $userId) {
            return redirect()->to('/contributor/kuliner')->with('error', 'Data kuliner tidak ditemukan atau Anda tidak memiliki akses.');
        }

        $categories       = $this->categoryModel->orderBy('name', 'ASC')->findAll();
        $primaryPhoto     = $this->photoModel->where('kuliner_id', $id)->where('is_primary', 1)->first();
        $additionalPhotos = $this->photoModel->where('kuliner_id', $id)->where('is_primary', 0)->findAll();

        $data = [
            'title'            => 'Edit Kuliner',
            'kuliner'          => $kuliner,
            'categories'       => $categories,
            'primaryPhoto'     => $primaryPhoto,
            'additionalPhotos' => $additionalPhotos,
        ];

        return view('contributor/kuliner/edit', $data);
    }

    public function update($id)
    {
        $userId  = session()->get('user_id');
        $kuliner = $this->kulinerModel->find($id);

        if (!$kuliner || $kuliner['contributor_id'] != $userId) {
            return redirect()->to('/contributor/kuliner')->with('error', 'Data kuliner tidak ditemukan atau Anda tidak memiliki akses.');
        }

        $rules = [
            'name'        => 'required|min_length[3]|max_length[200]',
            'category_id' => 'required|is_not_unique[categories.id]',
            'address'     => 'required',
            'latitude'    => 'required|decimal',
            'longitude'   => 'required|decimal',
            'description' => 'permit_empty',
        ];

        $newPrimary = $this->request->getFile('primary_photo');
        if ($newPrimary && $newPrimary->isValid()) {
            $rules['primary_photo'] = 'max_size[2048]|is_image[primary_photo]|mime_in[primary_photo,image/jpg,image/jpeg,image/png,image/webp]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Update Kuliner
        $name = $this->request->getPost('name');
        $slug = $kuliner['slug'];
        if ($kuliner['name'] !== $name) {
            $slug = $this->kulinerModel->makeSlug($name);
        }

        $this->kulinerModel->update($id, [
            'name'        => $name,
            'slug'        => $slug,
            'description' => $this->request->getPost('description'),
            'address'     => $this->request->getPost('address'),
            'latitude'    => $this->request->getPost('latitude'),
            'longitude'   => $this->request->getPost('longitude'),
            'category_id' => $this->request->getPost('category_id'),
            'status'      => 'pending', // Re-evaluate status on update
        ]);

        // Process new primary photo if uploaded
        if ($newPrimary && $newPrimary->isValid() && !$newPrimary->hasMoved()) {
            // Delete old primary photo
            $oldPrimary = $this->photoModel->where('kuliner_id', $id)->where('is_primary', 1)->first();
            if ($oldPrimary) {
                $filePath = FCPATH . 'uploads/' . $oldPrimary['filename'];
                if (is_file($filePath)) {
                    unlink($filePath);
                }
                $this->photoModel->delete($oldPrimary['id']);
            }

            // Save new primary photo
            $newName = $newPrimary->getRandomName();
            if (!is_dir(FCPATH . 'uploads')) {
                mkdir(FCPATH . 'uploads', 0777, true);
            }
            $newPrimary->move(FCPATH . 'uploads', $newName);

            $this->photoModel->save([
                'kuliner_id' => $id,
                'filename'   => $newName,
                'is_primary' => 1,
            ]);
        }

        // Process new additional photos if uploaded
        if ($additionalFiles = $this->request->getFiles()) {
            if (isset($additionalFiles['additional_photos'])) {
                foreach ($additionalFiles['additional_photos'] as $file) {
                    if ($file->isValid() && !$file->hasMoved()) {
                        $newName = $file->getRandomName();
                        if (!is_dir(FCPATH . 'uploads')) {
                            mkdir(FCPATH . 'uploads', 0777, true);
                        }
                        $file->move(FCPATH . 'uploads', $newName);

                        $this->photoModel->save([
                            'kuliner_id' => $id,
                            'filename'   => $newName,
                            'is_primary' => 0,
                        ]);
                    }
                }
            }
        }

        // Delete requested additional photos
        $deletePhotoIds = $this->request->getPost('delete_photos');
        if (!empty($deletePhotoIds)) {
            foreach ($deletePhotoIds as $photoId) {
                $photo = $this->photoModel->find($photoId);
                if ($photo && $photo['kuliner_id'] == $id) {
                    $filePath = FCPATH . 'uploads/' . $photo['filename'];
                    if (is_file($filePath)) {
                        unlink($filePath);
                    }
                    $this->photoModel->delete($photoId);
                }
            }
        }

        return redirect()->to('/contributor/kuliner')->with('success', 'Data kuliner berhasil diperbarui dan sedang ditinjau ulang oleh Admin.');
    }

    public function delete($id)
    {
        $userId  = session()->get('user_id');
        $kuliner = $this->kulinerModel->find($id);

        if (!$kuliner || $kuliner['contributor_id'] != $userId) {
            return redirect()->to('/contributor/kuliner')->with('error', 'Data kuliner tidak ditemukan atau Anda tidak memiliki akses.');
        }

        // Delete all photos files and database entries
        $photos = $this->photoModel->where('kuliner_id', $id)->findAll();
        foreach ($photos as $photo) {
            $filePath = FCPATH . 'uploads/' . $photo['filename'];
            if (is_file($filePath)) {
                unlink($filePath);
            }
        }
        $this->photoModel->where('kuliner_id', $id)->delete();

        // Delete kuliner entry
        $this->kulinerModel->delete($id);

        return redirect()->to('/contributor/kuliner')->with('success', 'Data kuliner berhasil dihapus.');
    }

    public function geocode()
    {
        $query = $this->request->getGet('q');
        if (empty($query)) {
            return $this->response->setJSON([]);
        }

        $url = 'https://nominatim.openstreetmap.org/search?format=json&q=' . urlencode($query) . '&countrycodes=id';
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'JajanMranggenApp/1.0 (contact@jajanmranggen.com)');
        $response = curl_exec($ch);
        curl_close($ch);

        return $this->response->setContentType('application/json')->setBody($response);
    }
}
