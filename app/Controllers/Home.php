<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $paket = new \App\Models\PaketModel();
        $testimoni = new \App\Models\TestimoniModel();
        $instruktur = new \App\Models\InstrukturModel();
        $galeri = new \App\Models\GaleriModel();   
        $data['galeri'] = $galeri->findAll();
        $data['instruktur'] = $instruktur->findAll();
        $data['testimoni'] = $testimoni->findAll();
        $data['paket'] = $paket->findAll();
        // dd($data['paket']);
        return view('index', $data);
    }
}