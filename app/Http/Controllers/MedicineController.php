<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MedicineController extends Controller
{
    public function index(): View
    {
        $medicines = Medicine::orderBy('medicine_name')->orderBy('expiry_date')->paginate(25);

        return view('medicines.index', compact('medicines'));
    }

    public function create(): View
    {
        return view('medicines.form', ['medicine' => new Medicine]);
    }

    public function store(Request $request): RedirectResponse
    {
        Medicine::create($this->validated($request));

        return redirect()->route('medicines.index')->with('success', 'Medicine added.');
    }

    public function edit(Medicine $medicine): View
    {
        return view('medicines.form', compact('medicine'));
    }

    public function update(Request $request, Medicine $medicine): RedirectResponse
    {
        $medicine->update($this->validated($request, $medicine));

        return redirect()->route('medicines.index')->with('success', 'Medicine updated.');
    }

    public function destroy(Medicine $medicine): RedirectResponse
    {
        $medicine->delete();

        return redirect()->route('medicines.index')->with('success', 'Medicine deleted.');
    }

    private function validated(Request $request, ?Medicine $medicine = null): array
    {
        return $request->validate([
            'medicine_name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            // Two makers can use the same batch number, but not for one medicine
            'batch_number' => ['required', 'string', 'max:255', Rule::unique('medicines')
                ->where('medicine_name', $request->input('medicine_name'))->ignore($medicine)],
            'expiry_date' => ['required', 'date_format:Y-m-d'],
            'quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'unit_price' => ['required', 'decimal:0,2', 'min:0', 'max:99999999.99'],
        ], [
            'batch_number.unique' => 'This medicine already has that batch number.',
        ]);
    }
}
