<?php

if (!function_exists('ambilServerKeyMidtrans')) {
    function ambilServerKeyMidtrans(): string
    {
        return trim((string) config('services.midtrans.server_key'), " \t\n\r\0\x0B\"'");
    }
}

if (!function_exists('isMidtransSandbox')) {
    function isMidtransSandbox(string $serverKey): bool
    {
        $isProduction = filter_var(config('services.midtrans.is_production', false), FILTER_VALIDATE_BOOLEAN);
        return !$isProduction || str_starts_with($serverKey, 'SB-');
    }
}

if (!function_exists('hitungKuotaRevisi')) {
    function hitungKuotaRevisi(string $paket): int
    {
        $p = strtolower($paket);
        if (str_contains($p, 'premium')) {
            return 5;
        }
        if (str_contains($p, 'standard') || str_contains($p, 'standar')) {
            return 3;
        }
        return 1;
    }
}

if (!function_exists('deteksiPaketLayanan')) {
    function deteksiPaketLayanan(string $namaLayanan): string
    {
        $n = strtolower($namaLayanan);
        if (str_contains($n, 'premium')) {
            return 'Premium';
        }
        if (str_contains($n, 'standard') || str_contains($n, 'standar')) {
            return 'Standard';
        }
        return 'Basic';
    }
}

if (!function_exists('formatMetodeMidtrans')) {
    function formatMetodeMidtrans(?string $paymentType): string
    {
        if (!$paymentType || trim($paymentType) === '') {
            return 'Midtrans Snap';
        }

        $peta = [
            'bank_transfer' => 'Midtrans (Transfer Bank)',
            'echannel'      => 'Midtrans (Mandiri Bill)',
            'permata'       => 'Midtrans (Permata VA)',
            'gopay'         => 'Midtrans (GoPay)',
            'shopeepay'     => 'Midtrans (ShopeePay)',
            'qris'          => 'Midtrans (QRIS)',
            'credit_card'   => 'Midtrans (Kartu Kredit)',
            'cstore'        => 'Midtrans (Minimarket)',
        ];

        $kunci = strtolower(trim($paymentType));
        return $peta[$kunci] ?? ('Midtrans (' . ucwords(str_replace('_', ' ', $kunci)) . ')');
    }
}
