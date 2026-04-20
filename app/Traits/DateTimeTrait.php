<?php

namespace App\Traits;

use Carbon\Carbon;

trait DateTimeTrait
{
    protected static function formatTimeZone($inputTimeZone, $zone)
    {
        list($hours, $minutes) = explode('.', $inputTimeZone);

        $hours           = (int)$hours;
        $minutes         = (int)$minutes;

        $currentDateTime = Carbon::now()->addHours($hours)->addMinutes($minutes);
        $localCurTime    = $currentDateTime->format('h:i A');
        $localCurDate    = $currentDateTime->format('l, d F, Y');
        $localCurTimeStr = $localCurTime . ' Date: ' . $localCurDate;

        $localCurTimeStrMobile = $localCurTime . ' · ' . $currentDateTime->format('l');

        $sign = ($hours < 0 || $minutes < 0) ? '-' : '+';
        $hoursString = abs($hours) < 10 ? '0' . abs($hours) : abs($hours);
        $minutesString = abs($minutes) < 10 ? '0' . abs($minutes) : abs($minutes);
        $formattedTimeZone = "UTC{$sign}{$hoursString}:{$minutesString}";

        return [
            'time_str' => $localCurTimeStr,
            'time_str_mobile' => $localCurTimeStrMobile,
            'zone'     => $zone,
            'zone_value' => $formattedTimeZone,
        ];
    }

    protected static function isLeapYear($year)
    {
        return $year%400 == 0 || ($year%4 == 0 && $year%100 != 0);
    }

    protected static function monthDays($year, $month)
    {
        $numberOfDay = 0;
        switch($month) {
            case 1: case 3: case 5: case 7: case 8: case 10: case 12:
                $numberOfDay = 31;
                break;
            case 4: case 6: case 9: case 11:
                $numberOfDay = 30;
                break;
            case 2:
                if(self::isLeapYear($year)) {
                    $numberOfDay = 29;
                } else {
                    $numberOfDay = 28;
                }
                break;
        }
        return $numberOfDay;
    }
}
