<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\ServiceOrder;
use App\Models\Service;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $counts = [
            'customers' => Customer::count(),
            'vehicles' => Vehicle::count(),
            'orders' => ServiceOrder::count(),
            'services' => Service::count(),
            'products' => Product::count(),
        ];

        return view('dashboard.index', compact('counts'));
    }
}
