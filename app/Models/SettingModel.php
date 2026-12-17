<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table         = 'settings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['setting_key', 'setting_value', 'setting_group', 'updated_at'];

    public function upsertSetting(string $key, ?string $value, string $group = 'general'): void
    {
        $existing = $this->where('setting_key', $key)->first();
        if ($existing) {
            $this->update($existing['id'], [
                'setting_value' => $value,
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);
        } else {
            $this->insert([
                'setting_key'   => $key,
                'setting_value' => $value,
                'setting_group' => $group,
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
