<?php

namespace App\Http\Controllers;

use App\Models\Posts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostsController extends Controller
{
   function getAllPosts(){
    $posts = Posts::all();
    return view('posts', compact('posts'));
   }
   function show($id){
    $post = Posts::findOrFail($id);
    return view('post-details', compact('post'));
   }
   function addPost(){
    return view('add-post');
   }
   function addPostAction(Request $request){
    $title = $request->title;
    $des = $request->des;
    $userId = Auth::id();
    $imageName = null;
    if ($request->hasFile('image')) {
        $imageName = time().'_'.$request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('uploads'), $imageName);
    }
    Posts::create([
        'title' => $title,
        'des' => $des,
        'user_id' => Auth::id(),
        'image'   => $imageName
    ]);
    return redirect()->route('posts.index')->with('success', 'Post created successfully!')->with('user_id', $userId);
   }
    public function myPosts(){
        $userId = optional(Auth::user())->id;
        $posts = Posts::where('user_id', $userId)->get();
        return view('posts', compact('posts'));
    }
    public function destroy($id){
        $post = Posts::findOrFail($id);

        // Only allow owner to delete
        $userId = Auth::user()->id;
        if($userId !== $post->user_id){
            return redirect()->back()->with('error', 'Unauthorized action.');
    }

        // Delete post image if exists
        if($post->image && file_exists(public_path('uploads/'.$post->image))){
            unlink(public_path('uploads/'.$post->image));
        }

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
        }
    public function edit($id){
        $post = Posts::findOrFail($id);

        // only owner can edit
        $userId = Auth::user()->id;
        if ($userId !== $post->user_id) {
            abort(403);
        }

        return view('edit-post', compact('post'));
    }

public function update(Request $request, $id){
        $post = Posts::findOrFail($id);
        $userId = Auth::user()->id;

        if ($userId !== $post->user_id) {
            abort(403);
        }

        $request->validate([
            'title' => 'required',
            'des' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $post->title = $request->title;
        $post->des = $request->des;

        if ($request->hasFile('image')) {

            // delete old image
            if ($post->image && file_exists(public_path('uploads/'.$post->image))) {
                unlink(public_path('uploads/'.$post->image));
            }

            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads'), $imageName);
            $post->image = $imageName;
        }

        $post->save();

        return redirect()->route('posts.show', $post->id)
            ->with('success', 'Post updated successfully');
    }



}