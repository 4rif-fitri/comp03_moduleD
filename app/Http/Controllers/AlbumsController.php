<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Album;
use App\Models\User;

use Validator;

class AlbumsController extends Controller
{
    public function showGallery(){
        $albums = Album::where("status",0)->has("photos")->with("thumbnail")->with("user");
        return view('gallery',compact('albums'));
    }

    public function showUserAlbums(){
        $albums = Album::where("user_id",Auth::id())->with("thumbnail")->get();
        return view('albums',compact('albums'));
    }

    public function showManageAlbum($id){
        $album = Album::where("id",$id)->get()[0];
        return view('album',compact('album'));
    }

    public function showAlbumSlide($id){
        $album = Album::where("id",$id)->with("user")->with("photos")->get()[0];
        return view('slide',compact('album'));
    }

    public function addAlbum(Request $request){
        $validator = Validator::make($request->all(),[
            "title"=>"required|max:100",
            "status"=>"required|boolean",
        ]);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator);
        }else{

            $newAlbum = Album::create([
                "user_id"=>Auth::id(),
                "title"=>$request->input('title'),
                "status"=>$request->input("status")
            ]);

            return redirect()->intended('/album/'.$newAlbum->id);

        }
    }

    public function updateAlbum(Request $request){
        $validator = Validator::make($request->all(),[
            "title"=>"required|max:100",
            "status"=>"required|boolean",
        ]);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator);
        }else{

            $album = Album::find($request->input('id'));
            $album->title = $request->input("title");
            $album->status = $request->input("status");
            $album->save();

            return redirect()->intended('/albums');

        }
    }

    public function deleteAlbum(Request $request){
        Album::destroy($request->input('id'));
        return redirect()->back();
    }

    public function updateAlbumStatus(Request $request){
        $album = Album::find($request->input("album_id"));
        $album->status = $request->input("status");
        $album->save();

        return redirect()->back();
    }
}
