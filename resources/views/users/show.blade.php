@extends('layouts.app')

@section('content')
    <h1>User Details</h1>
    <br>
    <table>
        <tr>
            <th style="width:200px;">Name</th>
            <td>{{ $user->name }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $user->email }}</td>
        </tr>
        <tr>
            <th>Created At</th>
            <td>{{ $user->created_at }}</td>
        </tr>
    </table>
    <br>
    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-green">Edit</a>
    <a href="{{ route('users.index') }}" class="btn btn-gray">Back</a>
@endsection