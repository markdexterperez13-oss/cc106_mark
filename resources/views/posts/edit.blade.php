@extends('layouts.app')
@section('content')
    <h1>Edit Post</h1>
    <br>
    <form action="{{ route('posts.update', $post->id) }}" method="POST">
        @csrf @method('PUT')
        <label>Title:</label><br>
        <input type="text" name="title" value="{{ $post->title }}" style="width:100%; padding:10px; margin:5px 0 15px; border:1px solid #ddd; border-radius:6px;"><br>
        <label>Content:</label><br>
        <textarea name="content" rows="5" style="width:100%; padding:10px; margin:5px 0 15px; border:1px solid #ddd; border-radius:6px;">{{ $post->content }}</textarea><br>
        <button type="submit" class="btn btn-green" style="border:none; cursor:pointer;">Update</button>
        <a href="{{ route('posts.index') }}" class="btn btn-gray">Back</a>
    </form>
@endsection