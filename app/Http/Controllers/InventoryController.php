<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(): View
    {
        $inventories = Inventory::orderBy('item_name')->paginate(25);

        return view('inventories.index', compact('inventories'));
    }

    public function create(): View
    {
        return view('inventories.form', ['inventory' => new Inventory]);
    }

    public function store(Request $request): RedirectResponse
    {
        Inventory::create($this->validated($request));

        return redirect()->route('inventories.index')->with('success', 'Item added.');
    }

    public function edit(Inventory $inventory): View
    {
        return view('inventories.form', compact('inventory'));
    }

    public function update(Request $request, Inventory $inventory): RedirectResponse
    {
        $inventory->update($this->validated($request, $inventory));

        return redirect()->route('inventories.index')->with('success', 'Item updated.');
    }

    public function destroy(Inventory $inventory): RedirectResponse
    {
        $inventory->delete();

        return redirect()->route('inventories.index')->with('success', 'Item deleted.');
    }

    private function validated(Request $request, ?Inventory $inventory = null): array
    {
        return $request->validate([
            'item_name' => ['required', 'string', 'max:255'],
            'item_code' => ['required', 'string', 'max:255', Rule::unique('inventories')->ignore($inventory)],
            'supplier_name' => ['required', 'string', 'max:255'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'reorder_level' => ['required', 'integer', 'min:0', 'max:1000000'],
            'purchase_price' => ['required', 'decimal:0,2', 'min:0', 'max:99999999.99'],
        ], [
            'item_code.unique' => 'Another item already has that code.',
        ]);
    }
}
