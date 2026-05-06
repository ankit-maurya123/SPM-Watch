<?php
namespace App\Models;
use CodeIgniter\Model;

class PartnerPreferenceModel extends Model
{
    protected $table         = 'partner_preferences';
    protected $primaryKey    = 'user_id';
    protected $useAutoIncrement = false;
    protected $allowedFields = [
        'user_id','age_min','age_max','height_min_cm','height_max_cm',
        'religion','caste','mother_tongue','marital_status','education','occupation',
        'income_min','city','country','about','updated_at',
    ];
}
