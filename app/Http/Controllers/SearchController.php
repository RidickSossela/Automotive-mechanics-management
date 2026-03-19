<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Employee;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function searchCustomers(Request $request)
    {
        $query = $request->get('query');
        $searchTerm = '%' . $query . '%';

        if (!$searchTerm) {
            return response()->json([]);
        }

        $results = Customer::select(
                'customers.id',
                'customers.person_id',
                'customers.company_id'
            )
            ->leftJoin('persons', 'customers.person_id', '=', 'persons.id')
            ->leftJoin('companies', 'customers.company_id', '=', 'companies.id')
            ->where(function ($queryBuilder) use ($searchTerm) {
                $queryBuilder->where('persons.firstName', 'like', $searchTerm);
                $queryBuilder->orWhere('companies.name', 'like', $searchTerm);
            })
            ->limit(10)
            ->get();

        $formattedResults = $results->map(function ($item) {
            return [
                'name' => $item->getDisplayName(),
                'id' => $item->id,
            ];
        });

        return response()->json($formattedResults);
    }

    public function searchEmployees(Request $request)
    {
        $query = $request->get('query');

        if (empty($query) || strlen($query) < 3) {
            return response()->json([]);
        }

        $employees = Employee::whereHas('person', function ($q) use ($query) {
                                $q->where('firstName', 'like', "%{$query}%")
                                  ->orWhere('lastName', 'like', "%{$query}%");
                            })
                            ->with('person')
                            ->get()
                            ->map(function ($employee) {
                                return [
                                    'id' => $employee->id,
                                    'name' => $employee->getName() . ' (' . $employee->role . ')',
                                ];
                            });

        return response()->json($employees);
    }
}