<?php

/**
 * Helper umum OrgSpace: data user login, hak akses, dan format tampilan.
 */

if (! function_exists('auth_user')) {
    /** Data user yang sedang login (atau null). */
    function auth_user(?string $key = null)
    {
        $user = session('user');

        return $key === null ? $user : ($user[$key] ?? null);
    }
}

if (! function_exists('has_role')) {
    function has_role(string ...$roles): bool
    {
        return in_array(auth_user('role'), $roles, true);
    }
}

if (! function_exists('can_manage')) {
    /**
     * Admin boleh mengelola semua data; pengurus hanya data departemennya sendiri.
     */
    function can_manage($departemenId): bool
    {
        if (has_role('admin')) {
            return true;
        }

        return has_role('pengurus') && (int) $departemenId === (int) auth_user('departemen_id');
    }
}

if (! function_exists('rupiah')) {
    function rupiah($angka): string
    {
        $angka = (float) $angka;

        return ($angka < 0 ? '-' : '') . 'Rp' . number_format(abs($angka), 0, ',', '.');
    }
}

if (! function_exists('tgl_indo')) {
    function tgl_indo(?string $tanggal): string
    {
        if (empty($tanggal)) {
            return '-';
        }
        $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $t     = strtotime($tanggal);

        return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
    }
}

if (! function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        $warna = [
            'rencana' => 'secondary', 'berjalan' => 'primary', 'selesai' => 'success', 'batal' => 'danger',
            'hadir' => 'success', 'izin' => 'info', 'sakit' => 'warning', 'alpa' => 'danger',
            'aktif' => 'success', 'nonaktif' => 'secondary',
            'admin' => 'danger', 'pengurus' => 'primary', 'anggota' => 'secondary',
            'pemasukan' => 'success', 'pengeluaran' => 'danger',
        ];

        return '<span class="badge text-bg-' . ($warna[$status] ?? 'secondary') . '">' . esc(ucfirst($status)) . '</span>';
    }
}

if (! function_exists('field_error')) {
    /** Pesan error validasi untuk satu field (dari flashdata 'errors'). */
    function field_error(string $field): string
    {
        $errors = session('errors') ?? [];

        return isset($errors[$field]) ? '<div class="invalid-feedback d-block">' . esc($errors[$field]) . '</div>' : '';
    }
}

if (! function_exists('invalid')) {
    function invalid(string $field): string
    {
        $errors = session('errors') ?? [];

        return isset($errors[$field]) ? ' is-invalid' : '';
    }
}

if (! function_exists('oldv')) {
    /** Nilai input lama (setelah gagal validasi) atau nilai default, selalu di-escape. */
    function oldv(string $field, $default = ''): string
    {
        return esc((string) old($field, $default, false));
    }
}
