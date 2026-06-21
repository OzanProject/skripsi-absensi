<?php

namespace App\Listeners;

use App\Events\AttendanceRecorded;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Log;

class SendWhatsappNotification
{
    protected WhatsAppService $whatsAppService;

    public function __construct(WhatsAppService $whatsAppService)
    {
        $this->whatsAppService = $whatsAppService;
    }

    public function handle(AttendanceRecorded $event): void
    {
        $absence = $event->absence;
        $student = $absence->student;

        // Ambil semua orang tua yang terhubung dengan siswa
        $parents = $student->parents;

        if ($parents->isEmpty()) {
            Log::info("WA: Siswa {$student->name} tidak memiliki data orang tua.");
            return;
        }

        foreach ($parents as $parent) {
            $phoneNumber = $parent->phone_number;
            $parentName  = $parent->name;

            if (empty($phoneNumber)) {
                Log::warning("WA: Orang tua {$parentName} tidak memiliki nomor HP.");
                continue;
            }

            // Format pesan notifikasi
            $message = sprintf(
                "Yth. Bapak/Ibu %s,\n\nSiswa/i *%s* (%s) telah tercatat ABSENSI pada pukul *%s* dengan status *%s*.\n\nMohon diperhatikan kehadiran putra/putri Anda.\n\n_(Sistem E-Absensi Sekolah)_",
                $parentName,
                $student->name,
                $student->kelas->name ?? 'N/A',
                $absence->attendance_time->format('H:i'),
                strtoupper($absence->status)
            );

            // Kirim via WhatsAppService (Fonnte)
            $this->whatsAppService->sendNotification($phoneNumber, $message);
        }
    }
}