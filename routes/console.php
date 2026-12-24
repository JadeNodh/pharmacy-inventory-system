<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

// There is no sign-up page, because only staff should get in
Artisan::command('staff:add', function () {
    $account = [
        'name' => $this->ask('Name'),
        'email' => $this->ask('Email'),
        'password' => $this->secret('Password, at least 8 characters'),
    ];

    $check = Validator::make($account, [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:8'],
    ]);
    if ($check->fails()) {
        $this->error($check->errors()->first());

        return 1;
    }

    User::create($account);
    $this->info("{$account['name']} can now log in.");
})->purpose('Add a staff account');
