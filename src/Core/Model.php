<?php

declare(strict_types=1);

namespace App\Core;

abstract class Model
{
    protected string $table;
    protected string $primaryKey = 'id';
    protected array $fillable = [];
    
    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return Database::fetch($sql, [$id]);
    }
    
    public function all(string $orderBy = 'id', string $direction = 'DESC'): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY {$orderBy} {$direction}";
        return Database::fetchAll($sql);
    }
    
    public function where(string $column, mixed $value, string $operator = '='): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} {$operator} ?";
        return Database::fetchAll($sql, [$value]);
    }
    
    public function create(array $data): int
    {
        $filtered = $this->filterFillable($data);
        $filtered['created_at'] = date('Y-m-d H:i:s');
        $filtered['updated_at'] = date('Y-m-d H:i:s');
        
        return Database::insert($this->table, $filtered);
    }
    
    public function update(int $id, array $data): int
    {
        $filtered = $this->filterFillable($data);
        $filtered['updated_at'] = date('Y-m-d H:i:s');
        
        return Database::update($this->table, $filtered, "{$this->primaryKey} = ?", [$id]);
    }
    
    public function delete(int $id): int
    {
        return Database::delete($this->table, "{$this->primaryKey} = ?", [$id]);
    }
    
    public function count(string $where = '1=1', array $params = []): int
    {
        return Database::count($this->table, $where, $params);
    }
    
    public function paginate(int $page = 1, int $perPage = 10, string $where = '1=1', array $params = [], string $orderBy = 'id DESC'): array
    {
        $offset = ($page - 1) * $perPage;
        $total = $this->count($where, $params);
        
        $sql = "SELECT * FROM {$this->table} WHERE {$where} ORDER BY {$orderBy} LIMIT {$perPage} OFFSET {$offset}";
        $data = Database::fetchAll($sql, $params);
        
        return [
            'data'         => $data,
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $page,
            'last_page'    => (int) ceil($total / $perPage),
            'from'         => $offset + 1,
            'to'           => min($offset + $perPage, $total),
        ];
    }
    
    public function search(string $keyword, array $columns, int $page = 1, int $perPage = 10): array
    {
        if (empty($keyword)) {
            return $this->paginate($page, $perPage);
        }
        
        $conditions = array_map(fn($col) => "{$col} LIKE ?", $columns);
        $where = '(' . implode(' OR ', $conditions) . ')';
        $params = array_fill(0, count($columns), "%{$keyword}%");
        
        return $this->paginate($page, $perPage, $where, $params);
    }
    
    private function filterFillable(array $data): array
    {
        return array_intersect_key($data, array_flip($this->fillable));
    }
    
    public function raw(string $sql, array $params = []): array
    {
        return Database::fetchAll($sql, $params);
    }
    
    public function rawOne(string $sql, array $params = []): ?array
    {
        return Database::fetch($sql, $params);
    }
}
