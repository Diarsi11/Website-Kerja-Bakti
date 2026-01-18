<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\KegiatanModel;
use App\Models\DokumentasiModel;

class Kegiatan extends BaseController
{
    protected $kegiatanModel;
    protected $dokumentasiModel;
    protected $helpers = ['text']; // <<< TAMBAHKAN BARIS INI

    public function __construct()
    {
        $this->kegiatanModel = new KegiatanModel();
        $this->dokumentasiModel = new DokumentasiModel();
    }
    
    public function index()
    {
        $allActivities = $this->kegiatanModel->findAll();

        $upcomingActivities = [];
        $completedActivities = [];

        foreach ($allActivities as $activity) {
            if ($activity['status'] == 'terjadwal' || $activity['status'] == 'berlangsung') {
                $upcomingActivities[] = $activity;
            } elseif ($activity['status'] == 'selesai') {
                $completedActivities[] = $activity;
            }
        }

        $data = [
            'title' => 'Semua Kegiatan AksiSukaMaju',
            'upcoming_activities' => $upcomingActivities,
            'completed_activities' => $completedActivities
        ];
        return view('kegiatan/index', $data);
    }

    public function detail($id = null) 
    {
        $activity = $this->kegiatanModel->find($id);

        if (!$activity) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $dokumentasi_list = $this->dokumentasiModel->where('kegiatan_id', $id)->findAll();

        $data = [
            'title' => $activity['judul'] . ' - AksiSukaMaju', 
            'activity' => $activity,
            'dokumentasi_list' => $dokumentasi_list
        ];

        return view('kegiatan/detail', $data);
    }
}