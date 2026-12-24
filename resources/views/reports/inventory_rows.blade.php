<x-table :rows="$inventories" :headings="['Name', 'Code', 'Supplier', '#Stock', '#Reorder level', '#Purchase price (LKR)']" :empty="$empty">
    @foreach ($inventories as $item)
        <tr>
            <td>{{ $item->item_name }}</td>
            <td>{{ $item->item_code }}</td>
            <td>{{ $item->supplier_name }}</td>
            <td class="text-end">{{ number_format($item->stock_quantity) }}</td>
            <td class="text-end">{{ number_format($item->reorder_level) }}</td>
            <td class="text-end">{{ number_format($item->purchase_price, 2) }}</td>
        </tr>
    @endforeach
</x-table>
