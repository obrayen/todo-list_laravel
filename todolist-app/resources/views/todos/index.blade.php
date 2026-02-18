@extends('layouts.app')

@section('content')
    <h2>Todo List</h2>

    <div class="card">
        <form action="{{ route('todos.search') }}" method="GET">
            <input type="text" name="keyword" placeholder="Cari kegiatan...">
            <button class="btn">Search</button>
        </form>
    </div>

    <div class="card">
        <form action="{{ route('todos.store') }}" method="POST">
            @csrf
            <input type="text" name="title" placeholder="Judul" required>
            <textarea name="description" placeholder="Deskripsi"></textarea>
            <input type="date" name="deadline">

            <select name="status">
                <option value="belum">Belum</option>
                <option value="selesai">Selesai</option>
            </select>

            <button class="btn">Tambah</button>
        </form>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Deadline</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            @foreach ($todos as $t)
                <tr>
                    <td>{{ $t->title }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($t->description, 40) }}</td>
                    <td>{{ $t->deadline }}</td>
                    <td class="{{ $t->status }}">{{ $t->status }}</td>
                    <td>
                        <a href="{{ route('todos.edit', $t->id) }}" class="btn">Edit</a>

                        <form action="{{ route('todos.destroy', $t->id) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger">Hapus</button>
                        </form>
                    </td>

                </tr>
            @endforeach

        </table>
    </div>

    {{ $todos->links() }}
@endsection
