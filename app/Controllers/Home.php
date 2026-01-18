<?php

namespace App\Controllers;

use App\Models\KegiatanModel; // Import KegiatanModel Anda

class Home extends BaseController
{
    protected $helpers = ['text']; // <<< TAMBAHKAN BARIS INI

    public function index()
    {
        $kegiatanModel = new KegiatanModel();

        // Ambil 3 kegiatan terbaru dari database, diurutkan berdasarkan created_at atau tanggal kegiatan
        $latestActivities = $kegiatanModel
                                ->orderBy('created_at', 'DESC') // Urutkan berdasarkan waktu dibuat terbaru
                                // ->orderBy('tanggal', 'DESC') // Atau urutkan berdasarkan tanggal kegiatan
                                ->findAll(3); // Ambil 3 data saja

        $data = [
            'title' => 'Beranda - Aksi Suka Maju', // Contoh data lain
            'latestActivities' => $latestActivities, // Kirim data kegiatan ke view
        ];

        return view('home', $data); // Load view home dengan data kegiatan
    }
}