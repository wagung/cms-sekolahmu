<?php

namespace App\Models;

use CodeIgniter\Model;

class GtkModel extends Model
{
    protected $table            = 'gtk_directory';
    protected $primaryKey       = 'nik';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'nik', 'full_name', 'gender', 'gtk_type', 'subject_or_role', 'photo', 'is_active',
    ];
}
