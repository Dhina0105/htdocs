<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $appointments = Appointment::orderBy('appointment_date','desc')->orderBy('appointment_time','desc')->get();

        return view('admin.dashboard',compact('appointments'));
    }
}
