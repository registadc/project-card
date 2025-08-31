<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            padding: 0;
            margin: 0;
            background-color: bisque;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 90px;
        }

        .header-2{
            width: 100%;
            background-color: white;
            box-shadow: 0 2px 1px rgba(0,0,0,0.1);
            padding: 6p 12px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 999;
        }

        .header-2 .flex{
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1000px;
            margin: auto;
        }

        .navbar{
            display: flex;
            gap: 18px;
        }

        .navbar a{
            text-decoration: none;
            color: black;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 6px;
            transition: all 0.3s ease;

        }

        .navbar a:hover{
            background-color: beige;
        }

        table{
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 1px rgba(0,0,0,0.1);
        }

        table th, table td{
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
        }
    </style>
</head>
<body>
    <h1>latihan ulangan</h1>

    <div class="header-2">
        <div class="flex">
            <h2>latihan </h2>

            <nav class="navbar">
                <a href="home.php">Home</a>
                <a href="kontak.php">Contact</a>
                <a href="profil.php">Profil</a>
            </nav>
        </div>
    </div>

    <div class="table">
        <table border="1">
            <tr>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Absen</th>
            </tr>

            <tr>
                <td>Regista</td>
                <td>12 rpl 1</td>
                <td>26</td>
            </tr>

             <tr>
                <td>aidha</td>
                <td>12 rpl 1</td>
                <td>3</td>
            </tr>

             <tr>
                <td>rifa</td>
                <td>12 rpl 1</td>
                <td>27</td>
            </tr>
        </table>
    </div>
</body>
</html>