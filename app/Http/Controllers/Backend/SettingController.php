<?php

namespace App\Http\Controllers\Backend;

use App\Helper\RedirectHelper;
use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Admin;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Pagination\Paginator;

class SettingController extends Controller
{
    public $pageHeader;
    public $index_route = "admin.settings.index";
    public $create_route = "admin.settings.create";
    public $store_route = "admin.settings.store";
    public $edit_route = "admin.settings.edit";
    public $update_route = "admin.settings.update";

    public function __construct()
    {
        $this->checkGuard();
        Paginator::useBootstrapFive();
        $this->pageHeader = [
            'title' => "Accounts",
            'sub_title' => "",
            'plural_name' => "settings",
            'singular_name' => "Account",
            'index_route' => $this->edit_route,
            'create_route' => $this->edit_route,
            'store_route' => $this->store_route,
            'edit_route' => $this->edit_route,
            'update_route' => $this->update_route,
            'base_url' => url('admin/settings'),

        ];
    }


    public function edit(Request $request): View
    {
        $this->checkOwnPermission('settings.edit');
        $data['pageHeader'] = $this->pageHeader;
        $data['edited'] = Admin::find(auth()->id());
        return view('backend.pages.settings.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $this->checkOwnPermission('settings.edit');
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(Admin::class)->ignore(auth()->id())],
        ];
        if ($request->has('old_password')) {
            $rules [] = ['password' => 'required|min:8|confirmed'];
        }
        $request->validate($rules);
        try {
            $row = Admin::find($id);
            $row->name = $request->name;
            $row->username = $request->username;
            $row->email = $request->email;
            if ($request->has('old_password')) {
                if (Hash::make($request->old_password) == auth()->user()->password) {
                    $row->password = Hash::make($request->password);
                } else {
                    return RedirectHelper::routeWarningWithParams($this->edit_route, '<strong>Sorry!!!</strong> Edit not create',[auth()->id()]);

                }
            }
            if ($row->save()) {
                return RedirectHelper::backWithInput();
            } else {
                return RedirectHelper::backWithInput();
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
        $this->checkOwnPermission('settings.delete');
        $deleteData = Account::find($id);

        if (!is_null($deleteData)) {
            if ($deleteData->delete()) {
                return response()->json(['status' => 200]);
            } else {
                return response()->json(['status' => 422]);
            }
        }
    }
}
