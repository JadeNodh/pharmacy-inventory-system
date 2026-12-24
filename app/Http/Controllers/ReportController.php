<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function medicines(): View
    {
        return view('reports.medicines', ['medicines' => Medicine::orderBy('medicine_name')->orderBy('expiry_date')->get()]);
    }

    public function expiry(): View
    {
        return view('reports.expiry', ['medicines' => Medicine::expiring()->orderBy('expiry_date')->get()]);
    }

    public function lowStock(): View
    {
        return view('reports.low_stock', [
            'medicines' => Medicine::lowStock()->orderBy('quantity')->get(),
            'inventories' => Inventory::lowStock()->orderBy('item_name')->get(),
        ]);
    }

    public function inventory(): View
    {
        return view('reports.inventory', ['inventories' => Inventory::orderBy('item_name')->get()]);
    }

    public function search(Request $request): View
    {
        $text = $request->string('search')->trim()->toString();

        return view('reports.search', [
            'text' => $text,
            'medicines' => $text === '' ? collect() : Medicine::search($text)->orderBy('medicine_name')->get(),
            'inventories' => $text === '' ? collect() : Inventory::search($text)->orderBy('item_name')->get(),
        ]);
    }
}
