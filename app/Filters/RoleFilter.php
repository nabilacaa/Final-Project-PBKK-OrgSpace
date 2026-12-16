<?php

namespace App\Filters;

/** Membatasi akses route berdasarkan role, contoh: 'role:admin,pengurus'. Pengecekan login ikut dari AuthFilter. */
class RoleFilter extends AuthFilter
{
}
