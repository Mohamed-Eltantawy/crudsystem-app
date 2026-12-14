<div class="mb-3">
    <label class="form-label">اسم الفرع</label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $branch->name ?? '') }}">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">العنوان</label>
    <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
           value="{{ old('address', $branch->address ?? '') }}">
    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button class="btn btn-primary">حفظ</button>
<a href="{{ route('branches.index') }}" class="btn btn-secondary">رجوع</a>