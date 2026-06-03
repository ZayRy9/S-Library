<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Borrowing;
use App\Services\WhatsappService;
use Carbon\Carbon;

class SendDueNotifications extends Command
{
    protected $signature = 'notify:due-dates';
    protected $description = 'Kirim notifikasi WA + update denda keterlambatan';

    public function handle(WhatsappService $waService)
    {
        $this->info('Memulai pengecekan notifikasi...');
        $today = Carbon::today();

        // ===============================
        // 1️⃣ H-1 (Besok jatuh tempo)
        // ===============================
        $tomorrow = $today->copy()->addDay();

        $loansHMin1 = Borrowing::whereDate('due_date', $tomorrow)
            ->where('status', 'active')
            ->with(['member','book'])
            ->get();

        foreach ($loansHMin1 as $loan) {
            $pesan =
                "Halo {$loan->member->name},\n\n" .
                "📚 Buku: {$loan->book->title}\n" .
                "⏰ Batas pengembalian: BESOK ({$loan->due_date})\n\n" .
                "Mohon dipersiapkan. Terima kasih.";

            $waService->sendMessage($loan->member->phone, $pesan);
        }

        // ===============================
        // 2️⃣ Hari H (Jatuh tempo)
        // ===============================
        $loansToday = Borrowing::whereDate('due_date', $today)
            ->where('status', 'active')
            ->with(['member','book'])
            ->get();

        foreach ($loansToday as $loan) {
            $pesan =
                "Halo {$loan->member->name},\n\n" .
                "📚 Buku: {$loan->book->title}\n" .
                "⚠️ Hari ini adalah batas terakhir pengembalian.\n\n" .
                "Harap segera dikembalikan untuk menghindari denda.";

            $waService->sendMessage($loan->member->phone, $pesan);
        }

        // ===============================
        // 3️⃣ TERLAMBAT (H+)
        // ===============================
        $overdueLoans = Borrowing::whereDate('due_date', '<', $today)
            ->whereIn('status', ['active','overdue'])
            ->with(['member','book'])
            ->get();

        foreach ($overdueLoans as $loan) {

            $daysLate = Carbon::parse($loan->due_date)->diffInDays($today);
            $fine = $daysLate * 1000;

            $loan->update([
                'status' => 'overdue',
                'fine'   => $fine
            ]);

            $pesan =
                "🚨 PERINGATAN KETERLAMBATAN 🚨\n\n" .
                "Halo {$loan->member->name},\n\n" .
                "📚 Buku : {$loan->book->title}\n" .
                "⏰ Terlambat : {$daysLate} hari\n" .
                "💰 Denda : Rp " . number_format($fine,0,',','.') . "\n\n" .
                "Mohon SEGERA mengembalikan buku.\nTerima kasih.";

            $waService->sendMessage($loan->member->phone, $pesan);

            $this->info("Overdue: {$loan->member->name} | {$daysLate} hari | Rp {$fine}");
        }

        $this->info('Selesai mengirim seluruh notifikasi.');
    }
}
