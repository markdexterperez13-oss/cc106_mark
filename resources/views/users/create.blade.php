@extends('layouts.app')

@section('content')
    <h1>Create User</h1>
    <br>
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <label>Name:</label><br>
        <input type="text" name="name" style="width:100%; padding:8px; margin:5px 0 10px;"><br>
        <label>Email:</label><br>
        <input type="email" name="email" style="width:100%; padding:8px; margin:5px 0 10px;"><br>
        <label>Password:</label><br>
        <input type="password" name="password" style="width:100%; padding:8px; margin:5px 0 10px;"><br>
        <button type="submit" class="btn">Save</button>
        <a href="{{ route('users.index') }}" class="btn btn-gray">Back</a>
    </form>
@endsection