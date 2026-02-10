<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Requests\PostRequest;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::where('status','active')->get();
        return response()->json([
            'message' => 'Active post is available',
            'posts' => $posts
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostRequest $postRequest)
    {
        try{
            $validatedData = $postRequest->validated();

            $posts = $postRequest->user()->posts()->create($validatedData);
            
            return response()->json([
                'message' => 'Data saved successful',
                'posts' => $posts
            ],201);
        }catch(\Exception $e){
            return response()->json([
                'message' => $e->getMessage()
            ],500);
        }
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return response()->json([
            'post' => $post
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $postRequest, Post $post)
    {
        try{
            $validatedData = $postRequest->validated();

            $post->update($validatedData);
            return response()->json([
                "message" => "post updated"
            ],201);
        }catch(\Exception $e){
            return response()->json([
                'message' => $e->getMessage()
            ],500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
    }

    public function updateStatus(Request $request, Post $post)
    {
        try{
            $request->validate([
            'status' => 'required'
        ]);

        $post->update([
            'status' => $request->status
        ]);

        return response()->json([
            'message' => 'status is updated succesful'
        ],201);

        }catch(\Exception $e){

            return response()->json([
                'message' => $e->getMessage()
            ],500);
        }

    }
}
