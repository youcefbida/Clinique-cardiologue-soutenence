<?php
// service_detail.php
session_start();
require_once 'config/database.php';

// =============================================
// بيانات الخدمات - الصور من مجلد images
// =============================================
$services = [
    1 => [
        'id' => 1, 
        'nom' => 'Consultations Cardiologiques', 
        'icon' => 'fas fa-heartbeat', 
        'description' => 'Consultations spécialisées avec nos cardiologues experts pour toutes vos préoccupations cardiaques.', 
        'details' => 'Nos consultations cardiologiques sont complètes et personnalisées. Chaque patient bénéficie d\'un examen clinique approfondi, d\'une écoute attentive et d\'un plan de soins adapté à sa situation. Nous utilisons les dernières recommandations médicales pour assurer un diagnostic précis et un traitement efficace.', 
        'duree' => '30-45 minutes', 
        'prix' => 'Consulter', 
        'preparation' => 'Aucune préparation particulière',
        'image' => 'consultation.jpg'  // الصورة في مجلد images
    ],
    2 => [
        'id' => 2, 
        'nom' => 'Électrocardiogramme (ECG)', 
        'icon' => 'fas fa-chart-line', 
        'description' => 'Examen rapide pour enregistrer l\'activité électrique du cœur.', 
        'details' => 'L\'électrocardiogramme est un examen indolore et rapide qui permet d\'enregistrer l\'activité électrique du cœur. Il est essentiel pour détecter les troubles du rythme, les anomalies de conduction, les signes d\'ischémie et bien d\'autres pathologies cardiaques.', 
        'duree' => '10 minutes', 
        'prix' => 'Consulter', 
        'preparation' => 'Aucune préparation particulière',
        'image' => 'ecg.jpg'
    ],
    3 => [
        'id' => 3, 
        'nom' => 'Échocardiographie', 
        'icon' => 'fas fa-heart', 
        'description' => 'Échographie cardiaque pour visualiser la structure du cœur.', 
        'details' => 'L\'échocardiographie est une échographie du cœur qui permet de visualiser en temps réel les structures cardiaques : les cavités, les valves, le muscle cardiaque et les gros vaisseaux. Cet examen non invasif est indispensable pour évaluer la fonction cardiaque.', 
        'duree' => '20-30 minutes', 
        'prix' => 'Consulter', 
        'preparation' => 'Aucune préparation particulière',
        'image' => 'echocardiographie.jpg'
    ],
    4 => [
        'id' => 4, 
        'nom' => 'Test d\'effort', 
        'icon' => 'fas fa-tachometer-alt', 
        'description' => 'Évaluation de la réponse du cœur à l\'effort physique.', 
        'details' => 'Le test d\'effort (ou épreuve d\'effort) permet d\'évaluer la réponse du cœur à l\'effort physique. Réalisé sur un tapis roulant, il aide à diagnostiquer une maladie coronarienne, évaluer une insuffisance cardiaque ou adapter un traitement.', 
        'duree' => '30 minutes', 
        'prix' => 'Consulter', 
        'preparation' => 'Tenue sportive recommandée',
        'image' => 'test_effort.jpg'
    ],
    5 => [
        'id' => 5, 
        'nom' => 'Bilan sanguin cardiaque', 
        'icon' => 'fas fa-microscope', 
        'description' => 'Analyses spécialisées des marqueurs cardiaques.', 
        'details' => 'Le bilan sanguin cardiaque comprend l\'analyse de différents marqueurs biologiques : troponine, BNP, cholestérol, triglycérides, etc. Ces analyses permettent d\'évaluer le risque cardiovasculaire, de détecter un infarctus ou une insuffisance cardiaque.', 
        'duree' => '5 minutes', 
        'prix' => 'Consulter', 
        'preparation' => 'Jeûne de 8h recommandé',
        'image' => 'bilan_sanguin.jpg'
    ],
    6 => [
        'id' => 6, 
        'nom' => 'Suivi post-opératoire', 
        'icon' => 'fas fa-hand-holding-heart', 
        'description' => 'Suivi personnalisé après intervention cardiaque.', 
        'details' => 'Après une intervention cardiaque (pontage, angioplastie, pose de valve...), un suivi régulier est essentiel. Nous proposons des consultations de contrôle avec examens adaptés, un accompagnement pour la réadaptation cardiaque et un ajustement des traitements pour optimiser la récupération.', 
        'duree' => '30 minutes', 
        'prix' => 'Consulter', 
        'preparation' => 'Apporter les comptes-rendus d\'hospitalisation',
        'image' => 'suivi_post_op.jpg'
    ]
];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$service = $services[$id] ?? $services[1];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($service['nom']); ?> - Clinique Cardiologue+</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
:root {
    --clr-brand: #13BEBF;
    --clr-brand-dark: #0A9899;
    --clr-brand-light: #E6F9F9;
    --clr-navy: #0C0F2F;
    --clr-navy-mid: #171A21;
    --clr-dark: #2B2B2D;
    --clr-mid: #6B7280;
    --clr-light: #F7F9FB;
    --clr-border: #D0D6DD;
    --clr-white: #FFFFFF;
    --font-display: 'Cormorant Garamond', serif;
    --font-body: 'DM Sans', sans-serif;
    --max-w: 1290px;
    --radius: 16px;
    --radius-sm: 10px;
    --radius-pill: 100px;
    --shadow-card: 0 4px 24px rgba(12, 15, 47, 0.07);
    --shadow-hover: 0 12px 40px rgba(12, 15, 47, 0.14);
    --shadow-nav: 0 2px 20px rgba(12, 15, 47, 0.08);
    --ease: cubic-bezier(.25,.46,.45,.94);
    --dur: 0.3s;
}

* { margin: 0; padding: 0; box-sizing: border-box; }
html { scroll-behavior: smooth; }
body {
    font-family: var(--font-body);
    font-size: 16px;
    line-height: 1.6;
    color: var(--clr-dark);
    background: var(--clr-white);
    overflow-x: hidden;
}
img { max-width: 100%; display: block; }
a { text-decoration: none; color: inherit; }
ul { list-style: none; }

.container {
    max-width: var(--max-w);
    margin: 0 auto;
    padding: 0 2rem;
}

/* Navigation */
.site-nav {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 900;
    background: rgba(255,255,255,0.97);
    backdrop-filter: blur(14px);
    border-bottom: 1px solid var(--clr-border);
    box-shadow: var(--shadow-nav);
}

.nav-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.85rem 2.5rem;
    max-width: var(--max-w);
    margin: 0 auto;
}

.nav-logo {
    font-family: var(--font-display);
    font-size: 1.35rem;
    font-weight: 700;
    color: var(--clr-navy);
}
.nav-logo span { color: var(--clr-brand); }

.nav-links {
    display: flex;
    align-items: center;
    gap: 2.2rem;
}
.nav-links a {
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--clr-dark);
    position: relative;
    transition: color var(--dur) var(--ease);
}
.nav-links a::after {
    content: '';
    position: absolute;
    bottom: -4px; left: 0;
    width: 0; height: 2px;
    background: var(--clr-brand);
    transition: width var(--dur) var(--ease);
}
.nav-links a:hover { color: var(--clr-brand); }
.nav-links a:hover::after { width: 100%; }

.btn-cta-nav {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.55rem 1.4rem;
    background: var(--clr-brand);
    color: var(--clr-white);
    border-radius: var(--radius-pill);
    font-size: 0.82rem;
    font-weight: 600;
    transition: all var(--dur) var(--ease);
    box-shadow: 0 4px 16px rgba(19,190,191,0.3);
}
.btn-cta-nav:hover {
    background: var(--clr-brand-dark);
    transform: translateY(-2px);
}

/* Service Header */
.service-header {
    margin-top: 80px;
    padding: 3rem 0;
    background: linear-gradient(135deg, var(--clr-light) 0%, var(--clr-white) 100%);
    border-bottom: 1px solid var(--clr-border);
}

.service-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    align-items: center;
}

.service-image {
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow-hover);
}
.service-image img {
    width: 100%;
    height: 320px;
    object-fit: cover;
    transition: transform 0.5s var(--ease);
}
.service-image:hover img {
    transform: scale(1.03);
}

.service-icon {
    width: 80px;
    height: 80px;
    background: var(--clr-brand);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
}
.service-icon i {
    font-size: 2.5rem;
    color: var(--clr-white);
}

.service-info h1 {
    font-family: var(--font-display);
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--clr-navy);
    margin-bottom: 1rem;
}
.service-info p {
    color: var(--clr-mid);
    line-height: 1.7;
}

/* Sections */
.section {
    padding: 2.5rem 0;
    border-bottom: 1px solid var(--clr-border);
}
.section:last-of-type {
    border-bottom: none;
}
.section h2 {
    font-family: var(--font-display);
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--clr-navy);
    margin-bottom: 1.5rem;
}
.section h2 i {
    color: var(--clr-brand);
    margin-right: 0.7rem;
}

.details-text {
    color: var(--clr-mid);
    line-height: 1.8;
    font-size: 1rem;
}

/* Info Grid */
.info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
}
.info-card {
    background: var(--clr-light);
    border-radius: var(--radius-sm);
    padding: 1.5rem;
    text-align: center;
    transition: all var(--dur) var(--ease);
    border: 1px solid var(--clr-border);
}
.info-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
    border-color: var(--clr-brand);
}
.info-card i {
    font-size: 2rem;
    color: var(--clr-brand);
    margin-bottom: 0.8rem;
}
.info-card h3 {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}
.info-card p {
    color: var(--clr-mid);
    font-size: 0.85rem;
}

/* CTA Button */
.cta-service {
    text-align: center;
    padding: 2rem 0 3rem;
}
.btn-rdv-service {
    display: inline-flex;
    align-items: center;
    gap: 0.7rem;
    padding: 0.9rem 2.5rem;
    background: var(--clr-brand);
    color: var(--clr-white);
    border-radius: var(--radius-pill);
    font-size: 1rem;
    font-weight: 600;
    transition: all var(--dur) var(--ease);
    box-shadow: 0 4px 16px rgba(19,190,191,0.3);
}
.btn-rdv-service:hover {
    background: var(--clr-brand-dark);
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(19,190,191,0.4);
}

/* Footer */
.site-footer {
    background: var(--clr-navy);
    padding: 3rem 0 1rem;
    margin-top: 2rem;
    color: rgba(255,255,255,0.6);
}
.footer-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr 1.2fr;
    gap: 2rem;
    margin-bottom: 2rem;
}
.footer-brand .logo {
    font-family: var(--font-display);
    font-size: 1.3rem;
    color: white;
    font-weight: 700;
    margin-bottom: 0.8rem;
}
.footer-brand .logo span { color: var(--clr-brand); }
.footer-brand p { font-size: 0.8rem; line-height: 1.6; max-width: 220px; }
.footer-col h4 {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: white;
    margin-bottom: 1rem;
}
.footer-col ul li { margin-bottom: 0.4rem; }
.footer-col ul li a {
    font-size: 0.8rem;
    color: rgba(255,255,255,0.55);
    transition: all var(--dur) var(--ease);
}
.footer-col ul li a:hover {
    color: var(--clr-brand);
    padding-left: 4px;
}
.footer-contact li {
    display: flex;
    align-items: center;
    gap: 0.7rem;
    font-size: 0.8rem;
    margin-bottom: 0.6rem;
}
.footer-contact li i { color: var(--clr-brand); width: 20px; }
.socials {
    display: flex;
    gap: 0.7rem;
    margin-top: 1rem;
}
.social-btn {
    width: 32px; height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 50%;
    color: rgba(255,255,255,0.55);
    transition: all var(--dur) var(--ease);
}
.social-btn:hover {
    border-color: var(--clr-brand);
    color: var(--clr-brand);
    transform: translateY(-2px);
}
.newsletter-form {
    display: flex;
    gap: 0.5rem;
    margin-top: 0.5rem;
}
.newsletter-form input {
    flex: 1;
    padding: 0.5rem 0.8rem;
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: var(--radius-pill);
    color: white;
    font-size: 0.75rem;
}
.newsletter-form button {
    padding: 0.5rem 1rem;
    background: var(--clr-brand);
    color: white;
    border-radius: var(--radius-pill);
    font-size: 0.75rem;
    font-weight: 600;
    cursor: pointer;
}
.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.08);
    padding: 1rem 0;
    text-align: center;
    font-size: 0.7rem;
}
.footer-bottom a { color: var(--clr-brand); }

/* Responsive */
@media (max-width: 1024px) {
    .footer-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 992px) {
    .service-grid {
        grid-template-columns: 1fr;
        text-align: center;
    }
    .service-icon {
        margin: 0 auto 1rem;
    }
    .info-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 768px) {
    .nav-inner {
        padding: 0.75rem 1rem;
    }
    .nav-links {
        display: none;
    }
    .container {
        padding: 0 1rem;
    }
    .service-header {
        margin-top: 70px;
        padding: 2rem 0;
    }
    .service-info h1 {
        font-size: 1.8rem;
    }
    .info-grid {
        grid-template-columns: 1fr;
    }
    .footer-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        text-align: center;
    }
    .service-image img {
        height: 200px;
    }
}
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="site-nav">
    <div class="nav-inner">
        <a href="index.php" class="nav-logo">Cardio<span>+</span></a>
        <ul class="nav-links">
            <li><a href="index.php#home">Accueil</a></li>
            <li><a href="index.php#doctors">Médecins</a></li>
            <li><a href="index.php#services">Services</a></li>
            <li><a href="index.php#contact">Contact</a></li>
        </ul>
        <a href="rendezvous.php" class="btn-cta-nav">
            <i class="fas fa-calendar-check"></i> Rendez-vous
        </a>
    </div>
</nav>

<!-- Service Header -->
<section class="service-header">
    <div class="container">
        <div class="service-grid">
            <div class="service-image">
                <img src="images/<?php echo $service['image']; ?>" 
                     alt="<?php echo htmlspecialchars($service['nom']); ?>">
            </div>
            <div class="service-info">
                <div class="service-icon">
                    <i class="<?php echo $service['icon']; ?>"></i>
                </div>
                <h1><?php echo htmlspecialchars($service['nom']); ?></h1>
                <p><?php echo htmlspecialchars($service['description']); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Details -->
<div class="container">
    <div class="section">
        <h2><i class="fas fa-info-circle"></i> À propos de ce service</h2>
        <p class="details-text"><?php echo nl2br(htmlspecialchars($service['details'])); ?></p>
    </div>
    
    <div class="section">
        <h2><i class="fas fa-clock"></i> Informations pratiques</h2>
        <div class="info-grid">
            <div class="info-card">
                <i class="fas fa-hourglass-half"></i>
                <h3>Durée</h3>
                <p><?php echo htmlspecialchars($service['duree']); ?></p>
            </div>
            <div class="info-card">
                <i class="fas fa-tag"></i>
                <h3>Tarif</h3>
                <p><?php echo htmlspecialchars($service['prix']); ?></p>
            </div>
            <div class="info-card">
                <i class="fas fa-clinic-medical"></i>
                <h3>Préparation</h3>
                <p><?php echo htmlspecialchars($service['preparation']); ?></p>
            </div>
        </div>
    </div>
</div>

<!-- CTA -->
<div class="cta-service">
    <div class="container">
        <a href="rendezvous.php?service_id=<?php echo $service['id']; ?>" class="btn-rdv-service">
            <i class="fas fa-calendar-check"></i> Prendre rendez-vous
        </a>
    </div>
</div>

<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="logo">Cardio<span>+</span></div>
                <p>Votre santé cardiaque, notre priorité absolue. Soins de haute qualité, équipe dédiée.</p>
                <div class="socials">
                    <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-btn"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="social-btn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Liens rapides</h4>
                <ul>
                    <li><a href="index.php#home">Accueil</a></li>
                    <li><a href="index.php#doctors">Médecins</a></li>
                    <li><a href="index.php#services">Services</a></li>
                    <li><a href="rendezvous.php">Rendez-vous</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <ul class="footer-contact">
                    <li><i class="fas fa-phone"></i> +213 5XX XXX XXX</li>
                    <li><i class="fas fa-envelope"></i> contact@cardiologueplus.dz</li>
                    <li><i class="fas fa-map-marker-alt"></i> Alger, Algérie</li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Newsletter</h4>
                <p style="font-size:0.8rem;">Recevez nos conseils santé et actualités.</p>
                <form class="newsletter-form" onsubmit="return false;">
                    <input type="email" placeholder="Votre e-mail">
                    <button type="submit">S'abonner</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 Clinique Cardiologue+ — Tous droits réservés | <a href="#">Politique de confidentialité</a></p>
        </div>
    </div>
</footer>

</body>
</html>