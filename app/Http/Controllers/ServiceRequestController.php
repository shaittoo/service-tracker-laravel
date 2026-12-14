<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceRequestController extends Controller
{
    // GET /service-requests : list all requests, newest first
    public function index()
    {
        $serviceRequests = ServiceRequest::latest()->get();

        return view('service-requests.index', [
            'serviceRequests' => $serviceRequests,
            'statuses' => ServiceRequest::STATUSES,
        ]);
    }

    // GET /service-requests/create : show the empty form
    public function create()
    {
        return view('service-requests.create', [
            'statuses' => ServiceRequest::STATUSES,
        ]);
    }

    // POST /service-requests : validate and save a new request
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        ServiceRequest::create($validated);

        return redirect()->route('service-requests.index')
            ->with('success', 'Service request created.');
    }

    // GET /service-requests/{id}/edit : show the form filled with this request
    // Laravel finds the record by id for us (route model binding) and returns 404 if it doesn't exist.
    public function edit(ServiceRequest $serviceRequest)
    {
        return view('service-requests.edit', [
            'serviceRequest' => $serviceRequest,
            'statuses' => ServiceRequest::STATUSES,
        ]);
    }

    // PUT /service-requests/{id} : validate and save changes
    public function update(Request $request, ServiceRequest $serviceRequest)
    {
        $validated = $request->validate($this->rules());

        $serviceRequest->update($validated);

        return redirect()->route('service-requests.index')
            ->with('success', 'Service request updated.');
    }

    // DELETE /service-requests/{id} : remove the request
    public function destroy(ServiceRequest $serviceRequest)
    {
        $serviceRequest->delete();

        return redirect()->route('service-requests.index')
            ->with('success', 'Service request deleted.');
    }

    // Same rules for create and update, so they live in one place.
    private function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:100'],
            'appliance' => ['required', 'string', 'max:100'],
            'issue' => ['required', 'string', 'max:1000'],
            'status' => ['required', Rule::in(ServiceRequest::STATUSES)],
        ];
    }
}
