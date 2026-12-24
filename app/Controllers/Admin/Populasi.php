<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PopulasiTernakModel;
use App\Models\KecamatanModel;

class Populasi extends BaseController
{
    protected $model;
    protected $kecamatan;

    public function __construct()
    {
        $this->model = new PopulasiTernakModel();
        $this->kecamatan = new KecamatanModel();
    }

    public function index()
    {
        // ambil tahun
        $tahun = $this->request->getGet('tahun');
        if (empty($tahun)) {
            $tahun = null;
        }

        $db = \Config\Database::connect();

        // MODE 1: SEMUA TAHUN (DIJUMLAH)
        if ($tahun === null) {

            $builder = $db->table('populasi_ternak')
                ->select('
                    kecamatan.nama_kecamatan,

                    SUM(kuda) as kuda,
                    SUM(sapi) as sapi,
                    SUM(kerbau) as kerbau,
                    SUM(kambing) as kambing,
                    SUM(domba) as domba,
                    SUM(ayam_petelur) as ayam_petelur,
                    SUM(ayam_pedaging) as ayam_pedaging,
                    SUM(ayam_kampung) as ayam_kampung,
                    SUM(itik) as itik,
                    SUM(puyuh) as puyuh
                ')
                ->join('kecamatan', 'kecamatan.id = populasi_ternak.kecamatan_id')
                ->groupBy('kecamatan.nama_kecamatan');

            $populasi = $builder->get()->getResultArray();

        } else {

            // MODE 2: FILTER TAHUN (NORMAL)
            $builder = $db->table('populasi_ternak')
                ->select('populasi_ternak.*, kecamatan.nama_kecamatan')
                ->join('kecamatan', 'kecamatan.id = populasi_ternak.kecamatan_id')
                ->where('populasi_ternak.tahun', $tahun);

            $populasi = $builder->get()->getResultArray();
        }

        $data = [
            'tahun' => $tahun,
            'kecamatan' => $this->kecamatan->findAll(),
            'populasi' => $populasi
        ];

        return view('admin/populasi/index', $data);
    }

// =========================
// SIMPAN DATA
// =========================
public function store()
{
    $data = $this->request->getPost();

    // field populasi ternak
    $fields = [
        'kuda',
        'sapi',
        'kerbau',
        'kambing',
        'domba',
        'ayam_petelur',
        'ayam_pedaging',
        'ayam_kampung',
        'itik',
        'puyuh'
    ];

    foreach ($data as $key => $value) {

        // jika kosong jadi 0
        if ($value === null || $value === '') {
            $data[$key] = 0;
        }

        // validasi angka minus
        if (in_array($key, $fields) && $value < 0) {

            return redirect()->back()
                ->withInput()
                ->with('error', 'Data populasi tidak boleh minus');
        }
    }

    // =========================
    // CEK DATA DUPLIKAT
    // =========================
    $cek = $this->model
        ->where('kecamatan_id', $data['kecamatan_id'])
        ->where('tahun', $data['tahun'])
        ->first();

    if ($cek) {

        return redirect()->back()
            ->withInput()
            ->with('error', 'Data populasi untuk kecamatan dan tahun tersebut sudah ada');
    }

    $this->model->save($data);

    return redirect()->to('/populasi?tahun=' . ($data['tahun'] ?? ''))
        ->with('success', 'Data berhasil ditambahkan');
}

// =========================
// UPDATE DATA
// =========================
public function update($id)
{
    $old = $this->model->find($id);

    if (!$old) {
        return redirect()->to('/populasi')
            ->with('error', 'Data tidak ditemukan');
    }

    $post = $this->request->getPost();

    $data = [
        'kecamatan_id' => $post['kecamatan_id'] ?? $old['kecamatan_id'],
        'tahun'        => $post['tahun'] ?? $old['tahun'],
        'kuda'         => $post['kuda'] ?? $old['kuda'],
        'sapi'         => $post['sapi'] ?? $old['sapi'],
        'kerbau'       => $post['kerbau'] ?? $old['kerbau'],
        'kambing'      => $post['kambing'] ?? $old['kambing'],
        'domba'        => $post['domba'] ?? $old['domba'],
        'ayam_petelur' => $post['ayam_petelur'] ?? $old['ayam_petelur'],
        'ayam_pedaging'=> $post['ayam_pedaging'] ?? $old['ayam_pedaging'],
        'ayam_kampung' => $post['ayam_kampung'] ?? $old['ayam_kampung'],
        'itik'         => $post['itik'] ?? $old['itik'],
        'puyuh'        => $post['puyuh'] ?? $old['puyuh'],
    ];

    // field populasi ternak
    $fields = [
        'kuda',
        'sapi',
        'kerbau',
        'kambing',
        'domba',
        'ayam_petelur',
        'ayam_pedaging',
        'ayam_kampung',
        'itik',
        'puyuh'
    ];

    foreach ($data as $key => $value) {

        // jika kosong gunakan data lama
        if ($value === null || $value === '') {
            $data[$key] = $old[$key] ?? 0;
        }

        // validasi angka minus
        if (in_array($key, $fields) && $value < 0) {

            return redirect()->back()
                ->withInput()
                ->with('error', 'Data populasi tidak boleh minus');
        }
    }

    // =========================
    // CEK DUPLIKAT SAAT UPDATE
    // =========================
    $cek = $this->model
        ->where('kecamatan_id', $data['kecamatan_id'])
        ->where('tahun', $data['tahun'])
        ->where('id !=', $id)
        ->first();

    if ($cek) {

        return redirect()->back()
            ->withInput()
            ->with('error', 'Data populasi untuk kecamatan dan tahun tersebut sudah ada');
    }

    $this->model->update($id, $data);

    return redirect()->to('/populasi?tahun=' . ($data['tahun'] ?? ''))
        ->with('success', 'Data berhasil diupdate');
}

// =========================
// HAPUS DATA
// =========================
public function delete($id)
{
    $data = $this->model->find($id);

    if (!$data) {
        return redirect()->to('/populasi')->with('error', 'Data tidak ditemukan');
    }

    $this->model->delete($id);

    return redirect()->to('/populasi?tahun=' . ($data['tahun'] ?? ''))
        ->with('success', 'Data berhasil dihapus');
}
}