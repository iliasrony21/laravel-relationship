@extends('layouts.admin')

@section('title', 'One to One relationship')

@section('content')
    <h2>User List(one to one relationship)</h2>
    <a href="{{ route('one-to-one.create') }}" class="btn btn-primary mb-3">Add User</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->profile->phone ?? '' }}</td>
                    <td>{{ $user->profile->address ?? '' }}</td>
                    <td>
                        <a href="{{ route('one-to-one.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('one-to-one.destroy', $user->id) }}" method="POST"
                            style="display:inline-block">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this user?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
