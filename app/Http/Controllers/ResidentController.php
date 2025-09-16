<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;

class ResidentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $residents = Resident::with('houseHold')
            ->when($search, function ($query, $search) {
                $query->where('firstname', 'like', "%{$search}%")
                    ->orWhere('lastname', 'like', "%{$search}%")
                    ->orWhere('alias', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();

        return view('residents.index', compact('residents', 'search'));
    }

    public function bulkPrint(Request $request)
    {
        $ids = $request->input('ids', []);
        $residents = Resident::whereIn('id', $ids)->with('houseHold')->get();
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return redirect()->route('residents.index')->with('error', 'No residents selected.');
        }

        $residents = Resident::whereIn('id', $ids)->with('houseHold')->get();

        return view('residents.print', compact('residents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'firstname' => 'required',
            'lastname' => 'required',
            'birthday' => 'required|date',
            'age' => 'required|integer',
            'gender' => 'required',
            'civil_status' => 'required',
        ]);

        Resident::create($request->all());

        return redirect()->route('residents.index')
            ->with('success', 'Resident created successfully.');
    }

    public function update(Request $request, Resident $resident)
    {
        $request->validate([
            'firstname' => 'required',
            'lastname' => 'required',
            'birthday' => 'required|date',
            'age' => 'required|integer',
            'gender' => 'required',
            'civil_status' => 'required',
        ]);

        $resident->update($request->all());

        return redirect()->route('residents.index')
            ->with('success', 'Resident updated successfully.');
    }

    public function destroy(Resident $resident)
    {
        $resident->delete();

        return redirect()->route('residents.index')
            ->with('success', 'Resident deleted successfully.');
    }
}
