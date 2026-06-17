<?php

namespace App\Http\Controllers;

use App\Models\ActionLog;
use Illuminate\Http\Request;

class ActionLogController extends Controller
{
    public function index()
    {
        $logs = ActionLog::with(['user', 'subject'])->latest()->paginate(15);
        return view('activity-logs.index', compact('logs'));
    }
}
