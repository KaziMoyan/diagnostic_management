<?php

namespace App\Http\Controllers\Backend;

use App\Helper\RedirectHelper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class ProductController extends Controller
{
    public $pageHeader;
    public $index_route = "admin.products.index";
    public $create_route = "admin.products.create";
    public $store_route = "admin.products.store";
    public $edit_route = "admin.products.edit";
    public $update_route = "admin.products.update";

    public function __construct()
    {
        $this->checkGuard();
        Paginator::useBootstrapFive();
        $this->pageHeader = [
            'title' => "Products",
            'sub_title' => "",
            'plural_name' => "products",
            'singular_name' => "Product",
            'index_route' => $this->index_route,
            'create_route' => $this->create_route,
            'store_route' => $this->store_route,
            'edit_route' => $this->edit_route,
            'update_route' => $this->update_route,
            'base_url' => url('admin/products'),

        ];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->checkOwnPermission('products.index');
        $data['pageHeader'] = $this->pageHeader;
        $searchTerm = \request('search');
        $data['datas'] = Product::where('branch_id', auth()->user()->branch_id)
            ->where(function ($query) use ($searchTerm) {
                $query->where('name', 'LIKE', '%' . $searchTerm . '%')
                    ->orWhere('code', 'LIKE', '%' . $searchTerm . '%');
            })
            ->orderBy('code', 'ASC')
            ->paginate(20);

        return view('backend.pages.products.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->checkOwnPermission('products.create');
        $data['pageHeader'] = $this->pageHeader;
        $data['categories'] = Category::where('branch_id', auth()->user()->branch_id)
            ->get(['id', 'name']);
        return view('backend.pages.products.create', $data);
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
        $this->checkOwnPermission('products.create');
        $rules = [
            'category_id' => 'required',
            'name' => 'required|max:200',
            'price' => 'required|numeric|min:0',
            'reefer_fee' => 'required|numeric|min:0',
            'description' => 'nullable',
        ];
        $request->validate($rules);
        try {
            $row = new Product();
            $row->branch_id = auth()->user()->branch_id;
            $row->category_id = $request->category_id;
            $row->name = $request->name;
            $row->code = $request->code;
            $row->price = $request->price;
            $row->description = $request->description;
            $row->reefer_fee = $request->reefer_fee ?? 0;

            if ($row->save()) {
                return RedirectHelper::routeSuccess($this->index_route, '<strong>Congratulations!!!</strong> Product Created Successfully');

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
        $this->checkOwnPermission('products.edit');
        $data['pageHeader'] = $this->pageHeader;
        if($data['edited'] = Product::where('branch_id', auth()->user()->branch_id)
            ->find($id)) {
        return view('backend.pages.products.edit', $data);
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
        $this->checkOwnPermission('products.edit');

            $request->validate([
//                'category_id' => 'required',
                'name' => 'required|max:200',
                'price' => 'required|numeric|min:0',
                'description' => 'nullable',
            ]);
            try {
//               return $request;
                if($row = Product::where('branch_id', auth()->user()->branch_id)
                    ->find($id)){

//                    $row->category_id = $request->category_id;
                $row->name = $request->name;
                    $row->code = $request->code;

                    $row->price = $request->price;
                $row->description = $request->description;
                    $row->reefer_fee = $request->reefer_fee ?? 0;

                if ($row->save()) {
                    return RedirectHelper::routeSuccess($this->index_route, '<strong>Congratulations!!!</strong> Product Created Successfully');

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

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public
    function destroy($id)
    {
        $this->checkOwnPermission('products.delete');
        $deleteData = Product::where('branch_id', auth()->user()->branch_id)
            ->find($id);

        if (!is_null($deleteData)) {
            if ($deleteData->delete()) {
                return response()->json(['status' => 200]);
            } else {
                return response()->json(['status' => 422]);
            }
        }
    }
}
