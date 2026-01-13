<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\InstrukturModel;
use App\Models\NilaiModel;
use App\Models\SiswaModel;
use CodeIgniter\HTTP\ResponseInterface;

class Student extends BaseController
{
    public function index()
    {
        // Ambil firebaseId dari query string
        $firebaseId = $this->request->getGet('id');
        
        // Jika tidak ada firebaseId, tampilkan halaman error
        if (!$firebaseId) {
            $data = [
                'title' => 'ID Tidak Ditemukan - Cadenza Music',
                'error_type' => 'no_id',
                'message' => 'Parameter ID tidak tersedia.',
                'submessage' => 'Pastikan Anda menggunakan link yang benar dari aplikasi Cadenza Music.'
            ];
            
            return view('errors/student_error', $data);
        }
        
        $siswaModel = new SiswaModel();
        
        // Ambil data siswa berdasarkan firebaseId
        $siswa = $siswaModel->where('firebaseId', $firebaseId)->first();
        
        // Jika siswa tidak ditemukan
        if (!$siswa) {
            $data = [
                'title' => 'Data Tidak Ditemukan - Cadenza Music',
                'error_type' => 'not_found',
                'firebaseId' => $firebaseId,
                'message' => 'Data siswa tidak ditemukan',
                'submessage' => 'ID: <strong>' . htmlspecialchars($firebaseId) . '</strong> tidak terdaftar di database Cadenza Music Jayapura.'
            ];
            
            return view('errors/student_error', $data);
        }
        
        // Lanjutkan dengan mengambil data nilai jika siswa ditemukan
        $nilaiModel = new NilaiModel();
        $instrukturModel = new InstrukturModel();
        
        // Ambil data nilai berdasarkan id siswa
        $nilai = $nilaiModel->where('idSiswa', $siswa['id'])->findAll();
        
        // Jika perlu relasi dengan instruktur, tambahkan data instruktur
        foreach ($nilai as &$item) {
            if (!empty($item['idInstruktur'])) {
                $instruktur = $instrukturModel->find($item['idInstruktur']);
                $item['nama_instruktur'] = $instruktur['namaInstruktur'] ?? '-';
            } else {
                $item['nama_instruktur'] = $item['instruktur'] ?? '-';
            }
        }
        
        $data = [
            'title' => 'Profile - ' . $siswa['namaSiswa'],
            'firebaseId' => $firebaseId,
            'siswa' => $siswa,
            'nilai' => $nilai,
            'error_type' => 'found' // Menandakan data ditemukan
        ];
        
        return view('profile', $data);
    }
}