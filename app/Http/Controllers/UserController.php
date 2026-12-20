<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function user_list()
    {
        $users = User::all();

        return view('users.user_list', compact('users'));
    }

    public function user_add(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->validate([
                'name'       => 'required|string|max:255',                
                'email' => 'required|email|max:255|unique:users,email',
                'admin_type' => 'required|in:Super Admin,Common Admin',
                'password'   => 'required|string|min:8',
            ]);

            $data['password'] = Hash::make($data['password']);

            DB::transaction(function () use ($data) {
                $user = User::create($data);

                // The ID exists only after the insert, so copy it now
                $user->admin_id = $user->id;
                $user->save();
            });

            return redirect('/users');
        }

        return view('users.user_add');
    }

    public function user_edit(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($request->isMethod('post')) {
            $data = $request->validate([
                'name'       => 'required|string|max:255',
                'email'      => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
                'admin_type' => 'required|in:Super Admin,Common Admin',
            ]);

            $user->fill($data);
            $user->admin_id = $user->id;
            $user->save();

            return redirect('/users');
        }

        return view('users.user_edit', compact('user'));
    }

    public function user_delete($id)
    {
        User::findOrFail($id)->delete();

        return redirect('/users');
    }
}