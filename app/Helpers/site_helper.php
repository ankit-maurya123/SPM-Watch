<?php

if (!function_exists('site_setting')) {
    /**
     * Read a value from the admin_panel_settings table with a per-request cache.
     * Falls back to config('App')->{key} if the setting is missing, otherwise $default.
     */
    function site_setting(string $key, $default = null)
    {
        static $cache = null;
        if ($cache === null) {
            $cache = [];
            try {
                $model = new \App\Models\Admin\AdminSettingModel();
                $rows  = $model->findAll();
                foreach ($rows as $r) $cache[$r['setting_key']] = (string) $r['setting_value'];
            } catch (\Throwable $e) {
                $cache = [];
            }
        }
        if (isset($cache[$key]) && $cache[$key] !== '') return $cache[$key];

        // Fall back to App config (e.g. App::$siteName / siteEmail / sitePhone / siteAddress)
        $configMap = [
            'site_name' => 'siteName',
            'email'     => 'siteEmail',
            'phone'     => 'sitePhone',
            'address'   => 'siteAddress',
        ];
        if (isset($configMap[$key])) {
            $prop = $configMap[$key];
            $val  = config('App')->{$prop} ?? null;
            if (!empty($val)) return $val;
        }
        return $default;
    }
}

if (!function_exists('site_whatsapp_link')) {
    /**
     * Build a WhatsApp deep-link for the configured number.
     * Strips non-digits from the WhatsApp setting and pre-fills a message.
     */
    function site_whatsapp_link(string $message = ''): string
    {
        $num = preg_replace('/\D/', '', (string) site_setting('whatsapp', '919999999999'));
        $url = 'https://wa.me/' . $num;
        if ($message !== '') $url .= '?text=' . urlencode($message);
        return $url;
    }
}
