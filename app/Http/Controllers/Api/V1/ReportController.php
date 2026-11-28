<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function monthly(Request $request): JsonResponse
    {
        if ($request->user()->role !== 'kabag_sarpras') {
            return response()->json(['message' => 'Akses ditolak. Khusus Kepala Bagian Sarpras.'], 403);
        }

        $month = $request->input('month', now()->month);
        $year  = $request->input('year', now()->year);

        $baseQuery = Complaint::whereMonth('created_at', $month)->whereYear('created_at', $year);

        return response()->json([
            'data' => [
                'periode'        => "{$year}-{$month}",
                'total_laporan'  => (clone $baseQuery)->count(),
                'menunggu'       => (clone $baseQuery)->where('status', 'Menunggu')->count(),
                'diproses'       => (clone $baseQuery)->where('status', 'Diproses')->count(),
                'selesai'        => (clone $baseQuery)->where('status', 'Selesai')->count(),
                'ditolak'        => (clone $baseQuery)->where('status', 'Ditolak')->count(),
                'prioritas_tinggi' => (clone $baseQuery)->where('priority', 'high')->count(),
            ]
        ]);
    }
}