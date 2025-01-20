<?php

namespace App\Http\Controllers\Backend;

use App\Helper\RedirectHelper;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoiceList;
use App\Models\Lab;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class LabController extends Controller
{
    public $pageHeader;
    public $index_route = "admin.labs.index";
    public $create_route = "admin.labs.create";
    public $store_route = "admin.labs.store";
    public $edit_route = "admin.labs.edit";
    public $update_route = "admin.labs.update";

    public function __construct()
    {
        $this->checkGuard();
        Paginator::useBootstrapFive();
        $this->pageHeader = [
            'title' => "Labs",
            'sub_title' => "",
            'plural_name' => "labs",
            'singular_name' => "Lab",
            'index_route' => $this->index_route,
            'create_route' => $this->create_route,
            'store_route' => $this->store_route,
            'edit_route' => $this->edit_route,
            'update_route' => $this->update_route,
            'base_url' => url('admin/labs'),

        ];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->checkOwnPermission('labs.index');
        $data['pageHeader'] = $this->pageHeader;
        $nowDhaka = Carbon::now('Asia/Dhaka');
        $query = InvoiceList::where('branch_id', auth()->user()->branch_id)
            ->with(['product', 'invoice']); // Load related product and invoice for each invoice list

// Join with Invoice table for filtering by creation_date and invoice_number
        $query = $query->whereHas('invoice', function ($query) use ($request, $nowDhaka) {
            if ($request->query('status')) {
                $query->where('status', $request->get('status'));
            } else {
                $query->where('status', '!=', InvoiceList::$statusArray[2]);
            }

            // Filter by creation_date from the Invoice table
            if (!$request->filled('start_date') && !$request->filled('end_date')) {
                $query->whereDate('creation_date', $nowDhaka->toDateString());
            } else {
                // Filter by date range if provided
                if ($request->filled('start_date') && $request->filled('end_date')) {
                    $query->whereBetween('creation_date', [$request->start_date, $request->end_date]);
                } elseif ($request->filled('start_date')) {
                    $query->where('creation_date', '>=', $request->start_date);
                } elseif ($request->filled('end_date')) {
                    $query->where('creation_date', '<=', $request->end_date);
                }
            }

            // Filter by invoice_number from the Invoice table
            if ($request->filled('invoice_number')) {
                $query->where('invoice_number', $request->invoice_number);
            }
        });

// Filter by product categories associated with Lab
        $categoryIds = Lab::where('branch_id', auth()->user()->branch_id)
            ->where('admin_id', auth()->id())
            ->pluck('category_id');

        $query = $query->whereHas('product', function ($query) use ($categoryIds) {
            $query->whereIn('category_id', $categoryIds);
        });

// Retrieve paginated results
        $data['datas'] = $query->orderBy('id', 'desc')->paginate(10);
        return view('backend.pages.labs.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->checkOwnPermission('labs.create');
        $data['pageHeader'] = $this->pageHeader;
        return view('backend.pages.labs.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
//        return $request;
        $this->checkOwnPermission('labs.create');
        $rules = [
            'name' => 'required|max:200',
        ];
        $request->validate($rules);
        try {
            $row = new Lab();
            $row->branch_id = auth()->user()->branch_id;
            $row->name = $request->name;

            if ($row->save()) {
                return RedirectHelper::routeSuccess($this->index_route, '<strong>Congratulations!!!</strong> Lab Created Successfully');

            } else {
                return RedirectHelper::backWithInput();
            }
        } catch (QueryException $e) {
            return $e;
            return RedirectHelper::backWithInputFromException();
        }

    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $this->checkOwnPermission('labs.edit');
        $data['pageHeader'] = $this->pageHeader;
        if ($data['edited'] = InvoiceList::where('branch_id', auth()->user()->branch_id)
            ->find($id)) {
            return view('backend.pages.labs.edit', $data);
        } else {
            return RedirectHelper::backWithInputFromException();
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->checkOwnPermission('labs.edit');

            $request->validate([
                'description' => 'required',
            ]);
            try {
                if ($row = InvoiceList::where('branch_id', auth()->user()->branch_id)
                    ->find($id)) {
                    $row->test_report = $request->description;
                    $row->status = InvoiceList::$statusArray[2];
                    $row->admin_id = auth()->id();
                    if ($row->save()) {
                            return RedirectHelper::routeSuccessWithSubParam($this->index_route,['status' => \request('status')] ,'<strong>Congratulations!!!</strong> Lab Created Successfully');

                    } else {
                        return RedirectHelper::backWithInput();
                    }
                } else {
                    return RedirectHelper::routeError($this->index_route, '<strong>Sorry !!!</strong>Data not found');

                }
            } catch (QueryException $e) {
                return $e;
                return RedirectHelper::backWithInputFromException();
            }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->checkOwnPermission('labs.delete');
        $deleteData = Lab::where('branch_id', auth()->user()->branch_id)
            ->find($id);

        if (!is_null($deleteData)) {
            if ($deleteData->delete()) {
                return response()->json(['status' => 200]);
            } else {
                return response()->json(['status' => 422]);
            }
        }
    }

    public function labTestStatus($id)
    {
        $this->checkOwnPermission('labs.create');
        $row = InvoiceList::where('branch_id', auth()->user()->branch_id)
            ->find($id);
        if (InvoiceList::$statusArray[0] == $row->status){
        $row->status = InvoiceList::$statusArray[1];
            $row->admin_id = auth()->id();
        }
        if (($row->save())) {
                return response()->json(['status' => 200]);
            } else {
                return response()->json(['status' => 422]);

        }
    }
}
