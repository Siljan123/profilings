<?php

namespace App\Http\Controllers;

use App\Models\HouseHold;
use Illuminate\Http\Request;

class HouseHoldController extends Controller
{
    //
    public function index(Request $request)
    {
        $search = $request->input('search');

        $households = \App\Models\Household::query()
            ->when($search, function ($query, $search) {
                $query->where('household_no', 'like', "%{$search}%")
                    ->orWhere('household_head', 'like', "%{$search}%")
                    ->orWhere('purok', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString(); // keep search term in pagination links

        return view('households.index', compact('households', 'search'));
    }

    public function bulkPrint(Request $request)
    {
        $ids = (array) $request->input('ids'); // ✅ force array

        if (empty($ids)) {
            return redirect()->route('households.index')
                ->with('error', 'No households selected.');
        }

        $households = Household::whereIn('id', $ids)
            ->with('residents')
            ->get();

        return view('households.print', compact('households'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'household_no' => 'required|unique:house_holds',
            'household_head' => 'nullable|string|max:255',
            'purok' => 'required|string|max:255',
            'address' => 'required|string',
            'house_ownership' => 'required|string|in:Owned,Rented,Shared,Informal Settler',
            'house_type' => 'required|string|in:Concrete,Semi-Concrete,Light Materials',
            'electricity' => 'nullable|boolean',
            'monthly_income' => 'nullable|numeric|min:0',
            'livelihood' => 'nullable|string|max:255',
            'beneficiaries' => 'nullable|json',
            'disaster_risk' => 'nullable|json',
        ]);

        HouseHold::create($request->all());

        return redirect()->route('households.index')
            ->with('success', 'Household created successfully.');
    }

    public function update(Request $request, HouseHold $household)
    {
        $request->validate([
            'household_no' => 'required|string|max:255|unique:house_holds,household_no,'.$household->id,
            'household_head' => 'nullable|string|max:255',
            'purok' => 'required|string|max:255',
            'address' => 'required|string',
            'house_ownership' => 'required|string|in:Owned,Rented,Shared,Informal Settler',
            'house_type' => 'required|string|in:Concrete,Semi-Concrete,Light Materials',
            'electricity' => 'nullable|boolean',
            'monthly_income' => 'nullable|numeric|min:0',
            'livelihood' => 'nullable|string|max:255',
            'beneficiaries' => 'nullable|json',
            'disaster_risk' => 'nullable|json',
        ]);

        $household->update($request->all());

        return redirect()->route('households.index')
            ->with('success', 'Household updated successfully.');
    }

    public function destroy(HouseHold $household)
    {
        $household->delete();

        return redirect()->route('households.index')
            ->with('success', 'Household deleted successfully.');
    }
}
