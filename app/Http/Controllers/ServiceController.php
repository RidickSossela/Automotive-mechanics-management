<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceOrder;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Service::with('products');

        if ($request->filled('code')) {
            $query->where('code', 'like', "%{$request->get('code')}%");
        }

        // if ($request->has('template')) {
        //     if ($request->get('template') == '1') $query->whereNull('service_template_id');
        //     if ($request->get('template') == '0') $query->whereNotNull('service_template_id');
        // }

        $services = $query->paginate(15)->withQueryString();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        $orders = ServiceOrder::all();
        // $templates = Service::whereNull('service_template_id')->get();
        return view('services.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|unique:services,code',
            'description' => 'required|string|max:255',
            'startDateTime' => 'nullable|date',
            'endDateTime' => 'nullable|date',
            'status' => 'required|string',
            'value' => 'required|integer',
            'discount' => 'required|integer',
            'service_order_id' => 'nullable|exists:service_orders,id',
            // 'service_template_id' => 'nullable|exists:services,id',
        ]);

        $service = Service::create($data);
        return redirect()->route('services.show', $service);
    }

    public function show(Service $service)
    {
        // $service->load('products', 'serviceOrder');
        return view('services.show', compact('service'));
    }

    public function edit(Service $service)
    {
        $orders = ServiceOrder::all();
        // $templates = Service::whereNull('service_template_id')->get();
        return view('services.edit', compact('service', 'orders'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'code' => 'required|string|unique:services,code,' . $service->id,
            'description' => 'required|string|max:255',
            'startDateTime' => 'nullable|date',
            'endDateTime' => 'nullable|date',
            'status' => 'required|string',
            'value' => 'required|integer',
            'discount' => 'required|integer',
            'service_order_id' => 'required|exists:service_orders,id',
            'service_template_id' => 'nullable|exists:services,id',
        ]);

        $service->update($data);
        return redirect()->route('services.show', $service);
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index');
    }
}
