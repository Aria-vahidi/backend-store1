<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل مدیریت</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Tahoma, sans-serif;
        }

        body {
            margin: 0;
            background: #f1f5f9;
            color: #1e293b;
        }

        .sidebar {
            position: fixed;
            right: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #172554;
            color: white;
            padding: 25px 15px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            padding: 14px;
            margin-bottom: 10px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background: #2563eb;
        }

        .main {
            margin-right: 250px;
            padding: 30px;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .card h3 {
            color: #64748b;
            font-size: 15px;
        }

        .card p {
            font-size: 28px;
            font-weight: bold;
            color: #2563eb;
        }

        .logout {
            position: absolute;
            bottom: 20px;
            right: 15px;
            left: 15px;
            width: calc(100% - 30px);
            padding: 13px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 180px;
            }

            .main {
                margin-right: 180px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <h2>پنل مدیریت</h2>

        <a href="{{ route('admin.dashboard') }}">داشبورد</a>
        <a href="{{ route('admin.patients.index') }}">مدیریت بیماران</a>
        <a href="#">مدیریت نوبت‌ها</a>
        <a href="#">مدیریت کاربران</a>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button class="logout" type="submit">خروج از حساب</button>
        </form>
    </aside>

    <main class="main">

        <header class="header">
            <h2>خوش آمدید، {{ auth()->user()->name }}</h2>
            <p>به پنل مدیریت خوش آمدید.</p>
        </header>

        <section class="cards">

            <div class="card">
                <h3>تعداد بیماران</h3>
                <p>{{ \App\Models\Patients::count() }}</p>
            </div>

            <div class="card">
                <h3>تعداد نوبت‌ها</h3>
                <p>۰</p>
            </div>

            <div class="card">
                <h3>وضعیت پنل</h3>
                <p>فعال</p>
            </div>

        </section>

    </main>

</body>
</html>