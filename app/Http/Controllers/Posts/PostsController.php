<?php

namespace App\Http\Controllers\Posts;

use Exception;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class PostsController extends Controller
{
    public function store(Request $request)
    {
        try {

            //toDO Validation Task

            // $data = $request->validated();
            $data = $request->all();

            $data['image'] = $request->file('image')->store('awad/images', 'public');
            $data['video'] = $request->file('video')->store('awad/videos', 'public');

            // $data['image'] = asset('storage/' .  $data['image']);
            // $data['video'] = asset('storage/' .  $data['video']);

            $post = Post::create(attributes: $data);

            return $this->successResponse($post, 201, 'تم إنشاء المنشور');
        } catch (Exception $e) {

            Log::error("PostsController@store", [
                "File" => $e->getFile(),
                "Line" => $e->getLine(),
                "Message" => $e->getMessage()
            ]);
            return $this->errorResponse([], 400, 'فشل في انشاء المنشور');
        }
    }

    public function index(){

        $posts = Post::get();
        return $this->successResponse($posts,200,'تم جلب جميع المناشير');
    }


    public function show($id){
        $post = Post::find($id);
        // $post = Post::where('id',$id)->first();
        if(!$post){
        return $this->errorResponse([],404,'المنشور غير موجود');
        }
        $post->image =$post->image ? asset('storage/' . $post->image):$post->image ;
        $post->video =$post->video ? asset('storage/' . $post->video):$post->video ;

        return $this->successResponse($post,200,'تم جلب المنشور');
    }
}
