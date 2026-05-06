<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class AdminProfileModel extends Model
{
    protected $table         = 'admin_profiles';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'name', 'slug', 'age', 'category_id', 'location_id', 'phone', 'whatsapp',
        'image', 'gallery', 'badge', 'tone', 'description', 'height', 'ethnicity',
        'rate', 'tagline', 'is_featured', 'is_verified', 'sort_order', 'views', 'status',
    ];

    protected $validationRules = [
        'name'   => 'required|max_length[120]',
        'slug'   => 'required|max_length[150]|alpha_dash',
        'age'    => 'permit_empty|integer|greater_than[17]|less_than[80]',
        'status' => 'required|in_list[active,inactive,draft]',
    ];

    public function withRelations(): array
    {
        return $this->select('admin_profiles.*, admin_categories.name AS category_name, admin_locations.name AS location_name')
            ->join('admin_categories', 'admin_categories.id = admin_profiles.category_id', 'left')
            ->join('admin_locations',  'admin_locations.id  = admin_profiles.location_id', 'left')
            ->orderBy('admin_profiles.created_at', 'DESC')
            ->findAll();
    }

    public function findWithRelations(int $id): ?array
    {
        return $this->select('admin_profiles.*, admin_categories.name AS category_name, admin_locations.name AS location_name')
            ->join('admin_categories', 'admin_categories.id = admin_profiles.category_id', 'left')
            ->join('admin_locations',  'admin_locations.id  = admin_profiles.location_id', 'left')
            ->where('admin_profiles.id', $id)
            ->first();
    }

    public function search(string $q = '', array $filters = []): array
    {
        $builder = $this->select('admin_profiles.*, admin_categories.name AS category_name, admin_locations.name AS location_name')
            ->join('admin_categories', 'admin_categories.id = admin_profiles.category_id', 'left')
            ->join('admin_locations',  'admin_locations.id  = admin_profiles.location_id', 'left');

        if ($q !== '') {
            $builder = $builder->groupStart()
                ->like('admin_profiles.name', $q)
                ->orLike('admin_profiles.phone', $q)
                ->orLike('admin_profiles.slug', $q)
                ->groupEnd();
        }
        if (!empty($filters['status']))      $builder->where('admin_profiles.status', $filters['status']);
        if (!empty($filters['category_id'])) $builder->where('admin_profiles.category_id', $filters['category_id']);
        if (!empty($filters['location_id'])) $builder->where('admin_profiles.location_id', $filters['location_id']);
        if (!empty($filters['featured']))    $builder->where('admin_profiles.is_featured', 1);

        return $builder->orderBy('admin_profiles.created_at', 'DESC')->findAll();
    }
}
