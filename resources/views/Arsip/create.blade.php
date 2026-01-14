@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Daftar Arsip</h1>
        <a href="{{ route('arsip.create') }}" class="btn btn-primary">Tambah Arsip</a>
        <table class="table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($arsips as $arsip)
                    <tr>
                        <td>{{ $arsip->judul }}</td>
                        <td>{{ $arsip->deskripsi }}</td>
                        <td>
                            <a href="{{ route('arsip.show', $arsip) }}" class="btn btn-info">Lihat</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
