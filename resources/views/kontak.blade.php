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
            color: #ddd;
            background-color: #333;
            overscroll-behavior-y: none;
        }

        .navbar{
            display: flex;
            justify-content: space-between;
            align-content: center;
            color: #ddd;
            padding: 0 15px;
            border-bottom: 1px solid #ddd;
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
        
        .container {
            flex: 1;
            display: grid;
            align-items: center;
            justify-content: center;
            height: 100%;
            border-radius: 5px;
            background-color: #333;
            color: white;
            padding: 10px;    
        }

        input[type=text], select, textarea {
            width: 180%;
            padding: 12px;
            border: 1px solid #ccc;
            margin-top: 6px;
            margin-bottom: 16px;
            resize: vertical;
        }

        input[type=submit] {
            background-color: #04AA6D;
            color: white;
            padding: 12px 20px;
            border: none;
            cursor: pointer;
        }

        input[type=submit]:hover {
            background-color: #45a049;
        }


        .column {
            float: left;
            width: 50%;
            margin-top: 6px;
            padding: 20px;
        }

        .row:after {
            content: "";
            display: table;
            clear: both;
        }

        .footer{
            display: flex;
            justify-content: center;
            color: #ddd;
            background: #333;
            border-top: 1px solid #ddd;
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

    <div class="container">
        <div style="text-align:center">
            <h2>Contact Us</h2>
            <p>Swing by for a cup of coffee, or leave us a message:</p>
        </div>
        <div class="row">
            <div class="column">
                <form action="/action_page.php">
                    <label for="fname">First Name</label>
                    <input type="text" id="fname" name="firstname" placeholder="Your name..">
                    <label for="lname">Last Name</label>
                    <input type="text" id="lname" name="lastname" placeholder="Your last name..">
                    <label for="subject">Subject</label>
                    <textarea id="subject" name="subject" placeholder="Write something.." style="height:170px"></textarea>
                    <input type="submit" value="Submit">
                </form>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>© 2026 Agus Bakhri Setia. All Rights Reserved.</p>
    </footer>
</body>
</html>