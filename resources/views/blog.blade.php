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

        .blog{
            flex: 1;
            display: grid;
            justify-content: center;
            align-items: center;
            padding: 50px 60px; 
        }

        .blog-content{
            max-width: 600px;
        }

        .blog h1{
            text-align: center;
            font-size: 40px;
            font-weight: bold;
            margin-bottom: 20px;
            font-family: "Manrope", sans-serif;
        }

        .blog p{
            text-align: center;
            font-size: 20px;
            margin-bottom: 35px;
        }

        .blog-card{
            display: grid;
            grid-template-columns: repeat(2, 550px);
            gap: 30px;
            place-content: center;
            min-height: 50dvh;
        }    
        
        .blog-item {
            padding: 15px;
            border: 1px solid #ddd;
        }

        .blog-item p{
            text-align: start;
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

    <div class="blog">
        <div class="blog-content">
            <h1>Selamat Datang Di Blog Kita</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            <div class="blog-card">
                <div class="blog-item">
                    <img src="" alt="gambar 1">
                    <h2>Blog ke satu</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                </div>

                <div class="blog-item">
                    <img src="" alt="gambar 2">
                    <h2>Blog ke dua</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>© 2026 Agus Bakhri Setia. All Rights Reserved.</p>
    </footer>
</body>
</html>