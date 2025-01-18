<?php

namespace App\Http\Controllers\Backend;

use App\Helper\RedirectHelper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Cost;
use App\Models\Invoice;
use App\Models\InvoiceList;
use App\Models\Reefer;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class ReportController extends Controller
{
    public $pageHeader;
    public $index_route = "admin.reports.index";
    public $create_route = "admin.reports.create";
    public $store_route = "admin.reports.store";
    public $edit_route = "admin.reports.edit";
    public $update_route = "admin.reports.update";

    public function __construct()
    {
        $this->checkGuard();
        Paginator::useBootstrapFive();
        $this->pageHeader = [
            'title' => "Costs",
            'sub_title' => "",
            'plural_name' => "reports",
            'singular_name' => "Cost",
            'index_route' => $this->index_route,
            'create_route' => $this->create_route,
            'store_route' => $this->store_route,
            'edit_route' => $this->edit_route,
            'update_route' => $this->update_route,
            'base_url' => url('admin/reports'),

        ];
    }

    public function collections(Request $request)
    {
        $this->checkOwnPermission('reports.index');
        $data['pageHeader'] = [
            'title' => "Collections",
            'sub_title' => "",
            'plural_name' => "collections",
            'singular_name' => "Collection",
            'base_url' => url('admin/collections'),

        ];
        $nowDhaka = Carbon::now('Asia/Dhaka');
        $query = Invoice::query();
        if (!$request->filled('start_date') && !$request->filled('end_date')) {
            $query->whereDate('creation_date', $nowDhaka->toDateString());
        } else {
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('creation_date', [$request->start_date, $request->end_date]);
            } elseif ($request->filled('start_date')) {
                $query->where('creation_date', '>=', $request->start_date);
            } elseif ($request->filled('end_date')) {
                $query->where('creation_date', '<=', $request->end_date);
            }
        }
$query = $query->where('branch_id', auth()->user()->branch_id);
// Paginate results
        $data['datas'] = $query->orderBy('id', 'desc')->paginate(10);

// Get the filtered invoice IDs
        $filteredInvoiceIds = $query->pluck('id');

// Calculate refer-related amounts based on the filtered invoice IDs
        $totalAmount = Cost::where('branch_id', auth()->user()->branch_id)
            ->whereNotNull('refer_id')
            ->whereIn('invoice_id', $filteredInvoiceIds)
            ->sum('amount');

// Calculate other totals
        $totalCollection = $query->sum('total_amount');
        $discountAmount = $query->sum('discount_amount');
        $totalDue = $query->sum('due_amount');
        $referFeeTotal = $query->sum('refer_fee_total');

// Prepare response data
        $data['total_collection'] = $totalCollection;
        $data['total_due'] = $totalDue;
        $data['discount_amount'] = $discountAmount;
        $data['refer_amount_total'] = $referFeeTotal;
        $data['refer_amount_paid'] = $totalAmount;
        return view('backend.pages.reports.collections', $data);
    }

    public function references(Request $request)
    {
        $this->checkOwnPermission('reports.index');
        $data['pageHeader'] = [
            'title' => "References",
            'sub_title' => "",
            'plural_name' => "references",
            'singular_name' => "Reference",
            'base_url' => url('admin/references'),

        ];
        $data['reffers'] = Reefer::where('branch_id', auth()->user()->branch_id)
            ->get();

      $data['datas']  =  Invoice::with('reeferDr','reeferBy','costs')->where('branch_id', auth()->user()->branch_id)
          ->where('refer_id',$request->refer_id)
          ->paginate(10);

        return view('backend.pages.reports.references', $data);
    }
    public function categories(Request $request)
    {
        $this->checkOwnPermission('reports.index');
        $data['pageHeader'] = [
            'title' => "Categories",
            'sub_title' => "",
            'plural_name' => "categories",
            'singular_name' => "Category",
            'base_url' => url('admin/categories'),

        ];

        $nowDhaka = Carbon::now('Asia/Dhaka');

        // Start the query for invoice lists
        $query = InvoiceList::with('product.category');

        // Apply date filters if provided in the request
        if (!$request->filled('start_date') && !$request->filled('end_date')) {
            // If no date range is provided, get records for today
            $query->whereDate('created_at', $nowDhaka->toDateString());
        } else {
            // If date range is provided, apply the necessary filters
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
            } elseif ($request->filled('start_date')) {
                $query->where('created_at', '>=', $request->start_date);
            } elseif ($request->filled('end_date')) {
                $query->where('created_at', '<=', $request->end_date);
            }
        }

        $invoiceLists = $query->where('branch_id', auth()->user()->branch_id)
            ->get();

        $data['datas'] = $invoiceLists->groupBy(function ($invoiceList) {
            return $invoiceList->product->category->name; // Group by category name (or use category_id)
        });



        return view('backend.pages.reports.categories', $data);
    }
}
