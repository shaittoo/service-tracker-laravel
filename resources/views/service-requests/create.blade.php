@extends('layouts.app')

@section('title', 'New service request')

@section('content')
    <h1 class="h3 mb-4">New service request</h1>

    <form method="POST" action="{{ route('service-requests.store') }}" class="card card-body">
        @csrf
        @include('service-requests._form', ['serviceRequest' => null])
        <div>
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('service-requests.index') }}" class="btn btn-link">Cancel</a>
        </div>
    </form>
@endsection
