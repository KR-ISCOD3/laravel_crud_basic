<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CrudController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = DB::table('myusers')->get();
        return view('crud',compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:0',
        ]);

        DB::table('myusers')->insert([
            'name'=>$validated['name'],
            'age'=>$validated['age'],
            'created_at'=>now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('Success','User Create Success');
    }

    public function findUser($id)
    {
        $user = DB::table('myusers')->where('id', $id)->first();
        $users = DB::table('myusers')->get();

        return view('crud',compact('user','users'));
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $validated = $request->validate([
            'name'=>'required',
            'age'=>'required',
        ]);

        DB::table('myusers')->where('id',$id)->update([
            'name' => $validated['name'],
            'age' => $validated['age'],
            'updated_at' => now(),
        ]);

        return redirect()->route('index')->with('success','Product updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::table('myusers')->where('id',$id)->delete();

        return redirect()->route('index')->with('success','Product Deleted');
    }
}
