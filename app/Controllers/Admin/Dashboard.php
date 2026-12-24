<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KecamatanModel;
use App\Models\PopulasiTernakModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $kecamatan = new KecamatanModel();
        $populasi = new PopulasiTernakModel();

        //  FIX: ambil tahun (bisa kosong = semua tahun)
        $tahun = $this->request->getGet('tahun');
        $tahun = ($tahun === null || $tahun === '') ? null : $tahun;

        //  PAKAI DB LANGSUNG (ANTI NYANGKUT)
        $db = \Config\Database::connect();

        // total kecamatan
        $total_kecamatan = $kecamatan->countAll();

        // ===== TOTAL TERNAK =====
        $builder = $db->table('populasi_ternak')
            ->selectSum('total');

        if($tahun !== null){
            $builder->where('tahun', $tahun);
        }

        $result = $builder->get()->getRowArray();
        $total_ternak = $result['total'] ?? 0;

        // ===== DATA TERAKHIR (JUMLAH DATA) =====
        $builder2 = $db->table('populasi_ternak');

        if($tahun !== null){
            $builder2->where('tahun', $tahun);
        }

        $data_terakhir = $builder2->countAllResults();

        // jumlah jenis ternak
        $jenis_ternak = 10;

        return view('admin/dashboard', [
            'total_kecamatan' => $total_kecamatan,
            'total_ternak' => $total_ternak,
            'data_terakhir' => $data_terakhir,
            'jenis_ternak' => $jenis_ternak,
            'tahun' => $tahun
        ]);
    }
}