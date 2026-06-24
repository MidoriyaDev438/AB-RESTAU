<?php

require_once "config/database.php";

$sql = "SELECT * FROM menus ORDER BY id DESC";

$requete = $pdo->prepare($sql);
$requete->execute();

$menus = $requete->fetchAll(PDO::FETCH_ASSOC);

?>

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

    <section class="menu">
        <div class="container mt-5">
            <h2 class="text-center mb-4">Notre Menu</h2>

            <div class="row">

                <?php foreach ($menus as $menu): ?>
                    <div class="col-md-6">
                        <div class="card p-3 mb-3">

                            <img src="<?= $menu['image']; ?>">

                            <h4>
                                <?= htmlspecialchars($menu['nom']); ?>
                            </h4>

                            <p>
                                <?= number_format($menu['prix'], 2); ?> €
                            </p>

                            <button onclick="commander('nom', 'prix')" class="btn btn-success">Commander</button>
                        </div>
                    </div>

                <?php endforeach; ?>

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

                <div class="col-md-6">
                    <div class="card p-3 mb-3">
                        <img src="config/assets/images/Come.jpg" alt="Come">
                        <h4>Come</h4>
                        <p>1000 FCFA</p>
                        <button onclick="commander('Come', 1000)" class="btn btn-success">Commander</button>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 mb-3">
                        <img src="config/assets/images/Frite aux poulet.jpg" alt="Frite aux poulet">
                        <h4>Frite aux poulet</h4>
                        <p>2000 FCFA</p>
                        <button onclick="commander('Frite aux poulet', 2000)" class="btn btn-success">Commander</button>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 mb-3">
                        <img src="config/assets/images/Chawarma.jpg" alt="Chawarma">
                        <h4>Chawarma</h4>
                        <p>1500 FCFA</p>
                        <button onclick="commander('Chawarma', 1500)" class="btn btn-success">Commander</button>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 mb-3">
                        <img src="config/assets/images/Patte blanc aux légumes.jpg" alt="Patte blanc aux légumes">
                        <h4>Patte blanc aux légumes</h4>
                        <p>1500 FCFA</p>
                        <button onclick="commander('Patte blanc aux légumes', 1500)" class="btn btn-success">Commander</button>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 mb-3">
                        <img src="config/assets/images/Patte noire + adémin.jpg" alt="Patte noire + adémin">
                        <h4>Patte noire + adémin</h4>
                        <p>1500 FCFA</p>
                        <button onclick="commander('Patte noire + adémin', 1500)" class="btn btn-success">Commander</button>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 mb-3">
                        <img src="config/assets/images/shawarma4.jpg" alt="Spaghetti">
                        <h4>Shawarna</h4>
                        <p>1500 FCFA</p>
                        <button onclick="commander('Shawarna', 1500)" class="btn btn-success">Commander</button>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 mb-3">
                        <img src="config/assets/images/Riz au gras au poulet.jpg" alt="Riz au gras au poulet">
                        <h4>Riz au gras au poulet</h4>
                        <p>2000 FCFA</p>
                        <button onclick="commander('Riz au gras au poulet', 2000)" class="btn btn-success">Commander</button>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 mb-3">
                        <img src="config/assets/images/Riz aux gras + poulet et aloco.jpg" alt="Riz aux gras + poulet et aloco">
                        <h4>Riz aux gras + poulet et aloco</h4>
                        <p>2500 FCFA</p>
                        <button onclick="commander('Riz aux gras + poulet et aloco', 2500)" class="btn btn-success">Commander</button>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 mb-3">
                        <img src="config/assets/images/Riz blanc au viande de mouton.jpg" alt="Riz blanc au viande de mouton">
                        <h4>Riz blanc au viande de mouton</h4>
                        <p>2000 FCFA</p>
                        <button onclick="commander('Riz blanc au viande de mouton', 2000)" class="btn btn-success">Commander</button>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 mb-3">
                        <img src="config/assets/images/Riz pané au poulet.jpg" alt="Riz pané au poulet">
                        <h4>Riz pané au poulet</h4>
                        <p>2000 FCFA</p>
                        <button onclick="commander('Riz pané au poulet', 2000)" class="btn btn-success">Commander</button>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 mb-3">
                        <img src="config/assets/images/Sauce Gombo avec pate de gari.jpg" alt="Sauce Gombo avec pate de gari">
                        <h4>Sauce Gombo avec pate de gari</h4>
                        <p>1000 FCFA</p>
                        <button onclick="commander('Sauce Gombo avec pate de gari', 1000)" class="btn btn-success">Commander</button>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 mb-3">
                        <img src="config/assets/images/waakye🇬🇭.jpg" alt="Ayimolou">
                        <h4>Ayimolou complet</h4>
                        <p>1500 FCFA</p>
                        <button onclick="commander('Ayimolou complet', 1500)" class="btn btn-success">Commander</button>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <footer>
        <p>@ 2026 Restautant Abdalah. Tout droit reservé.</p>
    </footer>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>
    <script src="config/assets/js/script.js"></script>
</body>

</html>