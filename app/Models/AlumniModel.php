<?php

namespace App\Models;

use CodeIgniter\Model;

class AlumniModel extends Model
{
    protected $table         = 'alumni';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'full_name', 'nis', 'gender', 'birth_place', 'birth_date',
        'graduation_year', 'phone', 'email', 'address', 'current_activity', 'photo', 'status',
    ];
}
