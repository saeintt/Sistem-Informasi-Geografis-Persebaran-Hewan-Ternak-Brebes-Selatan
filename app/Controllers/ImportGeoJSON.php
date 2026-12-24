<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\KecamatanModel;
use App\Models\PopulasiTernakModel;

class ImportGeoJSON extends Controller
{
    public function index()
    {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        echo "Mulai import...<br>";

        // ======================
        // DAFTAR FILE & TAHUN
        // ======================
        $files = [
            2024 => 'brebes_ternak_2024.geojson',
            2025 => 'brebes_ternak_2025.geojson'
        ];

        $modelKecamatan = new KecamatanModel();
        $modelPopulasi  = new PopulasiTernakModel();

        foreach ($files as $tahun => $namaFile) {

            echo "<br><b>=== PROSES TAHUN $tahun ===</b><br>";

            $file = FCPATH . $namaFile;

            if (!file_exists($file)) {
                echo " File tidak ditemukan: $namaFile<br>";
                continue;
            }

            $geojson = file_get_contents($file);
            $data = json_decode($geojson, true);

            if (!$data || !isset($data['features'])) {
                echo " Format salah: $namaFile<br>";
                continue;
            }

            foreach ($data['features'] as $feature) {

                if (!isset($feature['properties'])) continue;

                $properties = $feature['properties'];
                $nama = $properties['NAMOBJ'] ?? null;

                if (!$nama) continue;

                // ======================
                // CEK / INSERT KECAMATAN
                // ======================
                $existing = $modelKecamatan
                    ->where('nama_kecamatan', $nama)
                    ->first();

                if ($existing) {
                    $kecamatanId = $existing['id'];
                } else {
                    $geometry = json_encode($feature['geometry']);

                    $kecamatanId = $modelKecamatan->insert([
                        'nama_kecamatan' => $nama,
                        'geojson' => $geometry
                    ]);
                }

                // ======================
                // CEK DUPLIKAT
                // ======================
                $cek = $modelPopulasi
                    ->where('kecamatan_id', $kecamatanId)
                    ->where('tahun', $tahun)
                    ->first();

                if ($cek) {
                    echo " Sudah ada $tahun: $nama<br>";
                    continue;
                }

                // ======================
                // PREFIX FIELD DINAMIS
                // ======================
                $prefix = "data_ternak_{$tahun}_";

                // ======================
                // INSERT DATA
                // ======================
                $modelPopulasi->insert([
                    'kecamatan_id' => $kecamatanId,
                    'tahun'        => $tahun,

                    'kuda'          => $properties[$prefix . 'kuda'] ?? 0,
                    'sapi'          => $properties[$prefix . 'sapi'] ?? 0,
                    'kerbau'        => $properties[$prefix . 'kerbau'] ?? 0,
                    'kambing'       => $properties[$prefix . 'kambing'] ?? 0,
                    'domba'         => $properties[$prefix . 'domba'] ?? 0,
                    'ayam_petelur'  => $properties[$prefix . 'ayam_petelur'] ?? 0,
                    'ayam_pedaging' => $properties[$prefix . 'ayam_pedaging'] ?? 0,
                    'ayam_kampung'  => $properties[$prefix . 'ayam_kampung'] ?? 0,
                    'itik'          => $properties[$prefix . 'itik'] ?? 0,
                    'puyuh'         => $properties[$prefix . 'puyuh'] ?? 0,
                    'total'         => $properties[$prefix . 'total'] ?? 0
                ]);

                echo " Import $tahun: $nama<br>";
            }
        }

        echo "<br> IMPORT SELESAI!";
    }
}