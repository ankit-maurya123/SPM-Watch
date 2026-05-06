<?php
namespace App\Models;
use CodeIgniter\Model;

class SiteSettingModel extends Model
{
    protected $table         = 'site_settings';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['key_name','value_text','updated_at'];

    public function asMap(): array
    {
        $rows = $this->findAll();
        $map = [];
        foreach ($rows as $r) $map[$r['key_name']] = $r['value_text'];
        return $map;
    }

    public function put(string $key, string $value): void
    {
        $existing = $this->where('key_name', $key)->first();
        if ($existing) {
            $this->update($existing['id'], ['value_text' => $value, 'updated_at' => date('Y-m-d H:i:s')]);
        } else {
            $this->insert(['key_name' => $key, 'value_text' => $value, 'updated_at' => date('Y-m-d H:i:s')]);
        }
    }
}
