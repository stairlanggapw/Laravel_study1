<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blog</title>
    <style>
        body{
            margin: 0;
            padding: 0;
        }

        .navbar{
            display: flex;
            justify-content: space-between;
            align-content: center;
            background-color: #333;
            color: white;
            padding: 0 15px;
        }

        .navbar ul{
            display: flex;
            padding: 7px;
            gap: 10px;
            justify-content: center;
            align-content: center;
            list-style: none;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h2>Blog.</h2>
        <ul>
            <li>Home</li>
            <li><a href="{{ $kontak }}">Kontak</a></li>
        </ul>
    </nav>

    <div class="blog-content">

    </div>
</body>
</html>