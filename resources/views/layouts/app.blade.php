<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechnoTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar {
            background-color: #004080; 
            color: #fff;
        }
        .navbar-brand img {
            width: 50px;
            height: 50px;
        }
        .navbar-brand span {
            font-size: 24px;
            font-weight: bold;
            color: #fff;
        }
    </style>
</head>
<body>
   
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('images/technotrack-logo.png') }}" alt="Logo TechnoTrack">
                <span class="ms-2">TechnoTrack</span>
            </a>
        </div>
    </nav>

    
    <div class="container mt-4">
        @yield('content')
    </div>

    
    <footer class="text-center p-3 mt-4" style="background-color: #004080; color: #fff;">
        &copy; {{ date('Y') }} TechnoTrack - Gestion des missions et techniciens. Tous droits réservés.
    </footer>
</body>
</html>
