<?php

namespace App\Http\Controllers\Posts;

use App\Http\Traits\Autherization;
use Exception;
use App\Models\Post;
use App\Http\Traits\Arrays;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Http\Requests\PostEditRequest;
use Illuminate\Support\Facades\Storage;
use App\Http\Middleware\CheckPermission;

class PostsController extends Controller
{
    public function __construct()
    {
        $this->middleware(CheckPermission::class . ':read_post', ['only' => ['show']]);
    }

    use Arrays;
    use Autherization;
    public function store(Request $request)
    {
        try {

            //toDO Validation Task

            // $data = $request->validated();
            $data = $request->all();

            $data['image'] = $request->file('image')->store('awad/images', 'public');
            if (isset($data['video']) && $data['video'] && isset($data['video_type']) && $data['video_type'] && $data['video_type'] == "local") {
                $data['video'] = $request->file('video')->store('awad/videos', 'public');
            }

            // $data['image'] = asset('storage/' .  $data['image']);
            // $data['video'] = asset('storage/' .  $data['video']);

            $post = Post::create($data);

            return $this->successResponse(PostResource::make($post), 201, 'تم إنشاء المنشور');
        } catch (Exception $e) {

            Log::error("PostsController@store", [
                "File" => $e->getFile(),
                "Line" => $e->getLine(),
                "Message" => $e->getMessage()
            ]);
            return $this->errorResponse([], 400, 'فشل في انشاء المنشور');
        }
    }

    public function index()
    {

        $posts = Post::where(['is_active' => true])->get();
        return $this->successResponse(PostResource::collection($posts), 200, 'تم جلب جميع المناشير');
    }


    public function show($id)
    {
        $post = Post::find($id);
        // $post = Post::where('id',$id)->first();

        // edit/delete/show
        [$status, $data, $code, $message] = $this->autherization('show', $post);

        //creare/index [$status, $data, $code, $message] = $this->autherization('show', Post::class);
        if (!$status) {
            return $this->errorResponse($data, $code, $message);
        }


        if (!$post) {
            return $this->errorResponse([], 404, 'المنشور غير موجود');
        }
        if (!$post->is_active) {
            return $this->errorResponse([], 400, 'المنشور المعني غير مفعل');
        }
        $post->load(['commints']);

        Log::info("awd", [$post]);
        return $this->successResponse(PostResource::make($post), 200, 'تم جلب المنشور');
    }


    public function edit(PostEditRequest $request, int $id)
    {
        try {

            //toDO Validation Task

            $request->validated();
            $data = $request->all();

            $post = Post::find($id);
            if (!$post) {
                return $this->errorResponse([], 404, 'المنشور غير موجود');
            }

            if (isset($data['image']) && $data['image']) {
                $data['image'] = $request->file('image')->store('awad/images', 'public');
                if ($post->image) {
                    Storage::disk('public')->delete($post->image);
                }
            }
            if (isset($data['video']) && $data['video'] && isset($data['video_type']) && $data['video_type'] && $data['video_type'] == "local") {
                $data['video'] = $request->file('video')->store('awad/videos', 'public');
                if ($post->video) {
                    Storage::disk('public')->delete($post->video);
                }
            }

            // $post->is_active = !$post->is_active;

            // $data['image'] = asset('storage/' .  $data['image']);
            // $data['video'] = asset('storage/' .  $data['video']);



            $post->update($data);

            return $this->successResponse(PostResource::make($post), 201, 'تم تعديل المنشور');
        } catch (Exception $e) {

            Log::error("PostsController@edit", [
                "File" => $e->getFile(),
                "Line" => $e->getLine(),
                "Message" => $e->getMessage()
            ]);
            return $this->errorResponse([], 400, 'فشل في تعديل المنشور');
        }
    }


    public function destroy($id)
    {
        $post = Post::find($id);
        // $post = Post::where('id',$id)->first();
        if (!$post) {
            return $this->errorResponse([], 404, 'المنشور غير موجود');
        }

        if ($post->delete()) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            if ($post->video && $post->video_type == "local") {
                Storage::disk('public')->delete($post->video);
            }
        }

        return $this->successResponse(null, 200, 'تم حذف  المنشور');
    }






    public function sort(Request $request, $sort)
    {

        [$status, $data] = $this->sort_array($request->array, $sort);

        if (!$status) {
            return $this->errorResponse(null, 400, "False");
        }
        return $this->successResponse($data, 200, "True");
    }
}
