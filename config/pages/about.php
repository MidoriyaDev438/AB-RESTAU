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
        <h1 class="text-center mb-4">À propos de nous</h1>
        <p class="text-center">
            Bienvenue chez Restautant Abdalah. Nous proposons des plats délicieux préparés avec passion.
        </p>

        <div class="row mt-5">
            <div class="col-md-6">
                <img src="../assets/images/Restaurant Acoustic Artificial Grass Wall - 25 Artificial Grass Wall Design Ideas Vertical Green.jpg" class="img-fluid rounded" alt="Restaurant">
            </div>
            <div class="col-md-6">
                <h3>Notre histoire</h3>
                <p>
                    Depuis plusieurs années, nous servons des plats de qualité avec des ingrédients frais.
                    Notre objectif est de vous offrir une expérience unique.
                </p>

                <h3>Pourquoi nous choisir ?</h3>
                <ul>
                    <li>Produits frais</li>
                    <li>Service rapide</li>
                    <li>Prix abordables</li>
                </ul>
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
</body>
</html>