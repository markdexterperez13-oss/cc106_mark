@extends('layouts.app')

@section('content')
    <h1>Edit User</h1>
    <br>
    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Name:</label><br>
        <input type="text" name="name" value="{{ $user->name }}" style="width:100%; padding:10px; margin:5px 0 15px; border:1px solid #ddd; border-radius:6px;"><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="{{ $user->email }}" style="width:100%; padding:10px; margin:5px 0 15px; border:1px solid #ddd; border-radius:6px;"><br>

        <label>New Password (leave blank if ayaw palitan):</label><br>
        <input type="password" name="password" style="width:100%; padding:10px; margin:5px 0 15px; border:1px solid #ddd; border-radius:6px;"><br>

        <button type="submit" class="btn btn-green" style="border:none; cursor:pointer;">Update</button>
        <a href="{{ route('users.index') }}" class="btn btn-gray">Back</a>
    </form>
@endsection