@extends('layouts.app')

@section('content')
<h1>Edit User</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('users.update', $user->id) }}">
    @csrf
    @method('PUT')

    <label>Name:</label>
    <input type="text" name="name" value="{{ old('name', $user->name) }}" required><br>

    <label>Email:</label>
    <input type="email" name="email" value="{{ old('email', $user->email) }}" required><br>

    <label>Role:</label>
    <input type="text" name="role" value="{{ old('role', $user->role) }}" required><br>

    <button type="submit">Update</button>
</form>
@endsection
