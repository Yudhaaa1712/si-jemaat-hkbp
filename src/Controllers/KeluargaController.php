<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Keluarga;
use App\Models\Sektor;

class KeluargaController extends Controller
{
    private Keluarga $keluarga;
    private Sektor $sektor;
    
    public function __construct()
    {
        $this->keluarga = new Keluarga();
        $this->sektor = new Sektor();
    }
    
    public function index(): void
    {
        $page = (int) ($this->input('page', 1));
        $search = $this->input('search');
        $sektorId = $this->input('sektor_id') ? (int) $this->input('sektor_id') : null;
        
        $result = $this->keluarga->getAllWithSektor($page, 10, $search, $sektorId);
        $sektors = $this->sektor->getAllForDropdown();
        
        $this->view('layouts.app', [
            'title'      => 'Data Keluarga',
            'content'    => 'keluarga.index',
            'keluargas'  => $result['data'],
            'pagination' => $result,
            'sektors'    => $sektors,
            'filters'    => [
                'search'    => $search,
                'sektor_id' => $sektorId,
            ],
        ]);
    }
    
    public function create(): void
    {
        $sektors = $this->sektor->getAllForDropdown();
        
        $this->view('layouts.app', [
            'title'    => 'Tambah Keluarga',
            'content'  => 'keluarga.form',
            'sektors'  => $sektors,
            'keluarga' => null,
        ]);
    }
    
    public function store(): void
    {
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Token tidak valid');
            $this->redirect('/keluarga/create');
        }
        
        $data = $this->all();
        
        $errors = $this->validate($data, [
            'nama_kepala_keluarga' => 'required|min:3|max:100',
            'alamat'               => 'required',
        ]);
        
        if (!empty($errors)) {
            $_SESSION['old_input'] = $data;
            $_SESSION['errors'] = $errors;
            $this->redirect('/keluarga/create');
        }
        
        $this->keluarga->create($data);
        
        $this->setFlash('success', 'Data keluarga berhasil ditambahkan');
        $this->redirect('/keluarga');
    }
    
    public function show(string $id): void
    {
        $keluarga = $this->keluarga->getWithSektor((int) $id);
        
        if (!$keluarga) {
            $this->setFlash('error', 'Data keluarga tidak ditemukan');
            $this->redirect('/keluarga');
        }
        
        $anggota = $this->keluarga->getAnggota((int) $id);
        
        $this->view('layouts.app', [
            'title'    => 'Detail Keluarga',
            'content'  => 'keluarga.show',
            'keluarga' => $keluarga,
            'anggota'  => $anggota,
        ]);
    }
    
    public function edit(string $id): void
    {
        $keluarga = $this->keluarga->find((int) $id);
        
        if (!$keluarga) {
            $this->setFlash('error', 'Data keluarga tidak ditemukan');
            $this->redirect('/keluarga');
        }
        
        $sektors = $this->sektor->getAllForDropdown();
        
        $this->view('layouts.app', [
            'title'    => 'Edit Keluarga',
            'content'  => 'keluarga.form',
            'keluarga' => $keluarga,
            'sektors'  => $sektors,
        ]);
    }
    
    public function update(string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Token tidak valid');
            $this->redirect("/keluarga/{$id}/edit");
        }
        
        $keluarga = $this->keluarga->find((int) $id);
        
        if (!$keluarga) {
            $this->setFlash('error', 'Data keluarga tidak ditemukan');
            $this->redirect('/keluarga');
        }
        
        $data = $this->all();
        
        $errors = $this->validate($data, [
            'nama_kepala_keluarga' => 'required|min:3|max:100',
            'alamat'               => 'required',
        ]);
        
        if (!empty($errors)) {
            $_SESSION['old_input'] = $data;
            $_SESSION['errors'] = $errors;
            $this->redirect("/keluarga/{$id}/edit");
        }
        
        $this->keluarga->update((int) $id, $data);
        
        $this->setFlash('success', 'Data keluarga berhasil diperbarui');
        $this->redirect('/keluarga');
    }
    
    public function destroy(string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->json(['success' => false, 'message' => 'Token tidak valid'], 403);
        }
        
        $keluarga = $this->keluarga->find((int) $id);
        
        if (!$keluarga) {
            $this->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        
        $this->keluarga->delete((int) $id);
        
        $this->json(['success' => true, 'message' => 'Data berhasil dihapus']);
    }
}
