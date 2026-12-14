<div class="mb-3">
    <label class="form-label">اسم الوظيفة</label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $jobTitle->name ?? '') }}">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button class="btn btn-primary">حفظ</button>
<a href="{{ route('job-titles.index') }}" class="btn btn-secondary">رجوع</a>