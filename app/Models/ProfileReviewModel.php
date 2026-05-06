<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfileReviewModel extends Model
{
    protected $table         = 'profile_reviews';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['profile_id', 'reviewer', 'rating', 'title', 'message', 'is_top', 'status'];

    public function approvedFor(int $profileId): array
    {
        return $this->where('profile_id', $profileId)
            ->where('status', 'approved')
            ->orderBy('is_top', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    public function summaryFor(int $profileId): array
    {
        $rows  = $this->approvedFor($profileId);
        $total = count($rows);
        $avg   = $total ? array_sum(array_column($rows, 'rating')) / $total : 0;
        $dist  = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($rows as $r) $dist[(int) $r['rating']] = ($dist[(int) $r['rating']] ?? 0) + 1;
        return ['rows' => $rows, 'total' => $total, 'avg' => round($avg, 1), 'dist' => $dist];
    }
}
