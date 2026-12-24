<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class Home extends Controller
{
    public function index()
    {
        $db = Database::connect();

        $tahun = $this->request->getGet('tahun');
        $jenis = $this->request->getGet('jenis') ?? '';

        // ===== TABEL =====
        $tabelBuilder = $db->table('kecamatan k')
            ->select('
                k.nama_kecamatan,

                COALESCE(SUM(p.kuda),0) as kuda,
                COALESCE(SUM(p.sapi),0) as sapi,
                COALESCE(SUM(p.kerbau),0) as kerbau,
                COALESCE(SUM(p.kambing),0) as kambing,
                COALESCE(SUM(p.domba),0) as domba,
                COALESCE(SUM(p.ayam_petelur),0) as ayam_petelur,
                COALESCE(SUM(p.ayam_pedaging),0) as ayam_pedaging,
                COALESCE(SUM(p.ayam_kampung),0) as ayam_kampung,
                COALESCE(SUM(p.itik),0) as itik,
                COALESCE(SUM(p.puyuh),0) as puyuh,

                COALESCE(SUM(
                    p.kuda + p.sapi + p.kerbau + p.kambing + p.domba +
                    p.ayam_petelur + p.ayam_pedaging + p.ayam_kampung +
                    p.itik + p.puyuh
                ),0) as total
            ')
            ->join('populasi_ternak p','k.id = p.kecamatan_id','left');

        if($tahun){
            $tabelBuilder->where('p.tahun',$tahun);
        }

        $tabel = $tabelBuilder
            ->groupBy('k.nama_kecamatan')
            ->get()
            ->getResult();

        // ===== DATA MAP =====
        $builder = $db->table('kecamatan k')
            ->select('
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
            ->groupBy('k.nama_kecamatan')
            ->get()
            ->getResultArray();

        // ===== MAP =====
        $popMap = [];
        foreach ($rows as $r) {

            // PRIORITAS kode_geojson
            if (!empty($r['kode_geojson'])) {
                $keyKode = strtolower(trim($r['kode_geojson']));
                $popMap[$keyKode] = $r;
            }

            // fallback nama
            $keyNama = strtolower(trim($r['nama_kecamatan']));
            $popMap[$keyNama] = $r;
        }

        // ===== LOAD GEOJSON =====
        $path = FCPATH . 'brebes_ternak_2024.geojson';

        if (!file_exists($path)) {
            die("GeoJSON file tidak ditemukan");
        }

        $geo = json_decode(file_get_contents($path), true);

        if (!$geo || !isset($geo['features'])) {
            die("GeoJSON rusak");
        }

        // ===== GABUNG =====
        foreach ($geo['features'] as &$f) {

            $p = $f['properties'];

            $namaAsli =
                $p['kecamatan']
                ?? $p['NAMOBJ']
                ?? $p['nama']
                ?? '';

            $namaKey = strtolower(trim($namaAsli));

            if (isset($popMap[$namaKey])) {
                $d = $popMap[$namaKey];
            } else {
                $d = [
                    'nama_kecamatan'=>$namaAsli,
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
                // SAMA DENGAN API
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

        return view('home', [
            'tabel' => $tabel,
            'geojson' => json_encode($geo),
            'tahun' => $tahun,
            'jenis' => $jenis
        ]);

    }
}