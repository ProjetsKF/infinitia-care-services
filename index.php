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
    <meta name="description" content="INFINITIA Care Services facilite l'accès à des services à domicile assurés par des intervenantes sélectionnées, formées et suivies.">
    <title>Accueil | INFINITIA CARE SERVICES</title>
    <link rel="icon" type="image/x-icon" href="<?php echo app_url_html("assets/images/ico.ico"); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="<?php echo app_url_html("assets/css/style.css"); ?>">
    <link rel="stylesheet" href="<?php echo app_url_html("assets/css/public-premium.css"); ?>">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body class="public-page public-home">
    <?php include "includes/navbar.php"; ?>

    <main>
        <section class="public-hero" aria-labelledby="home-hero-title">
            <div class="public-container">
                <div class="public-hero__content">
                    <span class="public-eyebrow">Services à domicile et mise en relation</span>
                    <h1 class="public-hero__title" id="home-hero-title">
                        Des services professionnels, avec un <span>suivi intelligent</span>
                    </h1>
                    <p class="public-hero__lead">
                        INFINITIA Care Services met en relation les clients avec des intervenantes
                        sélectionnées et formées, tout en simplifiant le suivi des demandes,
                        des missions et de la qualité de service.
                    </p>

                    <div class="hero-action-group">
                        <div class="hero-buttons public-actions">
                            <a href="<?php echo app_url_html("offres"); ?>" class="btn-large public-btn public-btn--primary waves-effect waves-light">
                                Voir les offres
                                <i class="material-icons" aria-hidden="true">work_outline</i>
                            </a>
                            <a href="<?php echo app_url_html("intervenants"); ?>" class="btn-large public-btn public-btn--secondary waves-effect">
                                Voir les intervenants
                                <i class="material-icons" aria-hidden="true">people_outline</i>
                            </a>
                        </div>

                        <div class="hero-pwa-card" data-pwa-install-container aria-labelledby="hero-pwa-title" hidden>
                            <div class="hero-pwa-icon" aria-hidden="true">
                                <i class="material-icons">download</i>
                            </div>
                            <div class="hero-pwa-copy">
                                <h2 id="hero-pwa-title">Installez INFINITIA Care Services</h2>
                                <p>Accédez plus rapidement à la plateforme depuis votre appareil.</p>
                            </div>
                            <?php include(__DIR__ . "/includes/pwa-install-button.php"); ?>
                        </div>
                    </div>

                    <div class="public-hero__trust" aria-label="Principaux engagements">
                        <span><i class="material-icons" aria-hidden="true">verified_user</i> Profils vérifiés</span>
                        <span><i class="material-icons" aria-hidden="true">school</i> Intervenantes formées</span>
                        <span><i class="material-icons" aria-hidden="true">dashboard</i> Suivi numérique</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="public-section public-section--white" aria-labelledby="home-services-title">
            <div class="public-container">
                <header class="public-section-heading">
                    <span class="public-eyebrow">Nos prestations</span>
                    <h2 class="public-section-title" id="home-services-title">Une réponse adaptée aux besoins du quotidien</h2>
                    <p class="public-section-intro">
                        Des prestations de ménage, de nettoyage et d'entretien organisées autour
                        des besoins réels des particuliers, des familles et des entreprises.
                    </p>
                </header>

                <div class="public-grid public-grid--4">
                    <article class="public-card service-preview-card">
                        <span class="public-icon"><i class="material-icons" aria-hidden="true">home</i></span>
                        <h3>Ménage résidentiel</h3>
                        <p>Nettoyage et entretien régulier des maisons, appartements et espaces de vie.</p>
                        <a class="public-link" href="<?php echo app_url_html("services"); ?>">
                            Découvrir le service <i class="material-icons" aria-hidden="true">arrow_forward</i>
                        </a>
                    </article>

                    <article class="public-card service-preview-card">
                        <span class="public-icon public-icon--pink"><i class="material-icons" aria-hidden="true">business</i></span>
                        <h3>Nettoyage de bureaux</h3>
                        <p>Entretien des bureaux, commerces, espaces professionnels et locaux administratifs.</p>
                        <a class="public-link" href="<?php echo app_url_html("services"); ?>">
                            Découvrir le service <i class="material-icons" aria-hidden="true">arrow_forward</i>
                        </a>
                    </article>

                    <article class="public-card service-preview-card">
                        <span class="public-icon public-icon--gold"><i class="material-icons" aria-hidden="true">local_laundry_service</i></span>
                        <h3>Lessive et repassage</h3>
                        <p>Prise en charge du lavage, du séchage, du pliage et du repassage du linge.</p>
                        <a class="public-link" href="<?php echo app_url_html("services"); ?>">
                            Découvrir le service <i class="material-icons" aria-hidden="true">arrow_forward</i>
                        </a>
                    </article>

                    <article class="public-card service-preview-card">
                        <span class="public-icon"><i class="material-icons" aria-hidden="true">cleaning_services</i></span>
                        <h3>Grand ménage</h3>
                        <p>Nettoyage complet avant ou après un déménagement, une réception ou une absence.</p>
                        <a class="public-link" href="<?php echo app_url_html("services"); ?>">
                            Voir tous les services <i class="material-icons" aria-hidden="true">arrow_forward</i>
                        </a>
                    </article>
                </div>
            </div>
        </section>

        <section class="public-section public-section--soft" aria-labelledby="home-benefits-title">
            <div class="public-container">
                <header class="public-section-heading">
                    <span class="public-eyebrow">Pourquoi INFINITIA</span>
                    <h2 class="public-section-title" id="home-benefits-title">Une plateforme pensée pour la confiance et la qualité</h2>
                    <p class="public-section-intro">
                        Chaque étape est organisée pour faciliter la mise en relation et assurer
                        une meilleure visibilité sur les services demandés.
                    </p>
                </header>

                <div class="public-grid public-grid--4">
                    <article class="public-card benefit-card">
                        <span class="public-icon"><i class="material-icons" aria-hidden="true">verified_user</i></span>
                        <h3>Profils vérifiés</h3>
                        <p>Les intervenantes suivent un processus de sélection, de vérification et d'évaluation.</p>
                    </article>
                    <article class="public-card benefit-card">
                        <span class="public-icon public-icon--pink"><i class="material-icons" aria-hidden="true">speed</i></span>
                        <h3>Prise en charge rapide</h3>
                        <p>Les demandes sont enregistrées et suivies afin d'identifier une intervenante disponible.</p>
                    </article>
                    <article class="public-card benefit-card">
                        <span class="public-icon public-icon--gold"><i class="material-icons" aria-hidden="true">groups</i></span>
                        <h3>Intervenantes qualifiées</h3>
                        <p>Les prestations sont assurées par des assistantes ménagères formées aux services proposés.</p>
                    </article>
                    <article class="public-card benefit-card">
                        <span class="public-icon"><i class="material-icons" aria-hidden="true">dashboard</i></span>
                        <h3>Suivi numérique</h3>
                        <p>Les clients peuvent suivre leurs demandes, leurs missions et évaluer les services reçus.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="public-section public-section--tinted" aria-labelledby="home-process-title">
            <div class="public-container">
                <header class="public-section-heading">
                    <span class="public-eyebrow">Comment ça fonctionne</span>
                    <h2 class="public-section-title" id="home-process-title">Un parcours simple, de la demande au suivi</h2>
                    <p class="public-section-intro">
                        La plateforme centralise les principales étapes pour rendre la prise en charge
                        plus claire et plus accessible.
                    </p>
                </header>

                <div class="public-grid public-grid--4 steps-grid">
                    <article class="public-card step-card">
                        <h3>Exprimez votre besoin</h3>
                        <p>Soumettez une demande en précisant la prestation recherchée et les informations utiles.</p>
                    </article>
                    <article class="public-card step-card">
                        <h3>Recherche d'un profil</h3>
                        <p>La demande est examinée afin d'identifier une intervenante correspondant au besoin.</p>
                    </article>
                    <article class="public-card step-card">
                        <h3>Suivez la mission</h3>
                        <p>Consultez les informations de la mission et de l'intervenante affectée depuis la plateforme.</p>
                    </article>
                    <article class="public-card step-card">
                        <h3>Évaluez le service</h3>
                        <p>Partagez votre appréciation après la prestation pour contribuer au suivi de la qualité.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="public-section public-section--white">
            <div class="public-container">
                <div class="public-cta">
                    <div class="public-cta__content">
                        <h2>Besoin d'un service à domicile&nbsp;?</h2>
                        <p>Présentez votre besoin à INFINITIA Care Services et accédez à une prise en charge structurée.</p>
                    </div>
                    <div class="public-actions">
                        <a href="<?php echo app_url_html("demande-service"); ?>" class="btn-large public-btn public-btn--primary waves-effect waves-light">
                            Soumettre une demande <i class="material-icons" aria-hidden="true">arrow_forward</i>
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
