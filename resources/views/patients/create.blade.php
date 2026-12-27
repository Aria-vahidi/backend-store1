<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ثبت اطلاعات بیمار</title>
</head>
<body>

    <h2>فرم ثبت اطلاعات بیمار</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if($errors->any())
        <div style="color: red;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.patients.store') }}" method="POST">
        @csrf

        <div>
            <label for="first_name">نام:</label>
            <input type="text" name="first_name" id="first_name"
                   value="{{ old('first_name') }}" required>
        </div>

        <div>
            <label for="last_name">نام خانوادگی:</label>
            <input type="text" name="last_name" id="last_name"
                   value="{{ old('last_name') }}" required>
        </div>

        <div>
            <label for="national_code">کد ملی:</label>
            <input type="text" name="national_code" id="national_code"
                   value="{{ old('national_code') }}"
                   maxlength="10" inputmode="numeric" required>
        </div>

        <div>
            <label for="date_of_birth">تاریخ تولد:</label>
            <input type="date" name="date_of_birth" id="date_of_birth"
                   value="{{ old('date_of_birth') }}" required>
        </div>

        <div>
            <label for="gender">جنسیت:</label>
            <select name="gender" id="gender" required>
                <option value="">انتخاب کنید</option>
                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>مرد</option>
                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>زن</option>
            </select>
        </div>

        <div>
            <label for="insurance_type">نوع بیمه:</label>
            <input type="text" name="insurance_type" id="insurance_type"
                   value="{{ old('insurance_type') }}" required>
        </div>

        <div>
            <label for="medical_history">سوابق پزشکی:</label>
            <textarea name="medical_history" id="medical_history">{{ old('medical_history') }}</textarea>
        </div>

        <div>
            <button type="submit">ثبت اطلاعات</button>
        </div>

    </form>

</body>
</html>