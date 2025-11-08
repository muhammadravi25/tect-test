<?php

namespace App\Enums;

enum StatusBookingEnum: string
{
    case Pending = 'pending';
    case Berhasil = 'berhasil';
    case Ditolak = 'ditolak';
    case dibatalkan = 'dibatalkan';
}
