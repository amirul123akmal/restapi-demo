<?php

namespace App\Controllers;

use App\Models\ElectricUsageTable;

class Home extends BaseController
{
    public function index(): string
    {
        $usageModel = new ElectricUsageTable();
        $records = $usageModel->orderBy('record_date', 'DESC')->findAll();

        $currentMonth = date('n');
        $currentYear = date('Y');
        $lastMonthDate = date('Y-m', strtotime('-1 month'));
        
        $currentUsage = 0;
        $lastMonthUsage = 0;

        foreach ($records as $record) {
            $recordMonth = date('n', strtotime($record['record_date']));
            $recordYear = date('Y', strtotime($record['record_date']));
            $recordYearMonth = date('Y-m', strtotime($record['record_date']));

            if ($recordYear == $currentYear && $recordMonth == $currentMonth) {
                $currentUsage += (float)$record['usage_kwh'];
            }

            if ($recordYearMonth == $lastMonthDate) {
                $lastMonthUsage += (float)$record['usage_kwh'];
            }
        }

        $ongoingPrice = $this->calculatePrice($currentUsage);
        $lastMonthPrice = $this->calculatePrice($lastMonthUsage);
        
        $daysInMonth = date('t');
        $currentDay = date('j');
        $currentEstimate = 0;
        if ($currentDay > 0 && $currentUsage > 0) {
            $estimatedUsage = ($currentUsage / $currentDay) * $daysInMonth;
            $currentEstimate = $this->calculatePrice($estimatedUsage);
        }

        $data = [
            'records' => $records,
            'currentUsage' => $currentUsage,
            'ongoingPrice' => $ongoingPrice,
            'currentEstimate' => $currentEstimate,
            'lastMonthPrice' => $lastMonthPrice,
        ];

        return view('homepage', $data);
    }

    private function calculatePrice($kwh)
    {
        $price = 0;
        if ($kwh <= 200) {
            $price = $kwh * 0.218;
        } elseif ($kwh <= 300) {
            $price = (200 * 0.218) + (($kwh - 200) * 0.334);
        } elseif ($kwh <= 600) {
            $price = (200 * 0.218) + (100 * 0.334) + (($kwh - 300) * 0.516);
        } elseif ($kwh <= 900) {
            $price = (200 * 0.218) + (100 * 0.334) + (300 * 0.516) + (($kwh - 600) * 0.546);
        } else {
            $price = (200 * 0.218) + (100 * 0.334) + (300 * 0.516) + (300 * 0.546) + (($kwh - 900) * 0.571);
        }
        return $price;
    }
}
