<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function registerUser(Request $request)
    {
        $datauser = new User();

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'proses validasi gagal',
                'data' => $validator->errors(),
            ], 401);
        }

        $datauser->name = $request->name;
        $datauser->email = $request->email;
        $datauser->password = Hash::make($request->password);
        $datauser->save();

        return response()->json([
            'status' => true,
            'message' => 'proses registrasi berhasil',
        ], 200);
    }

    public function loginUser(Request $request)
    {
        $rules = [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'proses login gagal',
                'data' => $validator->errors(),
            ], 401);
        }

        // cek login
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'status' => false,
                'message' => 'Login gagal, periksa email dan password Anda',
            ], 401);
        }

        // ambil user
        $datauser = User::where('email', $request->email)->first();

        $role = Role::join('user_role', 'user_role.role_id', '=', 'roles.id')
            ->join('users', 'users.id', '=', 'user_role.user_id')
            ->where('users.id', $datauser->id) // mengambil role user berdasarkan id user
            ->pluck('roles.role_name')->toArray(); 

        if (empty($role)) {
            $role = ['*'];
        }
        
        return response()->json([
            'status' => true,
            'message' => 'Login berhasil',
            'token' => $datauser->createToken('api-product', $role)->plainTextToken, // membuat token untuk user
        ], 200);
    }
}
