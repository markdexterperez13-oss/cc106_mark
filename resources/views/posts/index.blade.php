@extends('layouts.app')
@section('content')
    <h1>Post Management</h1>
    <br>
    <a href="{{ route('posts.create') }}" class="btn">+ Add New Post</a>
    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif
    <h3 style="margin-top:20px;">Posts List</h3>
    <table>
        <tr><th>Title</th><th>Content</th><th>Created At</th><th>Actions</th></tr>
        @foreach($posts as $post)
        <tr>
            <td>{{ $post->title }}</td>
            <td>{{ $post->content }}</td>
            <td>{{ $post->created_at }}</td>
            <td>
                <a href="{{ route('posts.show', $post->id) }}" class="btn btn-gray">View</a>
                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-green">Edit</a>
                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-red" style="border:none; cursor:pointer;">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@endsection