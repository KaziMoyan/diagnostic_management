<?php

namespace App\Http\Controllers;

use App\Models\DoctorRoom;
use App\Models\DoctorSerial;
use App\Models\SerialTrigger;
use Illuminate\Http\Request;

class SerialController extends Controller
{
    public function index($reeferId,$branchId)
    {
        return view('index',compact('reeferId','branchId'));
    }

    public function serialLists($reeferId,$branchId)
    {
        // Get the latest one from status 1
        $latestOne = DoctorSerial::where('branch_id', $branchId)
            ->where('status', DoctorSerial::$statusArray[1]) // Status 1
            ->where('reefer_id', $reeferId)
            ->orderBy('serial_number', 'DESC')
            ->first();


        // Get the next 9 from status 0 (Ascending order)
        $remainingNine = DoctorSerial::where('branch_id', $branchId)
            ->where('status', DoctorSerial::$statusArray[0]) // Status 0
            ->where('reefer_id', $reeferId)
            ->orderBy('serial_number', 'ASC')
            ->limit(9)
            ->get();

        // Combine both results
        $serials = collect($latestOne ? [$latestOne] : [])->merge($remainingNine);

        // Fetch available room
        $availableRoom = DoctorRoom::where('branch_id', $branchId)
            ->where('reefer_id', $reeferId)
            ->first(['room_no']);

        return response()->json([
            'serials' => $serials,
            'available_room' => $availableRoom->room_no
        ]);
    }


public function updateSerialStatus(Request $request)
{

    $serial = DoctorSerial::find($request->id);
    if (!$serial) {
        return response()->json(['message' => 'Serial not found'], 404);
    }

    $serial->status = $request->status;
    $serial->save();

    return response()->json(['message' => 'Status updated successfully']);
}





}
