<?php

if (! function_exists('tombol_hapus')) {
    /**
     * Tombol hapus berupa form POST (dengan token CSRF) + dialog konfirmasi.
     * Penghapusan lewat POST agar tidak bisa dipicu hanya dengan membuka sebuah link.
     */
    function tombol_hapus(string $url, string $pesan = 'Hapus data ini?'): string
    {
        return '<form action="' . esc($url, 'attr') . '" method="post" class="d-inline"'
            . ' onsubmit="return confirm(' . esc((string) json_encode($pesan), 'attr') . ')">'
            . csrf_field()
            . '<button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>'
            . '</form>';
    }
}
