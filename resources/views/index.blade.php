@extends('layouts.app')

@section('content')
    <h1>Daftar Surat Masuk</h1>

    <!-- Link ke halaman tambah surat masuk -->
    <a href="{{ route('letters.create') }}" class="btn btn-primary mb-3">Tambah Surat Masuk</a>

    <!-- Filter Tahun -->
    <form action="{{ route('letters.index') }}" method="GET">
        <label for="year">Filter Tahun:</label>
        <select name="year" id="year" class="form-select d-inline-block w-auto">
            <option value="">Semua Tahun</option>
            @foreach(range(date('Y'), 2000) as $year)
                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
    </form>

    <!-- Tabel Surat Masuk -->
    @if ($letters->count() > 0)
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>No Surat</th>
                    <th>Judul Surat</th>
                    <th>Tanggal Pengirim</th>
                    <th>Pengirim</th>
                    <th>Maksud Surat</th>
                    <th>Ekstensi Berkas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($letters as $letter)
                    <tr>
                        <td>{{ $letter->no_surat }}</td>
                        <td>{{ $letter->judul_surat }}</td>
                        <td>{{ \Carbon\Carbon::parse($letter->tanggal_surat)->format('d-m-Y') }}</td>
                        <td>{{ $letter->pengirim }}</td>
                        <td>{{ $letter->maksud_surat }}</td>
                        <td>{{ strtoupper($letter->file_extension ?? '-') }}</td>
                        <td>
                            <a href="{{ route('letters.edit', $letter->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('letters.destroy', $letter->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Yakin ingin menghapus surat ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Paginasi -->
        <div class="mt-3">
            {{ $letters->links() }}
        </div>
    @else
        <p>Belum ada surat masuk yang tersedia.</p>
    @endif
@endsection
