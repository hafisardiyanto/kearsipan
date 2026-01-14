@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Register') }}</div>
                <div class="card-body">
                <form action="{{ route('register.store') }}" method="POST">
    @csrf
    <div>
        <label for="name">Nama</label>
        <input type="text" name="name" id="name" required>
    </div>
    <div>
        <label for="email">Email</label>
        <input type="email" name="email" id="email" required>
    </div>
    <div>
        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>
    </div>
    <div>
        <label for="role">Role</label>
        <select name="role" id="role" required>
            <option value="hrd">HRD</option>
            <option value="manager">Manager</option>
            <option value="karyawan">Karyawan</option>
        </select>
    </div>
    <button type="submit">Daftar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
