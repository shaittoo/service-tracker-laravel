<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceRequestController extends Controller
{
    // GET /api/service-requests?status=new : JSON list, optionally filtered by status
    public function index(Request $request)
    {
        $query = ServiceRequest::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        return response()->json($query->get());
    }

    // PATCH /api/service-requests/{id}/status : change only the status, return the updated record
    public function updateStatus(Request $request, ServiceRequest $serviceRequest)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(ServiceRequest::STATUSES)],
        ]);

        $serviceRequest->update($validated);

        return response()->json($serviceRequest);
    }
}
