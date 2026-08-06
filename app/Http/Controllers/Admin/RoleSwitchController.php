<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleSwitchController extends Controller
{
    /** Ganti role aktif yang disimpan di session */
    public function switch(Request $request): JsonResponse
    {
        $request->validate([
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ]);

        $user = Auth::user();

        // Pastikan user memang memiliki role yang dipilih (keamanan)
        $roleExists = $user->roles()->where('roles.id', $request->role_id)->exists();

        if (!$roleExists) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke role tersebut.',
            ], 403);
        }

        session(['active_role_id' => $request->role_id]);

        return response()->json([
            'success' => true,
            'message' => 'Role berhasil diganti.',
        ]);
    }
}
