<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kontak</title>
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
            color: #ddd;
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

        .navbar li a{
            text-decoration: none;
            color: #ddd;
        }

        .footer{
            display: flex;
            justify-content: center;
            color: #ddd;
            background: #333; 
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h2>Blog Kita.</h2>
        <ul>
            <li><a href={{ '/' }}>Home</a></li>
            <li><a href={{ 'kontak' }}>Kontak</a></li>
        </ul>
    </nav>

    <footer class="footer">
        <p>© 2026 Agus Bakhri Setia. All Rights Reserved.</p>
    </footer>
</body>
</html>