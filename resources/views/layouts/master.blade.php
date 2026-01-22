<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>My Portfolio</title>
    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: #f4f4f4;
        }
        header {
            background: #111;
            padding: 15px;
        }
        header a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
        }
        main {
            padding: 30px;
            background: white;
            min-height: 80vh;
        }
    </style>
</head>
<body>

<header>
    <a href="/portfolio">Trang chủ</a>
    <a href="/portfolio/projects">Dự án</a>
    <a href="/portfolio/contact">Liên hệ</a>
</header>

<main>
    @yield('content')
</main>

</body>
</html>
