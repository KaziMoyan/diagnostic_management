<?php

namespace App\Http\Controllers\Backend;

use App\Helper\RedirectHelper;
use App\Http\Controllers\Controller;
use App\Models\Earn;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class EarnController extends Controller
{
    public $pageHeader;
    public $index_route = "admin.earns.index";
    public $create_route = "admin.earns.create";
    public $store_route = "admin.earns.store";
    public $edit_route = "admin.earns.edit";
    public $update_route = "admin.earns.update";

    public function __construct()
    {
        $this->checkGuard();
        Paginator::useBootstrapFive();
        $this->pageHeader = [
            'title' => "Earning",
            'sub_title' => "",
            'plural_name' => "earns",
            'singular_name' => "Earn",
            'index_route' => $this->index_route,
            'create_route' => $this->create_route,
            'store_route' => $this->store_route,
            'edit_route' => $this->edit_route,
            'update_route' => $this->update_route,
            'base_url' => url('admin/earns'),

        ];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->checkOwnPermission('earns.index');
        $data['pageHeader'] = $this->pageHeader;
        $data['datas'] = Earn::where('branch_id', auth()->user()->branch_id)
            ->orderBy('id', 'DESC')->paginate(10);
        return view('backend.pages.earns.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->checkOwnPermission('earns.create');
        $data['pageHeader'] = $this->pageHeader;
        return view('backend.pages.earns.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
//   dd(auth()->user()->branch_id);
        $this->checkOwnPermission('earns.create');
        $rules = [
            'name' => 'required|max:200',
            'type' => 'required|max:200',
            'amount' => 'required|max:200',
            'date' => 'required|max:200',
        ];
        $request->validate($rules);
//        try {
            $row = new Earn();
            $row->branch_id = auth()->user()->branch_id;
            $row->type = $request->type;
            $row->name = $request->name;
            $row->amount = $request->amount;
            $row->note = $request->note;
            $row->date = $request->date;

            if ($row->save()) {
                return RedirectHelper::routeSuccess($this->index_route, '<strong>Congratulations!!!</strong> Earn Created Successfully');

            } else {
                return RedirectHelper::backWithInput();
            }
//        } catch (QueryException $e) {
//            return $e;
//            return RedirectHelper::backWithInputFromException();
//        }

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
        $this->checkOwnPermission('earns.edit');
        $data['pageHeader'] = $this->pageHeader;
        if($data['edited'] = Earn::where('branch_id', auth()->user()->branch_id)
            ->find($id)) {
        return view('backend.pages.earns.edit', $data);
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
        $this->checkOwnPermission('earns.edit');
            $request->validate([
                'name' => 'required|max:200',
            ]);
            try {
                if($row = Earn::where('branch_id', auth()->user()->branch_id)
                    ->find($id)){
                $row->name = $request->name;
                    $row->room_no = $request->room_no;
                    $row->room_name = $request->room_name;
                    if ($row->save()) {
                    return RedirectHelper::routeSuccess($this->index_route, '<strong>Congratulations!!!</strong> Earn Created Successfully');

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
        $this->checkOwnPermission('earns.delete');
        $deleteData = Earn::where('branch_id', auth()->user()->branch_id)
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
