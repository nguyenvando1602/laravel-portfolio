<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nguyễn Văn Đô
    </title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: #0f172a;
            color: white;
        }

        header {
            background: #020617;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
            color: #38bdf8;
        }

        nav a {
            color: white;
            margin-left: 25px;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
        }

        nav a:hover {
            color: #38bdf8;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            padding: 60px 20px;
        }

        .card {
            background: #020617;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(56,189,248,0.2);
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px);}
            to { opacity: 1; transform: translateY(0);}
        }

        footer {
            background: #020617;
            text-align: center;
            padding: 20px;
            color: gray;
        }
    </style>
</head>
<body>

<header>
    <h2>Văn Đô </h2>
    <nav>
        <a href="/portfolio">Trang chủ</a>
        <a href="/portfolio/projects">Dự án</a>
        <a href="/portfolio/contact">Liên hệ</a>
    </nav>
</header>

<div class="container">
    <div class="card">
        @yield('content')
    </div>
</div>

<footer>
    © 2026 - Portfolio Laravel | Designed by You
</footer>

</body>
</html>
