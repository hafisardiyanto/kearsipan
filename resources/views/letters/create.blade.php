@extends('layouts.app')

@section('content')
    <h1>Tambah Surat Masuk</h1>

    <form action="{{ route('letters.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
        <div class="form-group">
            <label for="letter_number">No_Surat</label>
            <input type="text" name="No_Surat" id="No_Surat" class="form-control" value="{{ old('No_Surat') }}">
            @error('No_Surat')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="title">Judul_Surat</label>
            <input type="text" name="title" id="Judul_Surat" class="form-control" value="{{ old('Judul_Surat') }}">
            @error('Judul_Surat')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="sending_date">Tanggal_Pengirim</label>
            <input type="date" name="Tanggal_Pengirim" id="Tanggal_Pengirim" class="form-control" value="{{ old('Tanggal_Pengirim') }}">
            @error('Tanggal_Pengirim')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="sender">Pengirim</label>
            <input type="text" name="Pengirim" id="Pengirim" class="form-control" value="{{ old('Pengirim') }}">
            @error('Pengirim')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="purpose">Maksud_Surat</label>
            <input type="text" name="Maksud_Surat" id="Maksud_Surat" class="form-control" value="{{ old('Maksud_Surat') }}">
            @error('Maksud_Suraty')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary mt-3">Simpan</button>
    </form>
@endsection