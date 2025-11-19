<?php

namespace App\Enums;

enum UserRole: string
{
    case admin = 'admin';
    case vendor = 'vendor';
    case customer = 'customer';
}
