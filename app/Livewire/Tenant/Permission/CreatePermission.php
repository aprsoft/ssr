<?php

namespace App\Livewire\Tenant\Permission;

use Illuminate\Validation\Rule;
use Livewire\Component;
use Spatie\Permission\Models\Permission;

class CreatePermission extends Component
{
    public string $permission = '';

    public function save()
    {
        \App\Support\Users\RoleAdministration::authorize('tenant');
        $permissionName = $this->createPermission();

        session()->flash(
            'success',
            sprintf(
                'El permiso "%s" fue creado correctamente.',
                $permissionName
            )
        );

        return redirect()->route('tenant.permissions.index');
    }

    public function saveAndCreateAnother()
    {
        \App\Support\Users\RoleAdministration::authorize('tenant');
        $permissionName = $this->createPermission();

        session()->flash(
            'success',
            sprintf(
                'El permiso "%s" fue creado correctamente. Puedes crear otro permiso.',
                $permissionName
            )
        );

        return redirect()->route('tenant.permissions.create');
    }

    private function createPermission(): string
    {
        $this->permission = trim($this->permission);

        $validated = $this->validate([
            'permission' => [
                'required',
                'string',
                'max:255',
                Rule::unique(
                    config('permission.table_names.permissions'),
                    'name'
                )->where(
                    fn ($query) => $query->where('guard_name', 'tenant')
                ),
            ],
        ], [
            'permission.required' => 'Debes ingresar el nombre del permiso.',
            'permission.unique' => 'Ya existe un permiso con ese nombre.',
        ]);

        $permission = Permission::create([
            'name' => $validated['permission'],
            'guard_name' => 'tenant',
        ]);

        return $permission->name;
    }

    public function render()
    {
        \App\Support\Users\RoleAdministration::authorize('tenant');
        return view(
            'livewire.central.permission.create-permission'
        );
    }
}