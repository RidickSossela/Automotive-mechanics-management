<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Employee;
use Illuminate\Http\Request;

class ServiceOrderController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = ServiceOrder::with('customer', 'vehicle', 'employee');

        if ($request->filled('code')) {
            $query->where('code', 'like', "%{$request->get('code')}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        $orders = $query->paginate(15)->withQueryString();
        return view('service_orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::all();
        $vehicles = Vehicle::all();
        $employees = Employee::all();
        return view('service_orders.create_header', compact('customers', 'vehicles', 'employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|unique:service_orders,code',
            'observation' => 'nullable|string',
            'scheduledDate' => 'nullable|date',
            'getReadyDate' => 'nullable|date',
            'checkoutDate' => 'nullable|date',
            'status' => 'required|string',
            'value' => 'required|integer',
            'discount' => 'required|integer',
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'employee_id' => 'nullable|exists:employees,id',
        ]);

        $order = ServiceOrder::create($data);
        return redirect()->route('service-orders.show', $order);
    }

    public function show(ServiceOrder $serviceOrder)
    {
        // $serviceOrder->load('customer', 'vehicle', 'employee', 'services');
        return view('service_orders.show', ['order' => $serviceOrder]);
    }

    public function edit(ServiceOrder $serviceOrder)
    {
        $customers = Customer::all();
        $vehicles = Vehicle::all();
        $employees = Employee::all();
        return view('service_orders.edit', compact('serviceOrder', 'customers', 'vehicles', 'employees'));
    }

    public function update(Request $request, ServiceOrder $serviceOrder)
    {
        $data = $request->validate([
            'code' => 'required|string|unique:service_orders,code,' . $serviceOrder->id,
            'observation' => 'nullable|string',
            'scheduledDate' => 'nullable|date',
            'getReadyDate' => 'nullable|date',
            'checkoutDate' => 'nullable|date',
            'status' => 'required|string',
            'value' => 'required|integer',
            'discount' => 'required|integer',
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'employee_id' => 'nullable|exists:employees,id',
        ]);

        $serviceOrder->update($data);
        return redirect()->route('service-orders.show', $serviceOrder);
    }

    public function destroy(ServiceOrder $serviceOrder)
    {
        $serviceOrder->delete();
        return redirect()->route('service-orders.index');
    }
}
