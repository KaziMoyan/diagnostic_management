<?php

namespace App\Http\Controllers\Backend;

use App\Helper\RedirectHelper;
use App\Http\Controllers\Controller;
use App\Models\DoctorSerial;
use App\Models\Reefer;
use App\Models\Setting;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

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
            'title' => "Doctor Serials",
            'sub_title' => "",
            'plural_name' => "doctor_serials",
            'singular_name' => "DoctorSerial",
            'index_route' => $this->index_route,
            'create_route' => $this->create_route,
            'store_route' => $this->store_route,
            'edit_route' => $this->edit_route,
            'update_route' => $this->update_route,
            'base_url' => url('admin/doctor-serials'),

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
        $reefer_id = \request()->query('reefer_id');
        $data['pageHeader'] = $this->pageHeader;
        $data['reefers'] = Reefer::where('branch_id', auth()->user()->branch_id)
            ->where('type',Reefer::$typeArray[0])->get(['id','name']);
        $query = DoctorSerial::where('branch_id', auth()->user()->branch_id)
            ->where('reefer_id', $reefer_id);
        if (request()->input('date') != null){
        $date = request()->input('date');
        $query->whereDate('date', $date);
        }else{
            $date = now()->setTimezone('Asia/Dhaka')->toDateString();
        $query->whereDate('date', $date);
        }

        $query->orderBy('serial_number', 'ASC');
        if (request()->input('export')=='pdf'){
            $data['datas'] = $query->get();
            return view('backend.pages.doctor_serials.pdf-serial', $data);
        }else{
            $data['datas'] = $query->paginate(20);
        }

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
        $data['reefers'] = Reefer::where('branch_id',auth()->user()->branch_id)
            ->where('type',Reefer::$typeArray[0])->get();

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

        $this->checkOwnPermission('doctor_serials.create');
        $rules = [
            'reefer_id' => 'required',
            'patient_name' => 'required',
            'patient_phone' => ['required', 'regex:/^01[0-9]{9}$/'],
        ];
        $request->validate($rules);
        $dr = Reefer::find($request->reefer_id);
        if($dr->office_time == null){
            return RedirectHelper::backWithInputFromException('<strong>Sorry!!! </strong> Office Time Required Update from Doctor.');
        }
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
            $row->serial_number = $request->serial_number;  //self::generateSerialNumber($request->reefer_id);
            $row->amount = $request->amount;
            $row->date = $request->date;
            $row->remarks = $request->remarks;
            $row->status = DoctorSerial::$statusArray[0];

            if ($row->save()) {
                if(Setting::get('doctors_appointment')=='Yes') {
                    $startTime = Carbon::parse($dr->office_time);
                    $serial = $row->serial_number;
                    $minutesToAdd = ($serial - 1) * 3;
                    $approxTime = $startTime->copy()->addMinutes($minutesToAdd);
                    $message = "হাই $request->patient_name, $dr->name দেখবেন " . $approxTime->format('h:i A') . ". ১৫মি আগে আসুন। " . Setting::get('phone_two');
                    smsSent(auth()->user()->branch_id, $request->patient_phone, $message);
                }
                return RedirectHelper::routeSuccess($this->index_route, '<strong>Congratulations!!!</strong> DoctorSerial Created Successfully');

            } else {
                return RedirectHelper::backWithInput();
            }
        } catch (QueryException $e) {
            return $e;
            return RedirectHelper::backWithInputFromException();
        }

    }
    public function generateSerialNumber($reeferId)
    {
        $currentDate = Carbon::now('Asia/Dhaka')->toDateString();
        $latestSerial = DoctorSerial::where('branch_id', auth()->user()->branch_id)
            ->where('reefer_id', $reeferId)
            ->whereDate('date', $currentDate)
            ->latest('created_at')
            ->first();

//        dd($latestSerial);
        if ($latestSerial) {
            $serial = (int) $latestSerial->serial_number + 1;
        } else {
            $serial = 1;
        }
//        dd($serial);
        return $serial;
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


    $data['edited'] = DoctorSerial::where('branch_id', auth()->user()->branch_id)
        ->find($id);


    $data['reefers'] = Reefer::where('branch_id', auth()->user()->branch_id)
        ->get();

    $data['pageHeader'] = $this->pageHeader;


    if ($data['edited']) {
        return view('backend.pages.doctor_serials.edit', $data);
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
        $this->checkOwnPermission('doctor_serials.edit');

        $request->validate([
            'reefer_id' => 'required',
            'patient_name' => 'required|max:200',
            'date' => 'required|date',
        ]);

        try {

            $doctorSerial = DoctorSerial::where('branch_id', auth()->user()->branch_id)
                ->findOrFail($id);


            $doctorSerial->reefer_id = $request->reefer_id;
            $doctorSerial->patient_name = $request->patient_name;
            $doctorSerial->patient_age_year = $request->patient_age_year;
            $doctorSerial->patient_phone = $request->patient_phone;
            $doctorSerial->patient_email = $request->patient_email;
            $doctorSerial->patient_gender = $request->patient_gender;
            $doctorSerial->patient_blood_group = $request->patient_blood_group;
            $doctorSerial->patient_address = $request->patient_address;
            $doctorSerial->amount = $request->amount;
            $doctorSerial->date = $request->date;
            $doctorSerial->remarks = $request->remarks;
            $doctorSerial->status = $request->status;


            $doctorSerial->save();


            return RedirectHelper::routeSuccess($this->index_route, '<strong>Congratulations!!!</strong> Doctor Serial updated successfully.');

        } catch (QueryException $e) {

            \Log::error('Update failed: ' . $e->getMessage());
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


    public function print(Request $request)
    {

        $reefer_id = $request->get('reefer_id');
        $date = $request->get('date');


        $serials = DoctorSerial::where('branch_id', auth()->user()->branch_id)
            ->when($reefer_id, function ($query) use ($reefer_id) {
                return $query->where('reefer_id', $reefer_id);
            })
            ->when($date, function ($query) use ($date) {
                return $query->whereDate('date', $date);
            })
            ->get();

            return $pdf->stream('doctor_serials.pdf');

    }








}
