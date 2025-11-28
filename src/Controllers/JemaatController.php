<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Jemaat;
use App\Models\Keluarga;
use App\Models\Sektor;

class JemaatController extends Controller
{
    private Jemaat $jemaat;
    private Keluarga $keluarga;
    private Sektor $sektor;
    
    public function __construct()
    {
        $this->jemaat = new Jemaat();
        $this->keluarga = new Keluarga();
        $this->sektor = new Sektor();
    }
    
    public function index(): void
    {
        $page = (int) ($this->input('page', 1));
        $search = $this->input('search');
        $status = $this->input('status');
        $sektorId = $this->input('sektor_id') ? (int) $this->input('sektor_id') : null;
        
        $result = $this->jemaat->getAllWithKeluarga($page, 10, $search, $status, $sektorId);
        $sektors = $this->sektor->getAllForDropdown();
        
        $this->view('layouts.app', [
            'title'    => 'Data Jemaat',
            'content'  => 'jemaat.index',
            'jemaats'  => $result['data'],
            'pagination' => $result,
            'sektors'  => $sektors,
            'filters'  => [
                'search'    => $search,
                'status'    => $status,
                'sektor_id' => $sektorId,
            ],
        ]);
    }
    
    public function create(): void
    {
        $keluargas = $this->keluarga->getAllForDropdown();
        
        $this->view('layouts.app', [
            'title'     => 'Tambah Jemaat',
            'content'   => 'jemaat.form',
            'keluargas' => $keluargas,
            'jemaat'    => null,
        ]);
    }
    
    public function store(): void
    {
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Token tidak valid');
            $this->redirect('/jemaat/create');
        }
        
        $data = $this->all();
        
        $errors = $this->validate($data, [
            'nama_lengkap'   => 'required|min:3|max:100',
            'jenis_kelamin'  => 'required|in:L,P',
            'tanggal_lahir'  => 'date',
            'email'          => 'email',
        ]);
        
        if (!empty($errors)) {
            $_SESSION['old_input'] = $data;
            $_SESSION['errors'] = $errors;
            $this->redirect('/jemaat/create');
        }
        
        // Handle checkbox fields
        $data['status_baptis'] = isset($data['status_baptis']) ? 1 : 0;
        $data['status_sidi'] = isset($data['status_sidi']) ? 1 : 0;
        $data['status_menikah_gereja'] = isset($data['status_menikah_gereja']) ? 1 : 0;
        
        // Handle foto upload
        if (!empty($_FILES['foto']['name'])) {
            $data['foto'] = $this->uploadFoto($_FILES['foto']);
        }
        
        $this->jemaat->create($data);
        
        $this->setFlash('success', 'Data jemaat berhasil ditambahkan');
        $this->redirect('/jemaat');
    }
    
    public function show(string $id): void
    {
        $jemaat = $this->jemaat->getWithKeluarga((int) $id);
        
        if (!$jemaat) {
            $this->setFlash('error', 'Data jemaat tidak ditemukan');
            $this->redirect('/jemaat');
        }
        
        $this->view('layouts.app', [
            'title'   => 'Detail Jemaat',
            'content' => 'jemaat.show',
            'jemaat'  => $jemaat,
        ]);
    }
    
    public function edit(string $id): void
    {
        $jemaat = $this->jemaat->find((int) $id);
        
        if (!$jemaat) {
            $this->setFlash('error', 'Data jemaat tidak ditemukan');
            $this->redirect('/jemaat');
        }
        
        $keluargas = $this->keluarga->getAllForDropdown();
        
        $this->view('layouts.app', [
            'title'     => 'Edit Jemaat',
            'content'   => 'jemaat.form',
            'jemaat'    => $jemaat,
            'keluargas' => $keluargas,
        ]);
    }
    
    public function update(string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Token tidak valid');
            $this->redirect("/jemaat/{$id}/edit");
        }
        
        $jemaat = $this->jemaat->find((int) $id);
        
        if (!$jemaat) {
            $this->setFlash('error', 'Data jemaat tidak ditemukan');
            $this->redirect('/jemaat');
        }
        
        $data = $this->all();
        
        $errors = $this->validate($data, [
            'nama_lengkap'  => 'required|min:3|max:100',
            'jenis_kelamin' => 'required|in:L,P',
        ]);
        
        if (!empty($errors)) {
            $_SESSION['old_input'] = $data;
            $_SESSION['errors'] = $errors;
            $this->redirect("/jemaat/{$id}/edit");
        }
        
        // Handle checkbox fields
        $data['status_baptis'] = isset($data['status_baptis']) ? 1 : 0;
        $data['status_sidi'] = isset($data['status_sidi']) ? 1 : 0;
        $data['status_menikah_gereja'] = isset($data['status_menikah_gereja']) ? 1 : 0;
        
        // Handle foto upload
        if (!empty($_FILES['foto']['name'])) {
            $data['foto'] = $this->uploadFoto($_FILES['foto']);
            // Delete old foto
            if ($jemaat['foto'] && file_exists(BASE_PATH . '/public/uploads/' . $jemaat['foto'])) {
                unlink(BASE_PATH . '/public/uploads/' . $jemaat['foto']);
            }
        }
        
        $this->jemaat->update((int) $id, $data);
        
        $this->setFlash('success', 'Data jemaat berhasil diperbarui');
        $this->redirect('/jemaat');
    }
    
    public function destroy(string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->json(['success' => false, 'message' => 'Token tidak valid'], 403);
        }
        
        $jemaat = $this->jemaat->find((int) $id);
        
        if (!$jemaat) {
            $this->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        
        // Delete foto if exists
        if ($jemaat['foto'] && file_exists(BASE_PATH . '/public/uploads/' . $jemaat['foto'])) {
            unlink(BASE_PATH . '/public/uploads/' . $jemaat['foto']);
        }
        
        $this->jemaat->delete((int) $id);
        
        $this->json(['success' => true, 'message' => 'Data berhasil dihapus']);
    }
    
    private function uploadFoto(array $file): ?string
    {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        
        if (!in_array($file['type'], $allowedTypes)) {
            return null;
        }
        
        if ($file['size'] > $maxSize) {
            return null;
        }
        
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'jemaat_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $destination = BASE_PATH . '/public/uploads/' . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return $filename;
        }
        
        return null;
    }
}
