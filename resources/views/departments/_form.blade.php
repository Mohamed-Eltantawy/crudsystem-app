<div class="mb-3">
    <label class="form-label">اسم القسم</label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $department->name ?? '') }}">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button class="btn btn-primary">حفظ</button>
<a href="{{ route('departments.index') }}" class="btn btn-secondary">رجوع</a>