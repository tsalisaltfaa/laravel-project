<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Note From Us - Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #111111;
            color: white;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 230px;
            background: #181818;
            padding: 30px 20px;
            border-right: 1px solid #333;
        }

        .logo {
            color: #D4AF37;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 50px;
            letter-spacing: 2px;
        }

        .menu {
            list-style: none;
        }

        .menu li {
            margin-bottom: 15px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #aaa;
            padding: 12px 15px;
            border-radius: 8px;
        }

        .menu a:hover,
        .menu .active {
            background: #D4AF37;
            color: #111;
        }

        /* MAIN */
        .main {
            flex: 1;
            padding: 40px;
        }

        .header {
            margin-bottom: 35px;
        }

        .header h1 {
            font-size: 32px;
            margin-bottom: 8px;
        }

        .header p {
            color: #999;
        }

        /* STATISTIC */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: #1c1c1c;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 25px;
        }

        .card h3 {
            color: #999;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .number {
            font-size: 32px;
            font-weight: bold;
            color: #D4AF37;
        }

        /* PROJECT */
        .project {
            background: #1c1c1c;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 30px;
        }

        .project h2 {
            margin-bottom: 10px;
            color: #D4AF37;
        }

        .project p {
            color: #aaa;
            line-height: 1.6;
        }

        .button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #D4AF37;
            color: #111;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .button:hover {
            background: #f0cf55;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 180px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <aside class="sidebar">

        <div class="logo">
            {{ $logo }}
        </div>

        <ul class="menu">
            <li>
                <a href="#" class="active">Dashboard</a>
            </li>

            <li>
                <a href="#">Projects</a>
            </li>

            <li>
                <a href="#">Events</a>
            </li>

            <li>
                <a href="#">About</a>
            </li>

            <li>
                <a href="#">Contact</a>
            </li>
        </ul>
    </aside>

    <main class="main">

        <div class="header">
            <h1>{{ $title }}</h1>
            <p>{{ $subtitle }}</p>
        </div>

        <div class="cards">

            <div class="card">
                <h3>Total Projects</h3>
                <div class="number">{{ $totalProjects }}</div>
            </div>

            <div class="card">
                <h3>Upcoming Events</h3>
                <div class="number">{{ $upcomingEvents }}</div>
            </div>

            <div class="card">
                <h3>Total Clients</h3>
                <div class="number">{{ $totalClients }}</div>
            </div>

        </div>


        <div class="project">

            <h2>Latest Project</h2>

            <p>
                {{ $latestProject }}
            </p>

            <p>
                {{ $projectType }}
            </p>

            <a href="#" class="button">
                {{ $buttonText }}
            </a>
        </div>
    </main>
</div>

</body>
</html>