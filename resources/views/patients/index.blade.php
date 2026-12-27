<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لیست بیماران</title>
</head>
<body>

    <h2>لیست بیماران</h2>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>نام</th>
                <th>نام خانوادگی</th>
                <th>کد ملی</th>
                <th>تاریخ تولد</th>
                <th>جنسیت</th>
                <th>نوع بیمه</th>
                <th>سوابق پزشکی</th>
                <th>حذف</th>
                <th>ویرایش</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($patients as $patient)
                <tr>
                    <td>{{ $patient->id }}</td>
                    <td>{{ $patient->first_name }}</td>
                    <td>{{ $patient->last_name }}</td>
                    <td>{{ $patient->national_code }}</td>
                    <td>{{ $patient->date_of_birth }}</td>
                    <td>{{ $patient->gender }}</td>
                    <td>{{ $patient->insurance_type }}</td>
                    <td>{{ $patient->medical_history }}</td>
                    <td>
                        <form action="{{route('admin.patients.destroy',$patient->id)}}" method="post">
                    @csrf
                    @method('delete')
                    <input type="submit" value="حذف">
                </form>
                    </td>
                    <td>
                        <a href="{{route('admin.patients.edit',$patient->id)}}">ویرایش</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">هنوز بیماری ثبت نشده است.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>