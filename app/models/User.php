<?php
namespace App\Models;

use Core\Model;

class User extends Model
{
    protected $table = 'users';

    public function getAll()
    {
        $stmt = $this->db->query('SELECT * FROM ' . $this->table);
        return $stmt->fetchAll();
    }
}
