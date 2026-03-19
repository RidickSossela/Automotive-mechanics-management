@extends('layouts.app')
@section('title', 'Services')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Services</h1>
    <a class="btn btn-primary" href="{{ route('services.create') }}">New Service</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-auto"><input name="code" value="{{ request('code') }}" class="form-control" placeholder="Code"></div>
    <div class="col-auto">
        <select name="template" class="form-select">
            <option value="">All</option>
            <option value="1" {{ request('template') === '1' ? 'selected' : '' }}>Templates</option>
            <option value="0" {{ request('template') === '0' ? 'selected' : '' }}>Instances</option>
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div>
</form>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Code</th>
            <th>Description</th>
            <th>Inicio</th>
            <th>Termino</th>
            <th>Status</th>
            <th>Valor</th>
            <th>Desconto</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach($services as $s)
        <tr>
            <td>
                {{ $s->code }}
                <!-- @if(is_null($s->service_template_id))
                <span class="badge bg-info ms-2">Template</span>
                @endif -->
            </td>
            <td>{{ $s->description }}</td>
            <td>{{ $s->startDateTime }}</td>
            <td>{{ $s->endDateTime }}</td>
            <td>{{ $s->status }}</td>
            <td>{{ $s->value }}</td>
            <td>{{ $s->discount }}</td>
            <td><x-actions :show-url="route('services.show', $s)" :edit-url="route('services.edit', $s)" :delete-url="route('services.destroy', $s)" /></td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $services->links() }}
@endsection