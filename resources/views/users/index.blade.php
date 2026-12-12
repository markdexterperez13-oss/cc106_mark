@extends('layouts.app')

@section('content')
    <h1>User Management</h1>
    <br>
    <a href="{{ route('users.create') }}" class="btn">+ Add New User</a>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <h3 style="margin-top:20px;">Users List</h3>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->created_at }}</td>
            <td>
                <a href="{{ route('users.show', $user->id) }}" class="btn btn-gray">View</a>
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-green">Edit</a>
                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-red" style="border:none; cursor:pointer;">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@endsection