{{-- a form of single user --}}
@extends('layouts.master')

@section('title')
     User 
@endsection
@section('content')

    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>User Profile</h2>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>ID</th>
                        <td>{{ $singleuser->id }}</td>
                    </tr>
                    <tr>
                        <th>Name</th>
                        <td>{{ $singleuser->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $singleuser->email }}</td>
                    </tr>
                    <tr>
                        <th>Age</th>
                        <td>{{ $singleuser->age }}</td>
                    </tr>
                    <tr>
                        <th>Nationality</th>
                        <td>{{ $singleuser->nationalty }}</td>
                    </tr>
                    <tr>
                        <th>Gender</th>
                        <td>{{ $singleuser->gender }}</td>
                    </tr>
                </table>
                <a href="{{route('users.show')}}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
@endsection