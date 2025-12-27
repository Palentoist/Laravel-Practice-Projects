@extends('layout.app')

@section('content')
<h1>Add New Student</h1>

<form method="POST" action="/students">
    @csrf

    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" placeholder="Enter student name">
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" placeholder="Enter email">
    </div>

    <div class="form-group">
        <label>Age</label>
        <input type="number" name="age" placeholder="Enter age">
    </div>

    <div class="form-actions">
        <button class="btn btn-primary">Save Student</button>
    </div>
</form>
@endsection
