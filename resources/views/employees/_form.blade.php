<div class="mb-3">
    <label class="form-label">اسم الموظف</label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $employee->name ?? '') }}">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">التليفون</label>
    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
           value="{{ old('phone', $employee->phone ?? '') }}">
    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

  <div class="mb-3">
    <label class="form-label">الإيميل</label>
    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $employee->email ?? '') }}">
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">الفرع</label>
    <select name="branch_id" class="form-select @error('branch_id') is-invalid @enderror">
        <option value="">اختر الفرع</option>
        @foreach ($branches as $branch)
            <option value="{{ $branch->id }}"
                @selected(old('branch_id', $employee->branch_id ?? '') == $branch->id)>
                {{ $branch->name }}
            </option>
        @endforeach
    </select>
    @error('branch_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">القسم</label>
    <select name="department_id" class="form-select @error('department_id') is-invalid @enderror">
        <option value="">اختر القسم</option>
        @foreach ($departments as $department)
            <option value="{{ $department->id }}"
                @selected(old('department_id', $employee->department_id ?? '') == $department->id)>
                {{ $department->name }}
            </option>
        @endforeach
    </select>
    @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">الوظيفة</label>
    <select name="job_title_id" class="form-select @error('job_title_id') is-invalid @enderror">
        <option value="">اختر الوظيفة</option>
        @foreach ($jobTitles as $jobTitle)
            <option value="{{ $jobTitle->id }}"
                @selected(old('job_title_id', $employee->job_title_id ?? '') == $jobTitle->id)>
                {{ $jobTitle->name }}
            </option>
        @endforeach
    </select>
    @error('job_title_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">الصورة</label>
    @if (!empty($employee->photo))
        <div class="mb-2">
            <img src="{{ asset('storage/' . $employee->photo) }}" width="100" class="rounded">
        </div>
    @endif
    <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror">
    @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button class="btn btn-primary">حفظ</button>
<a href="{{ route('employees.index') }}" class="btn btn-secondary">رجوع</a>