<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        // $users = User::all();
        // $selectedItem = null; // Inicialmente no hay seleccionado
        // return view('admin_panel.index', compact('users', 'selectedItem'));
        $users = User::query()
            ->when($request->name, function($query, $name){
                $query->where('name', 'like', "%{$name}%");
            })
            ->when($request->email, function($query, $email){
                $query->where('email', 'like', "%{$email}%");
            })
            ->when($request->user_type, function($query, $user_type){
                $query->where('user_type', 'like', "%{$user_type}%");
            })
            ->paginate(10)
            ->withQueryString();
        // devuleve bista con coleccion selectiva o toda la coleccion
        return view('admin_panel.index', compact('users'));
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
         //Validate Incomming data from form.
        $validatedData = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|string|min:8|confirmed',
            'role'=> 'required|in:admin,customer'
        ]);

        //insert validated request in db table.
        User::create([
            ...$validatedData,
            'password'=>Hash::make($validatedData['password'])
        ]);

        //return to and success message
        return back()->with('success', 'User Created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        User::destroy($id);
        return back()->with('success', 'User Deleted!');
    }
}
