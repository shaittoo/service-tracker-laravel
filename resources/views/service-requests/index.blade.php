@extends('layouts.app')

@section('title', 'Service requests')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Service requests</h1>
        <div>
            <a href="/api/service-requests" class="btn btn-outline-secondary btn-sm" target="_blank">View JSON</a>
            <a href="{{ route('service-requests.create') }}" class="btn btn-primary btn-sm">New request</a>
        </div>
    </div>

    @if ($serviceRequests->isEmpty())
        <p class="text-muted">No service requests yet.</p>
    @else
        <table class="table table-striped bg-white align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Appliance</th>
                    <th>Issue</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($serviceRequests as $serviceRequest)
                    <tr>
                        <td>{{ $serviceRequest->id }}</td>
                        <td>{{ $serviceRequest->customer_name }}</td>
                        <td>{{ $serviceRequest->appliance }}</td>
                        <td>{{ $serviceRequest->issue }}</td>
                        <td>
                            {{-- Changing this saves right away through the API, no page reload --}}
                            <select class="form-select form-select-sm status-select" data-id="{{ $serviceRequest->id }}">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected($serviceRequest->status === $status)>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="status-message text-muted"></small>
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('service-requests.edit', $serviceRequest) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('service-requests.destroy', $serviceRequest) }}" class="d-inline"
                                  onsubmit="return confirm('Delete this request?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection

@push('scripts')
<script>
    // When a status dropdown changes, send the new status to the API with fetch (AJAX)
    document.querySelectorAll('.status-select').forEach((select) => {
        select.addEventListener('change', async () => {
            const message = select.nextElementSibling;
            message.textContent = 'Saving...';

            try {
                const response = await fetch(`/api/service-requests/${select.dataset.id}/status`, {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ status: select.value }),
                });

                if (!response.ok) {
                    throw new Error(`Request failed with ${response.status}`);
                }

                const updated = await response.json();
                message.textContent = `Saved as ${updated.status}`;
            } catch (error) {
                message.textContent = 'Could not save. Try again.';
                console.error(error);
            }
        });
    });
</script>
@endpush
