{{-- Shared by create and edit. $serviceRequest is null on the create page. --}}
<div class="mb-3">
    <label for="customer_name" class="form-label">Customer name</label>
    <input type="text" id="customer_name" name="customer_name"
           class="form-control @error('customer_name') is-invalid @enderror"
           value="{{ old('customer_name', $serviceRequest->customer_name ?? '') }}">
    @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="appliance" class="form-label">Appliance</label>
    <input type="text" id="appliance" name="appliance"
           class="form-control @error('appliance') is-invalid @enderror"
           value="{{ old('appliance', $serviceRequest->appliance ?? '') }}">
    @error('appliance') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="issue" class="form-label">Issue</label>
    <textarea id="issue" name="issue" rows="3"
              class="form-control @error('issue') is-invalid @enderror">{{ old('issue', $serviceRequest->issue ?? '') }}</textarea>
    @error('issue') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
        @foreach ($statuses as $status)
            <option value="{{ $status }}" @selected(old('status', $serviceRequest->status ?? 'new') === $status)>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>
    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
