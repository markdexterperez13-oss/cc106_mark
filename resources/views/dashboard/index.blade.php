@extends('layouts.app')

@section('content')
    <h1>Dashboard</h1>
    <br>
    <div style="display:flex; gap:20px;">
        <div style="background:#007bff; color:white; padding:20px; border-radius:10px; flex:1;">
            <h3>Total Users</h3>
            <h1>{{ $totalUsers }}</h1>
        </div>
        <div style="background:#28a745; color:white; padding:20px; border-radius:10px; flex:1;">
            <h3>Total Posts</h3>
            <h1>{{ $totalPosts }}</h1>
        </div>
    </div>
    <br>
    <p>Welcome back, Admin! Ito yung summary ng system mo.</p>
@endsection