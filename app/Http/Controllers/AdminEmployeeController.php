<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminEmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    // Show form to create new employee user
    public function create()
    {
        return view('admin.employees.create');
    }

    // Handle POST request to store new employee user
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'mobile' => ['required', 'string', 'max:12', 'regex:/^\d+$/', 'unique:users,mobile'],
            'role' => 'required|in:admin,employee',
            'password' => 'required|string|confirmed|min:8',
            'shift_notes' => 'nullable|string|max:1000',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'role' => $request->role,
            'password' => Hash::make($request->password),
            'shift_notes' => $request->shift_notes,
        ]);

        return redirect()->route('admin.employees.create')->with('success', 'Đã thêm nhân viên thành công! Hãy tiếp tục thêm nhân viên khác.');
    }

    // List all employee users
    public function index(Request $request)
    {
        $query = User::whereIn('role', ['admin', 'employee']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('mobile', 'like', '%' . $search . '%');
        }

        $employees = $query->get();
        return view('admin.employees.index', compact('employees'));
    }

    // Show form to edit employee
    public function edit(User $employee)
    {
        return view('admin.employees.edit', compact('employee'));
    }

    // Handle PUT request to update employee
    public function update(Request $request, User $employee)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $employee->_id,
            'mobile' => ['required', 'string', 'max:12', 'regex:/^\d+$/', 'unique:users,mobile,' . $employee->_id],
            'role' => 'required|in:admin,employee',
            'shift_notes' => 'nullable|string|max:1000',
        ]);

        $employee->update([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'role' => $request->role,
            'shift_notes' => $request->shift_notes,
        ]);

        return redirect()->route('admin.employees.index')->with('success', 'Cập nhật nhân viên thành công!');
    }

    // Delete an employee user
    public function destroy(User $employee)
    {
        if ($employee->id === auth()->id()) {
            return redirect()->route('admin.employees.index')->withErrors('You cannot delete your own account.');
        }
        if (in_array($employee->role, ['admin', 'employee'])) {
            $employee->delete();
            return redirect()->route('admin.employees.index')->with('success', 'User deleted successfully.');
        }
        return redirect()->route('admin.employees.index')->withErrors('User is not staff.');
    }
}
