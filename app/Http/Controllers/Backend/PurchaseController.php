<?php

namespace App\Http\Controllers\Backend;

use App\Helper\RedirectHelper;
use App\Http\Controllers\Controller;
use App\Models\Cost;
use App\Models\Item;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Setting;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class PurchaseController extends Controller
{
    public $pageHeader;
    public $index_route = "admin.purchases.index";
    public $create_route = "admin.purchases.create";
    public $store_route = "admin.purchases.store";
    public $edit_route = "admin.purchases.edit";
    public $update_route = "admin.purchases.update";

    public function __construct()
    {
        $this->checkGuard();
        Paginator::useBootstrapFive();
        $this->pageHeader = [
            'title' => "Purchase",
            'sub_title' => "",
            'plural_name' => "purchases",
            'singular_name' => "Purchase",
            'index_route' => $this->index_route,
            'create_route' => $this->create_route,
            'store_route' => $this->store_route,
            'edit_route' => $this->edit_route,
            'update_route' => $this->update_route,
            'base_url' => url('admin/purchases'),

        ];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->checkOwnPermission('purchases.index');
        $data['pageHeader'] = $this->pageHeader;
        $data['datas'] = Purchase::where('branch_id', auth()->user()->branch_id)
            ->orderBy('id', 'DESC')->paginate(10);
        return view('backend.pages.purchases.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->checkOwnPermission('purchases.create');
        $data['pageHeader'] = $this->pageHeader;
        $data['items'] = Item::where('branch_id', auth()->user()->branch_id)->get();
        $data['suppliers'] = Supplier::where('branch_id', auth()->user()->branch_id)->get();
        return view('backend.pages.purchases.create', $data);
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
        $branchId = auth()->user()->branch_id;
        $this->checkOwnPermission('purchases.create');
        $rules = [
            'supplier_id' => 'required',
            'purchase_date' => 'required|date',
            'total_cost' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'due_amount' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',

        ];
        $request->validate($rules);
        try {
            $purchase = Purchase::create([
                'branch_id' => $branchId,
                'supplier_id' => $request['supplier_id'],
                'purchase_date' => $request['purchase_date'],
                'total_cost' => $request['total_cost'],
                'paid_amount' => $request['paid_amount'],
                'due_amount' => $request['due_amount'],
            ]);

            foreach ($request['items'] as $item) {
                PurchaseItem::create([
                    'branch_id' => $branchId,
                    'item_id' => $item['item_id'],
                    'supplier_id' => $request['supplier_id'],
                    'purchase_id' => $purchase->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount_amount' => $item['discount_amount'],
                    'total_amount' => ($item['unit_price'] * $item['quantity']),
                    'expiry_date' => $item['expiry_date'],
                ]);
            }
            $cost = new Cost();
            $cost->branch_id = auth()->user()->branch_id;
            $cost->cost_category_id = Setting::get('purchase_category');
            $cost->reason = 'Purchase';
            $cost->amount = $request['paid_amount'];
            $cost->invoice_id =  null;
            $cost->refer_id =  null;
            $cost->account_details =  null;
            $cost->account_type = null;
            $cost->payment_type = Cost::$paymentArray[0];
            $cost->creation_date = $request->date ?? Carbon::now('Asia/Dhaka')->format('Y-m-d');
            $cost->save();

            return RedirectHelper::routeSuccess($this->index_route, '<strong>Congratulations!!!</strong> Purchase Created Successfully');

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
        $this->checkOwnPermission('purchases.index');
        $data['pageHeader'] = $this->pageHeader;
        $data['purchase'] = Purchase::with('supplier', 'purchaseItems','item')->findOrFail($id);

        return view('backend.pages.purchases.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $this->checkOwnPermission('purchases.edit');
        $data['pageHeader'] = $this->pageHeader;
        if ($data['edited'] = Purchase::where('branch_id', auth()->user()->branch_id)
            ->find($id)) {
            $data['suppliers'] = Supplier::all();
            return view('backend.pages.purchases.edit', $data);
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
        $this->checkOwnPermission('purchases.edit');
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'total_cost' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string'
        ]);
        try {
            if ($row = Purchase::where('branch_id', auth()->user()->branch_id)
                ->find($id)) {
                $due_amount = $request->total_cost - $request->paid_amount;
                $row->supplier_id = $request->supplier_id;
                $row->purchase_date = $request->purchase_date;
                $row->total_cost = $request->total_cost;
                $row->paid_amount = $request->paid_amount;
                $row->due_amount = $due_amount;
                $row->notes = $request->notes;
                if ($row->save()) {
                    return RedirectHelper::routeSuccess($this->index_route, '<strong>Congratulations!!!</strong> Purchase Created Successfully');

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
    public
    function destroy($id)
    {
        $this->checkOwnPermission('purchases.delete');
        $deleteData = Purchase::where('branch_id', auth()->user()->branch_id)
            ->find($id);

        if (!is_null($deleteData)) {
            if ($deleteData->delete()) {
                return response()->json(['status' => 200]);
            } else {
                return response()->json(['status' => 422]);
            }
        }
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function items()
    {
        $this->checkOwnPermission('purchases.index');
        $data['pageHeader'] = $this->pageHeader;
        $data['datas'] = PurchaseItem::with('item','purchase')->where('branch_id', auth()->user()->branch_id)
            ->latest()->paginate(10);
        return view('backend.pages.purchases.items', $data);
    }

}
