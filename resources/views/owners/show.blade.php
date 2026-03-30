@extends('layouts.app')

@section('content')
    <h1 class="page-title">Savininko informacija</h1>

    <div class="info-card"><strong>ID:</strong> {{ $owner->id }}</div>
    <div class="info-card"><strong>Vardas:</strong> {{ $owner->name }}</div>
    <div class="info-card"><strong>Pavardė:</strong> {{ $owner->surname }}</div>
    <div class="info-card"><strong>Telefonas:</strong> {{ $owner->phone }}</div>
    <div class="info-card"><strong>El. paštas:</strong> {{ $owner->email }}</div>
    <div class="info-card"><strong>Adresas:</strong> {{ $owner->address }}</div>

    <div class="d-flex gap-2 mt-4">
        <a href="{{ route('owners.edit', $owner) }}" class="btn-warning-custom">Redaguoti</a>
        <a href="{{ route('owners.index') }}" class="btn-secondary-custom">Grįžti</a>
    </div>
@endsection
