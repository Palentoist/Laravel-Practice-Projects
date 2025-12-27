@extends('layout.app')

@section('content')
<h1>Students List</h1>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Age</th>
            <th width="180">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $student)
        <tr>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->age }}</td>
            <td>
                <a class="btn btn-edit" href="/students/{{ $student->id }}/edit">Edit</a>

                <form method="POST" action="/students/{{ $student->id }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-delete">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
