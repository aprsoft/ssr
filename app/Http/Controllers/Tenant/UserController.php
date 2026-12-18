<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Requests\UpdateUserRequest;
use Spatie\Permission\Models\Role;
use App\Models\Tenant\User;
use Illuminate\Support\Facades\Gate;


class UserController extends Controller
{
   
    public function index()
    {
        Gate::forUser(auth('tenant')->user())->authorize('viewAny', User::class);
        return view('tenant.users.index',['title'=>'Usuarios']);
    }

    public function create()
    {
        Gate::forUser(auth('tenant')->user())->authorize('create', User::class);
        return view('tenant.users.create',['title'=>'Crear Usuario']);
    }

    public function show(User $user)
    {
        Gate::forUser(auth('tenant')->user())->authorize('view', $user);
        return view('tenant.users.shos',['title'=>'Mostrar Usuario']);
    }
  
    public function edit(User $user)
    
    {
        Gate::forUser(auth('tenant')->user())->authorize('manage', $user);
        $roles = Role::query()->where('guard_name', 'tenant')->get();
        return  view('tenant.users.edit',['title'=>'Editar Usuario', 'roles'=>$roles]);
    }
   
}
