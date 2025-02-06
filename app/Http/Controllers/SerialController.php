<?php

namespace App\Http\Controllers;

use App\Models\DoctorSerial;
use Illuminate\Http\Request;

class SerialController extends Controller
{
    public function index($branchId)
    {
        return view('index',compact('branchId'));
    }

    public function serialLists($branchId)
    {
        // Fetching all 'Pending' users and ordering by serial number
        $serials = DoctorSerial::where('branch_id', $branchId)
            ->where('status', 'Pending')
            ->orderBy('serial_number')
            ->get(['serial_number', 'room_no', 'status']);

        // Grouping the serials by room number and limiting to 10 users per room
        $groupedByRoom = $serials->groupBy('room_no')->map(function ($group) {
            return $group->take(10); // Limit each room to 10 users
        });

        // Format the grouped data with the limited users per room
        $groupedData = [];
        foreach ($groupedByRoom as $room => $users) {
            $groupedData[] = [
                'room' => $room,
                'users' => $users
            ];
        }

        return response()->json($groupedData);
    }

}
