<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Kegiatan;
use App\Models\KategoriKegiatan;

class KegiatanController extends Controller
{
    private Kegiatan $kegiatan;
    private KategoriKegiatan $kategori;
    
    public function __construct()
    {
        $this->kegiatan = new Kegiatan();
        $this->kategori = new KategoriKegiatan();
    }
    
    public function index(): void
    {
        $page = (int) ($this->input('page', 1));
        $search = $this->input('search');
        $status = $this->input('status');
        $kategoriId = $this->input('kategori_id') ? (int) $this->input('kategori_id') : null;
        
        $result = $this->kegiatan->getAllWithKategori($page, 10, $search, $status, $kategoriId);
        $kategoris = $this->kategori->getAllForDropdown();
        
        $this->view('layouts.app', [
            'title'      => 'Data Kegiatan',
            'content'    => 'kegiatan.index',
            'kegiatans'  => $result['data'],
            'pagination' => $result,
            'kategoris'  => $kategoris,
            'filters'    => [
                'search'      => $search,
                'status'      => $status,
                'kategori_id' => $kategoriId,
            ],
        ]);
    }
    
    public function create(): void
    {
        $kategoris = $this->kategori->getAllForDropdown();
        
        $this->view('layouts.app', [
            'title'     => 'Tambah Kegiatan',
            'content'   => 'kegiatan.form',
            'kategoris' => $kategoris,
            'kegiatan'  => null,
        ]);
    }
    
    public function store(): void
    {
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Token tidak valid');
            $this->redirect('/kegiatan/create');
        }
        
        $data = $this->all();
        
        $errors = $this->validate($data, [
            'nama_kegiatan' => 'required|min:3|max:200',
            'tanggal'       => 'required|date',
            'waktu_mulai'   => 'required',
        ]);
        
        if (!empty($errors)) {
            $_SESSION['old_input'] = $data;
            $_SESSION['errors'] = $errors;
            $this->redirect('/kegiatan/create');
        }
        
        $data['created_by'] = auth()['id'];
        
        $this->kegiatan->create($data);
        
        $this->setFlash('success', 'Data kegiatan berhasil ditambahkan');
        $this->redirect('/kegiatan');
    }
    
    public function show(string $id): void
    {
        $kegiatan = $this->kegiatan->getWithKategori((int) $id);
        
        if (!$kegiatan) {
            $this->setFlash('error', 'Data kegiatan tidak ditemukan');
            $this->redirect('/kegiatan');
        }
        
        $this->view('layouts.app', [
            'title'    => 'Detail Kegiatan',
            'content'  => 'kegiatan.show',
            'kegiatan' => $kegiatan,
        ]);
    }
    
    public function edit(string $id): void
    {
        $kegiatan = $this->kegiatan->find((int) $id);
        
        if (!$kegiatan) {
            $this->setFlash('error', 'Data kegiatan tidak ditemukan');
            $this->redirect('/kegiatan');
        }
        
        $kategoris = $this->kategori->getAllForDropdown();
        
        $this->view('layouts.app', [
            'title'     => 'Edit Kegiatan',
            'content'   => 'kegiatan.form',
            'kegiatan'  => $kegiatan,
            'kategoris' => $kategoris,
        ]);
    }
    
    public function update(string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Token tidak valid');
            $this->redirect("/kegiatan/{$id}/edit");
        }
        
        $kegiatan = $this->kegiatan->find((int) $id);
        
        if (!$kegiatan) {
            $this->setFlash('error', 'Data kegiatan tidak ditemukan');
            $this->redirect('/kegiatan');
        }
        
        $data = $this->all();
        
        $errors = $this->validate($data, [
            'nama_kegiatan' => 'required|min:3|max:200',
            'tanggal'       => 'required|date',
            'waktu_mulai'   => 'required',
        ]);
        
        if (!empty($errors)) {
            $_SESSION['old_input'] = $data;
            $_SESSION['errors'] = $errors;
            $this->redirect("/kegiatan/{$id}/edit");
        }
        
        $this->kegiatan->update((int) $id, $data);
        
        $this->setFlash('success', 'Data kegiatan berhasil diperbarui');
        $this->redirect('/kegiatan');
    }
    
    public function destroy(string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->json(['success' => false, 'message' => 'Token tidak valid'], 403);
        }
        
        $kegiatan = $this->kegiatan->find((int) $id);
        
        if (!$kegiatan) {
            $this->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        
        $this->kegiatan->delete((int) $id);
        
        $this->json(['success' => true, 'message' => 'Data berhasil dihapus']);
    }
}
