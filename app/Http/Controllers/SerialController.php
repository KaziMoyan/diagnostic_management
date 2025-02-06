<?php

namespace App\Http\Controllers;

use App\Models\DoctorSerial;
use App\Models\SerialTrigger;
use Illuminate\Http\Request;

class SerialController extends Controller
{
    public function index($branchId)
    {
        return view('index',compact('branchId'));
    }

    public function serialLists($branchId)
    {
        $serials = DoctorSerial::where('branch_id', $branchId)
            ->where('status', 'Pending')  // Only fetch users with status 'Pending'
            ->orderBy('room_no')          // Order by room number
            ->orderBy('serial_number')    // Order by serial number
            ->get(['id','serial_number', 'room_no', 'status'])
            ->toArray();  // ✅ Ensure it returns an array

        // Group the serials by room number and limit to 2 per room
        $groupedSerials = collect($serials)
            ->groupBy('room_no')
            ->map(function ($roomSerials) {
                return $roomSerials->take(2);  // Limit to 2 users per room
            })
            ->toArray();

        // Ensure the response is in valid JSON format
        return response()->json($groupedSerials);
    }


    public function checkTrigger($branchId)
    {
        // Fetch the first record that matches the branchId
        $data = SerialTrigger::where('branch_id', $branchId)->first();

        // If no record found, create a new one
        if (!$data) {
            $data = new SerialTrigger();
            $data->branch_id = $branchId;
            $data->status = 0; // Default status, assuming 0 is the initial state
            $data->save();
            return response()->json(['trigger' => 0]); // Return the initial state
        }

        // Store the current status before updating it
        $status = $data->status;

        // Toggle the status
        $data->status = 0;

        // Save the updated status back to the database
        $data->save();

        // Return the response with the previous status (before the change)
        return response()->json(['trigger' => $status]);
    }






}
