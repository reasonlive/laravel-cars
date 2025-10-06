<?php

namespace App\Models\Traits;

use Carbon\Carbon;

trait DateTrait
{
    public function getDate(): string
    {
        $date = $this->created_at ?? Carbon::now();

        //00.00.0000 г
        return (new Carbon($date))->format('d.m.Y') . ' г';
    }
}
