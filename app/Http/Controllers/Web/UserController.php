<?php

namespace App\Http\Controllers\Web;

use App\Helpers\ImageManger;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Models\{Admin, Country, User, ModelHasRole};
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\{Hash, Session};
use App\Http\Requests\User\{StoreUserRequest, UpdateUserRequest, ProfileRequest};


class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = Admin::where('id', '!=', 1)->latest();
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }
        $admins = $query->paginate(10);
        return view('admin.pages.users.index', compact('admins'));
    }



    public function create()
    {

        $roles = Role::select(['id', 'name'])->get();
        return view('admin.pages.users.create', compact('roles'));
    }


    public function store(StoreUserRequest $request)
    {
        $request->validated();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imageManager = new ImageManger();
            $imagePath = $imageManager->uploadImage('admins', $request->file('image'));
        }

        $admin = Admin::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'image'    => $imagePath,
        ]);

        if ($request->role_id) {
            $role = Role::findOrFail($request->role_id);
            $admin->assignRole($role->name);
        }

        Session::flash('message', ['type' => 'success', 'text' => __('Admin created successfully')]);
        return redirect()->route('admin.pages.users.index')->with('Add', 'Assistants created successfully!');
    }


    public function edit(Admin $user)
    {
        if ($user->id == 1) {
            return redirect()->route('admin.pages.users.index')
                ->with('Error', __('لا يمكن تعديل بيانات الادمن'));
        }

        $roles = Role::select(['id', 'name'])->get();
        return view('admin.pages.users.edit', compact('user', 'roles'));
    }


    public function update(UpdateUserRequest $updateUserRequest, Admin $user)
    {
        $data = $updateUserRequest->validated();

        $data['password'] = $updateUserRequest->password ? Hash::make($updateUserRequest->password) : $user->password;

        if ($updateUserRequest->hasFile('image')) {
            $imageManager = new ImageManger();
            $data['image'] = $imageManager->uploadImage('admins', $updateUserRequest->file('image'));

            if ($user->image && file_exists(public_path($user->image))) {
                unlink(public_path($user->image));
            }
        } else {
            $data['image'] = $user->image;
        }

        $user->update($data);

        if ($updateUserRequest->role_id) {
            $role = Role::findOrFail($updateUserRequest->role_id);
            $user->syncRoles([$role->name]);
        } else {
            $user->roles()->detach();
        }

        Session::flash('message', ['type' => 'success', 'text' => __('User updated successfully')]);
        return redirect()->route('admin.pages.users.index')->with('edit', 'User updated successfully!');
    }


    public function destroy($id)
    {
        if ($id == 1) {
            return redirect()->route('admin.pages.users.index')->with('Error', __('لا يمكن حذف الادمن'));
        }
        $user = Admin::findOrFail($id);
        if ($user->hasRole('admin')) {
            return redirect()->back()->with('Error', 'لا يمكن حذف مستخدم Admin.');
        }
        $user->delete();
        return redirect()->back()->with('delete', 'تم حذف المستخدم بنجاح.');
    }
}
