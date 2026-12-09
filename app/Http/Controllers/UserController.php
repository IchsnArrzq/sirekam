<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class UserController extends ModuleController
{
    protected static function module(): string
    {
        return 'user';
    }

    public function index(): View
    {
        return view('modules.user.index');
    }

    public function create(): View
    {
        return view('modules.user.create');
    }

    public function show(User $user): View
    {
        return view('modules.user.show', ['user' => $user->load('roles')]);
    }

    public function edit(User $user): View
    {
        return view('modules.user.edit', ['user' => $user]);
    }
}
