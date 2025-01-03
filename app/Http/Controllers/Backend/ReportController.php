<?php

namespace App\Http\Controllers\Backend;

use App\Helper\RedirectHelper;
use App\Http\Controllers\Controller;
use App\Models\Cost;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class ReportController extends Controller
{
    public $pageHeader;
    public $index_route = "admin.reporst.index";
    public $create_route = "admin.reporst.create";
    public $store_route = "admin.reporst.store";
    public $edit_route = "admin.reporst.edit";
    public $update_route = "admin.reporst.update";

    public function __construct()
    {
        $this->checkGuard();
        Paginator::useBootstrapFive();
        $this->pageHeader = [
            'title' => "Costs",
            'sub_title' => "",
            'plural_name' => "reporst",
            'singular_name' => "Cost",
            'index_route' => $this->index_route,
            'create_route' => $this->create_route,
            'store_route' => $this->store_route,
            'edit_route' => $this->edit_route,
            'update_route' => $this->update_route,
            'base_url' => url('admin/reporst'),

        ];
    }

    public function collections()
    {
        $this->checkOwnPermission('admins.index');
        $data['pageHeader'] = [
            'title' => "Collections",
            'sub_title' => "",
            'plural_name' => "collections",
            'singular_name' => "Collection",
            'base_url' => url('admin/collections'),

        ];
        $data['datas'] = Invoice::orderBy('id', 'desc')->paginate(20);
        return view('backend.pages.reports.collections',$data);
    }
    public function references()
    {
        $this->checkOwnPermission('admins.index');
        $data['pageHeader'] = [
            'title' => "References",
            'sub_title' => "",
            'plural_name' => "references",
            'singular_name' => "Reference",
            'base_url' => url('admin/references'),

        ];
        $data['datas'] = Invoice::orderBy('id', 'desc')->paginate(20);
        return view('backend.pages.reports.references',$data);
    }
}
