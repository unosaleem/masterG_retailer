<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * ✅ CREATE USER (SUPER ADMIN / ADMIN)
     */
    public function store(Request $request)
    {
        // Only Super Admin can create Super Admin
        if (
            $request->role === 'super_admin' &&
            auth()->user()->role !== 'super_admin'
        ) {
            return response()->json([
                'status'  => false,
                'message' => 'Only Super Admin can create Super Admin'
            ], 403);
        }

        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'mobile'   => 'required|digits:10|unique:users,mobile',
            'password' => 'required|min:6',
            'role'     => 'required|in:super_admin,admin'
        ]);

        DB::beginTransaction();

        try {

            User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'mobile'   => $request->mobile,
                'password' => Hash::make($request->password),
                'role'     => $request->role
            ]);

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'User created successfully'
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => 'User creation failed',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * ✅ DELETE USER (SOFT DELETE)
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Prevent self delete
        if ($user->id === auth()->id()) {
            return response()->json([
                'status'  => false,
                'message' => 'You cannot delete yourself'
            ], 403);
        }

        $user->delete();

        return response()->json([
            'status'  => true,
            'message' => 'User deleted successfully'
        ]);
    }
}
