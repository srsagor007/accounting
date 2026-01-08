<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClinicalSession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        //
    }

    public function index()
    {

        $user = auth()->user();

        $date = date('Y-m-d');

        return view('dashboard.index');

    }
}
