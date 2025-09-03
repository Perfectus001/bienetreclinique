<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        return view('back.user.index',[
            'users'=> User::all()   
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('back.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $request->validated($request->all());
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role'=>$request->role,
            'isActive'=>$request->isActive,
            'password' => Hash::make('12345678')
        ]);
        return to_route('user.index')->with('success','Utilisateur enregistré avec success');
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
    public function edit( User $user)
    {
         return view('back.user.create', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $request->validated($request->all());
        $user->update($request->all());
        return to_route('user.index')->with('success','Utilisateur modifié avec success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(user $user)
    {
        $user->delete();
        return to_route('user.index')->with('success','Utilisateur supprimé avec success');
    }
}
