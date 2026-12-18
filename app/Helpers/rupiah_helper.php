<?php

if (! function_exists('rupiah')) {
    /**
     * Format angka menjadi Rupiah, contoh: 1250000 -> "Rp 1.250.000".
     * Gunakan $prefix = false jika hanya ingin angkanya (mis. untuk struk).
     */
    function rupiah($angka, bool $prefix = true): string
    {
        $formatted = number_format((float) $angka, 0, ',', '.');

        return $prefix ? 'Rp ' . $formatted : $formatted;
    }
}
