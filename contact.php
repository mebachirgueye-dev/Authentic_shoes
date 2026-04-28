<?php
$pageTitle = 'Contact';
require_once 'includes/header.php';

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ici vous pourriez envoyer un email ; pour l'instant on simule le succès
    $success = true;
}
?>

<section class="contact-section">
    <div class="container">
        <h2 class="section-title">Contactez-nous</h2>
        <div class="contact-grid">
            <div class="contact-form-wrapper">
                <?php if ($success): ?>
                    <div style="background:#d4edda;color:#155724;padding:20px;border-radius:var(--radius);margin-bottom:20px;">
                        Merci pour votre message ! Nous vous répondrons dans les plus brefs délais.
                    </div>
                <?php endif; ?>
                <form class="contact-form" method="post" action="">
                    <div class="form-group">
                        <label for="name">Nom</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="6" required></textarea>
                    </div>
                    <button type="submit" class="btn">Envoyer</button>
                </form>
            </div>
            <div class="contact-info">
                <h3>Informations</h3>
                <p><strong>Authentic Shoes</strong></p>
                <p>Adresse : 123 Rue de la Mode, 75001 Paris, France</p>
                <p>Email : contact@authenticshoes.com</p>
                <p>Téléphone : +33 1 23 45 67 89</p>
                <p>Horaires : Lundi — Vendredi, 9h00 - 18h00</p>
                <p>Nous sommes à votre disposition pour toute question concernant nos produits, votre commande ou nos services.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

