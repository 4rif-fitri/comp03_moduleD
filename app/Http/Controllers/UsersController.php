<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Photo;
use GuzzleHttp\Psr7\Query;
use Illuminate\Database\QueryException;
use Validator;

class UsersController extends Controller
{
    public function showLogin(){
        return view('index');
    }

    public function showRegister(){
        return view('register');
    }

    public function showUsers(){
        $users = User::where("role",0)->with("albums")->with("photos")->get();
        $photos = Photo::whereHas("likes")->with("user")->with("likes")->get();
        return view('users',compact("users","photos"));
    }

    public function showChangeAlbumStatus($id){
        $user = User::where('id',$id)->with('albums')->get()[0];
        return view('useralbums',compact('user'));
    }

    public function register(Request $request){
        $validator = Validator::make($request->all(),[
            "username"=>"required|max:255",
            "email"=>"required|email",
            "password"=>"required",
            "confirm"=>"required|same:password"
        ]);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator);
        }else{

            try{
                User::create([
                    "username"=>$request->input("username"),
                    "email"=>$request->input('email'),
                    "password"=>Hash::make($request->input("password")),
                    "role"=>0
                ]);

                return redirect()->intended("/");

            }catch(\Illuminate\Database\QueryException $e){
                return redirect()->back()->with('error',"Username / Email already exists");
            }

        }
    }

    public function login(Request $request){
        $validator = Validator::make($request->all(),[
            "identifier"=>"required",
            "password"=>"required",
        ],[
            "identifier.required"=>"Username / Email field is required"
        ]);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator);
        }else{

            $loginType = filter_var($request->input("identifier"),FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

            if(Auth::attempt(array($loginType=>$request->input("identifier"),"password"=>$request->input("password")),true)){
                if(Auth::user()->role == 0){
                    return redirect()->intended('/gallery');
                }else{
                    return redirect()->intended('/users');
                }
            }else{
                return redirect()->back()->with('error',"Invalid credentials");
            }

        }
    }

    public function logout(){
        Auth::logout();
        return redirect()->intended('/');
    }

    public function deleteUser(Request $request){
        User::destroy($request->input("id"));
        return redirect()->back();
    }
}
