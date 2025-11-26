<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use JWTAuth;

class authorise_controller extends Controller
{
    // Get the authenticated user
    public function me()
    {
        return response()->json(auth('api')->user());
    }

    public function users(Request $request) {
        $username = '%'.$request->search.'%';
        $name = '%'.$request->search.'%';
        $email = '%'.$request->search.'%';
        $company = '%'.$request->search.'%';
        $status = $request->search.'%';
        $role = $request->search.'%';

        $users = DB::table('users')
                ->orWhere('username', 'like', $username)
                ->orWhere('name', 'like', $name)
                ->orWhere('email', 'like', $email)
                ->orWhere('company', 'like', $company)
                ->orWhere('status', 'like', $status)
                ->orWhere('role', 'like', $role)
                ->orderBy('username')
                ->select('*')
                ->paginate(10);
        return $users;
    }

    public function codeMenu() {
        $menuCode = DB::table('lkp_menu')->select('menu_code as value', 'menu_name as name')->orderBy('menu_code', 'asc')->get();
        return $menuCode;
    }

    public function authMenu(Request $request) {
        $userMenu = DB::select('select b.user_id, a.menu_code as menu, a.menu_name as name, b.acc from lkp_menu a, user_auth_menus b where b.menu = a.menu_code order by b.user_id, a.menu_code');
        return $userMenu;
    }

    public function codeSubmenu() {
        $menuCode = DB::table('lkp_menu_sub')->select('menu_code as menu', 'sub_code as sub', 'sub_name as name')->orderBy('menu_code', 'asc')->orderBy('sub_id', 'asc')->get();
        return $menuCode;
    }

    public function authSubmenu(Request $request) {
        $authSub = DB::select('select b.id, b.user_id, b.menu, b.sub, a.sub_name as name, b.acc, b.new, b.edit, b.del from lkp_menu_sub a, user_auth_submenus b where b.menu = a.menu_code and b.sub = a.sub_code order by user_id, menu_code, sub_id');
        return $authSub;
    }

    public function addAuthMenu(Request $request) {
        foreach($request->menuList as $menu) {
            DB::table('user_auth_menus')
            ->insert([
                'user_id' => $request->user_id,
                'menu' => $menu,
                'acc' => 1
            ]);
        }
    }

    public function updAuthMenu(Request $request) {
        DB::table('user_auth_menus')
            ->where('user_id', $request->user_id)
            ->where('menu', $request->menu)
            ->update([
                'acc' => $request->acc
            ]);
    }

    public function addAuthSubmenu(Request $request) {
        foreach($request->subList as $sub) {
            $check = DB::table('user_auth_submenus')
                    ->where('user_id', $request->user_id)
                    ->where('menu', $sub['menu'])
                    ->where('sub', $sub['sub']); 

            if (!$check->count()) {
                DB::table('user_auth_submenus')
                ->insert([
                    'user_id' => $request->user_id,
                    'menu' => $sub['menu'],
                    'sub' => $sub['sub'], 
                    'acc' => $sub['acc'],
                    'new' => $sub['new'],
                    'edit' => $sub['edit'],
                    'del' => $sub['del']
                ]);
            }
        }
    }

    public function updAuthSubmenu(Request $request) {
        DB::table('user_auth_submenus')
        ->where('user_id', $request->user_id)
        ->where('menu', $request->menu)
        ->where('sub', $request->sub)
        ->update([
            'acc' => $request->acc,
            'new' => $request->new,
            'edit' => $request->edit,
            'del' => $request->del
        ]);
    } 

    public function authAccess() {
        $userId = Auth::user()->id;
        $authAcc = DB::select('exec dbo.usp_auth_accesses ?', [$userId]);
        return response()->json($authAcc);
    }

    public function authAction(Request $request) {
        $userId = Auth::user()->id;
        $authAction = DB::table('user_auth_submenus')
                        ->where('user_id', $userId)
                        ->where('sub', $request->submenu)
                        ->get();
        return $authAction;
    }

    public function update_auth_submenu(Request $request) 
    {
        if ($request->sublist) {
            foreach($request->sublist as $sub) {
                DB::table('user_auth_submenus')
                ->where('user_id', $request->user_id)
                ->where('menu', $sub['menu'])
                ->where('sub', $sub['sub'])
                ->update([
                    'acc' => $sub['acc'],
                    'new' => $sub['new'],
                    'edit' => $sub['edit'],
                    'del' => $sub['del']
                ]);
            }
        }   
    }

    public function reset_password(Request $request) {
        $user = User::find($request->user_id);

        $user->update([
            'password' => Hash::make($request->password)
        ]);
    }

    public function change_password(Request $request) 
    {
        $validations = request()->validate([
            'current_password' => 'required|string|min:4',
            'password' => 'required|string|min:4|confirmed',
            'password_confirmation' => 'required|string',
        ]);

        $email = Auth::user()->email;
        $userId = Auth::user()->id;
        $token = JWTAuth::attempt(['email' => $email, 'password' => $request->current_password]);

        if ($token) {
            $response = [
                'success' => true,
                'message' => 'change password completed',
                'token' => $token
            ];
        } else {
            $response = [
                'success' => false,
                'message' => 'Incorrect password'
            ];
        }
        return response()->json($response);
    }

    public function confirm_change_password(Request $request) 
    {
        $validations = request()->validate([
            'current_password' => 'required|string|min:4',
            'password' => 'required|string|min:4|confirmed',
            'password_confirmation' => 'required|string',
        ]);

        $email = Auth::user()->email;
        $userId = Auth::user()->id;
        $token = JWTAuth::attempt(['email' => $email, 'password' => $request->current_password]);

        if ($token) {

            $user = User::find($userId);
            $user->update([
                'password' => Hash::make($request->password)
            ]);

            $response = [
                'success' => true,
                'message' => 'change password completed',
                'token' => $token
            ];
        } else {
            $response = [
                'success' => false,
                'message' => 'Incorrect password'
            ];
        }
        return response()->json($response);
    }

    public function upddate_status_role(Request $request) 
    {
        DB::table('users')
        ->where('id', $request->id)
        ->update([
            'status' => $request->status,
            'role' => $request->role
        ]);
    }

    public function delete_user(Request $request) 
    {
        DB::table('users')
            ->where('id', $request->id)
            ->delete();
    }

    public function delete_submenu(Request $request) 
    {
        DB::table('user_auth_submenus')
            ->where('id', $request->id)
            ->delete();
    }

    public function update_profile(Request $request)
    {
        if ($request->hasFile('avatar')) {
            $check = DB::table('users')
                ->where('id', $request->id)
                ->first();

            // Delete old photo
            if ($check->avatar != "" && $check->avatar != null) {
                if (file_exists('assets/images/users/' . $check->avatar)) {
                    unlink('assets/images/users/' . $check->avatar);
                }
            }

            $filename = $request->id . '-' . time() . '.' . $request->avatar->getClientOriginalExtension();
            $request->avatar->move('assets/images/users/', $filename);

            DB::table('users')
                ->where('id', $request->id)
                ->update([
                    "avatar" => $filename,
                ]);
        }

        DB::table('users')
        ->where('id', $request->id)
        ->update([
            "name" => $request->name,
            "surname" => $request->surname,
            "company" => $request->company,
            "department" => $request->department,
            "position" => $request->position,
            "phone" => $request->phone,
            "office" => $request->office,
        ]);
    }

}
