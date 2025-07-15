<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\RateRequest;
use App\Http\Requests\CommentRequest;
use App\Models\Blogs;
use App\Models\Rate;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        $posts = Blogs::orderBy('created_at', 'desc')->paginate(3);
        //ruy vấn bảng blogs, sắp xếp theo cột created_at (ngày tạo) giảm dần
        // Chia kết quả thành trang bang paginate
        // return view('frontend.blog.blog', compact('posts'));
        return response()->json([
            'blog' => $posts
        ]);
    }

    // public function detail()
    // {
    //    //$data = Blogs::all();
    //     return view('frontend.blog.blog_detail');
    // }
    public function show ($id)
    {
        $data = Blogs::findOrFail($id);
        $next = Blogs::where('id', '>', $id)->orderBy('id', 'asc')->first();
        $prev = Blogs::where('id', '<', $id)->orderBy('id', 'desc')->first();

        // Lấy điểm trung bình
        $avgRating = Rate::where('id_blog', $id)->avg('rate') ?? 0;

        // Lấy điểm mà user hiện tại đã vote (nếu có)
        $userVote = auth()->check()
        ? Rate::where('id_blog', $id)->where('id_user', auth()->id())->value('rate')
        : 0;

        //cmt
        $comments = Comment::where('id_blog', $id)->orderBy('created_at')->get();
        // dd($comments);

       // return view('frontend.blog.blog_detail', compact('data', 'next', 'prev','avgRating', 'userVote','comments'));
       if($data){
        return response()->json([
            'status' => 200,
            'data' => $data,
            'previous' => $prev,
            'next' => $next
        ]);
        } else {
            return response()->json([
                'status' => 404,
                'error' => 'error'
            ]);
        }
    }

    public function rate(Request $request)
    {
    
        $data = $request->all();

        if (!auth()->check()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bạn chưa đăng nhập'
            ]);
        }
    
        Rate::create([
            'id_user' => auth()->id(), 
            'id_blog' => $data['id_blog'],
            'rate' => $data['rate']
        ]);
    
        $avg = Rate::where('id_blog', $data['id_blog'])->avg('rate');
    
        return response()->json([
            'status' => 'success',
            'avg' => round($avg, 1)
        ]);
    }
    

    public function get_comment(Request $request,$id)
    {

        $data = $request->all();
        //echo "<pre>";
        //var_dump($data);
        // echo $id;
        // echo auth()->id();
        // echo auth()->user()->name;
        // echo auth()->user()->avatar;


        if (!auth()->check()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bạn chưa đăng nhập'
            ]);
        }
    
        $comment = Comment::create([
            'id_user' => auth()->id(), 
            'id_blog' => $id,
            'name' => auth()->user()->name,
            'avatar' =>  auth()->user()->avatar,
            'comment' => $data['comment'],
            'level' => $data['level']
        ]);  
        return response()->json([
            'message'=>'Success !',
            'comment'=> $comment

        ]);
    }


   
}
