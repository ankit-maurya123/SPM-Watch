<?php
namespace App\Models;
use CodeIgniter\Model;

class HoroscopeModel extends Model
{
    protected $table         = 'horoscope';
    protected $primaryKey    = 'user_id';
    protected $useAutoIncrement = false;
    protected $allowedFields = [
        'user_id','time_of_birth','place_of_birth','gotra','star','raasi',
        'manglik','horoscope_match','horoscope_file','updated_at',
    ];
}
