@props(['headings', 'rows', 'empty'])

{{-- A heading that starts with # sits over a column of numbers --}}
@if (count($rows))
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    @foreach ($headings as $heading)
                        <th scope="col" @class(['text-end' => str_starts_with($heading, '#')])>{{ ltrim($heading, '#') }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>{{ $slot }}</tbody>
        </table>
    </div>
@else
    <p class="text-secondary">{{ $empty }}</p>
@endif
