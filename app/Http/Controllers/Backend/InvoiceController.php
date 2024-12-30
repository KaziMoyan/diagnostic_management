<?php

namespace App\Http\Controllers\Backend;

use App\Helper\RedirectHelper;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class InvoiceController extends Controller
{
    public $pageHeader;
    public $index_route = "admin.invoices.index";
    public $create_route = "admin.invoices.create";
    public $store_route = "admin.invoices.store";
    public $edit_route = "admin.invoices.edit";
    public $update_route = "admin.invoices.update";

    public function __construct()
    {
        $this->checkGuard();
        Paginator::useBootstrapFive();
        $this->pageHeader = [
            'title' => "Invoices",
            'sub_title' => "",
            'plural_name' => "invoices",
            'singular_name' => "Invoice",
            'index_route' => $this->index_route,
            'create_route' => $this->create_route,
            'store_route' => $this->store_route,
            'edit_route' => $this->edit_route,
            'update_route' => $this->update_route,
            'base_url' => url('admin/invoices'),

        ];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->checkOwnPermission('invoices.index');
        $data['pageHeader'] = $this->pageHeader;
        $data['datas'] = Invoice::orderBy('id', 'DESC')->paginate(10);
        return view('backend.pages.invoices.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->checkOwnPermission('invoices.create');
        $data['pageHeader'] = $this->pageHeader;
        return view('backend.pages.invoices.create', $data);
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
        $this->checkOwnPermission('invoices.create');
        $rules = [
            'name' => 'required|max:200',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|max:250',
        ];
        $request->validate($rules);
        try {
            $row = new Invoice();
            $row->name = $request->name;
            $row->price = $request->price;
            $row->description = $request->description;

            if ($row->save()) {
                return RedirectHelper::routeSuccess($this->index_route, '<strong>Congratulations!!!</strong> Invoice Created Successfully');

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
        $this->checkOwnPermission('invoices.edit');
        $data['pageHeader'] = $this->pageHeader;
        if($data['edited'] = Invoice::find($id)) {
        return view('backend.pages.invoices.edit', $data);
        }else{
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
        $this->checkOwnPermission('invoices.edit');

        if ($user = Invoice::find($id)) {
            $request->validate([
                'name' => 'required|max:200',
                'price' => 'required|numeric|min:0',
                'description' => 'nullable|max:250',
            ]);
            try {
                if($row = Invoice::find($id)){


                $row->name = $request->name;
                $row->price = $request->price;
                $row->description = $request->description;

                if ($row->save()) {
                    return RedirectHelper::routeSuccess($this->index_route, '<strong>Congratulations!!!</strong> Invoice Created Successfully');

                } else {
                    return RedirectHelper::backWithInput();
                }
                }else{
                    return RedirectHelper::routeError($this->index_route, '<strong>Sorry !!!</strong>Data not found');

                }
            } catch (QueryException $e) {
                return $e;
                return RedirectHelper::backWithInputFromException();
            }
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
        $this->checkOwnPermission('invoices.delete');
        $deleteData = Invoice::find($id);

        if (!is_null($deleteData)) {
            if ($deleteData->delete()) {
                return response()->json(['status' => 200]);
            } else {
                return response()->json(['status' => 422]);
            }
        }
    }
}
