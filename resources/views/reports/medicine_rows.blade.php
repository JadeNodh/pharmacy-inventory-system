<x-table :rows="$medicines" :headings="['Name', 'Batch', 'Expiry', '#Quantity', '#Unit price (LKR)']" :empty="$empty">
    @foreach ($medicines as $medicine)
        <tr>
            <td>{{ $medicine->medicine_name }}</td>
            <td>{{ $medicine->batch_number }}</td>
            <td class="text-nowrap">{{ $medicine->expiry_date->format('j M Y') }} @include('medicines.expiry')</td>
            <td class="text-end">{{ number_format($medicine->quantity) }}</td>
            <td class="text-end">{{ number_format($medicine->unit_price, 2) }}</td>
        </tr>
    @endforeach
</x-table>
