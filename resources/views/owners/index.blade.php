@extends('layouts.app')

@section('content')
    <h1 class="page-title">Automobilių savininkai</h1>

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>Valdykite savininkų sąrašą: pridėjimas, redagavimas ir šalinimas.</div>
        <a href="{{ route('owners.create') }}" class="btn-main">+ Pridėti savininką</a>
    </div>

    <div class="table-wrap">
        <table class="custom-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Vardas</th>
                <th>Pavardė</th>
                <th>Telefonas</th>
                <th>El. paštas</th>
                <th>Adresas</th>
                <th>Veiksmai</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($owners as $owner)
                <tr>
                    <td>{{ $owner->id }}</td>
                    <td>{{ $owner->name }}</td>
                    <td>{{ $owner->surname }}</td>
                    <td>{{ $owner->phone }}</td>
                    <td>{{ $owner->email }}</td>
                    <td>{{ $owner->address }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                            <a href="{{ route('owners.show', $owner) }}" class="btn-secondary-custom">Peržiūrėti</a>
                            <a href="{{ route('owners.edit', $owner) }}" class="btn-warning-custom">Redaguoti</a>

                            <form action="{{ route('owners.destroy', $owner) }}" method="POST" onsubmit="return confirm('Ar tikrai norite ištrinti?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger-custom">Ištrinti</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Savininkų dar nėra.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $owners->links() }}
    </div>
@endsection
