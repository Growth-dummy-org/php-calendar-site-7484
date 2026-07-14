<?php

namespace App;

/** Extra service layer (build variant 4). */
class CalendarService
{
    public function normalize(string $name): string
    {
        return trim($name);
    }
}
