<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MonitoringApprovalController extends Controller
{
    public function index()
    {
        return view('sppd.monitoring_approval.index');
    }
}
