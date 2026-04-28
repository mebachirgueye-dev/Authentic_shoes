<?php
$pageTitle = 'Contact';
require_once 'includes/header.php';

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = true;
}
?>

<section class="contact-section">
    <div class="container">
        <div class="section-header">
            <p class="section-eyebrow">Restons en contact</p>
            <h2 class="section-title">Une <em>question ?</em></h2>
            <p class="section-subtitle">Notre équipe est à votre disposition pour vous accompagner</p>
        </div>
        <div class="contact-grid">
            <div class="contact-card reveal">
                <?php if ($success): ?>
                    <div class="success-message">
                        Merci pour votre message ! Nous vous répondrons dans les plus brefs délais.
                    </div>
                <?php endif; ?>
                <form class="contact-form" method="post" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Nom</label>
                            <input type="text" id="name" name="name" placeholder="Votre nom" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="votre@email.com" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="subject">Sujet</label>
                        <input type="text" id="subject" name="subject" placeholder="Concernant votre commande...">
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="6" placeholder="Décrivez votre demande..." required></textarea>
                    </div>
                    <button type="submit" class="btn-primary" style="width:100%;">Envoyer le message</button>
                </form>
            </div>
            <div class="contact-info-block reveal">
                <div class="contact-info-item">
                    <strong>Boutique</strong>
                    <p>123 Rue de la Mode<br>75001 Paris, France</p>
                </div>
                <div class="contact-info-item">
                    <strong>Contact</strong>
                    <p>contact@authenticshoes.com<br>+33 1 23 45 67 89</p>
                </div>
                <div class="contact-info-item">
                    <strong>Horaires</strong>
                    <p>Lundi — Vendredi<br>9h00 - 18h00</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
