<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->get('q'));
        $staff = Staff::query()
            ->when($q !== '', function ($query) use ($q) {
                $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';
                $query->where(function ($q2) use ($like) {
                    $q2->where('first_name', 'like', $like)
                        ->orWhere('last_name', 'like', $like)
                        ->orWhere('national_id', 'like', $like)
                        ->orWhere('phone', 'like', $like)
                        ->orWhere('duty', 'like', $like);
                });
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.staff.index', compact('staff', 'q'));
    }

    public function create(): View
    {
        return view('admin.staff.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'national_id' => ['required', 'digits:11', Rule::unique('staff', 'national_id')],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'duty' => ['required', 'string', 'max:255'],
            // user fields (optional)
            'user_email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')],
            'user_username' => ['nullable', 'string', 'max:255', Rule::unique('users', 'username')],
            'user_password' => ['nullable', 'string', 'min:6'],
        ]);

        $staff = Staff::create($data);

        // Optional user creation
        if ($request->filled('user_email') || $request->filled('user_username')) {
            $roleId = Role::where('name', 'technician')->value('id') ?? 2; // fallback
            $user = User::create([
                'name' => $staff->full_name,
                'email' => $request->input('user_email'),
                'username' => $request->input('user_username'),
                'password' => $request->filled('user_password') ? Hash::make($request->input('user_password')) : Hash::make('password'),
                'role_id' => $roleId,
            ]);

            $staff->update(['user_id' => $user->id]);
        }

        return redirect()->route('admin.staff.index')->with('success', 'Personel eklendi.');
    }

    public function edit(Staff $staff): View
    {
        return view('admin.staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'national_id' => ['nullable', 'digits:11', Rule::unique('staff', 'national_id')->ignore($staff->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'duty' => ['required', 'string', 'max:255'],
            // user fields (optional)
            'user_email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff->user_id)],
            'user_username' => ['nullable', 'string', 'max:255', Rule::unique('users', 'username')->ignore($staff->user_id)],
            'user_password' => ['nullable', 'string', 'min:6'],
        ]);

        $staff->update($data);

        // Create or update linked user account
        if ($request->filled('user_email') || $request->filled('user_username') || $request->filled('user_password')) {
            if ($staff->user_id) {
                $user = User::find($staff->user_id);
                if ($user) {
                    $user->name = $staff->full_name;
                    if ($request->filled('user_email')) $user->email = $request->input('user_email');
                    if ($request->filled('user_username')) $user->username = $request->input('user_username');
                    if ($request->filled('user_password')) $user->password = Hash::make($request->input('user_password'));
                    $user->save();
                }
            } else {
                $roleId = Role::where('name', 'technician')->value('id') ?? 2;
                $user = User::create([
                    'name' => $staff->full_name,
                    'email' => $request->input('user_email'),
                    'username' => $request->input('user_username'),
                    'password' => $request->filled('user_password') ? Hash::make($request->input('user_password')) : Hash::make('password'),
                    'role_id' => $roleId,
                ]);
                $staff->update(['user_id' => $user->id]);
            }
        }

        return redirect()->route('admin.staff.index')->with('success', 'Personel güncellendi.');
    }

    public function destroy(Staff $staff): RedirectResponse
    {
        $staff->delete();
        return redirect()->route('admin.staff.index')->with('success', 'Personel silindi.');
    }
}

