<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);
        
        $viewPath = BASE_PATH . '/src/Views/' . str_replace('.', '/', $view) . '.php';
        
        if (!file_exists($viewPath)) {
            throw new \RuntimeException("View not found: {$view}");
        }
        
        require $viewPath;
    }
    
    protected function json(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    protected function redirect(string $url, int $statusCode = 302): void
    {
        http_response_code($statusCode);
        header("Location: {$url}");
        exit;
    }
    
    protected function input(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
    
    protected function all(): array
    {
        return array_merge($_GET, $_POST);
    }
    
    protected function validate(array $data, array $rules): array
    {
        $errors = [];
        
        foreach ($rules as $field => $ruleSet) {
            $ruleList = is_string($ruleSet) ? explode('|', $ruleSet) : $ruleSet;
            $value = $data[$field] ?? null;
            
            foreach ($ruleList as $rule) {
                $error = $this->validateRule($field, $value, $rule, $data);
                if ($error) {
                    $errors[$field][] = $error;
                }
            }
        }
        
        return $errors;
    }
    
    private function validateRule(string $field, mixed $value, string $rule, array $data): ?string
    {
        $parts = explode(':', $rule);
        $ruleName = $parts[0];
        $ruleParam = $parts[1] ?? null;
        
        $fieldLabel = ucfirst(str_replace('_', ' ', $field));
        
        return match ($ruleName) {
            'required' => empty($value) && $value !== '0' ? "{$fieldLabel} wajib diisi" : null,
            'email' => $value && !filter_var($value, FILTER_VALIDATE_EMAIL) ? "{$fieldLabel} harus email valid" : null,
            'min' => $value && strlen((string)$value) < (int)$ruleParam ? "{$fieldLabel} minimal {$ruleParam} karakter" : null,
            'max' => $value && strlen((string)$value) > (int)$ruleParam ? "{$fieldLabel} maksimal {$ruleParam} karakter" : null,
            'numeric' => $value && !is_numeric($value) ? "{$fieldLabel} harus angka" : null,
            'date' => $value && !strtotime($value) ? "{$fieldLabel} harus tanggal valid" : null,
            'in' => $value && !in_array($value, explode(',', $ruleParam)) ? "{$fieldLabel} tidak valid" : null,
            'confirmed' => $value !== ($data[$field . '_confirmation'] ?? null) ? "{$fieldLabel} tidak cocok" : null,
            default => null,
        };
    }
    
    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
    
    protected function csrfToken(): string
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    protected function verifyCsrf(): bool
    {
        $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        return hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }
}
