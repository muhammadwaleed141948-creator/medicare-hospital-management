<?php

namespace App\Support;

use Carbon\Carbon;

/** Formats dates the way the Flutter app displays them. */
class Fmt
{
    public static function when(Carbon $d): string
    {
        if ($d->isToday()) return 'Today at ' . $d->format('g:i A');
        if ($d->isTomorrow()) return 'Tomorrow at ' . $d->format('g:i A');
        return $d->format('d M Y') . ', ' . $d->format('g:i A');
    }

    public static function short(Carbon $d): string
    {
        if ($d->isToday()) return $d->format('h:i A');
        if ($d->isYesterday()) return 'Yesterday';
        return $d->format('d M Y');
    }

    public static function date(?Carbon $d): string
    {
        return $d ? $d->format('d M Y') : '';
    }
}
