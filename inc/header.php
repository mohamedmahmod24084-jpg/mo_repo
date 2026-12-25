
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mo-Restaurant</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #171717;
            color: white;
            font-family: Arial, sans-serif;
        }

        /* Navbar */
        .navbar {
            background-color: #111;
            padding: 18px 0;
        }

        .navbar-brand {
            color: #ffc107 !important;
            font-size: 25px;
            font-weight: bold;
        }

        .nav-link {
            color: white !important;
            margin-left: 15px;
        }

        .nav-link:hover {
            color: #ffc107 !important;
        }

        /* Hero Background */
        .hero {
            min-height: 450px;
            background:
                linear-gradient(rgba(0,0,0,.65), rgba(0,0,0,.7)),
                url("https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=1600")
                center/cover no-repeat;

            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .hero h1 {
            font-size: 55px;
            font-weight: bold;
        }

        .hero span {
            color: #ffc107;
        }

        /* Meals */
        .meal-section {
            padding: 70px 0;
        }

        .meal-card {
            background-color: #252525;
            border: none;
            color: white;
            border-radius: 15px;
            overflow: hidden;
            transition: .4s;
        }

        .meal-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(255,193,7,.2);
        }

        .meal-card img {
            height: 230px;
            object-fit: cover;
        }

        .meal-card .btn {
            background-color: #ffc107;
            border: none;
            color: black;
            font-weight: bold;
        }

        .meal-card .btn:hover {
            background-color: #e0a800;
        }

        .price {
            color: #ffc107;
            font-size: 22px;
            font-weight: bold;
        }

        /* Footer */
        footer {
            background-color: #0d0d0d;
            padding: 30px 0;
            text-align: center;
            border-top: 2px solid #ffc107;
        }

        footer span {
            color: #ffc107;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="#">Mo-Restaurant</a>

        <button class="navbar-toggler bg-warning" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="#">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="manage/check.php">Manage</a>
                </li>

            </ul>
        </div>

    </div>
</nav>


<!-- Hero Section -->