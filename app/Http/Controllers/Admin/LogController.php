<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;

class LogController extends Controller
{
    public function index()
    {
        return view('admin.logs', ['logs' => AdminActivityLog::with('admin')->latest('created_at')->paginate(30)]);
    }
}
