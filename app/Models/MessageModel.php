<?php
namespace App\Models;
use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $table         = 'messages';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['sender_id','receiver_id','body','is_read','created_at'];
}
