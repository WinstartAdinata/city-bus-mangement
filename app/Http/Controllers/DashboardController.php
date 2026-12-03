<?php

namespace App\Http\Controllers;

use App\Services\Dashboard\GetDashboardDataService;

class DashboardController extends Controller
{
    public function index(GetDashboardDataService $service)
    {
        $dashboard = $service->execute();

        return view('dashboard.index', compact('dashboard'));
    }
}
