<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Cost;
use App\Models\Invoice;
use App\Models\Setting;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $nowDhaka = Carbon::now('Asia/Dhaka');

// Today's total
        $data['todaysTotal'] = Invoice::whereDate('creation_date', $nowDhaka->toDateString())
            ->sum('total_amount');
      $data['todaysCost'] = Cost::whereDate('creation_date', $nowDhaka->toDateString())
            ->sum('amount');

// Last month's total
        $lastMonthStart = $nowDhaka->copy()->startOfMonth()->subMonth();
        $lastMonthEnd = $nowDhaka->copy()->subMonth()->endOfMonth();
        $data['lastMonthTotal'] = Invoice::whereBetween('creation_date', [$lastMonthStart, $lastMonthEnd])
            ->sum('total_amount');
 $data['lastMonthCost'] = Cost::whereBetween('creation_date', [$lastMonthStart, $lastMonthEnd])
            ->sum('amount');

// Last week's total
        $lastWeekStart = $nowDhaka->copy()->startOfWeek()->subWeek();
        $lastWeekEnd = $nowDhaka->copy()->startOfWeek()->subDay();
        $data['lastWeekTotal'] = Invoice::whereBetween('creation_date', [$lastWeekStart, $lastWeekEnd])
            ->sum('total_amount');
        $data['lastWeekCost'] = Cost::whereBetween('creation_date', [$lastWeekStart, $lastWeekEnd])
            ->sum('amount');

// Last year's total
        $lastYearStart = $nowDhaka->copy()->startOfYear()->subYear();
        $lastYearEnd = $nowDhaka->copy()->endOfYear()->subYear();
        $data['lastYearTotal'] = Invoice::whereBetween('creation_date', [$lastYearStart, $lastYearEnd])
            ->sum('total_amount');
        $data['lastYearCost'] = Cost::whereBetween('creation_date', [$lastYearStart, $lastYearEnd])
            ->sum('amount');


        return view('backend.pages.dashboards.index',$data);
    }
}
