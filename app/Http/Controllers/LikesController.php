<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Like;

class LikesController extends Controller
{
    public function getPhotoLikes(Request $request){
        $photo_id = $request->input('photo_id');

        $likes = count(Like::where("photo_id",$photo_id)->get());
        $userLiked = count(Like::where("photo_id",$photo_id)->where("user_id",Auth::id())->get());

        return response()->json([
            "status"=>"200",
            "likes"=>$likes,
            "userLiked"=>$userLiked
        ]);
    }

    public function addLike(Request $request){
        $photo_id = $request->input('photo_id');

        if(count(Like::where("photo_id",$photo_id)->where("user_id",Auth::id())->get())){
            return response()->json([
                "status"=>"200",
                "message"=>"You already liked the photo"
            ]);
        }else{
            Like::create([
                "photo_id"=>$photo_id,
                "user_id"=>Auth::id()
            ]);
    
            return response()->json([
                "status"=>"200",
                "message"=>"Photo liked successfully"
            ]);
        }
    }

    public function deleteLike(Request $request){
        $photo_id = $request->input('photo_id');

        Like::where("user_id",Auth::id())->where("photo_id",$photo_id)->get()[0]->delete();

        return response()->json([
            "status"=>"200",
            "message"=>"Photo unliked successfully"
        ]);
    }
}
