<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UserPatchRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Http\Resources\UserResource;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'username' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'string', 'max:255'],
            'is_trashed' => ['sometimes', 'boolean'],
        ]);

        $query = User::query();

        if ($request->filled('username')) {
            $query->where('username', 'like', '%' . $request->username . '%');
        }

        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }
        if ($request->boolean('is_trashed')) {
            $query->onlyTrashed();
        }

        return response()->json(UserResource::collection($query->get()), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Str::random(8); // Le colocamos una contraseña por defecto
        $data['hiring_date'] = $data['hiring_date'] ?? now()->toDateString();

        $user = User::create($data);
        
        return response()->json(UserResource::make($user), 201);
    }
    public function show($id)
    {
        $user = User::findOrFail($id);
        return response()->json(UserResource::make($user), 200);
    }
    public function update(UserUpdateRequest $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validated();
        $user->update($data);
        return response()->json(UserResource::make($user), 200);
    }
    public function patch(UserPatchRequest $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validated();
        $user->update($data);
        return response()->json(UserResource::make($user), 200);
    }
    public function delete($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(['message' => 'El usuario ha sido eliminado correctamente.'], 200);
    }
    public function destroy($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->forceDelete();
        return response()->json(['message' => 'El usuario ha sido eliminado permanentemente.'], 200);
    }
    public function restore($id)
    {
        
    $user = User::onlyTrashed()->find($id);

    if (!$user) {
        return response()->json([
            'message' => 'Usuario no encontrado.'
        ], 404);
    }

    $user->restore();

    return response()->json([
        'message' => 'Usuario restaurado correctamente.'
    ], 200);
    }
}
