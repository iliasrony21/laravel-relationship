<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostCommentController extends Controller
{
    public function index()
    {
        $posts = Post::with('comments')->get();
        return view('admin.post-comment.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.post-comment.create');
    }

    public function store(Request $request)
    {
        $post = Post::create($request->only('title','body'));

        if ($request->comments) {
            foreach ($request->comments as $comment) {
                $post->comments()->create(['comment' => $comment]);
            }
        }

        return redirect()->route('post-comment.index')->with('success','Post created!');
    }

    public function edit($id)
    {
        $post = Post::with('comments')->findOrFail($id);
        return view('admin.post-comment.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $post->update($request->only('title','body'));

        $post->comments()->delete(); // remove old
        foreach ($request->comments as $comment) {
            $post->comments()->create(['comment' => $comment]);
        }

        return redirect()->route('post-comment.index')->with('success','Updated!');
    }

    public function destroy($id)
    {
        Post::findOrFail($id)->delete();
        return redirect()->back()->with('success','Deleted!');
    }
}
