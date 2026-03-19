<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Customer;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Vehicle::with('customer');

        if ($request->filled('plate')) {
            $query->where('plate', 'like', "%{$request->get('plate')}%");
        }

        $vehicles = $query->paginate(15)->withQueryString();
        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $customerId = request()->get('owner');
        if ($customerId) {
            $customer = Customer::findOrFail($customerId);
            $customers = collect([$customer]);
        } else {
            $customers = Customer::all();
            $customer = null;
        }
        return view('vehicles.create', compact('customers', 'customer'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'owner_id' => 'required|exists:customers,id',
            'plate' => 'required|string|max:10|unique:vehicles,plate',
            'brand' => 'required|string|max:20',
            'model' => 'required|string|max:20',
            'color' => 'required|string|max:20',
            'year' => 'required|integer',
        ]);

        $vehicle = Vehicle::create($data);
        return redirect()->route('vehicles.show', $vehicle);
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load('customer', 'serviceOrders');
        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        $customers = Customer::all();
        return view('vehicles.edit', compact('vehicle', 'customers'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'owner_id' => 'required|exists:customers,id',
            'plate' => 'required|string|max:10|unique:vehicles,plate,' . $vehicle->id,
            'brand' => 'required|string|max:20',
            'model' => 'required|string|max:20',
            'color' => 'required|string|max:20',
            'year' => 'required|integer',
        ]);

        $vehicle->update($data);
        return redirect()->route('vehicles.show', $vehicle);
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('vehicles.index');
    }

    public function byCustomer(Customer $customer)
    {
        return response()->json($customer->vehicles()->select('id', 'plate', 'brand', 'model')->get());
    }
}
