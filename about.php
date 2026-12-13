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
    <meta name="description" content="Découvrez INFINITIA GROUP SARLU, la mission d'INFINITIA Care Services et son approche de sélection, formation et suivi des intervenantes.">
    <title>À propos | INFINITIA CARE SERVICES</title>
    <link rel="icon" type="image/x-icon" href="<?php echo app_url_html("assets/images/ico.ico"); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="<?php echo app_url_html("assets/css/style.css"); ?>">
    <link rel="stylesheet" href="<?php echo app_url_html("assets/css/public-premium.css"); ?>">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body class="public-page public-about">
    <?php include "includes/navbar.php"; ?>

    <main>
        <section class="public-page-hero" aria-labelledby="about-page-title">
            <div class="public-container">
                <div class="public-page-hero__content">
                    <span class="public-eyebrow">Notre identité</span>
                    <h1 id="about-page-title">Une plateforme au service de la confiance et du travail de qualité</h1>
                    <p>
                        INFINITIA Care Services organise la mise en relation entre les clients
                        et des assistantes ménagères sélectionnées, formées et accompagnées.
                    </p>
                </div>
            </div>
        </section>

        <section class="public-section public-section--white" aria-labelledby="about-intro-title">
            <div class="public-container">
                <div class="about-intro-grid">
                    <div class="about-visual">
                        <img src="<?php echo app_url_html("assets/images/aboutimg.PNG"); ?>" alt="Assistante ménagère INFINITIA Care Services">
                        <div class="about-visual__note">
                            <strong>Une approche encadrée</strong>
                            <span>Sélection, vérification, formation et suivi au sein d'une même plateforme.</span>
                        </div>
                    </div>

                    <div class="about-copy">
                        <span class="public-eyebrow">À propos</span>
                        <h2 class="public-section-title" id="about-intro-title">INFINITIA GROUP SARLU et INFINITIA Care Services</h2>
                        <p>
                            INFINITIA Care Services est une plateforme numérique appartenant à
                            INFINITIA GROUP SARLU. Elle est spécialisée dans le recrutement,
                            la formation et la mise en relation d'assistantes ménagères qualifiées
                            avec les familles, les particuliers et les entreprises.
                        </p>
                        <p>
                            La plateforme facilite la recherche de personnel fiable pour les services
                            de ménage, de nettoyage, d'entretien du domicile, de lessive, de repassage
                            et d'assistance ménagère.
                        </p>
                        <p>
                            Elle permet également aux clients de soumettre leurs demandes, de suivre
                            leurs missions, de consulter les intervenantes affectées et d'évaluer
                            les services reçus.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="public-section public-section--soft" aria-labelledby="mission-vision-title">
            <div class="public-container">
                <header class="public-section-heading">
                    <span class="public-eyebrow">Notre orientation</span>
                    <h2 class="public-section-title" id="mission-vision-title">Une mission concrète, une vision progressive</h2>
                </header>

                <div class="public-grid public-grid--2">
                    <article class="public-card institution-card">
                        <span class="public-icon"><i class="material-icons" aria-hidden="true">flag</i></span>
                        <h3>Notre mission</h3>
                        <p>
                            Sécuriser les services à domicile, simplifier la mise en relation et
                            accompagner les intervenantes à travers un processus de sélection,
                            de formation et de suivi.
                        </p>
                    </article>

                    <article class="public-card institution-card institution-card--pink">
                        <span class="public-icon public-icon--pink"><i class="material-icons" aria-hidden="true">visibility</i></span>
                        <h3>Notre vision</h3>
                        <p>
                            Contribuer à une meilleure organisation des services à domicile et créer
                            des opportunités de travail décent pour les femmes et les jeunes à Kolwezi,
                            puis progressivement dans d'autres zones.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section class="public-section public-section--white" aria-labelledby="values-title">
            <div class="public-container">
                <header class="public-section-heading">
                    <span class="public-eyebrow">Nos valeurs</span>
                    <h2 class="public-section-title" id="values-title">Les principes qui structurent notre approche</h2>
                    <p class="public-section-intro">
                        Des repères essentiels pour accompagner les clients et les intervenantes
                        avec cohérence et professionnalisme.
                    </p>
                </header>

                <div class="public-grid public-grid--4">
                    <article class="public-card value-card-premium">
                        <span class="public-icon"><i class="material-icons" aria-hidden="true">verified_user</i></span>
                        <h3>Confiance et sécurité</h3>
                        <p>Un processus de vérification et de suivi pour mieux encadrer la mise en relation.</p>
                    </article>
                    <article class="public-card value-card-premium">
                        <span class="public-icon public-icon--pink"><i class="material-icons" aria-hidden="true">cleaning_services</i></span>
                        <h3>Qualité de service</h3>
                        <p>Une attention portée à la préparation des intervenantes et à l'évaluation des prestations.</p>
                    </article>
                    <article class="public-card value-card-premium">
                        <span class="public-icon public-icon--gold"><i class="material-icons" aria-hidden="true">school</i></span>
                        <h3>Formation</h3>
                        <p>Un accompagnement destiné à renforcer les pratiques et la qualité des services proposés.</p>
                    </article>
                    <article class="public-card value-card-premium">
                        <span class="public-icon"><i class="material-icons" aria-hidden="true">diversity_3</i></span>
                        <h3>Inclusion professionnelle</h3>
                        <p>Une démarche qui favorise l'accès à des opportunités de travail pour les femmes et les jeunes.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="public-section public-section--tinted" aria-labelledby="selection-title">
            <div class="public-container">
                <div class="public-grid public-grid--2">
                    <div>
                        <span class="public-eyebrow">Notre méthode</span>
                        <h2 class="public-section-title" id="selection-title">Un accompagnement organisé en quatre étapes</h2>
                        <p class="public-section-intro">
                            Les intervenantes sont accompagnées avant et pendant leur activité afin
                            d'améliorer la fiabilité de la mise en relation et la qualité des prestations.
                        </p>
                    </div>

                    <div class="process-list">
                        <article class="process-item">
                            <span class="process-item__number">01</span>
                            <div><h3>Sélection</h3><p>Examen du profil et des informations utiles à la candidature.</p></div>
                        </article>
                        <article class="process-item">
                            <span class="process-item__number">02</span>
                            <div><h3>Vérification</h3><p>Contrôle des éléments transmis avant l'affectation aux demandes.</p></div>
                        </article>
                        <article class="process-item">
                            <span class="process-item__number">03</span>
                            <div><h3>Formation</h3><p>Préparation aux services de ménage, de nettoyage et d'entretien.</p></div>
                        </article>
                        <article class="process-item">
                            <span class="process-item__number">04</span>
                            <div><h3>Suivi</h3><p>Accompagnement des missions et prise en compte des évaluations reçues.</p></div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="public-section public-section--white" aria-labelledby="commitments-title">
            <div class="public-container">
                <header class="public-section-heading">
                    <span class="public-eyebrow">Nos engagements</span>
                    <h2 class="public-section-title" id="commitments-title">Une relation plus claire pour chaque partie</h2>
                </header>

                <div class="public-grid public-grid--3">
                    <article class="public-card">
                        <span class="public-icon"><i class="material-icons" aria-hidden="true">handshake</i></span>
                        <h3>Faciliter la mise en relation</h3>
                        <p>Centraliser les demandes et les profils pour rendre la recherche de personnel plus accessible.</p>
                    </article>
                    <article class="public-card">
                        <span class="public-icon public-icon--pink"><i class="material-icons" aria-hidden="true">shield</i></span>
                        <h3>Mieux encadrer les services</h3>
                        <p>Appuyer la mise en relation sur la sélection, la vérification et le suivi des intervenantes.</p>
                    </article>
                    <article class="public-card">
                        <span class="public-icon public-icon--gold"><i class="material-icons" aria-hidden="true">work_outline</i></span>
                        <h3>Soutenir les opportunités</h3>
                        <p>Créer un cadre numérique favorisant l'accès au travail pour les intervenantes accompagnées.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="public-section public-section--soft">
            <div class="public-container">
                <div class="public-cta">
                    <div class="public-cta__content">
                        <h2>Découvrez les services disponibles</h2>
                        <p>Consultez le catalogue INFINITIA Care Services ou présentez directement votre besoin.</p>
                    </div>
                    <div class="public-actions">
                        <a href="<?php echo app_url_html("services"); ?>" class="btn-large public-btn public-btn--secondary waves-effect">
                            Voir les services <i class="material-icons" aria-hidden="true">arrow_forward</i>
                        </a>
                        <a href="<?php echo app_url_html("demande-service"); ?>" class="btn-large public-btn public-btn--primary waves-effect waves-light">
                            Faire une demande <i class="material-icons" aria-hidden="true">send</i>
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
