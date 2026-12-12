@extends('layouts.app')
@section('content')
    <h1>Create Post</h1>
    <br>
    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        <label>Title:</label><br>
        <input type="text" name="title" style="width:100%; padding:10px; margin:5px 0 15px; border:1px solid #ddd; border-radius:6px;"><br>
        <label>Content:</label><br>
        <textarea name="content" rows="5" style="width:100%; padding:10px; margin:5px 0 15px; border:1px solid #ddd; border-radius:6px;"></textarea><br>
        <button type="submit" class="btn" style="border:none; cursor:pointer;">Save</button>
        <a href="{{ route('posts.index') }}" class="btn btn-gray">Back</a>
    </form>
@endsection