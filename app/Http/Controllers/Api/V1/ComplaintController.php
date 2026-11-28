<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComplaintRequest;
use App\Http\Requests\UpdateStatusRequest;
use App\Http\Resources\ComplaintResource;
use App\Models\Complaint;
use App\Services\ComplaintService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class ComplaintController extends Controller
{
    public function __construct(private ComplaintService $service) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Complaint::class);

        $query = Complaint::with('facility')->latest();
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return ComplaintResource::collection($query->paginate(20));
    }

    public function mine(Request $request): AnonymousResourceCollection
    {
        $complaints = Complaint::with('facility')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(20);

        return ComplaintResource::collection($complaints);
    }

    public function store(StoreComplaintRequest $request): JsonResponse
    {
        Gate::authorize('create', Complaint::class);

        $complaint = $this->service->create(
            $request->user(),
            $request->validated(),
            $request->file('photo')
        );

        return (new ComplaintResource($complaint))
            ->additional(['message' => 'Pengaduan berhasil dikirim'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Complaint $complaint): ComplaintResource
    {
        Gate::authorize('view', $complaint);
        return new ComplaintResource($complaint->load(['facility', 'logs']));
    }

    public function updateStatus(UpdateStatusRequest $request, Complaint $complaint): JsonResponse
    {
        Gate::authorize('updateStatus', $complaint);

        $updated = $this->service->updateStatus(
            $request->user(),
            $complaint,
            $request->status,
            $request->notes
        );

        return (new ComplaintResource($updated))
            ->additional(['message' => 'Status pengaduan berhasil diperbarui'])
            ->response();
    }
}