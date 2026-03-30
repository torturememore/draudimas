<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Vardas</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $owner->name ?? '') }}">
        @error('name')
        <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Pavardė</label>
        <input type="text" name="surname" class="form-control" value="{{ old('surname', $owner->surname ?? '') }}">
        @error('surname')
        <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Telefonas</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $owner->phone ?? '') }}">
        @error('phone')
        <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">El. paštas</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $owner->email ?? '') }}">
        @error('email')
        <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Adresas</label>
        <input type="text" name="address" class="form-control" value="{{ old('address', $owner->address ?? '') }}">
        @error('address')
        <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>
