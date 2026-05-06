<?php
namespace App\Models;
use CodeIgniter\Model;

class InterestModel extends Model
{
    protected $table         = 'interests';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['sender_id','receiver_id','status','message','created_at','updated_at'];

    public function between(int $a, int $b)
    {
        return $this
            ->groupStart()
                ->where('sender_id', $a)->where('receiver_id', $b)
            ->groupEnd()
            ->orGroupStart()
                ->where('sender_id', $b)->where('receiver_id', $a)
            ->groupEnd()
            ->first();
    }

    public function isMatched(int $a, int $b): bool
    {
        $row = $this->between($a, $b);
        return $row && $row['status'] === 'accepted';
    }
}
