<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود مدیر | پنل مدیریت</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Tahoma, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f1f5f9;
        }

        .login-box {
            width: 90%;
            max-width: 400px;
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
        }

        h2 {
            text-align: center;
            color: #1e293b;
            margin-bottom: 28px;
        }

        label {
            display: block;
            margin: 15px 0 8px;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
        }

        input:focus {
            border-color: #2563eb;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 8px;
        }
    </style>
</head>

<body>

    <div class="login-box">
        <h2>ورود به پنل مدیریت</h2>

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf

            <label>نام کاربری</label>
            <input
                type="text"
                name="username"
                value="{{ old('username') }}"
                placeholder="نام کاربری خود را وارد کنید"
                required
            >

            <label>رمز عبور</label>
            <input
                type="password"
                name="password"
                placeholder="رمز عبور خود را وارد کنید"
                required
            >

            @if ($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif

            <button type="submit">ورود</button>
        </form>
    </div>

</body>
</html>