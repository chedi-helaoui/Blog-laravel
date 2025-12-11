<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class usersController extends Controller
{
    public function create(Request $request){
        $user = new User();
        $user->create([
            'name' => $request->name,
            'email' =>$request->email,
            'password' =>$request->password,
        ]);
        return redirect('/admin/users');
    }
    
    public function del_user(Request $request){
        $user = new User();

        $user = $user->find($request->id);
        $user->delete();
        
        return redirect('/admin/users');
    }

    public function login(Request $request){
        $data = [
            'email' => $request->email,
            'password' => $request->password,   
        ];
        if (Auth::attempt($data)) {
            return redirect('/admin');
        }
        else{
             return redirect('/login')->with('error','Invalid Credentials');
        }
    }
    public function logout(){
        Auth::logout();
        return redirect('/login');
    }
}
