<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        //  $roles = Role::latest()->paginate(5);

        //Busqueda selectiva por nombre o codigo de rol
        $roles = Role::query()
            ->when($request->role_name, function($query, $role_name){
                $query->where('role_name', 'like', "%{$role_name}%");
            })
            ->when($request->role_code, function($query, $role_code){
                $query->where('role_code', 'like', "%{$role_code}%");
            })
            ->paginate(5)
            ->withQueryString();
        // devuleve bista con coleccion selectiva o toda la coleccion
        return view('admin_panel.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Validar data
        $validatedData = $request->validate([
            'role_code' => 'required|string|unique:roles,role_code|max:255',
            'role_name' => 'required|string|max:255',
            'role_description' => 'required|string',
            'status' => 'required|boolean'
        ]);
        //Data insertion
        Role::create($validatedData);

        //return to and success message
        return back()->with('success', 'Role Created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        //
    }
}
