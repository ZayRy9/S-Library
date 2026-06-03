<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Attendance;
use Carbon\Carbon;

class Esp32Controller extends Controller
{
    /**
     * =========================
     * PEMINJAMAN BUKU
     * =========================
     */
    public function borrow(Request $request)
    {
        $request->validate([
            'member_uid' => 'required',
            'book_uid'   => 'required',
        ]);

        $member = Member::where('rfid_uid', $request->member_uid)->first();
        $book   = Book::where('rfid_uid', $request->book_uid)->first();

        if (!$member) {
            return response()->json(['message' => 'Kartu Anggota Tidak Dikenal'], 404);
        }

        if (!$book) {
            return response()->json(['message' => 'Buku Tidak Dikenal'], 404);
        }

        $activeLoan = Borrowing::where('member_id', $member->id)
            ->whereIn('status', ['active', 'overdue', 'due_soon', 'due_today'])
            ->exists();

        if ($activeLoan) {
            return response()->json([
                'message' => 'Kembalikan Buku Lama!'
            ], 400); 
        }

        if ($book->status !== 'available') {
            return response()->json(['message' => 'Buku Sedang Dipinjam'], 400);
        }

        $borrowDate = Carbon::now();
        $dueDate    = Carbon::now()->addDays(7);

        Borrowing::create([
            'member_id'   => $member->id,
            'book_id'     => $book->id,
            'borrow_date' => $borrowDate,
            'due_date'    => $dueDate,
            'status'      => 'active'
        ]);

        $book->update(['status' => 'borrowed']);

        return response()->json([
            'message' => 'Peminjaman Berhasil',
            'data' => [
                'member' => $member->name,
                'book'   => $book->title,
                'due'    => $dueDate->format('Y-m-d')
            ]
        ]);
    }

    /**
     * =========================
     * PENGEMBALIAN BUKU
     * =========================
     */
    public function returnBook(Request $request)
    {
        $request->validate(['book_uid' => 'required']);

        $book = Book::where('rfid_uid', $request->book_uid)->first();
        if (!$book) return response()->json(['message' => 'Buku Tidak Dikenal'], 404);

        $transaction = Borrowing::where('book_id', $book->id)
            ->whereIn('status', ['active','due_today','due_soon','overdue'])
            ->latest()
            ->first();

        if (!$transaction) return response()->json(['message' => 'Transaksi Tidak Ditemukan'], 404);

        $now = Carbon::now();
        
        $fine = $transaction->calculateFine($now);

        if ($fine > 0) {
            $lateDays = Carbon::parse($transaction->due_date)->diffInDays($now);
            
            $transaction->update(['status' => 'overdue']);

            return response()->json([
                'message'   => 'DENDA BELUM DIBAYAR',
                'blocked'   => true,
                'late_days' => $lateDays,
                'fine'      => $fine
            ], 403); 
        }

        $transaction->update([
            'return_date' => $now,
            'status'      => 'returned',
            'fine'        => 0
        ]);

        $book->update(['status' => 'available']);

        return response()->json([
            'message' => 'Pengembalian Berhasil',
            'status'  => 'returned'
        ]);
    }

    /**
     * =========================
     * CEK KARTU (MEMBER / BUKU)
     * =========================
     */
    public function checkCard(Request $request)
    {
        $uid = $request->input('uid');

        // CEK MEMBER
        $member = Member::where('rfid_uid', $uid)->first();
        if ($member) {
            $loan = Borrowing::where('member_id', $member->id)
                ->whereIn('status', ['active','due_today','due_soon','overdue'])
                ->latest()
                ->first();

            if ($loan) {
                return response()->json([
                    'type'    => 'member',
                    'loan'    => true,
                    'overdue' => $loan->status === 'overdue'
                ]);
            }

            return response()->json([
                'type' => 'member',
                'loan' => false
            ]);
        }

        // CEK BUKU
        $book = Book::where('rfid_uid', $uid)->first();
        if ($book) {
            $borrow = Borrowing::where('book_id', $book->id)
                ->whereIn('status', ['active','due_soon','due_today','overdue'])
                ->latest()
                ->first();

            if ($borrow) {
                $today = Carbon::today();
                $due   = Carbon::parse($borrow->due_date);

                if ($today->lt($due)) {
                    $diff = $today->diffInDays($due);

                    if ($diff == 1) {
                        $borrow->update(['status' => 'due_soon']);
                        $info = 'H-1';
                    } else {
                        $info = 'Dipinjam';
                    }

                } elseif ($today->equalTo($due)) {
                    $borrow->update(['status' => 'due_today']);
                    $info = 'Jatuh Tempo';

                } else {
                    $borrow->update(['status' => 'overdue']);
                    $info = 'Terlambat';
                }

                return response()->json([
                    'type'  => 'book',
                    'title' => $book->title,
                    'status'=> $info
                ]);
            }

            return response()->json([
                'type'  => 'book',
                'title' => $book->title,
                'status'=> 'Tersedia'
            ]);
        }

        return response()->json(['message' => 'Kartu Tidak Dikenal'], 404);
    }

    /**
     * =========================
     * PRESENSI / ATTENDANCE
     * =========================
     */
    public function attendance(Request $request)
    {
        $uid = $request->uid;
        $member = Member::where('rfid_uid', $uid)->first();

        if (!$member) {
            return response()->json(['message' => 'Kartu Tidak Dikenal'], 404);
        }

        $today = Carbon::today();
        $alreadyPresent = Attendance::where('member_id', $member->id)
                            ->where('date', $today)
                            ->exists();

        if ($alreadyPresent) {
            return response()->json([
                'message' => 'Sudah Absen',
                'data' => ['name' => $member->name]
            ], 200);
        }

        Attendance::create([
            'member_id' => $member->id,
            'date'      => $today,
            'time_in'   => Carbon::now()->format('H:i:s'),
        ]);

        return response()->json([
            'message' => 'Hadir',
            'data' => ['name' => $member->name]
        ]);
    }
}