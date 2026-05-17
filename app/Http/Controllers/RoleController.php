<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware; 
use Illuminate\Routing\Controllers\Middleware;    
use Illuminate\Support\Facades\Auth;
class RoleController extends Controller 
{
   

    public function index(Request $request): View
    {
        $roles = Role::orderBy('id', 'DESC')->paginate(5);
        return view('roles.index', compact('roles'))
            ->with('i', ($request->input('page', 1) - 1) * 5);
    }

    public function create(): View
    {
        $permission = Permission::get();
        return view('roles.create', compact('permission'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'permission' => 'required',
        ]);

        $role = Role::create(['name' => $request->input('name')]);
        
        $permissions = array_map('intval', $request->input('permission'));
        $role->syncPermissions($permissions);

        return redirect()->route('roles.index')
            ->with('success', 'تم إضافة الصلاحية بنجاح');
    }

    public function show(int $id): View
    {
        $role = Role::findOrFail($id);
      if ($role->name === 'owner' && !Auth::user()->hasRole('owner')) {
        abort(403, 'لا يمكنك عرض بيانات السوبر أدمن.');
    }
        $rolePermissions = Permission::join("role_has_permissions", "role_has_permissions.permission_id", "=", "permissions.id")
            ->where("role_has_permissions.role_id", $id)
            ->get();

        return view('roles.show', compact('role', 'rolePermissions'));
    }

    public function edit(int $id): View
    {
        $role = Role::findOrFail($id);
       if ($role->name === 'owner' && !Auth::user()->hasRole('owner')) {
        abort(403, 'لا يمكنك عرض بيانات السوبر أدمن.');
    }
        $permission = Permission::get();
        $rolePermissions = DB::table("role_has_permissions")
            ->where("role_has_permissions.role_id", $id)
            ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
            ->all();

        return view('roles.edit', compact('role', 'permission', 'rolePermissions'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
            'permission' => 'required',
        ]);

        $role = Role::findOrFail($id);
        $role->name = $request->input('name');
        $role->save();

        $permissions = array_map('intval', $request->input('permission'));
        $role->syncPermissions($permissions);

        return redirect()->route('roles.index')
            ->with('success', 'تم تحديث الصلاحية بنجاح');
    }

    public function destroy(int $id): RedirectResponse
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'تم حذف الصلاحية بنجاح');
    }
}