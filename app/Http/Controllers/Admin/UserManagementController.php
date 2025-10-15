<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{


    public function index(){
        return view('admin.user.index');
    }

    public function create(){
        return view('admin.user.create');
    }

    public function edit($id)
    {
        return view('admin.user.update', compact('id'));
    }
    public function getRolesSelect(Request $request)
    {
        $categorys = Role::select('id', 'name')->orderBy('name')->get();
        return response()->json($categorys);
    }

    public function getData(Request $request)
    {
        $query = User::query()
            ->select('id', 'name', 'email', 'status')
            ->where('status', '!=', 'D')
            ->with('roles'); // eager load roles

        if ($request->has('name') && $request->input('name') !== '') {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        }

        $filteredQuery = clone $query;

        // This line appears to be incorrect — you're using User instead of User
        // Fixing it:
        $totalData = User::where('status', '!=', 'D')->count();
        $totalFiltered = $filteredQuery->count();

        $data = $filteredQuery
            ->skip($request->input('start', 0))
            ->take($request->input('length', 10))
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'status' => $user->status,
                    'roles' => $user->roles->pluck('name')->implode(', ') // comma-separated role names
                ];
            });

        return response()->json([
            'draw' => intval($request->input('draw', 1)),
            'recordsTotal' => $totalData,
            'recordsFiltered' => $totalFiltered,
            'data' => $data
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:users,name',
            'email' => 'required|string|email|unique:users,email',
            'status' => 'required',
            'password' => 'required',
            'role_id' => 'required|exists:roles,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Create the user
        $user = User::create($request->only('name', 'password', 'email', 'status'));

        // Assign role using Spatie
        $role = Role::findById($request->role_id);
        $user->assignRole($role);

        return response()->json(['message' => 'User created and role assigned successfully', 'user' => $user]);
    }

    public function show($id)
    {
        $user = User::with('roles')->findOrFail($id);

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'status' => $user->status,
            'role_id' => optional($user->roles->first())->id // Assuming single role
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:users,name,' . $user->id,
            'description' => 'nullable|string',
            'logo_url' => 'nullable|url',
            'status' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user->update($request->only('name', 'description', 'logo_url', 'status'));

        return response()->json(['message' => 'User updated successfully', 'user' => $user]);
    }
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->status = 'D';
        $user->save();

        return response()->json(['message' => 'User deleted successfully']);
    }
}
