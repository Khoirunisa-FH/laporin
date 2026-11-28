<?php

namespace App\Services;

use App\Exceptions\TicketAlreadyClosedException;
use App\Models\Complaint;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class ComplaintService
{
    public function create(User $user, array $data, UploadedFile $photo): Complaint
    {
        return DB::transaction(function () use ($user, $data, $photo) {
            $facility = Facility::findOrFail($data['facility_id']);
            $path = $photo->store('complaints', 'public');

            // Fitur Otomatis P8: Prioritas tinggi jika fasilitas ruang kuliah/lab vital
            $priority = $facility->is_vital ? 'high' : 'medium';

            $complaint = Complaint::create([
                'ticket_code' => 'LPR-' . now()->format('Ym') . '-' . rand(100, 999),
                'user_id'     => $user->id,
                'facility_id' => $facility->id,
                'category'    => $data['category'],
                'title'       => $data['title'],
                'description' => $data['description'],
                'photo_path'  => $path,
                'priority'    => $priority,
                'status'      => 'Menunggu',
            ]);

            $complaint->logs()->create([
                'actor_id' => $user->id,
                'status'   => 'Menunggu',
                'notes'    => 'Pengaduan dibuat oleh pelapor.',
            ]);

            return $complaint->load(['facility', 'logs']);
        });
    }

    public function updateStatus(User $actor, Complaint $complaint, string $newStatus, string $notes): Complaint
    {
        if (in_array($complaint->status, ['Selesai', 'Ditolak'])) {
            throw new TicketAlreadyClosedException('Tiket yang sudah berstatus Selesai atau Ditolak tidak dapat diubah lagi.');
        }

        return DB::transaction(function () use ($actor, $complaint, $newStatus, $notes) {
            $complaint->update(['status' => $newStatus]);

            $complaint->logs()->create([
                'actor_id' => $actor->id,
                'status'   => $newStatus,
                'notes'    => $notes,
            ]);

            return $complaint->fresh(['facility', 'logs']);
        });
    }
}