<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Admin extends BaseController
{
    public function index()
    {

    $siswaModel = new \App\Models\SiswaModel();
    $instrukturModel = new \App\Models\InstrukturModel();
    $paketModel = new \App\Models\PaketModel();
    $testimoniModel = new \App\Models\TestimoniModel();

    $data['jumlahSiswa'] = $siswaModel->countAll();
    $data['jumlahInstruktur'] = $instrukturModel->countAll();
    $data['jumlahPaket'] = $paketModel->countAll();
    $data['jumlahTestimoni'] = $testimoniModel->countAll();
    $data['title'] = 'Dashboard Admin';
    $data['content'] = 'Selamat datang di halaman admin Cadenza Music Jayapura';
    
    return view('admin/dashboard', $data);
  
    }

    // ============================ GALERI ============================
    // Tabel: tabel_galeri (id, namaKegiatan, photo, deskripsi, tanggalKegiatan, createdAt)
    
    public function galeriIndex()
    {
        $model = new \App\Models\GaleriModel();
        $data = [
            'title' => 'Data Galeri Kegiatan',
            'galeri' => $model->orderBy('createdAt', 'DESC')->findAll()
        ];
        return view('admin/data_galeri', $data);
    }

    public function galeriCreate()
    {
        // Tidak perlu view terpisah, menggunakan modal seperti siswa/paket
        return redirect()->to('/galeri');
    }

    public function galeriStore()
    {
        $model = new \App\Models\GaleriModel();
        
        // Validasi sederhana sesuai pola
        $rules = [
            'namaKegiatan' => 'required|max_length[255]',
            'tanggalKegiatan' => 'required|valid_date',
            'photo' => 'uploaded[photo]|max_size[photo,2048]|is_image[photo]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->to('/galeri')->withInput()->with('error', 'Validasi gagal. Pastikan semua data benar.');
        }
        
        $data = [
            'namaKegiatan' => $this->request->getPost('namaKegiatan'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'tanggalKegiatan' => $this->request->getPost('tanggalKegiatan'),
            'createdAt' => date('Y-m-d H:i:s')
        ];

        // Upload photo - pola sama seperti instruktur
        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && !$photo->hasMoved()) {
            // Validasi ukuran file (maksimal 2MB)
            if ($photo->getSize() > 2097152) {
                return redirect()->to('/galeri')->withInput()->with('error', 'Ukuran foto maksimal 2MB.');
            }
            
            // Validasi tipe file
            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            if (!in_array($photo->getMimeType(), $allowedTypes)) {
                return redirect()->to('/galeri')->withInput()->with('error', 'Format foto harus JPG, PNG, atau GIF.');
            }
            
            // Buat folder jika belum ada
            $uploadPath = ROOTPATH . 'public/uploads/galeri';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            
            $newName = $photo->getRandomName();
            if ($photo->move($uploadPath, $newName)) {
                $data['photo'] = $newName;
            }
        } else {
            return redirect()->to('/galeri')->withInput()->with('error', 'Foto harus diupload.');
        }

        try {
            $model->insert($data);
            return redirect()->to('/galeri')->with('success', 'Data galeri berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->to('/galeri')->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function galeriEdit($id)
    {
        // Mengembalikan JSON untuk modal edit seperti siswa
        $model = new \App\Models\GaleriModel();
        $galeri = $model->find($id);
        
        if (!$galeri) {
            return $this->response->setJSON(['error' => 'Data tidak ditemukan']);
        }
        
        return $this->response->setJSON($galeri);
    }

    public function galeriUpdate($id)
    {
        $model = new \App\Models\GaleriModel();
        
        // Cek apakah data ada
        $existingData = $model->find($id);
        if (!$existingData) {
            return redirect()->to('/galeri')->with('error', 'Data tidak ditemukan');
        }
        
        // Validasi sederhana
        $rules = [
            'namaKegiatan' => 'required|max_length[255]',
            'tanggalKegiatan' => 'required|valid_date'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->to('/galeri')->with('error', 'Validasi gagal. Silakan periksa data Anda.');
        }
        
        $data = [
            'namaKegiatan' => $this->request->getPost('namaKegiatan'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'tanggalKegiatan' => $this->request->getPost('tanggalKegiatan')
        ];

        // Upload photo jika ada file baru - pola sama seperti instruktur
        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && !$photo->hasMoved()) {
            // Validasi ukuran file (maksimal 2MB)
            if ($photo->getSize() > 2097152) {
                return redirect()->to('/galeri')->with('error', 'Ukuran foto maksimal 2MB.');
            }
            
            // Validasi tipe file
            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            if (!in_array($photo->getMimeType(), $allowedTypes)) {
                return redirect()->to('/galeri')->with('error', 'Format foto harus JPG, PNG, atau GIF.');
            }
            
            // Hapus foto lama jika ada
            if (!empty($existingData['photo']) && file_exists(ROOTPATH . 'public/' . $existingData['photo'])) {
                unlink(ROOTPATH . 'public/' . $existingData['photo']);
            }

            // Buat folder jika belum ada
            $uploadPath = ROOTPATH . 'public/uploads/galeri';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            
            $newName = $photo->getRandomName();
            if ($photo->move($uploadPath, $newName)) {
                $data['photo'] = $newName;
            }
        } else {
            // Jika tidak ada file baru, pertahankan foto lama
            $data['photo'] = $existingData['photo'];
        }

        try {
            $model->update($id, $data);
            return redirect()->to('/galeri')->with('success', 'Data galeri berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->to('/galeri')->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function galeriDelete($id)
    {
        $model = new \App\Models\GaleriModel();
        
        // Ambil data sebelum dihapus
        $data = $model->find($id);
        if (!$data) {
            return redirect()->to('/galeri')->with('error', 'Data tidak ditemukan');
        }
        
        // Hapus file photo jika ada - pola sama seperti instruktur
        if (!empty($data['photo']) && file_exists(ROOTPATH . 'public/' . $data['photo'])) {
            unlink(ROOTPATH . 'public/' . $data['photo']);
        }
        
        try {
            $model->delete($id);
            return redirect()->to('/galeri')->with('success', 'Data galeri berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->to('/galeri')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function galeriToggleStatus($id)
    {
        // Jika diperlukan toggle status (contoh: publish/unpublish)
        $model = new \App\Models\GaleriModel();
        $galeri = $model->find($id);
        
        if (!$galeri) {
            return redirect()->to('/galeri')->with('error', 'Data tidak ditemukan');
        }
        
        // Contoh jika ada field 'status' untuk publish/unpublish
        // $newStatus = $galeri['status'] == 1 ? 0 : 1;
        // $model->update($id, ['status' => $newStatus]);
        
        // return redirect()->to('/galeri')->with('success', 'Status galeri berhasil diubah');
        
        // Untuk sementara kembalikan ke galeri index
        return redirect()->to('/galeri');
    }



    // ============================ PAKET ============================
    // Tabel: tabel_paket (id, namaPaket, hargaPaket, deskripsiPaket, durasiPaket, isActive, createdAt, updatedAt)
    
    public function paketIndex()
    {
        $model = new \App\Models\PaketModel();
        $data = [
            'title' => 'Data Paket',
            'paket' => $model->findAll()
        ];
        return view('admin/data_paket', $data); // Pastikan nama view sesuai
    }

    public function paketCreate()
    {
        // Tidak perlu karena menggunakan modal
        return redirect()->to('/paket');
    }

    public function paketStore()
    {
        $model = new \App\Models\PaketModel();
        $data = [
            'namaPaket' => $this->request->getPost('namaPaket'),
            'hargaPaket' => $this->request->getPost('hargaPaket'),
            'deskripsiPaket' => $this->request->getPost('deskripsiPaket'),
            'durasiPaket' => $this->request->getPost('durasiPaket'),
            'isActive' => $this->request->getPost('isActive') ? 1 : 0
        ];

        $model->insert($data);
        return redirect()->to('/paket')->with('success', 'Paket berhasil ditambahkan');
    }

    public function paketEdit($id)
    {
        // Tidak perlu karena menggunakan modal
        return redirect()->to('/paket');
    }

    public function paketUpdate($id)
    {
        $model = new \App\Models\PaketModel();
        $data = [
            'namaPaket' => $this->request->getPost('namaPaket'),
            'hargaPaket' => $this->request->getPost('hargaPaket'),
            'deskripsiPaket' => $this->request->getPost('deskripsiPaket'),
            'durasiPaket' => $this->request->getPost('durasiPaket'),
            'isActive' => $this->request->getPost('isActive') ? 1 : 0
        ];

        $model->update($id, $data);
        return redirect()->to('/paket')->with('success', 'Paket berhasil diperbarui');
    }

    public function paketDelete($id)
    {
        $model = new \App\Models\PaketModel();
        $model->delete($id);
        return redirect()->to('/paket')->with('success', 'Paket berhasil dihapus');
    }
    // ============================ TESTIMONI ============================
    // Tabel: tabel_testimoni (id, nama, testimoni, photo, pekerjaan, rating, isApproved, createdAt, updatedAt)
    
   // ============================ TESTIMONI ============================
// Tabel: tabel_testimoni (id, nama, testimoni, photo, isActive?, createdAt, updatedAt)

public function testimoniIndex()
{
    $model = new \App\Models\TestimoniModel();
    $data = [
        'title' => 'Data Testimoni',
        'testimoni' => $model->orderBy('createdAt', 'DESC')->findAll()
    ];
    return view('admin/data_testimoni', $data);
}

public function testimoniCreate()
{
    // Tidak perlu view terpisah, menggunakan modal
    return redirect()->to('/testimoni');
}

public function testimoniStore()
{
    $model = new \App\Models\TestimoniModel();
    
    // Validasi sederhana sesuai pola
    $rules = [
        'nama' => 'required|max_length[100]',
        'testimoni' => 'required',
        'photo' => 'uploaded[photo]|max_size[photo,2048]|is_image[photo]'
    ];
    
    if (!$this->validate($rules)) {
        return redirect()->to('/testimoni')->withInput()->with('error', 'Validasi gagal. Pastikan semua data benar.');
    }
    
    $data = [
        'nama' => $this->request->getPost('nama'),
        'testimoni' => $this->request->getPost('testimoni'),
        'isActive' => $this->request->getPost('isActive') ? 1 : 0,
        'createdAt' => date('Y-m-d H:i:s'),
        'updatedAt' => date('Y-m-d H:i:s')
    ];

    // Upload photo - pola sama seperti galeri/instruktur
    $photo = $this->request->getFile('photo');
    if ($photo && $photo->isValid() && !$photo->hasMoved()) {
        // Validasi ukuran file (maksimal 2MB)
        if ($photo->getSize() > 2097152) {
            return redirect()->to('/testimoni')->withInput()->with('error', 'Ukuran foto maksimal 2MB.');
        }
        
        // Validasi tipe file
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (!in_array($photo->getMimeType(), $allowedTypes)) {
            return redirect()->to('/testimoni')->withInput()->with('error', 'Format foto harus JPG, PNG, atau GIF.');
        }
        
        // Buat folder jika belum ada
        $uploadPath = ROOTPATH . 'public/uploads/testimoni';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }
        
        $newName = $photo->getRandomName();
        if ($photo->move($uploadPath, $newName)) {
            $data['photo'] = 'uploads/testimoni/' . $newName;
        }
    } else {
        return redirect()->to('/testimoni')->withInput()->with('error', 'Foto harus diupload.');
    }
// dd($data);
    try {
        $model->insert($data);
        return redirect()->to('/testimoni')->with('success', 'Data testimoni berhasil ditambahkan');
    } catch (\Exception $e) {
        return redirect()->to('/testimoni')->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
    }
}

public function testimoniEdit($id)
{
    // Mengembalikan JSON untuk modal edit seperti siswa/galeri
    $model = new \App\Models\TestimoniModel();
    $testimoni = $model->find($id);
    
    if (!$testimoni) {
        return $this->response->setJSON(['error' => 'Data tidak ditemukan']);
    }
    
    return $this->response->setJSON($testimoni);
}

public function testimoniUpdate($id)
{
    $model = new \App\Models\TestimoniModel();
    
    // Cek apakah data ada
    $existingData = $model->find($id);
    if (!$existingData) {
        return redirect()->to('/testimoni')->with('error', 'Data tidak ditemukan');
    }
    
    // Validasi sederhana
    $rules = [
        'nama' => 'required|max_length[100]',
        'testimoni' => 'required'
    ];
    
    if (!$this->validate($rules)) {
        return redirect()->to('/testimoni')->with('error', 'Validasi gagal. Silakan periksa data Anda.');
    }
    
    $data = [
        'nama' => $this->request->getPost('nama'),
        'testimoni' => $this->request->getPost('testimoni'),
        'isActive' => $this->request->getPost('isActive') ? 1 : 0,
        'updatedAt' => date('Y-m-d H:i:s')
    ];

    // Upload photo jika ada file baru - pola sama seperti galeri/instruktur
    $photo = $this->request->getFile('photo');
    if ($photo && $photo->isValid() && !$photo->hasMoved()) {
        // Validasi ukuran file (maksimal 2MB)
        if ($photo->getSize() > 2097152) {
            return redirect()->to('/testimoni')->with('error', 'Ukuran foto maksimal 2MB.');
        }
        
        // Validasi tipe file
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (!in_array($photo->getMimeType(), $allowedTypes)) {
            return redirect()->to('/testimoni')->with('error', 'Format foto harus JPG, PNG, atau GIF.');
        }
        
        // Hapus foto lama jika ada
        if (!empty($existingData['photo']) && file_exists(ROOTPATH . 'public/' . $existingData['photo'])) {
            unlink(ROOTPATH . 'public/' . $existingData['photo']);
        }

        // Buat folder jika belum ada
        $uploadPath = ROOTPATH . 'public/uploads/testimoni';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }
        
        $newName = $photo->getRandomName();
        if ($photo->move($uploadPath, $newName)) {
            $data['photo'] = 'uploads/testimoni/' . $newName;
        }
    } else {
        // Jika tidak ada file baru, pertahankan foto lama
        $data['photo'] = $existingData['photo'];
    }

    try {
        $model->update($id, $data);
        return redirect()->to('/testimoni')->with('success', 'Data testimoni berhasil diperbarui');
    } catch (\Exception $e) {
        return redirect()->to('/testimoni')->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
    }
}

public function testimoniDelete($id)
{
    $model = new \App\Models\TestimoniModel();
    
    // Ambil data sebelum dihapus
    $data = $model->find($id);
    if (!$data) {
        return redirect()->to('/testimoni')->with('error', 'Data tidak ditemukan');
    }
    
    // Hapus file photo jika ada - pola sama seperti galeri/instruktur
    if (!empty($data['photo']) && file_exists(ROOTPATH . 'public/' . $data['photo'])) {
        unlink(ROOTPATH . 'public/' . $data['photo']);
    }
    
    try {
        $model->delete($id);
        return redirect()->to('/testimoni')->with('success', 'Data testimoni berhasil dihapus');
    } catch (\Exception $e) {
        return redirect()->to('/testimoni')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
    }
}

public function testimoniToggleStatus($id)
{
    $model = new \App\Models\TestimoniModel();
    $testimoni = $model->find($id);
    
    if (!$testimoni) {
        return redirect()->to('/testimoni')->with('error', 'Data tidak ditemukan');
    }
    
    // Toggle status aktif/tidak aktif
    $newStatus = $testimoni['isActive'] == 1 ? 0 : 1;
    $model->update($id, [
        'isActive' => $newStatus,
        'updatedAt' => date('Y-m-d H:i:s')
    ]);
    
    $statusText = $newStatus == 1 ? 'diaktifkan' : 'dinonaktifkan';
    return redirect()->to('/testimoni')->with('success', "Testimoni berhasil $statusText");
}

    // ============================ SISWA ============================
    // Tabel: tabel_siswa (id, namaSiswa, tempatLahir, tanggalLahir, jenisKelamin, alamat, noTelepon, 
    //                     namaOrtu, noTeleponOrtu, pilihanPaket, pilihanInstrumen, createdAt, updatedAt)
    
 public function siswaIndex()
    {
        $model = new \App\Models\SiswaModel();
        $data = [
            'title' => 'Data Siswa',
            'siswa' => $model->findAll()
        ];
        return view('admin/data_siswa', $data);
    }

    public function siswaCreate()
    {
        // Hanya untuk form dalam modal, tidak perlu view terpisah
        return redirect()->to('/siswa');
    }

   public function siswaStore()
    {
        $model = new \App\Models\SiswaModel();
        
        // Buat 20 karakter random: angka, huruf kecil, dan huruf besar
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $kodeUnik = '';
        
        for ($i = 0; $i < 20; $i++) {
            $index = random_int(0, strlen($characters) - 1);
            $kodeUnik .= $characters[$index];
        }
        
        $data = [
            'firebaseId' => $kodeUnik,
            'namaSiswa' => $this->request->getPost('namaSiswa'),
            'tempatLahir' => $this->request->getPost('tempatLahir'),
            'tanggalLahir' => $this->request->getPost('tanggalLahir'),
            'jenisKelamin' => $this->request->getPost('jenisKelamin'),
            'alamat' => $this->request->getPost('alamat'),
            'noTelepon' => $this->request->getPost('noTelepon'),
            'namaOrtu' => $this->request->getPost('namaOrtu'),
            'noTeleponOrtu' => $this->request->getPost('noTeleponOrtu'),
            'pilihanPaket' => $this->request->getPost('pilihanPaket'),
            'pilihanInstrumen' => $this->request->getPost('pilihanInstrumen')
        ];

        $model->insert($data);
        return redirect()->to('/siswa')->with('success', 'Data siswa berhasil ditambahkan');
    }

    public function siswaEdit($id)
    {
        $model = new \App\Models\SiswaModel();
        $siswa = $model->find($id);
        
        if (!$siswa) {
            return redirect()->to('/siswa')->with('error', 'Data siswa tidak ditemukan');
        }
        
        return $this->response->setJSON($siswa);
    }

    public function siswaUpdate($id)
    {
        $model = new \App\Models\SiswaModel();
        $data = [
            'namaSiswa' => $this->request->getPost('namaSiswa'),
            'tempatLahir' => $this->request->getPost('tempatLahir'),
            'tanggalLahir' => $this->request->getPost('tanggalLahir'),
            'jenisKelamin' => $this->request->getPost('jenisKelamin'),
            'alamat' => $this->request->getPost('alamat'),
            'noTelepon' => $this->request->getPost('noTelepon'),
            'namaOrtu' => $this->request->getPost('namaOrtu'),
            'noTeleponOrtu' => $this->request->getPost('noTeleponOrtu'),
            'pilihanPaket' => $this->request->getPost('pilihanPaket'),
            'pilihanInstrumen' => $this->request->getPost('pilihanInstrumen')
        ];

        $model->update($id, $data);
        return redirect()->to('/siswa')->with('success', 'Data siswa berhasil diperbarui');
    }

    public function siswaDelete($id)
    {
        $model = new \App\Models\SiswaModel();
        $model->delete($id);
        return redirect()->to('/siswa')->with('success', 'Data siswa berhasil dihapus');
    }

    // ============================ INSTRUKTUR ============================
    // Tabel: tabel_instruktur (id, namaInstruktur, tempatLahir, tanggalLahir, pendidikan, 
    //                          sertifikasi, pasFoto, jenisKelamin, alamat, noTelepon, email, 
    //                          bidangKeahlian, pengalaman, statusAktif, tanggalBergabung, 
    //                          createdAt, updatedAt)
    public function instrukturIndex()
    {
        $model = new \App\Models\InstrukturModel();
        $data = [
            'title' => 'Data Instruktur',
            'instruktur' => $model->orderBy('namaInstruktur', 'ASC')->findAll()
        ];
        return view('admin/data_instruktur', $data);
    }

    public function instrukturCreate()
    {
        // Tidak perlu view terpisah, menggunakan modal
        return redirect()->to('/instruktur');
    }

    public function instrukturStore()
    {
        $model = new \App\Models\InstrukturModel();
        
        // Validasi sederhana
        $rules = [
            'namaInstruktur' => 'required|max_length[100]',
            'email' => 'permit_empty|valid_email|max_length[100]',
            'noTelepon' => 'permit_empty|max_length[20]',
            'pengalaman' => 'permit_empty|integer|greater_than_equal_to[0]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Silakan periksa data Anda.');
        }
        
        $data = [
            'namaInstruktur' => $this->request->getPost('namaInstruktur'),
            'tempatLahir' => $this->request->getPost('tempatLahir'),
            'tanggalLahir' => $this->request->getPost('tanggalLahir'),
            'jenisKelamin' => $this->request->getPost('jenisKelamin'),
            'pendidikan' => $this->request->getPost('pendidikan'),
            'sertifikasi' => $this->request->getPost('sertifikasi'),
            'alamat' => $this->request->getPost('alamat'),
            'noTelepon' => $this->request->getPost('noTelepon'),
            'email' => $this->request->getPost('email'),
            'bidangKeahlian' => $this->request->getPost('bidangKeahlian'),
            'pengalaman' => $this->request->getPost('pengalaman') ?: 0,
            'statusAktif' => $this->request->getPost('statusAktif') ? 1 : 0,
            'tanggalBergabung' => $this->request->getPost('tanggalBergabung')
        ];

        // Upload pasFoto
        $pasFoto = $this->request->getFile('pasFoto');
        if ($pasFoto && $pasFoto->isValid() && !$pasFoto->hasMoved()) {
            // Validasi ukuran file (maksimal 2MB)
            if ($pasFoto->getSize() > 2097152) {
                return redirect()->back()->withInput()->with('error', 'Ukuran foto maksimal 2MB.');
            }
            
            // Validasi tipe file
            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            if (!in_array($pasFoto->getMimeType(), $allowedTypes)) {
                return redirect()->back()->withInput()->with('error', 'Format foto harus JPG, PNG, atau GIF.');
            }
            
            // Buat folder jika belum ada
            $uploadPath = ROOTPATH . 'public/uploads/instruktur';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            
            $newName = $pasFoto->getRandomName();
            if ($pasFoto->move($uploadPath, $newName)) {
                $data['pasFoto'] = $newName;
            }
        }

        try {
            $model->insert($data);
            return redirect()->to('/instruktur')->with('success', 'Data instruktur berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data. Error: ' . $e->getMessage());
        }
    }

    public function instrukturUpdate($id)
    {
        $model = new \App\Models\InstrukturModel();
        
        // Cek apakah data ada
        $existingData = $model->find($id);
        if (!$existingData) {
            return redirect()->to('/instruktur')->with('error', 'Data tidak ditemukan');
        }
        
        // Validasi sederhana
        $rules = [
            'namaInstruktur' => 'required|max_length[100]',
            'email' => 'permit_empty|valid_email|max_length[100]',
            'noTelepon' => 'permit_empty|max_length[20]',
            'pengalaman' => 'permit_empty|integer|greater_than_equal_to[0]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Silakan periksa data Anda.');
        }
        
        $data = [
            'namaInstruktur' => $this->request->getPost('namaInstruktur'),
            'tempatLahir' => $this->request->getPost('tempatLahir'),
            'tanggalLahir' => $this->request->getPost('tanggalLahir'),
            'jenisKelamin' => $this->request->getPost('jenisKelamin'),
            'pendidikan' => $this->request->getPost('pendidikan'),
            'sertifikasi' => $this->request->getPost('sertifikasi'),
            'alamat' => $this->request->getPost('alamat'),
            'noTelepon' => $this->request->getPost('noTelepon'),
            'email' => $this->request->getPost('email'),
            'bidangKeahlian' => $this->request->getPost('bidangKeahlian'),
            'pengalaman' => $this->request->getPost('pengalaman') ?: 0,
            'statusAktif' => $this->request->getPost('statusAktif') ? 1 : 0,
            'tanggalBergabung' => $this->request->getPost('tanggalBergabung')
        ];

        // Upload pasFoto jika ada file baru
        $pasFoto = $this->request->getFile('pasFoto');
        if ($pasFoto && $pasFoto->isValid() && !$pasFoto->hasMoved()) {
            // Validasi ukuran file (maksimal 2MB)
            if ($pasFoto->getSize() > 2097152) {
                return redirect()->back()->withInput()->with('error', 'Ukuran foto maksimal 2MB.');
            }
            
            // Validasi tipe file
            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            if (!in_array($pasFoto->getMimeType(), $allowedTypes)) {
                return redirect()->back()->withInput()->with('error', 'Format foto harus JPG, PNG, atau GIF.');
            }
            
            // Hapus foto lama jika ada
            if (!empty($existingData['pasFoto']) && file_exists(ROOTPATH . 'public/' . $existingData['pasFoto'])) {
                unlink(ROOTPATH . 'public/' . $existingData['pasFoto']);
            }

            // Buat folder jika belum ada
            $uploadPath = ROOTPATH . 'public/uploads/instruktur';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            
            $newName = $pasFoto->getRandomName();
            if ($pasFoto->move($uploadPath, $newName)) {
                $data['pasFoto'] = 'uploads/instruktur/' . $newName;
            }
        } else {
            // Jika tidak ada file baru, pertahankan foto lama
            $data['pasFoto'] = $existingData['pasFoto'];
        }

        try {
            $model->update($id, $data);
            return redirect()->to('/instruktur')->with('success', 'Data instruktur berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data. Error: ' . $e->getMessage());
        }
    }

    public function instrukturDelete($id)
    {
        $model = new \App\Models\InstrukturModel();
        
        // Ambil data sebelum dihapus
        $data = $model->find($id);
        if (!$data) {
            return redirect()->to('/instruktur')->with('error', 'Data tidak ditemukan');
        }
        
        // Hapus file pasFoto jika ada
        if (!empty($data['pasFoto']) && file_exists(ROOTPATH . 'public/' . $data['pasFoto'])) {
            unlink(ROOTPATH . 'public/' . $data['pasFoto']);
        }
        
        try {
            $model->delete($id);
            return redirect()->to('/instruktur')->with('success', 'Data instruktur berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->to('/instruktur')->with('error', 'Gagal menghapus data. Error: ' . $e->getMessage());
        }
    }
    
    /**
     * Menampilkan detail instruktur (optional)
     */
    public function instrukturShow($id)
    {
        $model = new \App\Models\InstrukturModel();
        $instruktur = $model->find($id);
        
        if (!$instruktur) {
            return redirect()->to('/instruktur')->with('error', 'Data instruktur tidak ditemukan');
        }
        
        $data = [
            'title' => 'Detail Instruktur: ' . $instruktur['namaInstruktur'],
            'instruktur' => $instruktur
        ];
        
        return view('admin/instruktur_show', $data);
    }
    
    /**
     * Mengubah status aktif instruktur (toggle)
     */
    public function instrukturToggleStatus($id)
    {
        $model = new \App\Models\InstrukturModel();
        $instruktur = $model->find($id);
        
        if (!$instruktur) {
            return redirect()->to('/instruktur')->with('error', 'Data tidak ditemukan');
        }
        
        $newStatus = $instruktur['statusAktif'] == 1 ? 0 : 1;
        $model->update($id, ['statusAktif' => $newStatus]);
        
        $statusText = $newStatus == 1 ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->to('/instruktur')->with('success', "Status instruktur berhasil $statusText");
    }


    // ============================ NILAI ============================
    // Note: Tabel nilai belum didefinisikan sebelumnya. Berikut struktur contoh:
    // Tabel: tabel_nilai (id, siswa_id, instruktur_id, nilai_teori, nilai_praktek, 
    //                     tanggal_ujian, catatan, createdAt, updatedAt)
    

// ============================ NILAI ============================
public function nilaiIndex()
{
    $model = new \App\Models\NilaiModel();
    
    // Join dengan tabel siswa dan instruktur untuk menampilkan nama
    $db = \Config\Database::connect();
    $builder = $db->table('tabel_nilai');
    $builder->select('tabel_nilai.*, 
                     tabel_siswa.firebaseId, 
                     tabel_siswa.namaSiswa, 
                     tabel_instruktur.namaInstruktur,
                     tabel_siswa.pilihanInstrumen');
    $builder->join('tabel_siswa', 'tabel_siswa.id = tabel_nilai.idSiswa', 'left');
    $builder->join('tabel_instruktur', 'tabel_instruktur.id = tabel_nilai.idInstruktur', 'left');
    $builder->orderBy('tabel_nilai.tanggal', 'DESC');
    $nilai = $builder->get()->getResultArray();
    
    // Ambil data siswa dan instruktur untuk dropdown (untuk modal)
    $siswaModel = new \App\Models\SiswaModel();
    $instrukturModel = new \App\Models\InstrukturModel();
    
    $data = [
        'title' => 'Data Nilai',
        'nilai' => $nilai,
        'siswa' => $siswaModel->findAll(),
        'instruktur' => $instrukturModel->findAll()
    ];
    
    return view('admin/data_nilai', $data);
}

public function nilaiCreate()
{
    // Tidak perlu view terpisah karena menggunakan modal
    return redirect()->to('/nilai');
}

public function nilaiStore()
{
    $model = new \App\Models\NilaiModel();
    
    // Validasi
    $rules = [
        'idSiswa' => 'required',
        'idInstruktur' => 'required',
        'materi' => 'required',
        'predikat' => 'required',
        'tanggal' => 'required|valid_date'
    ];
    
    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('error', 'Validasi gagal. Silakan lengkapi semua field wajib.');
    }
    
    $data = [
        'idSiswa' => $this->request->getPost('idSiswa'),
        'idInstruktur' => $this->request->getPost('idInstruktur'),
        'instruktur' => $this->request->getPost('instruktur'),
        'instrumen' => $this->request->getPost('instrumen'),
        'materi' => $this->request->getPost('materi'),
        'predikat' => $this->request->getPost('predikat'),
        'tanggal' => $this->request->getPost('tanggal'),
        'tautan' => $this->request->getPost('tautan'),
        'createdAt' => date('Y-m-d H:i:s'),
        'updatedAt' => date('Y-m-d H:i:s')
    ];

    $model->insert($data);
    return redirect()->to('/nilai')->with('success', 'Nilai berhasil ditambahkan');
}

public function nilaiEdit($id)
{
    // Tidak perlu view terpisah karena menggunakan modal
    return redirect()->to('/nilai');
}

public function nilaiUpdate($id)
{
    $model = new \App\Models\NilaiModel();
    
    // Cek apakah data ada
    $existingData = $model->find($id);
    if (!$existingData) {
        return redirect()->to('/nilai')->with('error', 'Data tidak ditemukan');
    }
    
    // Validasi
    $rules = [
        'idSiswa' => 'required',
        'idInstruktur' => 'required',
        'materi' => 'required',
        'predikat' => 'required',
        'tanggal' => 'required|valid_date'
    ];
    
    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('error', 'Validasi gagal. Silakan lengkapi semua field wajib.');
    }
    
    $data = [
        'idSiswa' => $this->request->getPost('idSiswa'),
        'idInstruktur' => $this->request->getPost('idInstruktur'),
        'instruktur' => $this->request->getPost('instruktur'),
        'instrumen' => $this->request->getPost('instrumen'),
        'materi' => $this->request->getPost('materi'),
        'predikat' => $this->request->getPost('predikat'),
        'tanggal' => $this->request->getPost('tanggal'),
        'tautan' => $this->request->getPost('tautan'),
        'updatedAt' => date('Y-m-d H:i:s')
    ];

    $model->update($id, $data);
    return redirect()->to('/nilai')->with('success', 'Nilai berhasil diperbarui');
}

public function nilaiDelete($id)
{
    $model = new \App\Models\NilaiModel();
    
    // Cek apakah data ada
    $data = $model->find($id);
    if (!$data) {
        return redirect()->to('/nilai')->with('error', 'Data tidak ditemukan');
    }
    
    try {
        $model->delete($id);
        return redirect()->to('/nilai')->with('success', 'Nilai berhasil dihapus');
    } catch (\Exception $e) {
        return redirect()->to('/nilai')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
    }
}
}