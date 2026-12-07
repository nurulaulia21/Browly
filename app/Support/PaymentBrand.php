<?php

namespace App\Support;

class PaymentBrand
{
    public static function logoPath(string $nama, string $tipe = 'bank'): string
    {
        $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($nama)));
        $slug = trim((string) $slug, '-') ?: 'brand';

        return 'images/payments/'.($tipe === 'ewallet' ? 'ewallet' : 'bank').'-'.$slug.'.svg';
    }

    public static function info(string $nama, string $tipe = 'bank'): array
    {
        $key = strtolower(trim($nama));

        $known = [
            'bank central asia (bca)' => ['code' => 'BCA', 'bg' => '#0060AF', 'fg' => '#FFFFFF'],
            'bank mandiri' => ['code' => 'MANDIRI', 'bg' => '#003D79', 'fg' => '#FFB700'],
            'bank rakyat indonesia (bri)' => ['code' => 'BRI', 'bg' => '#00529C', 'fg' => '#FFFFFF'],
            'bank negara indonesia (bni)' => ['code' => 'BNI', 'bg' => '#F15A23', 'fg' => '#FFFFFF'],
            'bank tabungan negara (btn)' => ['code' => 'BTN', 'bg' => '#004B8D', 'fg' => '#FDB913'],
            'bank syariah indonesia (bsi)' => ['code' => 'BSI', 'bg' => '#00A39D', 'fg' => '#FFFFFF'],
            'bank cimb niaga' => ['code' => 'CIMB', 'bg' => '#790008', 'fg' => '#FFFFFF'],
            'bank danamon indonesia' => ['code' => 'DANAMON', 'bg' => '#F37021', 'fg' => '#FFFFFF'],
            'bank permata' => ['code' => 'PERMATA', 'bg' => '#008B45', 'fg' => '#FFFFFF'],
            'bank ocbc indonesia (ocbc nisp)' => ['code' => 'OCBC', 'bg' => '#ED1C24', 'fg' => '#FFFFFF'],
            'bank panin' => ['code' => 'PANIN', 'bg' => '#004A99', 'fg' => '#FFFFFF'],
            'bank maybank indonesia' => ['code' => 'MAYBANK', 'bg' => '#FFC800', 'fg' => '#1E1E1E'],
            'bank mega' => ['code' => 'MEGA', 'bg' => '#F58220', 'fg' => '#FFFFFF'],
            'bank sinarmas' => ['code' => 'SINARMAS', 'bg' => '#D71920', 'fg' => '#FFFFFF'],
            'bank smbc indonesia (btpn)' => ['code' => 'SMBC', 'bg' => '#004831', 'fg' => '#C4D600'],
            'bank kb indonesia (kb bukopin)' => ['code' => 'KB', 'bg' => '#FFBC00', 'fg' => '#4A3C31'],
            'bank uob indonesia' => ['code' => 'UOB', 'bg' => '#0033A0', 'fg' => '#FFFFFF'],
            'bank dbs indonesia' => ['code' => 'DBS', 'bg' => '#FF3333', 'fg' => '#FFFFFF'],
            'bank hsbc indonesia' => ['code' => 'HSBC', 'bg' => '#DB0011', 'fg' => '#FFFFFF'],
            'bank muamalat indonesia' => ['code' => 'MUAMALAT', 'bg' => '#5C2D91', 'fg' => '#FFFFFF'],
            'bank bca syariah' => ['code' => 'BCAS', 'bg' => '#0060AF', 'fg' => '#7ED321'],
            'bank mega syariah' => ['code' => 'MEGAS', 'bg' => '#008751', 'fg' => '#F58220'],
            'bank sulselbar' => ['code' => 'SULSELBAR', 'bg' => '#006837', 'fg' => '#FFFFFF'],
            'bank bjb' => ['code' => 'BJB', 'bg' => '#005596', 'fg' => '#FFCB05'],
            'bank jakarta (bank dki)' => ['code' => 'JAKARTA', 'bg' => '#D9272E', 'fg' => '#FFFFFF'],
            'bank jatim' => ['code' => 'JATIM', 'bg' => '#E31E24', 'fg' => '#FFFFFF'],
            'bank jateng' => ['code' => 'JATENG', 'bg' => '#004B87', 'fg' => '#FFFFFF'],
            'seabank indonesia' => ['code' => 'SEABANK', 'bg' => '#FF5500', 'fg' => '#FFFFFF'],
            'bank jago' => ['code' => 'JAGO', 'bg' => '#FFB800', 'fg' => '#18181B'],
            'bank digital bca (blu)' => ['code' => 'BLU', 'bg' => '#00A8E8', 'fg' => '#FFFFFF'],
            'bank neo commerce (bnc / neobank)' => ['code' => 'NEO', 'bg' => '#FFD100', 'fg' => '#1E293B'],
            'allo bank indonesia' => ['code' => 'ALLO', 'bg' => '#7C3AED', 'fg' => '#FFFFFF'],
            'superbank' => ['code' => 'SUPER', 'bg' => '#B8F200', 'fg' => '#0F172A'],
            'krom bank indonesia' => ['code' => 'KROM', 'bg' => '#10B981', 'fg' => '#FFFFFF'],
            'bank saqu' => ['code' => 'SAQU', 'bg' => '#0D9488', 'fg' => '#FFFFFF'],
            'bank amar indonesia' => ['code' => 'AMAR', 'bg' => '#0284C7', 'fg' => '#FFFFFF'],
            'bank aladin syariah' => ['code' => 'ALADIN', 'bg' => '#16A34A', 'fg' => '#FFFFFF'],
            'jenius' => ['code' => 'JENIUS', 'bg' => '#00AEEF', 'fg' => '#FFFFFF'],
            'line bank' => ['code' => 'LINE', 'bg' => '#06C755', 'fg' => '#FFFFFF'],
            'motionbank' => ['code' => 'MOTION', 'bg' => '#1D4ED8', 'fg' => '#FFFFFF'],
            'gopay' => ['code' => 'GOPAY', 'bg' => '#00AED6', 'fg' => '#FFFFFF'],
            'ovo' => ['code' => 'OVO', 'bg' => '#4C3494', 'fg' => '#FFFFFF'],
            'dana' => ['code' => 'DANA', 'bg' => '#118EEA', 'fg' => '#FFFFFF'],
            'shopeepay' => ['code' => 'SPAY', 'bg' => '#EE4D2D', 'fg' => '#FFFFFF'],
            'linkaja' => ['code' => 'LINKAJA', 'bg' => '#E82529', 'fg' => '#FFFFFF'],
            'sakuku' => ['code' => 'SAKUKU', 'bg' => '#0060AF', 'fg' => '#FFFFFF'],
            'astrapay' => ['code' => 'ASTRA', 'bg' => '#004A99', 'fg' => '#FFFFFF'],
            'i.saku' => ['code' => 'ISAKU', 'bg' => '#005BAA', 'fg' => '#FDB913'],
            'virgo' => ['code' => 'VIRGO', 'bg' => '#F59E0B', 'fg' => '#1E293B'],
            'doku' => ['code' => 'DOKU', 'bg' => '#E11D48', 'fg' => '#FFFFFF'],
            'flip' => ['code' => 'FLIP', 'bg' => '#FD6542', 'fg' => '#FFFFFF'],
            'oy! indonesia' => ['code' => 'OY!', 'bg' => '#1E1B4B', 'fg' => '#38BDF8'],
            'e-money (mandiri)' => ['code' => 'E-MONEY', 'bg' => '#003D79', 'fg' => '#FFB700'],
            'flazz (bca)' => ['code' => 'FLAZZ', 'bg' => '#0060AF', 'fg' => '#38BDF8'],
            'brizzi (bri)' => ['code' => 'BRIZZI', 'bg' => '#00529C', 'fg' => '#F97316'],
            'tapcash (bni)' => ['code' => 'TAPCASH', 'bg' => '#F15A23', 'fg' => '#FFFFFF'],
        ];

        $data = $known[$key] ?? null;
        if (! $data) {
            $clean = preg_replace('/\b(bank|indonesia|tbk|pt|syariah|internasional|international|limited|n\.a\.|ag|ltd\.?)\b/i', '', $nama);
            $clean = trim(preg_replace('/\s+/', ' ', (string) $clean)) ?: $nama;
            $words = explode(' ', $clean);
            $initials = count($words) >= 2
                ? strtoupper(mb_substr($words[0], 0, 1).mb_substr($words[1], 0, 1))
                : strtoupper(mb_substr($clean, 0, 3));

            $palette = $tipe === 'ewallet'
                ? ['#0284C7', '#7C3AED', '#0D9488', '#EA580C', '#DB2777', '#2563EB']
                : ['#1E3A8A', '#0F766E', '#1D4ED8', '#0369A1', '#334155', '#047857'];

            $bg = $palette[abs(crc32($key)) % count($palette)];
            $data = ['code' => $initials, 'bg' => $bg, 'fg' => '#FFFFFF'];
        }

        $data['logo_url'] = asset(self::logoPath($nama, $tipe));

        return $data;
    }

    public static function badgeHtml(string $nama, string $tipe = 'bank', string $sizeClass = 'w-10 h-7'): string
    {
        $b = self::info($nama, $tipe);

        return '<img src="'.e($b['logo_url']).'" alt="'.e($nama).'" title="'.e($nama).'" '
            .'class="inline-block shrink-0 rounded-lg object-cover border border-black/10 shadow-2xs '.e($sizeClass).'">';
    }
}
