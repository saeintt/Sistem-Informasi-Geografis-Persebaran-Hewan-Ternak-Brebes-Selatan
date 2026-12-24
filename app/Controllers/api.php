<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class Api extends Controller
{
    // ===== API GEOJSON (FILE + DB) =====
    public function geojson()
    {
        try {

            ini_set('display_errors', 1);
            error_reporting(E_ALL);
            ini_set('memory_limit', '512M');

            $db = Database::connect();

            // ambil tahun (boleh kosong = semua)
            $tahun = $this->request->getGet('tahun');

            // ===== 1. AMBIL DATA DARI DB =====
            $builder = $db->table('kecamatan k')
                ->select('
                    k.id as kecamatan_id,
                    k.nama_kecamatan,
                    k.kode_geojson,

                    COALESCE(SUM(p.kuda),0) as kuda,
                    COALESCE(SUM(p.sapi),0) as sapi,
                    COALESCE(SUM(p.kerbau),0) as kerbau,
                    COALESCE(SUM(p.kambing),0) as kambing,
                    COALESCE(SUM(p.domba),0) as domba,
                    COALESCE(SUM(p.ayam_petelur),0) as ayam_petelur,
                    COALESCE(SUM(p.ayam_pedaging),0) as ayam_pedaging,
                    COALESCE(SUM(p.ayam_kampung),0) as ayam_kampung,
                    COALESCE(SUM(p.itik),0) as itik,
                    COALESCE(SUM(p.puyuh),0) as puyuh
                ');

            // join dinamis
            if($tahun){
                $builder->join(
                    'populasi_ternak p',
                    'k.id = p.kecamatan_id AND p.tahun = ' . $db->escape($tahun),
                    'left'
                );
            }else{
                $builder->join(
                    'populasi_ternak p',
                    'k.id = p.kecamatan_id',
                    'left'
                );
            }

            $rows = $builder
                ->groupBy('k.id')
                ->get()
                ->getResultArray();

            // ===== 2. BUAT MAP DB =====
            $popMap = [];

            foreach ($rows as $r) {

                //  PRIORITAS: kode_geojson
                if (!empty($r['kode_geojson'])) {
                    $keyKode = strtolower(trim($r['kode_geojson']));
                    $popMap[$keyKode] = $r;
                }

                // fallback nama
                $keyNama = strtolower(trim($r['nama_kecamatan']));
                $popMap[$keyNama] = $r;
            }

            // ===== 3. LOAD GEOJSON =====
            $path = FCPATH . 'brebes_ternak_2024.geojson';

            if (!file_exists($path)) {
                return $this->response->setJSON([
                    'error' => 'FILE GEOJSON TIDAK DITEMUKAN'
                ]);
            }

            $geo = json_decode(file_get_contents($path), true);

            if (!$geo || !isset($geo['features'])) {
                return $this->response->setJSON([
                    'error' => 'GEOJSON RUSAK'
                ]);
            }

            // ===== 4. GABUNGKAN =====
            foreach ($geo['features'] as &$f) {

                $p = $f['properties'];

                // ambil nama dari geojson
                $namaAsli =
                    $p['kecamatan']
                    ?? $p['NAMOBJ']
                    ?? $p['nama']
                    ?? '';

                $namaKey = strtolower(trim($namaAsli));

                //  PRIORITAS mapping:
                if (isset($popMap[$namaKey])) {
                    $d = $popMap[$namaKey];
                } else {
                    $d = [
                        'nama_kecamatan' => $namaAsli,
                        'kuda'=>0,'sapi'=>0,'kerbau'=>0,'kambing'=>0,'domba'=>0,
                        'ayam_petelur'=>0,'ayam_pedaging'=>0,'ayam_kampung'=>0,
                        'itik'=>0,'puyuh'=>0
                    ];
                }

                $kuda = $d['kuda'];
                $sapi = $d['sapi'];
                $kerbau = $d['kerbau'];
                $kambing = $d['kambing'];
                $domba = $d['domba'];
                $petelur = $d['ayam_petelur'];
                $pedaging = $d['ayam_pedaging'];
                $kampung = $d['ayam_kampung'];
                $itik = $d['itik'];
                $puyuh = $d['puyuh'];

                $total =
                    $kuda + $sapi + $kerbau + $kambing + $domba +
                    $petelur + $pedaging + $kampung + $itik + $puyuh;

                $f['properties'] = [
                    //  INI YANG DIPERBAIKI
                    "nama" => $d['nama_kecamatan'] ?? $namaAsli,

                    "kuda" => (int)$kuda,
                    "sapi" => (int)$sapi,
                    "kerbau" => (int)$kerbau,
                    "kambing" => (int)$kambing,
                    "domba" => (int)$domba,
                    "ayam_petelur" => (int)$petelur,
                    "ayam_pedaging" => (int)$pedaging,
                    "ayam_kampung" => (int)$kampung,
                    "itik" => (int)$itik,
                    "puyuh" => (int)$puyuh,

                    "total" => (int)$total
                ];
            }

            return $this->response->setJSON($geo);

        } catch (\Throwable $e) {

            return $this->response->setJSON([
                'error' => 'SERVER ERROR',
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
        }
    }

    // ===== API POPULASI =====
    public function populasi()
    {
        $db = Database::connect();

        $tahun = $this->request->getGet('tahun');

        $builder = $db->table('populasi_ternak')
            ->select('
                COALESCE(SUM(kuda),0) as kuda,
                COALESCE(SUM(sapi),0) as sapi,
                COALESCE(SUM(kerbau),0) as kerbau,
                COALESCE(SUM(kambing),0) as kambing,
                COALESCE(SUM(domba),0) as domba,
                COALESCE(SUM(ayam_petelur),0) as ayam_petelur,
                COALESCE(SUM(ayam_pedaging),0) as ayam_pedaging,
                COALESCE(SUM(ayam_kampung),0) as ayam_kampung,
                COALESCE(SUM(itik),0) as itik,
                COALESCE(SUM(puyuh),0) as puyuh
            ');

        if($tahun){
            $builder->where('tahun', $tahun);
        }

        $row = $builder->get()->getRowArray();

        return $this->response->setJSON($row);
    }
}