<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class AdminSettingModel extends Model
{
    protected $table         = 'admin_panel_settings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['setting_key', 'setting_value', 'type', 'group_name', 'updated_at'];

    public function getAll(): array
    {
        $rows = $this->findAll();
        $out  = [];
        foreach ($rows as $r) $out[$r['setting_key']] = $r['setting_value'];
        return $out;
    }

    public function put(string $key, string $value, string $type = 'string', string $group = 'general'): void
    {
        $existing = $this->where('setting_key', $key)->first();
        $payload  = [
            'setting_key'   => $key,
            'setting_value' => $value,
            'type'          => $type,
            'group_name'    => $group,
            'updated_at'    => date('Y-m-d H:i:s'),
        ];
        if ($existing) {
            $this->update($existing['id'], $payload);
        } else {
            $this->insert($payload);
        }
    }
}
