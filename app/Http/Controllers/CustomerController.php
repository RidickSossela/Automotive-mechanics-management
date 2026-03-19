<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Person;
use Illuminate\Http\Request;

class CustomerController extends Controller
    {
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Customer::query();

        if ($request->filled('q')) {
            $q = $request->get('q');

            $query->where(function($query) use ($q) {
                $query->whereHas('person', function ($qPerson) use ($q) {
                    $qPerson->where('firstName', 'like', "%{$q}%")
                            ->orWhere('lastName', 'like', "%{$q}%");
                });

                $query->orWhereHas('company', function ($qCompany) use ($q) {
                    $qCompany->where('name', 'like', "%{$q}%")
                            ->orWhere('nationalId', 'like', "%{$q}%");
                });
            });
        }

        $customers = $query->with('person', 'company')->get();

        $customers = $query->paginate(15)->withQueryString();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        $companies = \App\Models\Company::all();
        return view('customers.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $type = $request->get('type', 'person');

        if ($type === 'company') {
            $data = $request->validate([
                'company_id' => 'prohibited',
                'company.nationalId' => 'required|string|max:50',
                'company.name' => 'required|string|max:150',
            ]);

            $company = \App\Models\Company::where('nationalId', $data['company']['nationalId'])->first();
            if ($company) {
                $existing = Customer::where('company_id', $company->id)->first();
                if ($existing) {
                    return back()->withErrors(['company' => 'Empresa com este CNPJ/CPF já está associada a outro cliente.'])->withInput();
                }
                $companyId = $company->id;
            } else {
                $company = \App\Models\Company::create([
                    'nationalId' => $data['company']['nationalId'],
                    'name' => $data['company']['name'],
                ]);
                $companyId = $company->id;
            }

            $customer = Customer::create([
                'person_id' => null,
                'company_id' => $companyId,
            ]);
        } else {
            $data = $request->validate([
                'person.nationalId' => 'required|string|max:50',
                'person.firstName' => 'required|string|max:100',
                'person.lastName' => 'required|string|max:100',
            ]);
            $person = Person::create($data['person']);
            $customer = Customer::create([
                'person_id' => $person->id,
                'company_id' => null,
            ]);
        }

        return redirect()->route('customers.show', $customer);
    }

    public function show(Customer $customer)
    {
        $customer->load('person', 'company', 'vehicles', 'serviceOrders');
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $customer->load('person');
        $companies = \App\Models\Company::all();
        return view('customers.edit', compact('customer', 'companies'));
    }

    public function update(Request $request, Customer $customer)
    {
        $currentType = $customer->person_id ? 'person' : 'company';

        // If user attempted to change type, reject
        if ($request->filled('type') && $request->get('type') !== $currentType) {
            return back()->withErrors(['type' => 'Não é permitido alterar o tipo de cliente.'])->withInput();
        }

        if ($currentType === 'company') {
            // Validation rules for the company
            $data = $request->validate([
                'company_id' => 'prohibited',
                'company.nationalId' => 'required|string|max:50',
                'company.name' => 'required|string|max:150',
            ]);

            $company = $customer->company;
            if (!$company) {
                $company = \App\Models\Company::create([
                    'nationalId' => $data['company']['nationalId'],
                    'name' => $data['company']['name'],
                ]);
                $customer->company_id = $company->id;
                $customer->person_id = null;
                $customer->save();
            } else {
                if ($company->nationalId !== $data['company']['nationalId']) {
                    $other = \App\Models\Company::where('nationalId', $data['company']['nationalId'])->first();
                    if ($other && Customer::where('company_id', $other->id)->where('id', '!=', $customer->id)->exists()) {
                        return back()->withErrors(['company' => 'Outra empresa com este CNPJ/CPF está associada a um cliente diferente.'])->withInput();
                    }
                }

                $company->update([
                    'nationalId' => $data['company']['nationalId'],
                    'name' => $data['company']['name'],
                ]);
            }
        } else {
            // Validation rules for the person
            $data = $request->validate([
                'person.firstName' => 'required|string|max:100',
                'person.lastName' => 'required|string|max:100',
                'company' => 'prohibited',
                'company_id' => 'prohibited',
            ]);

            if ($customer->person) {
                $customer->person->update($data['person']);
            } else {
                $person = Person::create($data['person']);
                $customer->person_id = $person->id;
            }

            $customer->company_id = null;
            $customer->save();
        }

        return redirect()->route('customers.show', $customer);
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index');
    }
}
