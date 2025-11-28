<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Sample users data
function getUsers() {
    return [
        (object)[
            'id' => 1,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'bio' => 'Full-stack developer passionate about Laravel.',
            'active' => true,
            'age' => 28
        ],
        (object)[
            'id' => 2,
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'bio' => 'UI/UX designer and frontend specialist.',
            'active' => true,
            'age' => 25
        ],
        (object)[
            'id' => 3,
            'name' => 'Bob Johnson',
            'email' => 'bob@example.com',
            'bio' => null,
            'active' => false,
            'age' => 32
        ],
    ];
}

Route::get('/', function () {
    return redirect('/users');
});

Route::get('/users', function () {
    $users = getUsers();
    return view('users.index', compact('users'));
});

Route::get('/users/{id}', function ($id) {
    $users = getUsers();
    $user = collect($users)->firstWhere('id', (int)$id);
    
    if (!$user) {
        abort(404);
    }
    
    return view('users.show', compact('user'));
});