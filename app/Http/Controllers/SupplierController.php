<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::withCount('equipements')->orderBy('name')->paginate(12);
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:150',
            'contact_name' => 'nullable|string|max:150',
            'phone'        => 'nullable|string|max:25',
            'email'        => 'nullable|email|max:150',
            'address'      => 'nullable|string|max:500',
        ]);
        $supplier = Supplier::create($validated);
        return redirect()->route('suppliers.index')
            ->with('success', "Fournisseur « {$supplier->name} » créé.");
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:150',
            'contact_name' => 'nullable|string|max:150',
            'phone'        => 'nullable|string|max:25',
            'email'        => 'nullable|email|max:150',
            'address'      => 'nullable|string|max:500',
            'is_active'    => 'nullable|boolean',
        ]);
        $validated['is_active'] = $request->has('is_active');
        $supplier->update($validated);
        return redirect()->route('suppliers.index')
            ->with('success', "Fournisseur « {$supplier->name} » mis à jour.");
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->equipements()->exists()) {
            return back()->with('error', 'Impossible de supprimer un fournisseur lié à des équipements.');
        }
        $name = $supplier->name;
        $supplier->delete();
        return redirect()->route('suppliers.index')
            ->with('success', "Fournisseur « {$name} » supprimé.");
    }
}
