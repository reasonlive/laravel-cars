<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

use App\Models\OrdersWork;
use App\Models\TypeWork;
use App\Models\User;
use App\Models\Shop;

class OrderPageController extends Controller
{
    /*GET /posts (index method)
    GET /posts/create (create method)
    POST /posts (store method)
    GET /posts/{post} (show method)
    GET /posts/{post}/edit (edit method)
    PUT/PATCH /posts/{post} (update method)
    DELETE /posts/{post} (destroy method)*/
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $tickets = Ticket::all();
        $users = User::all();

        return view('admin.order.index', compact('tickets', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.order.add');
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
        $ticket = Ticket::where('id', $id)->first();
        return view('admin.order.show',compact('ticket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $ticket = Ticket::where('id', $id)->first();
        return view('admin.order.edit',compact('ticket'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $ticket = Ticket::query()->findOrFail($id);
            if ($request->status) {
                $ticket->status = $request->status;
                $ticket->save();
            }

            return back(200);
        }
        catch (\Exception $exception) {
            return back()->withErrors('error', $exception->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return Ticket::where('id',$id)->delete();
    }
}
