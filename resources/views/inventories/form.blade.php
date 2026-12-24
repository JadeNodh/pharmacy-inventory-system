@extends('layouts.app')
@section('title', $inventory->exists ? 'Edit Inventory Item' : 'Add Inventory Item')

@section('content')
    <div style="max-width: 560px">
        <h1 class="h2 mb-4">@yield('title')</h1>

        <form action="{{ $inventory->exists ? route('inventories.update', $inventory) : route('inventories.store') }}" method="POST">
            @csrf
            @if ($inventory->exists) @method('PUT') @endif

            <x-field name="item_name" label="Item name" :value="$inventory->item_name" maxlength="255" />
            <x-field name="item_code" label="Item code" :value="$inventory->item_code" maxlength="255" />
            <x-field name="supplier_name" label="Supplier" :value="$inventory->supplier_name" maxlength="255" />
            <x-field name="stock_quantity" label="Stock quantity" type="number" min="0" max="1000000" :value="$inventory->stock_quantity" />
            <x-field name="reorder_level" label="Reorder level" type="number" min="0" max="1000000" :value="$inventory->reorder_level" />
            <x-field name="purchase_price" label="Purchase price (LKR)" type="number" min="0" step="0.01" :value="$inventory->purchase_price" />

            <button class="btn btn-success">Save</button>
            <a href="{{ route('inventories.index') }}" class="btn btn-link">Cancel</a>
        </form>
    </div>
@endsection
