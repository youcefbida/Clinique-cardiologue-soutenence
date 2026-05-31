<?php
// doctor_detail.php
session_start();
require_once 'config/database.php';

// جلب معلومات الطبيب من قاعدة البيانات
$doctor_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($doctor_id > 0) {
    $stmt = $conn->prepare("SELECT id, nom, specialite, telephone, email, image FROM docteurs WHERE id = ?");
    $stmt->bind_param("i", $doctor_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $doctor = $result->fetch_assoc();
    $stmt->close();
}

if (!$doctor) {
    $doctor = [
        'id' => 0,
        'nom' => 'Docteur non trouvé',
        'specialite' => 'Spécialité',
        'telephone' => '+213 XXX XXX XXX',
        'email' => 'contact@clinique.dz',
        'image' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=500&h=500&fit=crop'
    ];
}

// بيانات افتراضية
$doctor['description'] = "Spécialiste en cardiologie avec une vaste expérience dans le diagnostic et le traitement des maladies cardiovasculaires. Dévoué à fournir des soins de qualité supérieure à chaque patient.";
$doctor['experience'] = rand(5, 20);
$doctor['formation'] = "Doctorat en Médecine - Université d'Alger, Diplôme de spécialisation en Cardiologie, Certificat d'études supérieures en rythmologie";

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($doctor['nom']); ?> - Clinique Cardiologue+</title>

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

/* =========================================================
   NAVIGATION
   ========================================================= */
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

/* Doctor Header */
.doctor-header {
    margin-top: 80px;
    padding: 3rem 0;
    background: linear-gradient(135deg, var(--clr-light) 0%, var(--clr-white) 100%);
    border-bottom: 1px solid var(--clr-border);
}

.doctor-grid {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 3rem;
    align-items: start;
}

/* Doctor Card */
.doctor-card {
    background: var(--clr-white);
    border-radius: var(--radius);
    overflow: hidden;
    border: 1px solid var(--clr-border);
    box-shadow: var(--shadow-card);
    position: sticky;
    top: 100px;
}

.doctor-image {
    aspect-ratio: 1/1;
    overflow: hidden;
    background: var(--clr-brand-light);
}
.doctor-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.doctor-card-content {
    padding: 1.5rem;
}

.doctor-name {
    font-family: var(--font-display);
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--clr-navy);
    margin-bottom: 0.3rem;
}

.doctor-specialty {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--clr-brand);
    letter-spacing: 0.04em;
    margin-bottom: 1rem;
}

.doctor-contact {
    margin: 1rem 0;
    padding-top: 1rem;
    border-top: 1px solid var(--clr-border);
}

.doctor-contact-item {
    display: flex;
    align-items: center;
    gap: 0.7rem;
    font-size: 0.8rem;
    color: var(--clr-mid);
    margin-bottom: 0.6rem;
}
.doctor-contact-item i {
    width: 24px;
    color: var(--clr-brand);
}

.btn-rdv-full {
    width: 100%;
    justify-content: center;
    margin-top: 1rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.8rem;
    background: var(--clr-brand);
    color: var(--clr-white);
    border-radius: var(--radius-pill);
    font-size: 0.85rem;
    font-weight: 600;
    transition: all var(--dur) var(--ease);
    border: none;
    cursor: pointer;
}
.btn-rdv-full:hover {
    background: var(--clr-brand-dark);
    transform: translateY(-2px);
}

/* Right Column */
.doctor-info-right h2 {
    font-family: var(--font-display);
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--clr-navy);
    margin-bottom: 1rem;
    margin-top: 1.5rem;
}
.doctor-info-right h2:first-of-type {
    margin-top: 0;
}
.doctor-info-right h2 i {
    color: var(--clr-brand);
    margin-right: 0.7rem;
    font-size: 1.3rem;
}

/* Experience Badge */
.experience-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: var(--clr-light);
    padding: 0.5rem 1rem;
    border-radius: var(--radius-pill);
    margin-bottom: 1rem;
}

.description-text {
    color: var(--clr-mid);
    line-height: 1.7;
    margin-bottom: 1rem;
}

/* Formation Section */
.formation-item {
    background: var(--clr-white);
    border: 1px solid var(--clr-border);
    border-radius: var(--radius-sm);
    padding: 1rem;
    margin-bottom: 0.8rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}
.formation-item i {
    width: 30px;
    color: var(--clr-brand);
    font-size: 1.2rem;
}

/* Expertise List */
.expertise-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.8rem;
}
.expertise-item {
    display: flex;
    align-items: center;
    gap: 0.7rem;
    padding: 0.6rem;
    background: var(--clr-light);
    border-radius: var(--radius-sm);
    font-size: 0.85rem;
}
.expertise-item i {
    color: var(--clr-brand);
}

/* =========================================================
   APPOINTMENT CARD - أيام العمل والمواقيت
   ========================================================= */
.appointment-card {
    background: var(--clr-brand-light);
    border-radius: var(--radius);
    padding: 1.5rem;
    margin-bottom: 2rem;
    border-left: 4px solid var(--clr-brand);
}

.appointment-title {
    font-family: var(--font-display);
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--clr-navy);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.7rem;
}
.appointment-title i {
    color: var(--clr-brand);
}

.appointment-schedule {
    display: flex;
    flex-direction: column;
    gap: 0.8rem;
}

.schedule-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.8rem;
    background: var(--clr-white);
    border-radius: var(--radius-sm);
    transition: all var(--dur) var(--ease);
}
.schedule-item:hover {
    transform: translateX(5px);
    box-shadow: var(--shadow-card);
}

.schedule-day {
    font-weight: 700;
    color: var(--clr-navy);
    display: flex;
    align-items: center;
    gap: 0.7rem;
}
.schedule-day i {
    color: var(--clr-brand);
    font-size: 0.9rem;
}

.schedule-time {
    color: var(--clr-mid);
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.schedule-time i {
    color: var(--clr-brand);
    font-size: 0.7rem;
}

/* =========================================================
   FOOTER
   ========================================================= */
.site-footer {
    background: var(--clr-navy);
    padding: 3rem 0 1rem;
    margin-top: 3rem;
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
    .doctor-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    .doctor-card {
        position: static;
        max-width: 400px;
        margin: 0 auto;
    }
    .expertise-list {
        grid-template-columns: 1fr;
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
    .doctor-header {
        margin-top: 70px;
        padding: 2rem 0;
    }
    .footer-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        text-align: center;
    }
    .doctor-name {
        font-size: 1.1rem;
    }
    .schedule-item {
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
    }
}
    </style>
</head>
<body>

<!-- ===================== NAVIGATION ===================== -->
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

<!-- ===================== DOCTOR DETAILS ===================== -->
<section class="doctor-header">
    <div class="container">
        <div class="doctor-grid">
            
            <!-- Left Column: Doctor Card -->
            <div class="doctor-card">
                <div class="doctor-image">
                    <img src="<?php 
                        $imgSrc = 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=500&h=500&fit=crop';
                        $imagePath = $doctor['image'] ?? '';
                        if (!empty($imagePath)) {
                            if (file_exists($imagePath)) { $imgSrc = $imagePath; }
                            elseif (file_exists('uploads/doctors/' . basename($imagePath))) { $imgSrc = 'uploads/doctors/' . basename($imagePath); }
                        }
                        echo htmlspecialchars($imgSrc);
                    ?>" alt="<?php echo htmlspecialchars($doctor['nom']); ?>">
                </div>
                <div class="doctor-card-content">
                    <h1 class="doctor-name"><?php echo htmlspecialchars($doctor['nom']); ?></h1>
                    <div class="doctor-specialty"><?php echo htmlspecialchars($doctor['specialite']); ?></div>
                    
                    <div class="doctor-contact">
                        <div class="doctor-contact-item">
                            <i class="fas fa-phone"></i>
                            <span><?php echo htmlspecialchars($doctor['telephone']); ?></span>
                        </div>
                        <div class="doctor-contact-item">
                            <i class="fas fa-envelope"></i>
                            <span><?php echo htmlspecialchars($doctor['email']); ?></span>
                        </div>
                        <div class="doctor-contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Alger, Algérie</span>
                        </div>
                    </div>
                    
                    <a href="rendezvous.php?doctor_id=<?php echo $doctor['id']; ?>" class="btn-rdv-full">
                        <i class="fas fa-calendar-check"></i> Prendre rendez-vous
                    </a>
                </div>
            </div>
            
            <!-- Right Column: Detailed Info -->
            <div class="doctor-info-right">
                
                <!-- ====== APPOINTMENT CARD - أيام العمل والمواقيت ====== -->
                <div class="appointment-card">
                    <div class="appointment-title">
                        <i class="fas fa-calendar-alt"></i>
                        Horaires de consultation
                    </div>
                    <div class="appointment-schedule">
                        <div class="schedule-item">
                            <div class="schedule-day">
                                <i class="fas fa-calendar-day"></i>
                                Lundi & Mercredi
                            </div>
                            <div class="schedule-time">
                                <i class="far fa-clock"></i>
                                09:00 - 12:00
                            </div>
                        </div>
                        <div class="schedule-item">
                            <div class="schedule-day">
                                <i class="fas fa-calendar-day"></i>
                                Mardi & Jeudi
                            </div>
                            <div class="schedule-time">
                                <i class="far fa-clock"></i>
                                14:00 - 18:00
                            </div>
                        </div>
                        <div class="schedule-item">
                            <div class="schedule-day">
                                <i class="fas fa-calendar-day"></i>
                                Samedi
                            </div>
                            <div class="schedule-time">
                                <i class="far fa-clock"></i>
                                10:00 - 15:00
                            </div>
                        </div>
                        <div class="schedule-item">
                            <div class="schedule-day">
                                <i class="fas fa-calendar-times"></i>
                                Vendredi & Dimanche
                            </div>
                            <div class="schedule-time">
                                <i class="fas fa-hourglass-end"></i>
                                Fermé
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Expérience -->
                <div class="experience-badge">
                    <i class="fas fa-briefcase"></i>
                    <span><?php echo htmlspecialchars($doctor['experience']); ?> ans d'expérience</span>
                </div>
                
                <!-- Description -->
                <h2><i class="fas fa-user-md"></i> Biographie</h2>
                <p class="description-text"><?php echo htmlspecialchars($doctor['description']); ?></p>
                
                <!-- Formation -->
                <h2><i class="fas fa-graduation-cap"></i> Formation</h2>
                <div class="formation-item">
                    <i class="fas fa-university"></i>
                    <span><?php echo htmlspecialchars($doctor['formation']); ?></span>
                </div>
                
                <!-- Domaines d'expertise -->
                <h2><i class="fas fa-stethoscope"></i> Domaines d'expertise</h2>
                <div class="expertise-list">
                    <div class="expertise-item"><i class="fas fa-heartbeat"></i> Consultations spécialisées</div>
                    <div class="expertise-item"><i class="fas fa-chart-line"></i> Examens cardiaques avancés</div>
                    <div class="expertise-item"><i class="fas fa-hand-holding-heart"></i> Suivi personnalisé</div>
                    <div class="expertise-item"><i class="fas fa-microscope"></i> Diagnostic précis</div>
                    <div class="expertise-item"><i class="fas fa-prescription-bottle"></i> Traitements adaptés</div>
                    <div class="expertise-item"><i class="fas fa-heart"></i> Prévention cardiovasculaire</div>
                </div>
                
                <!-- Hospital Address -->
                <h2><i class="fas fa-hospital"></i> Adresse de la clinique</h2>
                <div class="formation-item">
                    <i class="fas fa-location-dot"></i>
                    <span>Clinique Cardiologue+, Alger, Algérie</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== FOOTER ===================== -->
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