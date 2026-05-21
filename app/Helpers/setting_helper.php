<?php

use App\Models\SettingModel;

if (!function_exists('get_setting')) {
    function get_setting(string $key, string $default = ''): string
    {
        static $settings = null;

        if ($settings === null) {
            $model = new SettingModel();
            $rows  = $model->findAll();
            $settings = [];
            foreach ($rows as $row) {
                $settings[$row->key] = $row->value;
            }
        }

        return $settings[$key] ?? $default;
    }
}

if (!function_exists('get_all_settings')) {
    function get_all_settings(): array
    {
        static $settings = null;

        if ($settings === null) {
            $model = new SettingModel();
            $rows  = $model->findAll();
            $settings = [];
            foreach ($rows as $row) {
                $settings[$row->key] = $row->value;
            }
        }

        return $settings;
    }
}
