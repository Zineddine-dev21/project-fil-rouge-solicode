<?php
require_once __DIR__ . "/functions.php";

$etapes = getData("etapes");
$profils = getData("profils");

?>


<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>triq - La publicité qui roule</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=DM+Sans:wght@400;500;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="page">

    <header class="entete">
      <a class="logo" href="#">TriQ</a>
      <nav class="menu">
        <a href="#fonctionnement">Comment ça marche</a>
        <a href="#annonceurs">Annonceurs</a>
        <a href="#proprietaires">Propriétaires</a>
      </nav>
      <div class="boutons-entete">
        <a class="btn" href="#">Se connecter</a>
        <a class="btn btn-sombre" href="#">Créer un compte</a>
      </div>
    </header>

    <section class="banniere">
      <div class="banniere-texte">
        <h1>Votre voiture peut faire passer le message d'une marque</h1>
        <p>triq met en relation les annonceurs qui cherchent de la visibilité locale et les propriétaires de véhicules
          qui veulent gagner un revenu en plus.</p>
        <div class="boutons">
          <a class="btn btn-jaune" href="#annonceurs">Je suis annonceur</a>
          <a class="btn btn-contour" href="#proprietaires">J'ai un véhicule</a>
        </div>
      </div>

      <div class="banniere-image">
        <img src="img/car visual.png" alt="triq car">
      </div>
    </section>


<section class="fonctionnement" id="fonctionnement">

    <h2>De la campagne au paiement, en 7 étapes</h2>

    <p class="sous-titre">
        triq gère la mise en relation et le suivi.
        Chacun sait où en est la campagne.
    </p>

    <ol class="etapes">

<?php foreach ($etapes as $etape): ?>
    <li>
        <span class="numero">
            <?= $etape["numero"] ?>
        </span>

        <h3><?= $etape["titre"] ?></h3>

        <p><?= $etape["description"] ?></p>
    </li>
<?php endforeach; ?>

    </ol>

</section>



<section class="profils">

    <?php foreach ($profils as $profil): ?>

        <div class="profil <?= $profil["class"] ?>" id="<?= $profil["id"] ?>">

            <h2><?= $profil["titre"] ?></h2>

            <p><?= $profil["description"] ?></p>

            <ul>
                <?php foreach ($profil["avantages"] as $avantage): ?>
                    <li><?= $avantage ?></li>
                <?php endforeach; ?>
            </ul>

            <a class="<?= $profil["bouton_class"] ?>" href="#">
                <?= $profil["bouton"] ?>
            </a>

        </div>

    <?php endforeach; ?>

</section>


    <section class="confiance">
      <h2>Une plateforme supervisée</h2>
      <p>Une équipe d'administration vérifie les comptes, les véhicules, les annonces et les campagnes. Elle traite
        aussi les demandes entre annonceurs et propriétaires.</p>
    </section>

    <footer class="pied">
      <h2>Prêt à prendre la route ?</h2>
      <div class="boutons">
        <a class="btn btn-jaune" href="#">Créer un compte</a>
        <a class="btn btn-contour" href="#">Se connecter</a>
      </div>
      <div class="pied-bas">
        <span>© 2026 triq</span>
        <a href="#">Mentions légales</a>
      </div>
    </footer>

  </div>
</body>

</html>