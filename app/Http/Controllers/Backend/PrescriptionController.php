<?php

namespace App\Http\Controllers\Backend;

use App\Helper\RedirectHelper;
use App\Http\Controllers\Controller;
use App\Models\Prescription;
use App\Models\Drug;
use App\Models\Reefer;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class PrescriptionController extends Controller
{
    public $pageHeader;
    public $store_route = "admin.prescriptions.store";
    public $update_route = "admin.prescriptions.update";

    public function __construct()
    {
        $this->checkGuard();
        $this->pageHeader = [
            'title' => "Prescriptions",
            'store_route' => $this->store_route,
            'update_route' => $this->update_route,
        ];
    }

    public function index()
    {
        $pageHeader = [
            'title' => 'Prescriptions',
            'create_route' => 'admin.prescriptions.create',
            'store_route' => 'admin.prescriptions.store',
            'update_route' => 'admin.prescriptions.update',
        ];

        $prescriptions = Prescription::all();

        return view('backend.pages.prescriptions.index', compact('pageHeader', 'prescriptions'));
    }

    public function create()
    {
        $this->checkOwnPermission('prescriptions.create');

        $data['pageHeader'] = $this->pageHeader;
        $data['reefers'] = Reefer::where('branch_id', auth()->user()->branch_id)
            ->where('type', Reefer::$typeArray[0])
            ->get(['id', 'name']);

        return view('backend.pages.prescriptions.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            // 'reefer_id' => 'required|exists:doctors,id', // Comment this out for now
            'reefer_id' => 'required',
            'investigation' => 'nullable|string',
            'diagnosis' => 'nullable|string',

        ]);

        try {
//            return $request;
            $row = new Prescription();
                $row->branch_id = auth()->user()->branch_id;
                $row->reefer_id = $request->reefer_id;
                $row->investigation = $request->investigation;
                $row->diagnosis = $request->diagnosis;
                $row->save();

            if ($request->drug_name) {
                foreach ($request->drug_name as $index => $name) {
                    $prescription = new Drug();
                    $prescription->prescription_id  =$row->id;
                        $prescription->name = $request->drug_name[$index];
                        $prescription->rule = $request->drug_rule[$index];
                        $prescription->time = $request->drug_time[$index];
                        $prescription->note = $request->drug_note[$index];
                        $prescription->duration = $request->drug_duration[$index];
                    $prescription->save();
                }
            }

            return RedirectHelper::routeSuccess('admin.prescriptions.index', '<strong>Success!</strong> Prescription created successfully!');
        } catch (\Exception $e) {
            return RedirectHelper::backWithInputFromException($e);
        }
    }

    public function show($id)
    {
        $this->checkOwnPermission('prescriptions.show');

        $data['prescription'] = Prescription::with('drugs', 'doctor')->findOrFail($id);
        $data['pageHeader'] = $this->pageHeader;

        return view('backend.pages.prescriptions.show', $data);
    }

    public function edit($id)
    {
        $this->checkOwnPermission('prescriptions.edit');

        $data['prescription'] = Prescription::with('drugs')->findOrFail($id);
        $data['reefers'] = Reefer::where('branch_id', auth()->user()->branch_id)
            ->where('type', Reefer::$typeArray[0])
            ->get(['id', 'name']);
        $data['pageHeader'] = $this->pageHeader;

        return view('backend.pages.prescriptions.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $this->checkOwnPermission('prescriptions.edit');

        $request->validate([
            'reefer_id' => 'required|exists:doctors,id',
            'investigation' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'drug_name' => 'required|array',
            'drug_name.*' => 'required|string',
        ]);

        try {
            $prescription = Prescription::findOrFail($id);
            $prescription->reefer_id = $request->reefer_id;
            $prescription->investigation = $request->investigation;
            $prescription->diagnosis = $request->diagnosis;
            $prescription->save();

            Drug::where('prescription_id', $prescription->id)->delete();

            foreach ($request->drug_name as $index => $name) {
                Drug::create([
                    'prescription_id' => $prescription->id,
                    'name' => $name,
                    'dosage' => $request->drug_rule[$index] ?? '',
                    'frequency' => $request->drug_time[$index] ?? '',
                    'duration' => '',
                    'instructions' => $request->drug_note[$index] ?? '',
                ]);
            }

            return RedirectHelper::routeSuccess('admin.prescriptions.index', '<strong>Success!</strong> Prescription updated successfully!');
        } catch (QueryException $e) {
            return RedirectHelper::backWithInputFromException($e);
        }
    }

    public function destroy($id)
    {
        $this->checkOwnPermission('prescriptions.delete');

        try {
            $prescription = Prescription::findOrFail($id);
            $prescription->delete();

            return RedirectHelper::routeSuccess('admin.prescriptions.index', '<strong>Success!</strong> Prescription deleted successfully!');
        } catch (\Exception $e) {
            return RedirectHelper::backWithInputFromException($e);
        }
    }
}
