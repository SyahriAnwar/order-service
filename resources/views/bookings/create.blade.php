@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 text-primary">Tambah Pemesanan</h2>

    <form action="{{ route('bookings.store') }}" method="POST">
        @csrf

        @include('bookings.form', ['booking' => null])

        <button type="submit" class="btn btn-success mt-3">Simpan</button>
        <a href="{{ route('bookings.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </form>
</div>
@endsection
