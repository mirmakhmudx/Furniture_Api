<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $user = User::whereEmail($request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }
        return $this->success('',['token' => $user->createToken($request->email)->plainTextToken,] );
    }


    public function user(Request $request)
    {
        $user = $request->user()->load([
            'settings.setting',
            'settings.value',
        ]);

        return new UserResource($user);
    }


    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return $this->success('logged out successfully');
    }


    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        $role = Role::firstOrCreate([
            'name' => 'customer',
            'guard_name' => 'sanctum'
        ]);
        $user->assignRole($role);
        return $this->success('',['token' => $user->createToken($request->email)->plainTextToken,] );
    }

}
