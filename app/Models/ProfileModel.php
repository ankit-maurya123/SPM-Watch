<?php
namespace App\Models;
use CodeIgniter\Model;

class ProfileModel extends Model
{
    protected $table         = 'profiles';
    protected $primaryKey    = 'user_id';
    protected $useAutoIncrement = false;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'user_id','about','height_cm','weight_kg','body_type','complexion','physical_status',
        'eating_habits','drinking_habits','smoking_habits','education','education_detail',
        'occupation','employed_in','annual_income','family_type','family_status','family_values',
        'father_occupation','mother_occupation','brothers','sisters','profile_views','updated_at',
    ];
}
