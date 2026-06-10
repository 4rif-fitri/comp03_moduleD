<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Photo;

class PhotosController extends Controller
{
    public function getAlbumPhotos(Request $request){
        $photos = Photo::where("album_id",$request->input("album_id"))->orderBy("created_at","desc")->get();
        
        return response()->json([
            "status"=>"200",
            "photos"=>$photos
        ]);
    }

    public function addPhoto(Request $request){
        Photo::create([
            "user_id"=>Auth::id(),
            "album_id"=>$request->input('album_id'),
            "url"=>$request->input("url")
        ]);
        
        return response()->json([
            "status"=>"200",
            "message"=>"Photo uploaded successfully"
        ]);
    }

    public function deletePhoto(Request $request){
        Photo::destroy($request->input('id'));
        
        return response()->json([
            "status"=>"200",
            "message"=>"Photo deleted successfully"
        ]);
    }
}
