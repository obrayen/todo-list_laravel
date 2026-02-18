@extends('layouts.app')

@section('content')

<h2>Edit Todo</h2>

<div class="card">
<form action="{{ route('todos.update', $todo) }}" method="POST">
@csrf
@method('PUT')

<label>Judul</label>
<input type="text" name="title" value="{{ $todo->title }}" required>

<label>Deskripsi</label>
<textarea name="description">{{ $todo->description }}</textarea>

<label>Deadline</label>
<input type="date" name="deadline" value="{{ $todo->deadline }}">

<label>Status</label>
<select name="status">
    <option value="belum" {{ $todo->status=='belum'?'selected':'' }}>Belum</option>
    <option value="selesai" {{ $todo->status=='selesai'?'selected':'' }}>Selesai</option>
</select>

<button class="btn">Update</button>
<a href="{{ route('todos.index') }}" class="btn btn-danger">Kembali</a>

</form>
</div>

@endsection
