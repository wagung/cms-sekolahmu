<?php

namespace App\Models;

use CodeIgniter\Model;

class SocialPostModel extends Model
{
    protected $table         = 'social_posts';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'platform', 'title', 'post_url', 'thumbnail', 'caption', 'posted_at', 'author_id', 'is_active',
    ];
}
