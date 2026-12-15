<?php
namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

// Restore an archived user
public function restore(string $id)
{
    $user = User::onlyTrashed()->findOrFail($id);

    $user->restore();

    return redirect()
        ->route('users.archived')
        ->with('success', 'User restored successfully!');
}
    // Display all active users
    public function index()
    {
        $users = User::latest()->get();

        return view('users.index', compact('users'));
    }

    // Display archived users
public function archived()
{
    $users = User::onlyTrashed()->latest()->get();

    return view('users.archived', compact('users'));
}

    // Show the add user form
    public function create()
    {
        return view('users.create');
    }

    // Save a new user
    // Save a new user
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8',
        'status' => 'required|in:active,inactive',
    ]);

    $validated['password'] = Hash::make($validated['password']);

    User::create($validated);

    return redirect()
        ->route('users.index')
        ->with('success', 'User added successfully!');
}

    public function show(string $id)
    {
        //
    }

    
public function edit(string $id)
{
    $user = User::findOrFail($id);

    return view('users.edit', compact('user'));
}

public function update(Request $request, string $id)
{
    $user = User::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => [
            'required',
            'email',
            Rule::unique('users', 'email')->ignore($user->id),
        ],
        'password' => 'nullable|min:8',
        'status' => 'required|in:active,inactive',
    ]);

    if (empty($validated['password'])) {
        unset($validated['password']);
    } else {
        $validated['password'] = Hash::make($validated['password']);
    }

    $user->update($validated);

    return redirect()
        ->route('users.index')
        ->with('success', 'User updated successfully!');
}


    // Archive user (soft delete)
    public function destroy(string $id)
{
    $user = User::findOrFail($id);

    $user->delete();

    return redirect()
        ->route('users.index')
        ->with('success', 'User archived successfully!');
}
}
