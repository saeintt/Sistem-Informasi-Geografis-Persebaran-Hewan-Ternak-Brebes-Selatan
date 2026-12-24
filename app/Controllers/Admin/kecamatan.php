<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KecamatanModel;

class Kecamatan extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new KecamatanModel();
    }

    public function index()
    {
        $data = [
            'kecamatan' => $this->model->findAll()
        ];

        return view('admin/kecamatan/index', $data);
    }

// =========================
// SIMPAN DATA
// =========================
public function store()
{
    $data = $this->request->getPost();

    // rapikan input
    $nama = trim(strtolower($data['nama_kecamatan']));

    // cek apakah nama kecamatan sudah ada
    $cek = $this->model
        ->where('LOWER(nama_kecamatan)', $nama)
        ->first();

    // jika sudah ada
    if ($cek) {

        return redirect()->back()
            ->withInput()
            ->with('error', 'Data kecamatan sudah ada');
    }

    // simpan data asli
    $data['nama_kecamatan'] = trim($data['nama_kecamatan']);

    $this->model->save($data);

    return redirect()->to('/kecamatan')
        ->with('success', 'Data kecamatan berhasil ditambahkan');
}

// =========================
// UPDATE DATA
// =========================
public function update($id)
{
    $old = $this->model->find($id);

    if (!$old) {
        return redirect()->to('/kecamatan')
            ->with('error', 'Data tidak ditemukan');
    }

    $data = $this->request->getPost();

    // rapikan input
    $nama = trim(strtolower($data['nama_kecamatan']));

    // cek duplikat selain data yang sedang diedit
    $cek = $this->model
        ->where('LOWER(nama_kecamatan)', $nama)
        ->where('id !=', $id)
        ->first();

    // jika nama sudah ada
    if ($cek) {

        return redirect()->back()
            ->withInput()
            ->with('error', 'Data kecamatan sudah ada');
    }

    // update data
    $data['nama_kecamatan'] = trim($data['nama_kecamatan']);

    $this->model->update($id, $data);

    return redirect()->to('/kecamatan')
        ->with('success', 'Data kecamatan berhasil diupdate');
}

// =========================
// HAPUS DATA
// =========================
public function delete($id)
{
    $data = $this->model->find($id);

    if (!$data) {
        return redirect()->to('/kecamatan')
            ->with('error', 'Data tidak ditemukan');
    }

    $this->model->delete($id);

    return redirect()->to('/kecamatan')
        ->with('success', 'Data kecamatan berhasil dihapus');
}
}