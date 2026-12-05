<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStaffRequest;
use App\Http\Requests\UpdateStaffRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index()
    {
        $staff = User::where('role', 'staff')->withCount('sales')->latest()->paginate(10);

        return view('admin.staff.index', compact('staff'));
    }

    public function create()
    {
        return view('admin.staff.create');
    }

    public function store(StoreStaffRequest $request)
    {
        $data = $request->validated();

        User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'staff',
        ]);

        return redirect()->route('admin.staff.index')->with('success', 'Staff add ho gaya.');
    }

    public function edit(User $staff)
    {
        abort_if($staff->role !== 'staff', 404);

        return view('admin.staff.edit', compact('staff'));
    }

    public function update(UpdateStaffRequest $request, User $staff)
    {
        abort_if($staff->role !== 'staff', 404);

        $data = $request->validated();

        $staff->name  = $data['name'];
        $staff->email = $data['email'];

        if (! empty($data['password'])) {
            $staff->password = Hash::make($data['password']);
        }

        $staff->save();

        return redirect()->route('admin.staff.index')->with('success', 'Staff update ho gaya.');
    }

    public function destroy(User $staff)
    {
        abort_if($staff->role !== 'staff', 404);

        if ($staff->sales()->exists()) {
            return back()->with('error', 'Is staff ki sales hain, delete nahi ho sakta.');
        }

        $staff->delete();

        return redirect()->route('admin.staff.index')->with('success', 'Staff delete ho gaya.');
    }
}