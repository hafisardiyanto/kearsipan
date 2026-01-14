@extends('layouts.app')

@section('content')

    <h1>Edit Surat Masuk</h1>

    <form action="{{ url('letters/update/'. $letter->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="no_surat">No Surat</label>
            <input type="text" class="form-control" id="no_surat" name="no_surat" value="{{ $letter->no_surat }}">
            @error('No_Surat')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="judul_surat">Judul Surat</label>
            <input type="text" class="form-control" id="judul_surat" name="judul_surat" value="{{ $letter->judul_surat }}">
            @error('Judul_Surat')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_surat">Tanggal Surat</label>
            <input type="date" class="form-control" id="tanggal_surat" name="tanggal_surat" value="{{ $letter->tanggal_surat }}">
            @error('Tanggal_Pengirim')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="pengirim">Pengirim</label>
            <input type="text" class="form-control" id="pengirim" name="pengirim" value="{{ $letter->pengirim }}">
            @error('Pengirim')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="maksud_surat">Maksud Surat</label>
            <textarea class="form-control" id="maksud_surat" name="maksud_surat">{{ $letter->maksud_surat }}</textarea>
            @error('Maksud_Suraty')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        
    </form>
@endsection
