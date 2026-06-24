<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restautant Abdalah </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"rel="stylesheet">
    <link rel="stylesheet" href="config/assets/css/style.css">
</head>
<body>
    <header class="bg-dark text-white text-center p-4">
        <div class="header-bg">
            <img src="config/assets/images/shawarma2.jpg" alt="Restaurant Abdalah">
        </div>
    </header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a href="index.php" class="navbar-brand">Restautant Abdalah</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link active">Accueil</a>
                    </li>

                    <li class="nav-item">
                        <a href="menu.php" class="nav-link active">Menu</a>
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


    <section class="hero">
        <h2>ABDALAH RESTAU</h2>
    </section>

    <section class="menu">
        <div class="container mt-5">
            <h2 class="text-center mb-4">Notre Menu</h2>

            <div class="row">
                <div class="col-md-6">
                    <div class="card p-3 mb-3">
                        <img src="config/assets/images/Atieke au poisson grié.jpg" alt="Attiéké">
                        <h4>Attiéké + Poisson</h4>
                        <p>3000 FCFA</p>
                        <button onclick="commander('Attiéké + Poisson', 3000)" class="btn btn-success">Commander</button>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 mb-3">
                        <img src="config/assets/images/Brochette.jpg" alt="Brochette">
                        <h4>Brochette</h4>
                        <p>1000 FCFA</p>
                        <button onclick="commander('Brochette', 1000)" class="btn btn-success">Commander</button>
                    </div>
                </div>
                <div class="Menubtn">
                    <button type="button" class="btn_menu"><a href="menu.php">Voir le menu</a></button>
                </div>
            </div>
        </div>
    </section>


    <footer>
        <p>@ 2026  Restautant Abdalah. Tout droit reservé.</p>
    </footer>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>
    <script src="config/assets/js/script.js"></script>
</body>
</html>