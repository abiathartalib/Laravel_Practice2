<?php

namespace App\Http\Controllers;

use App\Models\RiceMenu;
use Illuminate\Http\Request;

class RiceMenuController extends Controller
{
    // Show all rice items
    public function index()
    {
        $riceMenus = RiceMenu::all();
        return view('rice.index', compact('riceMenus'));
    }

    // Show form to add new rice
    public function create()
    {
        return view('rice.create');
    }

    // Save new rice to database
    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required',
            'price_per_kg' => 'required|numeric',
            'stock'        => 'required|integer',
            'description'  => 'nullable',
        ]);

        RiceMenu::create($request->all());
        return redirect()->route('rice.index')
                         ->with('success', 'Rice item added successfully!');
    }

    // Show form to edit rice
    public function edit(RiceMenu $riceMenu)
    {
        return view('rice.edit', compact('riceMenu'));
    }

    // Update rice in database
    public function update(Request $request, RiceMenu $riceMenu)
    {
        $request->validate([
            'name'         => 'required',
            'price_per_kg' => 'required|numeric',
            'stock'        => 'required|integer',
            'description'  => 'nullable',
        ]);

        $riceMenu->update($request->all());
        return redirect()->route('rice.index')
                         ->with('success', 'Rice item updated successfully!');
    }

    // Delete rice from database
    public function destroy(RiceMenu $riceMenu)
    {
        $riceMenu->delete();
        return redirect()->route('rice.index')
                         ->with('success', 'Rice item deleted successfully!');
    }
}