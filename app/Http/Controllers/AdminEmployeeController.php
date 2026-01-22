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
            'password' => 'required|string|confirmed|min:8',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'is_employee' => true,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.employees.create')->with('success', 'Đã thêm nhân viên thành công! Hãy tiếp tục thêm nhân viên khác.');
    }

    // List all employee users
    public function index(Request $request)
    {
        $query = User::where('is_employee', true);
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('mobile', 'like', '%' . $search . '%');
        }
        
        $employees = $query->get();
        return view('admin.employees.index', compact('employees'));
    }

    // Delete an employee user
    public function destroy(User $employee)
    {
        if ($employee->id === auth()->id()) {
            return redirect()->route('admin.employees.index')->withErrors('You cannot delete your own account.');
        }
        if ($employee->is_employee) {
            $employee->delete();
            return redirect()->route('admin.employees.index')->with('success', 'Employee user deleted successfully.');
        }
        return redirect()->route('admin.employees.index')->withErrors('User is not an employee.');
    }
}
