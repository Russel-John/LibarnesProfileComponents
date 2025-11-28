<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Sample data - replace with DB query in real app
        $users = collect([
            (object)[
                'id' => 1,
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'bio' => 'Laravel enthusiast and developer',
                'active' => true
            ],
            (object)[
                'id' => 2,
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'bio' => null,
                'active' => true
            ],
            (object)[
                'id' => 3,
                'name' => 'Bob Johnson',
                'email' => 'bob@example.com',
                'bio' => 'Full-stack developer',
                'active' => false
            ]
        ]);

        return view('users.index', compact('users'));
    }

    public function show($id)
    {
        // Sample data - replace with DB query
        $user = (object)[
            'id' => $id,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'bio' => 'Laravel enthusiast and developer',
            'active' => true,
            'birthdate' => '1990-05-15',
            'skills' => ['PHP', 'Laravel', 'Vue.js']
        ];

        return view('users.show', compact('user'));
    }
}