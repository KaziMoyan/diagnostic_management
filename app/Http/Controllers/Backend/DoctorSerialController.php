<?php

namespace App\Http\Controllers\Backend;

use App\Helper\RedirectHelper;
use App\Http\Controllers\Controller;
use App\Models\DoctorSerial;
use App\Models\Reefer;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;

class DoctorSerialController extends Controller
{
    public $pageHeader;
    public $index_route = "admin.doctor_serials.index";
    public $create_route = "admin.doctor_serials.create";
    public $store_route = "admin.doctor_serials.store";
    public $edit_route = "admin.doctor_serials.edit";
    public $update_route = "admin.doctor_serials.update";

    public function __construct()
    {
        $this->checkGuard();
        Paginator::useBootstrapFive();
        $this->pageHeader = [
            'title' => "Invoices",
            'sub_title' => "",
            'plural_name' => "doctor_serials",
            'singular_name' => "DoctorSerial",
            'index_route' => $this->index_route,
            'create_route' => $this->create_route,
            'store_route' => $this->store_route,
            'edit_route' => $this->edit_route,
            'update_route' => $this->update_route,
            'base_url' => url('admin/dictor-serials'),

        ];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->checkOwnPermission('doctor_serials.index');
        $data['pageHeader'] = $this->pageHeader;
        $data['datas'] = DoctorSerial::where('branch_id', auth()->user()->branch_id)
            ->orderBy('id', 'DESC')->paginate(10);
        return view('backend.pages.doctor_serials.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->checkOwnPermission('doctor_serials.create');
        $data['pageHeader'] = $this->pageHeader;
        $data['reefers'] = Reefer::where('branch_id',auth()->user()->branch_id)->get();

        return view('backend.pages.doctor_serials.create', $data);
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
        $this->checkOwnPermission('doctor_serials.create');
        $rules = [
            'reefer_id' => 'required',
            'room_no' => 'required',
            'patient_name' => 'required',
        ];
        $request->validate($rules);
        try {
            $row = new DoctorSerial();
            $row->branch_id = auth()->user()->branch_id;
            $row->reefer_id = $request->reefer_id;
            $row->patient_name = $request->patient_name;
            $row->patient_age_year = $request->patient_age_year;
            $row->patient_phone = $request->patient_phone;
            $row->patient_email = $request->patient_email;
            $row->patient_gender = $request->patient_gender;
            $row->patient_blood_group = $request->patient_blood_group;
            $row->patient_address = $request->patient_address;
            $row->serial_number = self::generateSerialNumber($request->room_no);
            $row->room_no = $request->room_no;
            $row->amount = $request->amount;
            $row->date = $request->date;
            $row->status = $request->status;

            if ($row->save()) {
                return RedirectHelper::routeSuccess($this->index_route, '<strong>Congratulations!!!</strong> DoctorSerial Created Successfully');

            } else {
                return RedirectHelper::backWithInput();
            }
        } catch (QueryException $e) {
            return $e;
            return RedirectHelper::backWithInputFromException();
        }

    }
    public function generateSerialNumber($room)
    {
        $currentDate = Carbon::now('Asia/Dhaka')->toDateString();

        // Get the latest invoice for the current date and the user's branch
        $latestInvoice = DoctorSerial::where('branch_id', auth()->user()->branch_id)
            ->where('room_no',$room)
            ->whereDate('date', $currentDate) // Filter by today's date
            ->latest('serial_number')
            ->first();

        if ($latestInvoice) {
            $invoiceNumber = $latestInvoice->serial_number + 1; // Simple increment
        } else {
            $invoiceNumber = 1;
        }

        return $invoiceNumber;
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
        $this->checkOwnPermission('doctor_serials.edit');
        $data['pageHeader'] = $this->pageHeader;
        if($data['edited'] = DoctorSerial::where('branch_id', auth()->user()->branch_id)
            ->find($id)) {
        return view('backend.pages.doctor_serials.edit', $data);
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
        $this->checkOwnPermission('doctor_serials.edit');

            $request->validate([
                'reefer_id' => 'required',
                'room_no' => 'required|max:10',
                'patient_name' => 'required|max:200',
            ]);
            try {
                if($row = DoctorSerial::where('branch_id', auth()->user()->branch_id)
                    ->find($id)){
                    $row->reefer_id = $request->reefer_id;
                    $row->patient_name = $request->patient_name;
                    $row->patient_age_year = $request->patient_age_year;
                    $row->patient_phone = $request->patient_phone;
                    $row->patient_email = $request->patient_email;
                    $row->patient_gender = $request->patient_gender;
                    $row->patient_blood_group = $request->patient_blood_group;
                    $row->patient_address = $request->patient_address;
                    $row->room_no = $request->room_no;
                    $row->amount = $request->amount;
                    $row->date = $request->date;
                    $row->status = $request->status;

                if ($row->save()) {
                    return RedirectHelper::routeSuccess($this->index_route, '<strong>Congratulations!!!</strong> DoctorSerial Created Successfully');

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
        $this->checkOwnPermission('doctor_serials.delete');
        $deleteData = DoctorSerial::where('branch_id', auth()->user()->branch_id)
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
