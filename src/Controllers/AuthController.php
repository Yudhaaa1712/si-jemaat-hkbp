<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    private User $user;
    
    public function __construct()
    {
        $this->user = new User();
    }
    
    public function showLogin(): void
    {
        if (isAuth()) {
            $this->redirect('/dashboard');
        }
        
        $this->view('auth.login', [
            'title' => 'Login'
        ]);
    }
    
    public function login(): void
    {
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Token tidak valid');
            $this->redirect('/login');
        }
        
        $email = $this->input('email');
        $password = $this->input('password');
        
        $errors = $this->validate([
            'email' => $email,
            'password' => $password,
        ], [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);
        
        if (!empty($errors)) {
            $_SESSION['old_input'] = ['email' => $email];
            $_SESSION['errors'] = $errors;
            $this->redirect('/login');
        }
        
        $user = $this->user->authenticate($email, $password);
        
        if (!$user) {
            $this->setFlash('error', 'Email atau password salah');
            $_SESSION['old_input'] = ['email' => $email];
            $this->redirect('/login');
        }

        if (!$user['is_active']) {
            $this->setFlash('error', 'Akun Anda tidak aktif');
            $this->redirect('/login');
        }

        $_SESSION['user'] = $user;
        $this->setFlash('success', 'Selamat datang, ' . $user['nama']);
        $this->redirect('/dashboard');
    }
    
    public function logout(): void
    {
        unset($_SESSION['user']);
        session_destroy();
        
        session_start();
        $this->setFlash('success', 'Anda telah keluar');
        $this->redirect('/login');
    }
}
