<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class CompanySettingSeeder extends Seeder
{
    /**
     * Turns the footer's previously-hardcoded company info into real,
     * CMS-editable rows (key/value pairs consumed by ViewServiceProvider).
     * config/bank.php keeps the same values as a fallback if these rows
     * are ever deleted.
     */
    public function run(): void
    {
        $defaults = [
            'company_legal_name' => 'PT. BPR Kerta Raharja (Perseroda)',
            'company_logo' => config('bank.logo'),
            'company_phone' => config('bank.contact.phone'),
            'company_email' => config('bank.contact.email'),
            'company_address' => config('bank.contact.address'),
            'company_social_facebook' => config('bank.social.facebook'),
            'company_social_instagram' => config('bank.social.instagram'),
            'company_social_whatsapp' => config('bank.social.whatsapp'),
            'company_social_youtube' => config('bank.social.youtube'),
            'company_social_tiktok' => config('bank.social.tiktok'),
            'company_social_twitter' => config('bank.social.twitter'),
            'bpr_kr_playstore_url' => config('bank.apps.bpr_kr_playstore_url'),
            'bpr_kr_playstore_desc' => 'Layanan perbankan dalam genggaman. Kelola rekening Anda dengan lebih praktis melalui satu aplikasi. Nikmati kemudahan <strong class="text-white font-semibold">Cek Saldo, Mutasi Rekening, dan Akses 24 Jam</strong> kapan saja.',
            'bds_pay_playstore_url' => config('bank.apps.bds_pay_playstore_url'),
            'bds_pay_playstore_desc' => 'Solusi pembayaran praktis dalam satu aplikasi. <strong class="text-white font-semibold">Transfer member gratis, pembayaran dengan QRIS, serta pembelian pulsa & paket data.</strong> #CepatAmanDanPraktis',
            'footer_map_iframe' => config('bank.footer.map_iframe'),
            'footer_regulatory_text' => config('bank.footer.regulatory_text'),
            'footer_copyright_text' => config('bank.footer.copyright_text'),
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
