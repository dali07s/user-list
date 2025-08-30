<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;


class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
   
    public function showusers()
    {
        $allusers = User::all();
        // Logic to show users
        return view('users',['users'=>$allusers]); 
    }

    public function showsingleuser($id)
    {
        $singleuser = User::find($id);

        return view('singleuser', [ 'singleuser'=>$singleuser]); 

    }

    public function edituser($id)
    {
        $singleuser = User::find($id);
        return view('edituser', ['user' => $singleuser]);
    }

    public function UpdateUser(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
        ]);

        $user = User::find($id);
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->gender = $request->input('gender');
        $user->age = $request->input('age');
        $user->nationalty = $request->input('nationalty');
        $user->save();

        return to_route('users.show');
    }


    public function destroy($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->delete();
            return to_route('users.show')->with('status', 'User deleted successfully');
        }
        return "User not found";
    }
}