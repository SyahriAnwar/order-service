@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 text-primary">Edit Pemesanan</h2>

    <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
        @csrf
        @method('PUT')

        @include('bookings.form', ['booking' => $booking])

        <button type="submit" class="btn btn-primary mt-3">Update</button>
        <a href="{{ route('bookings.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </form>
</div>
@endsection
