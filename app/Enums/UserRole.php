<?php

namespace App\Enums;

enum UserRole: string
{
    // Role pengguna yang tersedia
    case ADMIN = 'admin';
    case KASIR = 'kasir';
}