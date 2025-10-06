<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();

        return view('admin.user.index',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        $user = User::find($id);

        return view('admin.user.edit',compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::find($id)->update([
            'name' => $request->name,
            'first_name' => $request->first_name,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'role' => $request->role,
            'email' => $request->email,
            'discountUser' => $request->discountUser!=null ? $request->discountUser : 0,
            'discountNumber' => $request->discountNumber,
            'discountMoney' => $request->discountMoney,
            'country' => $request->country,
        ]);

        if($user)
            return redirect(route('user.index'));

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);
        if($user->delete()){
            return 'true';
        }
        else return 'false';
    }
}
