<?php
namespace App\Models;
use CodeIgniter\Model;

class SubscriptionModel extends Model
{
    protected $table         = 'subscriptions';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['user_id','plan_id','amount','starts_at','expires_at','status','txn_id','created_at'];
}
