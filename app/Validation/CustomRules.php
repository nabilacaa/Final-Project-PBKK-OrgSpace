<?php

namespace App\Validation;

/** Aturan validasi tambahan OrgSpace. */
class CustomRules
{
    /** Tanggal harus sama dengan atau setelah tanggal pada field lain. Contoh: tanggal_setelah[tanggal_mulai] */
    public function tanggal_setelah(?string $value, string $field, array $data): bool
    {
        if (empty($value) || empty($data[$field])) {
            return true;
        }

        return strtotime($value) >= strtotime($data[$field]);
    }

    /** Field wajib diisi bila field status bukan "hadir". Contoh: required_unless_hadir[status] */
    public function required_unless_hadir(?string $value, string $field, array $data): bool
    {
        return ($data[$field] ?? '') === 'hadir' || trim((string) $value) !== '';
    }
}
