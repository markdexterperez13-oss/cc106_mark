@extends('layouts.app')

@section('content')
    <h1>Settings</h1>
    <br>
    <form>
        <label>Site Name:</label><br>
        <input type="text" value="My Admin Panel" style="width:100%; padding:10px; margin:5px 0 15px; border:1px solid #ddd; border-radius:6px;"><br>

        <label>Admin Email:</label><br>
        <input type="email" value="mark@gmail.com" style="width:100%; padding:10px; margin:5px 0 15px; border:1px solid #ddd; border-radius:6px;"><br>

        <label>Theme:</label><br>
        <select style="width:100%; padding:10px; margin:5px 0 15px; border:1px solid #ddd; border-radius:6px;">
            <option>Light</option>
            <option>Dark</option>
        </select><br>

        <button type="button" class="btn" style="border:none; cursor:pointer;" onclick="alert('Settings saved! (demo lang to)')">Save Settings</button>
    </form>
@endsection