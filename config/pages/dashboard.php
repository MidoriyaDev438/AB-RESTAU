<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Restautant</title>
    <link rel="stylesheet" href="config/assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <header class="bg-dark text-white text-center p-4">
        <div class="header-bg">
            <img src="config/assets/images/shawarma2.jpg" alt="Restaurant Abdalah">
        </div>
    </header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a href="AB RESTAU/index.php" class="navbar-brand">Restautant Abdalah</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="AB RESTAU/index.php" class="nav-link active">Accueil</a>
                    </li>

                    <li class="nav-item">
                        <a href="AB RESTAU/menu.php" class="nav-link active">Menu</a>
                    </li>

                    <li class="nav-item">
                        <a href="config/pages/about.php" class="nav-link active">À propos</a>
                    </li>

                    <li class="nav-item">
                        <a href="config/pages/contact.php" class="nav-link active">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="dash-form">
        <h1>Ajouter un met</h1>
        <form action="traitement.php" method="POST" enctype="multipart/form-data">
            <label>Photo du met</label>
            <input type="file" name="image" class="form-control mb-2 required>
            <label for=""></label>
            <label>Nom du met</label>
            <input type="text" name="nom" class="form-control mb-2 required>
            <label for=""></label>
            <label>Prix (FCFA)</label>
            <input type="number" step="0.01" name="prix" required>

            <button type="submit" class="btn btn-success">Publier le met</button>
        </form>
    </div>
    <footer>
        <p>@ 2026  Restautant Abdalah. Tout droit reservé.</p>
    </footer>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>
    <script src="config/assets/js/script.js"></script>
</body>
</html>