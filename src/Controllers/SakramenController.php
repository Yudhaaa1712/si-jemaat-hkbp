<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Sakramen;
use App\Models\Jemaat;

class SakramenController extends Controller
{
    private Sakramen $sakramen;
    private Jemaat $jemaat;
    
    public function __construct()
    {
        $this->sakramen = new Sakramen();
        $this->jemaat = new Jemaat();
    }
    
    public function index(): void
    {
        $page = (int) ($this->input('page', 1));
        $jenis = $this->input('jenis');
        $status = $this->input('status');
        
        $result = $this->sakramen->getAllWithJemaat($page, 10, $jenis, $status);
        
        $this->view('layouts.app', [
            'title'      => 'Data Sakramen',
            'content'    => 'sakramen.index',
            'sakramens'  => $result['data'],
            'pagination' => $result,
            'filters'    => [
                'jenis'  => $jenis,
                'status' => $status,
            ],
        ]);
    }
    
    public function create(): void
    {
        $jemaats = $this->jemaat->all('nama_lengkap', 'ASC');
        
        $this->view('layouts.app', [
            'title'    => 'Tambah Sakramen',
            'content'  => 'sakramen.form',
            'jemaats'  => $jemaats,
            'sakramen' => null,
        ]);
    }
    
    public function store(): void
    {
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Token tidak valid');
            $this->redirect('/sakramen/create');
        }
        
        $data = $this->all();
        
        $errors = $this->validate($data, [
            'jemaat_id'      => 'required|numeric',
            'jenis_sakramen' => 'required|in:Baptis,Sidi,Nikah',
            'tanggal'        => 'required|date',
        ]);
        
        if (!empty($errors)) {
            $_SESSION['old_input'] = $data;
            $_SESSION['errors'] = $errors;
            $this->redirect('/sakramen/create');
        }
        
        $sakramenId = $this->sakramen->create($data);
        
        // Update status di jemaat
        $jemaat = $this->jemaat->find((int) $data['jemaat_id']);
        if ($jemaat && $data['status'] === 'Selesai') {
            $updateData = [];
            switch ($data['jenis_sakramen']) {
                case 'Baptis':
                    $updateData = ['status_baptis' => 1, 'tanggal_baptis' => $data['tanggal']];
                    break;
                case 'Sidi':
                    $updateData = ['status_sidi' => 1, 'tanggal_sidi' => $data['tanggal']];
                    break;
                case 'Nikah':
                    $updateData = ['status_menikah_gereja' => 1, 'tanggal_menikah_gereja' => $data['tanggal']];
                    break;
            }
            if (!empty($updateData)) {
                $this->jemaat->update((int) $data['jemaat_id'], $updateData);
            }
        }
        
        $this->setFlash('success', 'Data sakramen berhasil ditambahkan');
        $this->redirect('/sakramen');
    }
    
    public function show(string $id): void
    {
        $sakramen = $this->sakramen->getWithJemaat((int) $id);
        
        if (!$sakramen) {
            $this->setFlash('error', 'Data sakramen tidak ditemukan');
            $this->redirect('/sakramen');
        }
        
        $this->view('layouts.app', [
            'title'    => 'Detail Sakramen',
            'content'  => 'sakramen.show',
            'sakramen' => $sakramen,
        ]);
    }
    
    public function edit(string $id): void
    {
        $sakramen = $this->sakramen->find((int) $id);
        
        if (!$sakramen) {
            $this->setFlash('error', 'Data sakramen tidak ditemukan');
            $this->redirect('/sakramen');
        }
        
        $jemaats = $this->jemaat->all('nama_lengkap', 'ASC');
        
        $this->view('layouts.app', [
            'title'    => 'Edit Sakramen',
            'content'  => 'sakramen.form',
            'sakramen' => $sakramen,
            'jemaats'  => $jemaats,
        ]);
    }
    
    public function update(string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Token tidak valid');
            $this->redirect("/sakramen/{$id}/edit");
        }
        
        $sakramen = $this->sakramen->find((int) $id);
        
        if (!$sakramen) {
            $this->setFlash('error', 'Data sakramen tidak ditemukan');
            $this->redirect('/sakramen');
        }
        
        $data = $this->all();
        
        $errors = $this->validate($data, [
            'jemaat_id'      => 'required|numeric',
            'jenis_sakramen' => 'required|in:Baptis,Sidi,Nikah',
            'tanggal'        => 'required|date',
        ]);
        
        if (!empty($errors)) {
            $_SESSION['old_input'] = $data;
            $_SESSION['errors'] = $errors;
            $this->redirect("/sakramen/{$id}/edit");
        }
        
        $this->sakramen->update((int) $id, $data);
        
        $this->setFlash('success', 'Data sakramen berhasil diperbarui');
        $this->redirect('/sakramen');
    }
    
    public function destroy(string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->json(['success' => false, 'message' => 'Token tidak valid'], 403);
        }
        
        $sakramen = $this->sakramen->find((int) $id);
        
        if (!$sakramen) {
            $this->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        
        $this->sakramen->delete((int) $id);
        
        $this->json(['success' => true, 'message' => 'Data berhasil dihapus']);
    }
}
