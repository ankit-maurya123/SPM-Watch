<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class AdminInquiryModel extends Model
{
    protected $table         = 'admin_inquiries';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['name', 'phone', 'email', 'subject', 'message', 'profile_id', 'status', 'notes'];

    public function countByStatus(): array
    {
        $rows = $this->select('status, COUNT(*) AS total')->groupBy('status')->findAll();
        $out  = ['new' => 0, 'read' => 0, 'replied' => 0, 'spam' => 0];
        foreach ($rows as $r) $out[$r['status']] = (int) $r['total'];
        return $out;
    }
}
