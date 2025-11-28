<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class User extends Model
{
    protected string $table = 'users';
    
    protected array $fillable = [
        'nama', 'email', 'password', 'role', 'foto', 'is_active'
    ];
    
    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM users WHERE email = ?";
        return Database::fetch($sql, [$email]);
    }
    
    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);
        
        if ($user && password_verify($password, $user['password'])) {
            // Update last login
            Database::update($this->table, ['last_login' => date('Y-m-d H:i:s')], 'id = ?', [$user['id']]);
            
            // Remove password from return
            unset($user['password']);
            return $user;
        }
        
        return null;
    }
    
    public function create(array $data): int
    {
        // Hash password before saving
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        return parent::create($data);
    }
    
    public function updatePassword(int $id, string $newPassword): int
    {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        return Database::update($this->table, ['password' => $hashed], 'id = ?', [$id]);
    }
}
