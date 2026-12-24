@extends('layouts.app')
@section('title', 'Inventory')

@section('content')
    <h1 class="h2">Inventory</h1>
    <a href="{{ route('inventories.create') }}" class="btn btn-primary my-3">Add Item</a>

    <x-table :rows="$inventories" :headings="['Name', 'Code', 'Supplier', '#Stock', '#Reorder level', '#Purchase price (LKR)', 'Actions']" empty="No items yet.">
        @foreach ($inventories as $item)
            <tr>
                <td>{{ $item->item_name }}</td>
                <td>{{ $item->item_code }}</td>
                <td>{{ $item->supplier_name }}</td>
                <td class="text-end text-nowrap">@if ($item->isLow()) <span class="badge text-bg-warning">Low</span> @endif {{ number_format($item->stock_quantity) }}</td>
                <td class="text-end">{{ number_format($item->reorder_level) }}</td>
                <td class="text-end">{{ number_format($item->purchase_price, 2) }}</td>
                <td><x-actions :edit="route('inventories.edit', $item)" :destroy="route('inventories.destroy', $item)" :name="$item->item_name" /></td>
            </tr>
        @endforeach
    </x-table>

    {{ $inventories->links() }}
@endsection
