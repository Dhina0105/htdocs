<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;

class AppointmentController extends Controller
{
     public function store(Request $request){
        $request->validate([
            'name'=> 'required|string',
            'phone' => 'required|string',
            'service' => 'required|string',
            'counselor'=>'required|string',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
        ]);

        Appointment::create($request->all());

        return back()->with('success',"Your counseling appointment has been booked successfully");
     }
}
