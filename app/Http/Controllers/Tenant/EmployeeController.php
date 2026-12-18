<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Requests\UpdateUserRequest;
use Spatie\Permission\Models\Role;
use App\Models\Tenant\Employee;
use App\Models\Tenant\User;
use Illuminate\Support\Facades\Gate;


class EmployeeController extends Controller
{
   
    public function index()
    {
        Gate::forUser(auth('tenant')->user())->authorize('viewAny', User::class);
        return view('tenant.employees.index',['title'=>'Empleados']);
    }

    public function create()
    {
        Gate::forUser(auth('tenant')->user())->authorize('create', User::class);
        return view('tenant.employees.create',['title'=>'Crear Empleado']);
    }

    public function show(Employee $employee)
    {
        Gate::forUser(auth('tenant')->user())->authorize('viewAny', User::class);
        return view('tenant.employees.shos',['title'=>'Mostrar Empleado']);
    }
  
    public function edit(Employee $employee)
    
    {
        Gate::forUser(auth('tenant')->user())->authorize('manage', $employee->user()->withTrashed()->firstOrFail());
        $roles = Role::query()->where('guard_name', 'tenant')->get();
        return  view('tenant.employees.edit',['title'=>'Editar Empleado', 'roles'=>$roles]);
    }
   
}
