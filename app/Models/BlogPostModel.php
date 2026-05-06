<?php
namespace App\Models;
use CodeIgniter\Model;

class BlogPostModel extends Model
{
    protected $table         = 'blog_posts';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'title','slug','excerpt','body','cover_image','meta_title','meta_description',
        'meta_keywords','author','is_published','published_at','created_at','updated_at',
    ];
}
