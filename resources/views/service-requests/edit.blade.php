@extends('layouts.app')

@section('title', 'Edit service request')

@section('content')
    <h1 class="h3 mb-4">Edit service request #{{ $serviceRequest->id }}</h1>

    <form method="POST" action="{{ route('service-requests.update', $serviceRequest) }}" class="card card-body">
        @csrf
        @method('PUT')
        @include('service-requests._form')
        <div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('service-requests.index') }}" class="btn btn-link">Cancel</a>
        </div>
    </form>
@endsection
