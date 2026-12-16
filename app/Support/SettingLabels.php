<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Human-readable labels for the known `settings.key` values consumed by
 * ViewServiceProvider. Keeps the generic key-value Setting CMS table from
 * showing bare snake_case keys with no context.
 */
class SettingLabels
{
    public static function options(): array
    {
        return [
            'company_legal_name' => 'Nama Perusahaan (Legal)',
            'company_logo' => 'Logo Perusahaan',
            'company_phone' => 'Nomor Telepon',
            'company_email' => 'Email',
            'company_address' => 'Alamat',
            'company_social_facebook' => 'Facebook',
            'company_social_instagram' => 'Instagram',
            'company_social_whatsapp' => 'WhatsApp',
            'company_social_youtube' => 'YouTube',
            'company_social_tiktok' => 'TikTok',
            'company_social_twitter' => 'X (Twitter)',
            'bpr_kr_playstore_url' => 'Link Google Play BPR KR Digital',
            'bpr_kr_playstore_desc' => 'Deskripsi Singkat BPR KR Digital',
            'bds_pay_playstore_url' => 'Link Google Play BDS Pay',
            'bds_pay_playstore_desc' => 'Deskripsi Singkat BDS Pay',
            'footer_map_iframe' => 'Google Maps (Link Embed)',
            'footer_regulatory_text' => 'Teks Regulasi (Footer)',
            'footer_copyright_text' => 'Teks Hak Cipta (Footer)',
        ];
    }

    public static function label(?string $key): string
    {
        return self::options()[$key] ?? ($key ?? '-');
    }
}
