<?php

use App\Models\Invoice;
use App\Models\InvoicePayment;
use Carbon\Carbon;
use RealRashid\SweetAlert\Facades\Alert;

function phoneNoRegex()
{
    return "/^(?=.{11}$)(01[3-9])\d+$/"; // [3-9] for BD phone no
}

function redirectRouteHelper($route = null,$message=null)
{
    if ($route == null) {
        Alert::toast($message==null ? 'Something went wrong Try again !' : $message, 'error')->timerProgressBar();
        return back();
    } else {
        Alert::toast($message==null ? 'Successfully Created !' : $message, 'success')->timerProgressBar();
        return redirect()->route($route);
    }
}

function redirectUpdateRoute($route = null,$message = null)
{
    if ($route == null) {
        Alert::toast($message==null ? 'Something went wrong Try again !' : $message, 'error')->timerProgressBar();
        return back();
    } else {
        Alert::toast($message==null ? 'Successfully Updated !' : $message, 'success')->timerProgressBar();
        return redirect()->route($route);
    }
}

function redirectRouteHelperWithParams($route = null, $params = null ,$message=null)
{
    if ($route == null) {
        Alert::toast($message==null ? 'Something went wrong Try again !' : $message, 'error')->timerProgressBar();
        return back();
    } else {
        Alert::toast($message==null ? 'Successfully Stored' : $message, 'success')->timerProgressBar();
        return redirect()->route($route, $params);
    }
}

function imageUpload($file, $file_path = null)
{
    $file_name = $file_path . '/' . time() . '.' . $file->getClientOriginalExtension();
    $file->move(public_path('images/' . $file_path . '/'), $file_name);
    return $file_name;
}


function removeOldImage($file)
{
    unset($file);
}

function expairyAlertNotification() {
    $text = "";


    $today = \Carbon\Carbon::today();
    $in7days = $today->copy()->addDays(7);


    $rows = \App\Models\PurchaseItem::whereDate('expiry_date', '<=', $in7days)
        ->whereDate('expiry_date', '>=', $today)
        ->get();


    foreach ($rows as $row) {
        $remainingQuantity = $row->quantity - $row->quantity_spend;
        $expiryDate = \Carbon\Carbon::parse($row->expiry_date)->format('d-m-Y');


        $text .= "<div style='background-color: #ffffff; border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); transition: background-color 0.3s ease;'>
                    <p style='font-size: 1rem; color: #333; margin: 5px 0;'><strong>Item:</strong> " . $row->item->name . "</p>
                    <p style='font-size: 1rem; color: #333; margin: 5px 0;'><strong>Remaining Quantity:</strong> " . $remainingQuantity . "</p>
                    <p style='font-size: 1rem; color: #333; margin: 5px 0;'><strong>Expiry Date:</strong> <span style='color: #d9534f; font-weight: bold;'>" . $expiryDate . "</span></p>
                  </div>";
    }

    return $text;
}


use App\Models\Earn;
use App\Models\Cost;
function currentBalanceMonth()
{
    $now = Carbon::now('Asia/Dhaka');
    $branchId = auth()->user()->branch_id;

    // Collections (Paid Amounts) - Current Month
    $collections = Invoice::withSum('paidAmount', 'paid_amount')
        ->where('branch_id', $branchId)
        ->whereMonth('creation_date', $now->month)
        ->whereYear('creation_date', $now->year)
        ->get();
    $invoiceIds = $collections->pluck('id')->toArray();
    $totalCollection = InvoicePayment::whereIn('invoice_id', $invoiceIds)->sum('paid_amount');
    // Earn - Current Month
    $earn = Earn::where('branch_id', $branchId)
        ->whereMonth('date', $now->month)
        ->whereYear('date', $now->year)
        ->get();

    $totalEarn = $earn->sum('amount');

    // Cost - Current Month
    $cost = Cost::where('branch_id', $branchId)
        ->whereMonth('creation_date', $now->month)
        ->whereYear('creation_date', $now->year)
        ->get();

    $totalCost = $cost->sum('amount');

    // Current Balance
    $currentBalance = $totalCollection + $totalEarn - $totalCost;

    // Return styled HTML block
    return '
    <div style="font-family: Arial, sans-serif; border: 1px solid #ccc; padding: 20px; border-radius: 10px; max-width: 500px; background: #f9f9f9;">
        <h5 style="border-bottom: 1px solid #ddd; padding-bottom: 5px;">📅 Financial Summary for '. $now->format('F Y') .'</h5>
        <p><strong>Collection:</strong> <span style="float:right;">৳ ' . number_format($totalCollection, 2) . '</span></p>
        <p><strong>Earn:</strong> <span style="float:right;">৳ ' . number_format($totalEarn, 2) . '</span></p>
        <hr>
        <p><strong>Amount:</strong> <span style="float:right;">৳ ' . number_format($totalCollection + $totalEarn, 2) . '</span></p>
        <hr>
        <p><strong>Cost:</strong> <span style="float:right;">৳ ' . number_format($totalCost, 2) . '</span></p>
        <hr style="border-top: 2px solid #000;">
        <h5><strong>💰 Current Balance:</strong> <span style="float:right;">৳ ' . number_format($currentBalance, 2) . '</span></h5>
    </div>';
}


