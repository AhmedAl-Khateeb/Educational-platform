<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\{DB, Session};
use App\Http\Requests\Role\{RoleRequest, UpdateRoleRequest, PermissionRequest};
use Spatie\Permission\Models\Role;


class RoleController extends Controller
{

    public function index(Request $request)
    {
        $roles = Role::withCount('permissions')
            ->withCount('admins')
            ->paginate(10);
        return view('admin.pages.roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::where('guard_name', 'admin')->get();
        return view('admin.pages.roles.create', compact('permissions'));
    }

    public function store(RoleRequest $request, PermissionRequest $permissionRequest)
    {
        if ($request->select_all) {
            $permissions = json_decode($request->select_all);
        } else {
            $permissions = $permissionRequest->permission_name;
        }
        $role = Role::create($request->validated());
        $role->syncPermissions($permissions);
        Session::flash('message', ['type' => 'success', 'text' => __('dashboard.Role created successfully')]);
        return redirect()->route('admin.pages.roles.index')->with('Add', 'Role created successfully!');
    }

    public function edit($id)
    {
        if ($id == 1) {
            return redirect()->route('admin.pages.roles.index')->with('Error', __('dashboard.You cannot update the Admin role'));
        }
        $role = Role::findOrFail($id);
        $ids = $role->permissions->pluck('id')->toArray();
        $permissions = Permission::all();
        $permissionNum = $role->permissions->count();
        return view('admin.pages.roles.edit', compact('role', 'permissions', 'permissionNum', 'ids'));
    }

    public function update(UpdateRoleRequest $request, $id)
    {
        $role = Role::findOrFail($id);
        $permissions = $request->select_all
            ? json_decode($request->select_all)
            : $request->permission_name;
        $role->update(['name' => $request->name]);
        if ($permissions) {
            $role->syncPermissions($permissions);
        }
        Session::flash('message', [
            'type' => 'success',
            'text' => __('Role ":name" updated successfully.', ['name' => $role->name])
        ]);
        return redirect()->route('admin.pages.roles.index')->with('edit', 'Role updated successfully');
    }


    public function destroy($id)
    {
        if ($id == 1) {
            return redirect()->route('admin.pages.roles.index')->with('Error', __('dashboard.You cannot delete the Admin role'));
        }
        $role = Role::findOrFail($id);
        $role->delete();
        return redirect()->route('admin.pages.roles.index')->with('delete', '.Role deleted successfully');
    }
}
