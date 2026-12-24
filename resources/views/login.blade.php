@extends('layouts.app')
@section('title', 'Log in')

@section('content')
    <div class="mx-auto" style="max-width: 400px">
        <h1 class="h2 mb-4">Log in</h1>
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <x-field name="email" label="Email" type="email" autocomplete="username" autofocus />
            <x-field name="password" label="Password" type="password" autocomplete="current-password" />
            <button class="btn btn-primary w-100">Log in</button>
        </form>
    </div>
@endsection
