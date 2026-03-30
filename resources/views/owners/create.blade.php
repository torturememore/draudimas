@extends('layouts.app')

@section('content')
    <h1 class="page-title">Pridėti savininką</h1>

    <form action="{{ route('owners.store') }}" method="POST">
        @csrf

        @include('owners.partials.form', ['owner' => null])

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn-main">Išsaugoti</button>
            <a href="{{ route('owners.index') }}" class="btn-secondary-custom">Grįžti</a>
        </div>
    </form>
@endsection
