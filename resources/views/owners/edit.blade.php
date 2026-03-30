@extends('layouts.app')

@section('content')
    <h1 class="page-title">Redaguoti savininką</h1>

    <form action="{{ route('owners.update', $owner) }}" method="POST">
        @csrf
        @method('PUT')

        @include('owners.partials.form', ['owner' => $owner])

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn-main">Atnaujinti</button>
            <a href="{{ route('owners.index') }}" class="btn-secondary-custom">Grįžti</a>
        </div>
    </form>
@endsection
