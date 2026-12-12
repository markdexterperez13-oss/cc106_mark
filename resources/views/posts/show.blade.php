@extends('layouts.app')
@section('content')
    <h1>Post Details</h1>
    <br>
    <table>
        <tr><th style="width:200px;">Title</th><td>{{ $post->title }}</td></tr>
        <tr><th>Content</th><td>{{ $post->content }}</td></tr>
        <tr><th>Created At</th><td>{{ $post->created_at }}</td></tr>
    </table>
    <br>
    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-green">Edit</a>
    <a href="{{ route('posts.index') }}" class="btn btn-gray">Back</a>
@endsection