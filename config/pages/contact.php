<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Restautant</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <header class="bg-dark text-white text-center p-4">
        <div class="header-bg">
            <img src="../assets/images/shawarma2.jpg" alt="Restaurant Abdalah">
        </div>
    </header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a href="/AB RESTAU/index.php" class="navbar-brand">Restautant Abdalah</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="/AB RESTAU/index.php" class="nav-link active">Accueil</a>
                    </li>

                    <li class="nav-item">
                        <a href="/AB RESTAU/menu.php" class="nav-link active">Menu</a>
                    </li>

                    <li class="nav-item">
                        <a href="/AB RESTAU/config/pages/about.php" class="nav-link active">À propos</a>
                    </li>

                    <li class="nav-item">
                        <a href="/AB RESTAU/config/pages/contact.php" class="nav-link active">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1 class="text-center mb-4">Contact</h1>

        <div class="row">
           <div class="col-md-6">
            <h4>Nos informations</h4>
            <p>📍Lomé, Togo</p>
            <p>📞 +228 98052457</p>
            <p>🕕 9h - 22h</p>
           </div>

           <div class="col-md-6">
            <h4>Envoyer un message</h4>
            <input type="text" id="nom" placeholder="Votre nom" class="form-control mb-2">
            <textarea id="message" placeholder="Votre message" class="form-control mb-2"></textarea>

            <button onclick="envoyerMessage()" class="btn btn-success">
                Envoyer sur whatsapp
            </button>
           </div>
        </div>
    </div>

    <footer>
        <p>@ 2026  Restautant Abdalah. Tout droit reservé.</p>
    </footer>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>
    <script src="../assets/js/script.js"></script>
</html>