<?php

namespace App\Support;

final class PesananStatus
{
    // Urutan lengkap status yang ditampilkan kepada pemesan.
    public const FLOW = [
        'menunggu_courier',
        'diterima_courier',
        'sampai_tempat_pesanan',
        'dikirim',
        'selesai',
    ];

    // Urutan status yang dikerjakan oleh kurir setelah mengambil pesanan.
    public const COURIER_FLOW = [
        'diterima_courier',
        'sampai_tempat_pesanan',
        'dikirim',
        'selesai',
    ];

    // Setiap status hanya boleh berpindah ke status berikutnya.
    private const TRANSITIONS = [
        'diterima_courier' => 'sampai_tempat_pesanan',
        'sampai_tempat_pesanan' => 'dikirim',
        'diproses' => 'dikirim',
        'dikirim' => 'selesai',
    ];

    // Label lengkap digunakan pada riwayat dan ringkasan status.
    public const LABELS = [
        'menunggu_courier' => 'Menunggu JasRanger',
        'diterima_courier' => 'Pesanan Diambil',
        'sampai_tempat_pesanan' => 'Sampai di Tempat Pesanan',
        'diproses' => 'Pesanan Diproses',
        'dikirim' => 'Pesanan Diantar',
        'selesai' => 'Pesanan Selesai',
    ];

    // Beberapa halaman memakai istilah status yang sedikit berbeda.
    public const TRACKING_LABELS = [
        'menunggu_courier' => 'Menunggu JasRanger',
        'diterima_courier' => 'Pesanan Diambil',
        'sampai_tempat_pesanan' => 'Sampai di Tempat Pesanan',
        'diproses' => 'Pesanan Diproses',
        'dikirim' => 'Dalam Pengantaran',
        'selesai' => 'Pesanan Selesai',
    ];

    public const COURIER_LABELS = [
        'menunggu_courier' => 'Menunggu JasRanger',
        'diterima_courier' => 'Pesanan Diambil',
        'sampai_tempat_pesanan' => 'Sampai di Tempat Pesanan',
        'diproses' => 'Dalam Proses',
        'dikirim' => 'Pesanan Diantar',
        'selesai' => 'Selesai',
    ];

    public const HISTORY_LABELS = [
        'menunggu_courier' => 'Menunggu',
        'diterima_courier' => 'Pesanan Diambil',
        'sampai_tempat_pesanan' => 'Sampai di Tempat Pesanan',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
    ];

    // Label pendek dan ikon digunakan pada garis progres antarmuka.
    public const SHORT_LABELS = [
        'menunggu_courier' => 'Menunggu',
        'diterima_courier' => 'Diambil',
        'sampai_tempat_pesanan' => 'Sampai',
        'dikirim' => 'Diantar',
        'selesai' => 'Selesai',
    ];

    public const ICONS = [
        'menunggu_courier' => 'schedule',
        'diterima_courier' => 'shopping_bag',
        'sampai_tempat_pesanan' => 'storefront',
        'diproses' => 'sync',
        'dikirim' => 'local_shipping',
        'selesai' => 'check',
    ];

    public const HISTORY_ICONS = [
        'menunggu_courier' => 'schedule',
        'diterima_courier' => 'handshake',
        'sampai_tempat_pesanan' => 'storefront',
        'diproses' => 'sync',
        'dikirim' => 'local_shipping',
        'selesai' => 'check_circle',
    ];

    public const HISTORY_BADGE_CLASSES = [
        'selesai' => 'bg-tertiary-fixed text-on-tertiary-fixed',
        'dikirim' => 'bg-secondary-container text-on-secondary-container',
        'diproses' => 'bg-surface-container-highest text-primary',
    ];

    public static function canTransition(string $currentStatus, string $requestedStatus): bool
    {
        return (self::TRANSITIONS[$currentStatus] ?? null) === $requestedStatus;
    }

    public static function label(string $status): string
    {
        return self::LABELS[$status] ?? $status;
    }

    // Menghasilkan posisi status pada garis progres, termasuk status lama diproses.
    public static function position(string $status, array $flow = self::FLOW): int|false
    {
        $normalizedStatus = $status === 'diproses' ? 'diterima_courier' : $status;

        return array_search($normalizedStatus, $flow, true);
    }

    public static function shortLabel(string $status): string
    {
        return self::SHORT_LABELS[$status] ?? self::label($status);
    }

    public static function icon(string $status): string
    {
        return self::ICONS[$status] ?? 'schedule';
    }

    public static function historyBadgeClass(string $status): string
    {
        return self::HISTORY_BADGE_CLASSES[$status] ?? 'bg-surface-container-highest text-primary';
    }

    public static function historyIcon(string $status): string
    {
        return self::HISTORY_ICONS[$status] ?? 'schedule';
    }
}
