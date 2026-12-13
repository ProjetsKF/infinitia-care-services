<?php
session_start();
require_once("config/app.php");

$contact_success = isset($_SESSION["contact_success"]) ? $_SESSION["contact_success"] : "";
$contact_error = isset($_SESSION["contact_error"]) ? $_SESSION["contact_error"] : "";
unset($_SESSION["contact_success"]);
unset($_SESSION["contact_error"]);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once(__DIR__ . "/includes/pwa-head.php"); ?>
    <base href="<?php echo app_url_html(""); ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contactez INFINITIA Care Services à Kolwezi pour vos besoins de services à domicile et de mise en relation.">
    <title>Contact | INFINITIA CARE SERVICES</title>
    <link rel="icon" type="image/x-icon" href="<?php echo app_url_html("assets/images/ico.ico"); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="<?php echo app_url_html("assets/css/style.css"); ?>">
    <link rel="stylesheet" href="<?php echo app_url_html("assets/css/public-premium.css"); ?>">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body class="public-page public-contact">
    <?php include "includes/navbar.php"; ?>

    <main>
        <section class="public-page-hero" aria-labelledby="contact-page-title">
            <div class="public-container">
                <div class="public-page-hero__content">
                    <span class="public-eyebrow">Parlons de votre besoin</span>
                    <h1 id="contact-page-title">Une équipe disponible pour vous orienter</h1>
                    <p>
                        Contactez INFINITIA Care Services pour toute question relative aux prestations,
                        aux demandes de service ou à la mise en relation avec une intervenante.
                    </p>
                </div>
            </div>
        </section>

        <section class="public-section public-section--soft" aria-labelledby="contact-form-title">
            <div class="public-container">
                <div class="contact-layout">
                    <aside class="contact-panel" aria-labelledby="contact-info-title">
                        <h2 id="contact-info-title">Informations de contact</h2>
                        <p class="contact-panel__intro">Retrouvez les coordonnées officielles d'INFINITIA GROUP SARLU.</p>

                        <div class="contact-detail">
                            <span class="public-icon"><i class="material-icons" aria-hidden="true">location_on</i></span>
                            <div>
                                <h3>Adresse</h3>
                                <p>02 Avenue Fridolin Mutunda<br>Quartier Joli Site, Commune de Manika<br>Kolwezi - Lualaba - RDC</p>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <span class="public-icon public-icon--pink"><i class="material-icons" aria-hidden="true">phone</i></span>
                            <div>
                                <h3>Téléphone</h3>
                                <a href="tel:+243843794809">+243 843 794 809</a>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <span class="public-icon public-icon--gold"><i class="material-icons" aria-hidden="true">email</i></span>
                            <div>
                                <h3>E-mail</h3>
                                <a href="mailto:info@infinitia-group.com">info@infinitia-group.com</a>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <span class="public-icon"><i class="material-icons" aria-hidden="true">business_center</i></span>
                            <div>
                                <h3>Domaines d'activité</h3>
                                <p>Recrutement de personnel, plateformes numériques, gestion des ressources humaines, services à domicile et accompagnement des entreprises.</p>
                            </div>
                        </div>
                    </aside>

                    <section class="contact-panel" aria-labelledby="contact-form-title">
                        <h2 id="contact-form-title">Envoyez-nous un message</h2>
                        <p class="contact-panel__intro">Complétez les informations ci-dessous. Tous les champs sont obligatoires.</p>

                        <?php if($contact_success !== ""): ?>
                            <div class="form-alert form-alert--success" role="status" id="contactSuccessMessage">
                                <i class="material-icons" aria-hidden="true">check_circle</i>
                                <div class="form-alert__content"><?php echo htmlspecialchars($contact_success, ENT_QUOTES, "UTF-8"); ?></div>
                                <button type="button" class="form-alert__close" aria-label="Fermer le message" onclick="document.getElementById('contactSuccessMessage').style.display='none';">&times;</button>
                            </div>
                        <?php endif; ?>

                        <?php if($contact_error !== ""): ?>
                            <div class="form-alert form-alert--error" role="alert" id="contactErrorMessage">
                                <i class="material-icons" aria-hidden="true">error</i>
                                <div class="form-alert__content"><?php echo htmlspecialchars($contact_error, ENT_QUOTES, "UTF-8"); ?></div>
                                <button type="button" class="form-alert__close" aria-label="Fermer le message" onclick="document.getElementById('contactErrorMessage').style.display='none';">&times;</button>
                            </div>
                        <?php endif; ?>

                        <form class="premium-form" action="<?php echo app_url_html("contact/envoyer"); ?>" method="POST">
                            <div class="row">
                                <div class="input-field col s12 m6">
                                    <input type="text" id="name" name="name" autocomplete="name" maxlength="120" required>
                                    <label for="name">Nom complet</label>
                                </div>
                                <div class="input-field col s12 m6">
                                    <input type="text" id="phone" name="phone" autocomplete="tel" maxlength="40" required>
                                    <label for="phone">Téléphone</label>
                                </div>
                            </div>

                            <div class="input-field">
                                <input type="email" id="email" name="email" autocomplete="email" maxlength="190" required>
                                <label for="email">Adresse e-mail</label>
                            </div>

                            <div class="input-field">
                                <input type="text" id="subject" name="subject" maxlength="180" required>
                                <label for="subject">Sujet</label>
                            </div>

                            <div class="input-field">
                                <textarea id="message" name="message" class="materialize-textarea" maxlength="5000" required></textarea>
                                <label for="message">Votre message</label>
                                <span class="field-note">Décrivez votre demande de manière aussi précise que possible.</span>
                            </div>

                            <button type="submit" class="btn-large public-btn public-btn--primary waves-effect waves-light">
                                Envoyer le message <i class="material-icons" aria-hidden="true">send</i>
                            </button>
                        </form>
                    </section>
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
