<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table         = 'posts';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'title', 'slug', 'excerpt', 'content', 'post_type', 'category_id',
        'tags', 'thumbnail', 'author_id', 'status', 'views', 'published_at',
    ];
}
