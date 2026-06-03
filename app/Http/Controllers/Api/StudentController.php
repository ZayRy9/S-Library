<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Anggota;
use App\Models\Borrowing;

class StudentController extends Controller
{
    // 1. GET PROFILE SISWA
    public function profile(Request $request)
    {
        $user = $request->user(); 
        $member = $user->member; // ✅ Jauh lebih aman dan cepat menggunakan relasi langsung

        if (!$member) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data anggota perpustakaan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => [
                'name'     => $member->name,
                'class'    => $member->class,
                'phone'    => $member->phone,
                'rfid_uid' => $member->rfid_uid,
            ]
        ], 200);
    }

    // 2. GET HISTORY PEMINJAMAN
    public function history(Request $request)
    {
        $user = $request->user();
        $member = $user->member; // ✅ Gunakan relasi

        if (!$member) {
            return response()->json(['status' => 'error', 'message' => 'Member tidak ditemukan'], 404);
        }

        $history = Borrowing::with('bookCopy.book')
            ->where('member_id', $member->id)
            ->orderBy('borrow_date', 'desc')
            ->get()
            ->map(function ($loan) {
                return [
                    'id'            => $loan->id,
                    'book_title'    => $loan->bookCopy->book->title ?? 'Buku Tidak Diketahui',
                    'book_cover'    => $loan->bookCopy->book->cover_image ?? null,
                    'borrow_date'   => \Carbon\Carbon::parse($loan->borrow_date)->format('d M Y'),
                    'due_date'      => \Carbon\Carbon::parse($loan->due_date)->format('d M Y'),
                    'status'        => $loan->status,
                    'fine'          => $loan->fine > 0 ? $loan->fine : $loan->calculateFine(),
                ];
            });

        return response()->json(['status' => 'success', 'data' => $history], 200);
    }
}