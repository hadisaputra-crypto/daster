<?php

namespace App\Controllers\Admin;

use App\Models\SettingModel;

class Setting extends \App\Controllers\BaseController
{
    protected $settingModel;

    public function __construct()
    {
        $this->settingModel = new SettingModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Pengaturan',
            'settings' => $this->settingModel->getAllAsArray(),
        ];
        return view('admin/settings/index', $data);
    }

    public function update()
    {
        $keys = [
            'shop_name', 'shop_description', 'whatsapp', 'whatsapp_display',
            'email', 'address', 'business_hours',
            'facebook', 'instagram', 'tiktok',
            'meta_description',
        ];

        foreach ($keys as $key) {
            $value = $this->request->getPost($key);
            if ($value !== null) {
                $this->settingModel->upsert($key, $value);
            }
        }

        return redirect()->to('/admin/settings')->with('success', 'Pengaturan berhasil disimpan.');
    }
}
