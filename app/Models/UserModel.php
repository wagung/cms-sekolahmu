<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'username', 'email', 'full_name', 'password_hash', 'role', 'is_active', 'avatar', 'last_login_at',
    ];
}
