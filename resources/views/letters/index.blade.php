@extends('layouts.app')

@section('content')
    <h1>Daftar Surat Masuk</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th> Id </th>
                <th>No Surat</th>
                <th>Judul Surat</th>
                <th>Tanggal Surat</th>
                <th>Pengirim</th>
                <th>Maksud Surat</th>
                <th>File</th>
                <th>Aksi</th>
                <th>Persetujuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($letters as $letter)
                <tr>
                    <td>{{ $letter->id}}</td>
                    <td>{{ $letter->no_surat }}</td>
                    <td>{{ $letter->judul_surat }}</td>
                    <td>{{ $letter->tanggal_surat }}</td>
                    <td>{{ $letter->pengirim }}</td>
                    <td>{{ $letter->maksud_surat }}</td>
                    <td>
                        @if($letter->file_path)
                            <a href="{{ asset('storage/letters/' . basename($letter->file_path)) }}" target="_blank">Lihat File</a>
                        @else
                            Tidak ada file
                        @endif
                    </td>
                    <td>
                    <a href="{{ route('letters.edit', $letter->id) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('letters.destroy', $letter->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger">Hapus</button>
                      </form>
                      @if (session('success'))
                      <div class="alert alert-success">
                        {{ session('success') }}
                      </div>
                      @endif
                    </td>
                    <td>Setuju</td>
                    
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
