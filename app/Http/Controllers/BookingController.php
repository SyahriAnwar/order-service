<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking; // ✅ PENTING: Import model Booking

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::all();
        return view('bookings.index', compact('bookings')); // ✅ Sesuaikan dengan folder views/bookings
    }

    public function create()
    {
        return view('bookings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ruangan' => 'required',
            'nama_pengguna' => 'required',
            'keperluan' => 'required',
            'mulai' => 'required|date',
            'selesai' => 'required|date|after:mulai',
            'status' => 'required'
        ]);

        Booking::create($request->all());

        return redirect()->route('bookings.index')->with('success', 'Pemesanan berhasil dibuat.');
    }

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        return view('bookings.edit', compact('booking'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_ruangan' => 'required',
            'nama_pengguna' => 'required',
            'keperluan' => 'required',
            'mulai' => 'required|date',
            'selesai' => 'required|date|after:mulai',
            'status' => 'required'
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update($request->all());

        return redirect()->route('bookings.index')->with('success', 'Pemesanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Pemesanan berhasil dihapus.');
    }
}
