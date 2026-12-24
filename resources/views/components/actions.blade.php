@props(['edit', 'destroy', 'name'])

<div class="d-flex gap-2">
    <a href="{{ $edit }}" class="btn btn-warning btn-sm" aria-label="Edit {{ $name }}">Edit</a>
    <form action="{{ $destroy }}" method="POST" data-name="{{ $name }}" onsubmit="return confirm('Delete ' + this.dataset.name + '?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger btn-sm" aria-label="Delete {{ $name }}">Delete</button>
    </form>
</div>
