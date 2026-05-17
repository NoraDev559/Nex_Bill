<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class UserController extends Controller 

{

    public function index(Request $request): View
    {
        $data = User::orderBy('id', 'DESC')->paginate(5);
        return view('users.show_users', compact('data'))
            ->with('i', ($request->input('page', 1) - 1) * 5);
    }

    public function create(): View
    {
        $roles = Role::pluck('name', 'name')->all();
        return view('users.Add_user', compact('roles'));
    }

   public function store(Request $request): RedirectResponse
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|same:confirm-password',
        'roles_name' => 'required'
    ]);
    if (in_array('owner', (array)$request->roles_name) ) {
            abort(403, 'غير مصرح لك بتعيين هذا الدور.');
        }

    $input = $request->all();
    $input['password'] = Hash::make($input['password']);
    $input['Status'] = 'مفعل';

   
    if (is_array($request->roles_name)) {
        $input['roles_name'] = implode(',', $request->roles_name);
    }

    $user = User::create($input);

  
    $user->assignRole($request->input('roles_name'));

    return redirect()->route('users.index')
        ->with('Add', 'تم إضافة المستخدم بنجاح');
}

    public function show(int $id): View
    {
        $user = User::findOrFail($id);
          if ($user->hasRole('owner') && !Auth::user()->hasRole('owner')) {
            abort(403, 'لا يمكنك تعديل بيانات السوبر أدمن.');
        }
        if ($user->hasRole('owner') && !Auth::user()->hasRole('owner')) {
            abort(403);
        }
        return view('users.show', compact('user'));
    }

    public function edit(int $id): View
    {
        $user = User::findOrFail($id);
if ($user->hasRole('owner') && !Auth::user()->hasRole('owner')) {
            abort(403, 'لا يمكنك تعديل بيانات السوبر أدمن.');
        }
        $user = User::findOrFail($id);
        $roles = Role::pluck('name', 'name')->all();
        $userRole = $user->roles->pluck('name', 'name')->all();

        return view('users.edit', compact('user', 'roles', 'userRole'));
    }

    public function update(Request $request, int $id): RedirectResponse
{
       if (in_array('owner', (array)$request->roles_name) ) {
            abort(403, 'غير مصرح لك بتعيين هذا الدور.');
        }
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email,' . $id,
        'password' => 'nullable|same:confirm-password',
        'roles_name' => 'required'
    ]);

    $input = $request->all();
    if (!empty($input['password'])) {
        $input['password'] = Hash::make($input['password']);
    } else {
        $input = Arr::except($input, ['password']);
    }

    if (is_array($request->roles_name)) {
        $input['roles_name'] = implode(',', $request->roles_name);
    }
    $user = User::findOrFail($id);
    $user->update($input);

    DB::table('model_has_roles')->where('model_id', $id)->delete();
    
    $user->assignRole($request->input('roles_name'));

    return redirect()->route('users.index')
        ->with('edit', 'تم تحديث معلومات المستخدم بنجاح');
}

    public function destroy(Request $request): RedirectResponse
    {
        if ($user->hasRole('owner') ) {
            abort(403, 'لا يمكن حذف السوبر أدمن للنظام.');
        }
        User::findOrFail($request->user_id)->delete();
        return redirect()->route('users.index')
            ->with('delete', 'تم حذف المستخدم بنجاح');
    }
}