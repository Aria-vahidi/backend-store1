<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('admin.patients.update',$patients->id) }}" method="POST">
        @csrf
        @method('put')
        <div>
            <label for="first_name">نام:</label>
            <input type="text" name="first_name" id="first_name"
                   value="{{$patients->first_name}}" required>
        </div>

        <div>
            <label for="last_name">نام خانوادگی:</label>
            <input type="text" name="last_name" id="last_name"
                   value="{{$patients->last_name}}" required>
        </div>

        <div>
            <label for="national_code">کد ملی:</label>
            <input type="text" name="national_code" id="national_code"
                   value="{{$patients->national_code}}"
                   maxlength="10" inputmode="numeric" required>
        </div>

        <div>
            <label for="date_of_birth">تاریخ تولد:</label>
            <input type="date" name="date_of_birth" id="date_of_birth"
                   value="{{$patients->date_of_birth}}" required>
        </div>

        <div>
           <label for="gender">جنسیت:</label>

            <select name="gender" id="gender" required>
                <option value="">انتخاب کنید</option>
                <option value="male">مرد</option>
                <option value="female">زن</option>
            </select>
        </div>

        <div>
            <label for="insurance_type">نوع بیمه:</label>
            <input type="text" name="insurance_type" id="insurance_type"
                   value="{{$patients->insurance_type}}" required>
        </div>

        <div>
            <label for="medical_history">سوابق پزشکی:</label>
            <textarea name="medical_history" id="medical_history">{{$patients->medical_history}}</textarea>
        </div>

        <div>
            <button type="submit">ثبت اطلاعات</button>
        </div>

    </form>

</body>
</html>