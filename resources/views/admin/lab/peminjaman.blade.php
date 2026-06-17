@extends('admin.layouts.master') {{-- Sesuaikan dengan layout admin Anda --}}

@section('content')
<div class="container-fluid">
    <h3>Daftar Permohonan Peminjaman</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Mahasiswa</th>
                <th>Alat</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($borrowings as $b)
            <tr>
                <td>{{ $b->nim }}</td>
                <td>{{ $b->nama_alat }}</td>
                <td>{{ $b->status }}</td>
                <td>
                    {{-- Form Setuju --}}
                    <form action="{{ route('admin.borrowings.update', $b->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="Dipinjam">
                        <button type="submit" class="btn btn-success">Setuju</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection