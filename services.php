<?php
session_start();
require_once("config/app.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once(__DIR__ . "/includes/pwa-head.php"); ?>
    <base href="<?php echo app_url_html(""); ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Découvrez les prestations de ménage, nettoyage et entretien proposées par INFINITIA Care Services.">
    <title>Nos services | INFINITIA CARE SERVICES</title>
    <link rel="icon" type="image/x-icon" href="<?php echo app_url_html("assets/images/ico.ico"); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="<?php echo app_url_html("assets/css/style.css"); ?>">
    <link rel="stylesheet" href="<?php echo app_url_html("assets/css/public-premium.css"); ?>">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body class="public-page public-services">
    <?php include "includes/navbar.php"; ?>

    <main>
        <section class="public-page-hero" aria-labelledby="services-page-title">
            <div class="public-container">
                <div class="public-page-hero__content">
                    <span class="public-eyebrow">Catalogue de prestations</span>
                    <h1 id="services-page-title">Des services conçus pour entretenir vos espaces avec soin</h1>
                    <p>
                        INFINITIA Care Services met à votre disposition des intervenantes sélectionnées
                        et formées pour répondre à vos besoins de ménage, de nettoyage et d'entretien.
                    </p>
                    <div class="public-actions">
                        <a href="<?php echo app_url_html("demande-service"); ?>" class="btn-large public-btn public-btn--primary waves-effect waves-light">
                            Soumettre une demande <i class="material-icons" aria-hidden="true">send</i>
                        </a>
                        <a href="#catalogue-services" class="btn-large public-btn public-btn--secondary waves-effect">
                            Parcourir le catalogue <i class="material-icons" aria-hidden="true">south</i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="public-section public-section--white" id="catalogue-services" aria-labelledby="catalogue-title">
            <div class="public-container">
                <header class="public-section-heading">
                    <span class="public-eyebrow">Neuf prestations disponibles</span>
                    <h2 class="public-section-title" id="catalogue-title">Un catalogue clair pour chaque besoin d'entretien</h2>
                    <p class="public-section-intro">
                        Retrouvez l'ensemble des prestations actuellement proposées et choisissez
                        celle qui correspond à votre domicile, votre activité ou votre événement.
                    </p>
                </header>

                <div class="public-grid public-grid--3">
                    <article class="public-card catalogue-card">
                        <span class="catalogue-card__number">01</span>
                        <div class="catalogue-card__body">
                            <span class="public-icon"><i class="material-icons" aria-hidden="true">home</i></span>
                            <h3>Ménage résidentiel</h3>
                            <p>Nettoyage et entretien régulier des maisons, appartements, chambres et espaces de vie.</p>
                        </div>
                    </article>

                    <article class="public-card catalogue-card">
                        <span class="catalogue-card__number">02</span>
                        <div class="catalogue-card__body">
                            <span class="public-icon public-icon--pink"><i class="material-icons" aria-hidden="true">business</i></span>
                            <h3>Nettoyage de bureaux</h3>
                            <p>Entretien des bureaux, espaces professionnels, commerces et locaux administratifs.</p>
                        </div>
                    </article>

                    <article class="public-card catalogue-card">
                        <span class="catalogue-card__number">03</span>
                        <div class="catalogue-card__body">
                            <span class="public-icon public-icon--gold"><i class="material-icons" aria-hidden="true">local_laundry_service</i></span>
                            <h3>Lessive et repassage</h3>
                            <p>Lavage, séchage, pliage et repassage des vêtements et du linge de maison.</p>
                        </div>
                    </article>

                    <article class="public-card catalogue-card">
                        <span class="catalogue-card__number">04</span>
                        <div class="catalogue-card__body">
                            <span class="public-icon"><i class="material-icons" aria-hidden="true">cleaning_services</i></span>
                            <h3>Grand ménage</h3>
                            <p>Nettoyage complet avant ou après un déménagement, une réception ou une longue absence.</p>
                        </div>
                    </article>

                    <article class="public-card catalogue-card">
                        <span class="catalogue-card__number">05</span>
                        <div class="catalogue-card__body">
                            <span class="public-icon public-icon--pink"><i class="material-icons" aria-hidden="true">kitchen</i></span>
                            <h3>Entretien de la cuisine</h3>
                            <p>Nettoyage de la cuisine, vaisselle, rangement et entretien des équipements ménagers.</p>
                        </div>
                    </article>

                    <article class="public-card catalogue-card">
                        <span class="catalogue-card__number">06</span>
                        <div class="catalogue-card__body">
                            <span class="public-icon public-icon--gold"><i class="material-icons" aria-hidden="true">yard</i></span>
                            <h3>Entretien des espaces extérieurs</h3>
                            <p>Nettoyage des cours, terrasses, entrées et autres espaces extérieurs du domicile.</p>
                        </div>
                    </article>

                    <article class="public-card catalogue-card">
                        <span class="catalogue-card__number">07</span>
                        <div class="catalogue-card__body">
                            <span class="public-icon"><i class="material-icons" aria-hidden="true">inventory_2</i></span>
                            <h3>Rangement et organisation</h3>
                            <p>Organisation des pièces, armoires, cuisines, réserves et espaces de rangement.</p>
                        </div>
                    </article>

                    <article class="public-card catalogue-card">
                        <span class="catalogue-card__number">08</span>
                        <div class="catalogue-card__body">
                            <span class="public-icon public-icon--pink"><i class="material-icons" aria-hidden="true">event_available</i></span>
                            <h3>Nettoyage après événement</h3>
                            <p>Remise en ordre et nettoyage des espaces après une fête, une réunion ou une cérémonie.</p>
                        </div>
                    </article>

                    <article class="public-card catalogue-card">
                        <span class="catalogue-card__number">09</span>
                        <div class="catalogue-card__body">
                            <span class="public-icon public-icon--gold"><i class="material-icons" aria-hidden="true">groups</i></span>
                            <h3>Mise à disposition d'intervenantes</h3>
                            <p>Recherche et affectation d'assistantes ménagères qualifiées selon les besoins du client.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="public-section public-section--soft" aria-labelledby="service-benefits-title">
            <div class="public-container">
                <header class="public-section-heading">
                    <span class="public-eyebrow">Une prise en charge structurée</span>
                    <h2 class="public-section-title" id="service-benefits-title">Plus qu'une prestation, un accompagnement suivi</h2>
                </header>

                <div class="public-grid public-grid--3">
                    <article class="public-card institution-card">
                        <span class="public-icon"><i class="material-icons" aria-hidden="true">manage_search</i></span>
                        <h3>Sélection des profils</h3>
                        <p>Les intervenantes passent par un processus de sélection et de vérification avant leur affectation.</p>
                    </article>
                    <article class="public-card institution-card institution-card--pink">
                        <span class="public-icon public-icon--pink"><i class="material-icons" aria-hidden="true">school</i></span>
                        <h3>Préparation aux prestations</h3>
                        <p>La formation accompagne les intervenantes dans l'amélioration de la qualité des services proposés.</p>
                    </article>
                    <article class="public-card institution-card">
                        <span class="public-icon public-icon--gold"><i class="material-icons" aria-hidden="true">monitoring</i></span>
                        <h3>Suivi des missions</h3>
                        <p>La plateforme facilite le suivi des demandes, des affectations et des évaluations des services reçus.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="public-section public-section--white">
            <div class="public-container">
                <div class="public-cta">
                    <div class="public-cta__content">
                        <h2>Vous avez identifié la prestation adaptée&nbsp;?</h2>
                        <p>Transmettez votre demande afin que votre besoin puisse être enregistré et pris en charge.</p>
                    </div>
                    <div class="public-actions">
                        <a href="<?php echo app_url_html("demande-service"); ?>" class="btn-large public-btn public-btn--primary waves-effect waves-light">
                            Soumettre une demande <i class="material-icons" aria-hidden="true">send</i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include "includes/footer.php"; ?>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script src="<?php echo app_url_html("assets/js/public-premium.js"); ?>"></script>
</body>
</html>
