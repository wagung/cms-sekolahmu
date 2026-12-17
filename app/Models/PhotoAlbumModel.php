<?php

namespace App\Models;

use CodeIgniter\Model;

class PhotoAlbumModel extends Model
{
    protected $table         = 'photo_albums';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['title', 'slug', 'description', 'cover_image', 'author_id', 'created_at'];
}
