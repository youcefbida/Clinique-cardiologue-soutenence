<?php
// index.php
session_start();
require_once 'config/database.php';


// جلب الأطباء من قاعدة البيانات
$doctors = [];
$result = $conn->query("SELECT id, nom, specialite, telephone, email, image FROM docteurs ORDER BY nom");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $doctors[] = $row;
    }
}

// جلب الخدمات
$services = [
    ['id' => 1, 'nom' => 'Consultations Cardiologiques', 'description' => 'Consultations spécialisées avec nos cardiologues experts.', 'icon' => 'fas fa-heartbeat'],
    ['id' => 2, 'nom' => 'Électrocardiogramme (ECG)', 'description' => 'Examen rapide pour enregistrer l\'activité électrique du cœur.', 'icon' => 'fas fa-chart-line'],
    ['id' => 3, 'nom' => 'Échocardiographie', 'description' => 'Échographie cardiaque pour visualiser la structure du cœur.', 'icon' => 'fas fa-heart'],
    ['id' => 4, 'nom' => 'Test d\'effort', 'description' => 'Évaluation de la réponse du cœur à l\'effort physique.', 'icon' => 'fas fa-tachometer-alt'],
    ['id' => 5, 'nom' => 'Bilan sanguin cardiaque', 'description' => 'Analyses spécialisées des marqueurs cardiaques.', 'icon' => 'fas fa-microscope'],
    ['id' => 6, 'nom' => 'Suivi post-opératoire', 'description' => 'Suivi personnalisé après intervention cardiaque.', 'icon' => 'fas fa-hand-holding-heart']
];

// دالة للحصول على مسار الصورة الصحيح
function getDoctorImage($imagePath, $doctorId, $doctorName) {
    // الصورة الافتراضية
    $defaultImage = 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=400&h=480&fit=crop&crop=face';
    
    // إذا كان المسار فارغاً
    if (empty($imagePath)) {
        return $defaultImage;
    }
    
    // التحقق من وجود الملف في المسار المحدد
    if (file_exists($imagePath) && is_file($imagePath)) {
        return $imagePath;
    }
    
    // استخراج اسم الملف فقط
    $filename = basename($imagePath);
    
    // قائمة بجميع المسارات الممكنة
    $possiblePaths = [
        $imagePath,
        'uploads/doctors/' . $filename,
        'uploads/' . $filename,
        'images/doctors/' . $filename,
        'images/' . $filename,
        'img/doctors/' . $filename,
        'img/' . $filename,
        'doctor_images/' . $filename,
    ];
    
    // البحث عن الملف
    foreach ($possiblePaths as $path) {
        if (!empty($path) && file_exists($path) && is_file($path)) {
            return $path;
        }
    }
    
    // البحث عن أي صورة في مجلد doctors تحمل نفس ID الطبيب
    $searchDirs = ['uploads/doctors/', 'uploads/', 'images/doctors/', 'img/doctors/'];
    foreach ($searchDirs as $dir) {
        if (is_dir($dir)) {
            // البحث عن ملف يبدأ بـ ID الطبيب
            $files = glob($dir . $doctorId . '.*');
            if (!empty($files) && file_exists($files[0])) {
                return $files[0];
            }
            // البحث عن أي صورة في المجلد (كحل أخير)
            $files = glob($dir . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
            if (!empty($files) && file_exists($files[0])) {
                return $files[0];
            }
        }
    }
    
    return $defaultImage;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinique Cardiologue+ | Soins Cardiaques de Précision</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
:root {
    --clr-brand: #13BEBF;
    --clr-brand-dark: #0A9899;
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
.section-pad { padding: 4rem 0; }

.eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--clr-brand);
    margin-bottom: 0.7rem;
}
.eyebrow::before {
    content: '';
    display: block;
    width: 30px; height: 2px;
    background: var(--clr-brand);
    border-radius: 2px;
}

h1, h2, h3 { font-family: var(--font-display); font-weight: 700; line-height: 1.15; }
h1 { font-size: clamp(2.8rem, 6vw, 5rem); }
h2 { font-size: clamp(1.9rem, 3.5vw, 2.8rem); }
h3 { font-size: 1.15rem; font-weight: 600; }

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
.nav-links a.active::after { width: 100%; }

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

/* Bouton de déconnexion */
.btn-logout {
    background: #e74c3c;
    color: white;
    padding: 0.4rem 1rem;
    border-radius: var(--radius-pill);
    text-decoration: none;
    font-size: 0.8rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all var(--dur) var(--ease);
    margin-left: 1rem;
}
.btn-logout:hover {
    background: #c0392b;
    transform: translateY(-2px);
}

/* HERO */
.hero {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    overflow: hidden;
}

.hero-video {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
    overflow: hidden;
}

.hero-video video {
    position: absolute;
    top: 50%;
    left: 50%;
    min-width: 100%;
    min-height: 100%;
    width: auto;
    height: auto;
    transform: translateX(-50%) translateY(-50%);
}

.hero-video-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(12,15,47,0.7) 0%, rgba(19,190,191,0.55) 100%);
    z-index: 1;
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 800px;
    padding: 2rem;
    margin: 0 auto;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.35rem 1.1rem;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(5px);
    border-radius: var(--radius-pill);
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: white;
    margin-bottom: 1.4rem;
}
.hero-badge-dot {
    width: 6px; height: 6px;
    background: var(--clr-brand);
    border-radius: 50%;
    animation: pulse 2s ease infinite;
}
@keyframes pulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.4); opacity: 0.6; }
}

.hero h1 {
    color: white;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    font-style: italic;
}
.hero h1 em {
    font-style: normal;
    color: var(--clr-brand);
}

.hero-sub {
    font-size: 1rem;
    color: rgba(255,255,255,0.9);
    max-width: 540px;
    margin: 1.2rem auto 2rem;
    line-height: 1.7;
}

/* Search */
.search-wrap {
    position: relative;
    max-width: 540px;
    margin: 0 auto;
}
.search-field {
    width: 100%;
    padding: 0.9rem 1.2rem 0.9rem 3rem;
    border: none;
    border-radius: var(--radius-pill);
    background: rgba(255,255,255,0.95);
    font-family: var(--font-body);
    font-size: 0.9rem;
    outline: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.search-field:focus {
    box-shadow: 0 0 0 3px rgba(19,190,191,0.3);
}
.search-ico {
    position: absolute;
    left: 1.1rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--clr-brand);
}
.search-results {
    position: absolute;
    top: 100%;
    left: 0; right: 0;
    background: white;
    border-radius: var(--radius);
    margin-top: 8px;
    max-height: 300px;
    overflow-y: auto;
    display: none;
    box-shadow: var(--shadow-hover);
    z-index: 100;
}
.search-results.open { display: block; }
.sr-item {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid var(--clr-border);
    cursor: pointer;
}
.sr-item:hover { background: var(--clr-light); }
.sr-type { font-size: 0.65rem; color: var(--clr-brand); text-transform: uppercase; }
.sr-title { font-size: 0.85rem; font-weight: 500; margin-top: 3px; }

.scroll-hint {
    position: absolute;
    bottom: 2rem;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.3rem;
    opacity: 0.6;
    animation: float 2.5s ease-in-out infinite;
    z-index: 2;
}
@keyframes float {
    0%, 100% { transform: translateX(-50%) translateY(0); }
    50% { transform: translateX(-50%) translateY(7px); }
}
.scroll-line {
    width: 1px; height: 28px;
    background: linear-gradient(to bottom, transparent, white);
}
.scroll-txt {
    font-size: 0.6rem;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: white;
}

/* Stats */
.stats-band {
    background: var(--clr-navy);
    padding: 2.5rem 0;
}
.stats-inner {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1px;
    background: rgba(255,255,255,0.08);
    max-width: var(--max-w);
    margin: 0 auto;
    padding: 0 2rem;
}
.stat-cell {
    background: var(--clr-navy);
    padding: 1.5rem;
    text-align: center;
}
.stat-cell:hover { background: var(--clr-navy-mid); }
.stat-num {
    font-family: var(--font-display);
    font-size: 2.2rem;
    font-weight: 700;
    color: var(--clr-brand);
}
.stat-lbl {
    font-size: 0.75rem;
    color: rgba(255,255,255,0.55);
    margin-top: 0.3rem;
}

/* Doctors */
.doctors-section { background: var(--clr-light); }
.section-head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 2.5rem;
    gap: 1rem;
    flex-wrap: wrap;
}
.section-head p {
    font-size: 0.9rem;
    color: var(--clr-mid);
    max-width: 440px;
}
.doctors-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 1.5rem;
}
.doctor-card {
    background: white;
    border-radius: var(--radius);
    overflow: hidden;
    border: 1px solid var(--clr-border);
    transition: all var(--dur) var(--ease);
}
.doctor-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
    border-color: var(--clr-brand);
}
.doctor-thumb {
    position: relative;
    aspect-ratio: 5/6;
    overflow: hidden;
}
.doctor-thumb img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.5s var(--ease);
}
.doctor-card:hover .doctor-thumb img { transform: scale(1.04); }
.doctor-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(19,190,191,0.8) 0%, transparent 60%);
    opacity: 0;
    transition: opacity var(--dur) var(--ease);
    display: flex;
    align-items: flex-end;
    justify-content: center;
    gap: 0.7rem;
    padding-bottom: 1rem;
}
.doctor-card:hover .doctor-overlay { opacity: 1; }
.doctor-body {
    padding: 1rem 1.2rem 1.2rem;
}
.doctor-name {
    font-family: var(--font-display);
    font-size: 1rem;
    font-weight: 700;
    color: var(--clr-navy);
}
.doctor-spec {
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--clr-brand-dark);
}
.doctor-actions {
    display: flex;
    gap: 0.6rem;
    margin-top: 0.8rem;
}
.btn {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.45rem 1rem;
    border-radius: var(--radius-pill);
    font-size: 0.75rem;
    font-weight: 600;
    transition: all var(--dur) var(--ease);
    cursor: pointer;
}
.btn-outline {
    border: 1.5px solid var(--clr-navy);
    color: var(--clr-navy);
    background: transparent;
}
.btn-outline:hover {
    background: var(--clr-navy);
    color: white;
}
.btn-filled {
    background: var(--clr-brand);
    color: white;
    border: 1.5px solid var(--clr-brand);
}
.btn-filled:hover {
    background: var(--clr-brand-dark);
    transform: translateY(-2px);
}
.btn-white {
    background: white;
    color: var(--clr-navy);
    border: 1.5px solid white;
}
.btn-white:hover {
    background: var(--clr-brand);
    color: white;
    border-color: var(--clr-brand);
}

/* Services */
.services-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
    margin-top: 2rem;
}
.service-card {
    background: var(--clr-light);
    border-radius: var(--radius);
    padding: 1.8rem 1.5rem;
    border: 1px solid var(--clr-border);
    transition: all var(--dur) var(--ease);
    cursor: pointer;
    position: relative;
}
.service-card::before {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 3px;
    background: var(--clr-brand);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform var(--dur) var(--ease);
}
.service-card:hover::before { transform: scaleX(1); }
.service-card:hover {
    background: white;
    border-color: var(--clr-brand);
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
}
.svc-icon-wrap {
    width: 60px; height: 60px;
    background: white;
    border: 1px solid var(--clr-border);
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
}
.service-card:hover .svc-icon-wrap {
    background: var(--clr-brand);
    border-color: var(--clr-brand);
}
.svc-icon-wrap i {
    font-size: 1.5rem;
    color: var(--clr-brand);
}
.service-card:hover .svc-icon-wrap i { color: white; }
.service-card h3 { font-size: 1rem; margin-bottom: 0.5rem; }
.service-card p { font-size: 0.8rem; color: var(--clr-mid); line-height: 1.6; }

/* CTA */
.cta-band {
    background: var(--clr-brand);
    padding: 3rem 0;
}
.cta-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 2rem;
    flex-wrap: wrap;
}
.cta-copy h2 {
    font-size: clamp(1.5rem, 3vw, 2rem);
    color: white;
    font-style: italic;
}
.cta-copy p {
    font-size: 0.9rem;
    color: rgba(255,255,255,0.8);
    margin-top: 0.5rem;
}
.btn-cta-white {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 2rem;
    background: white;
    color: var(--clr-brand-dark);
    border-radius: var(--radius-pill);
    font-weight: 700;
    transition: all var(--dur) var(--ease);
}
.btn-cta-white:hover {
    background: var(--clr-navy);
    color: white;
    transform: translateY(-3px);
}

/* Footer */
.site-footer {
    background: var(--clr-navy);
    padding: 3rem 0 1rem;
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
    .services-grid { grid-template-columns: repeat(2, 1fr); }
    .stats-inner { grid-template-columns: repeat(2, 1fr); }
    .footer-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 768px) {
    .nav-inner { padding: 0.75rem 1rem; }
    .nav-links { display: none; }
    .services-grid { grid-template-columns: 1fr; }
    .stats-inner { grid-template-columns: 1fr; }
    .footer-grid { grid-template-columns: 1fr; gap: 1.5rem; text-align: center; }
    .section-head { flex-direction: column; align-items: flex-start; }
    .cta-inner { flex-direction: column; text-align: center; }
    .hero h1 { font-size: 2rem; }
    .doctor-actions { flex-direction: column; align-items: center; }
}
.reveal {
    opacity: 0;
    transform: translateY(28px);
    transition: opacity 0.65s var(--ease), transform 0.65s var(--ease);
}
.reveal.visible { opacity: 1; transform: none; }
    </style>
</head>
<body>

<nav class="site-nav">
    <div class="nav-inner">
        <div class="nav-logo">Cardio<span>+</span></div>
        <ul class="nav-links">
            <li><a href="#home" class="active">Accueil</a></li>
            <li><a href="index.php#doctors">Médecins</a></li>
            <li><a href="services.html">Services</a></li>
            <li><a href="index.php#contact">Contact</a></li>
        </ul>
        <div style="display: flex; align-items: center; gap: 1rem;">
            <a href="rendezvous.php" class="btn-cta-nav">
                <i class="fas fa-calendar-check"></i> Rendez-vous
            </a>
        </div>
    </div>
</nav>

<!-- HERO avec vidéo -->
<header id="home" class="hero">
    
    <div class="hero-video">
        <video autoplay loop muted playsinline>
            <source src="videos/doctor.mp4" type="video/mp4">
        </video>
        <div class="hero-video-overlay"></div>
    </div>

    <div class="hero-content">
        <div class="hero-badge">
            <span class="hero-badge-dot"></span>
            Soins cardiaques d'excellence
        </div>

        <h1>Clinique<br><em>Cardiologue +</em></h1>

        <p class="hero-sub">
            Une gestion moderne et efficace de vos soins de santé. Prenez rendez-vous en ligne, consultez vos dossiers médicaux et gérez votre santé en toute simplicité.
        </p>

        <div class="search-wrap">
            <i class="fas fa-search search-ico"></i>
            <input type="search" class="search-field" id="searchInput" autocomplete="off" placeholder="Rechercher un médecin, un service…">
            <div class="search-results" id="searchResults"></div>
        </div>
    </div>

    <div class="scroll-hint">
        <span class="scroll-txt">Défiler</span>
        <div class="scroll-line"></div>
    </div>
</header>

<!-- Stats -->
<div class="stats-band">
    <div class="stats-inner">
        <div class="stat-cell"><span class="stat-num">50+</span><div class="stat-lbl">Médecins experts</div></div>
        <div class="stat-cell"><span class="stat-num">10k+</span><div class="stat-lbl">Rendez-vous par an</div></div>
        <div class="stat-cell"><span class="stat-num">15k+</span><div class="stat-lbl">Dossiers médicaux</div></div>
        <div class="stat-cell"><span class="stat-num">98%</span><div class="stat-lbl">Patients satisfaits</div></div>
    </div>
</div>

<!-- Doctors -->
<section id="doctors" class="doctors-section section-pad">
    <div class="container">
        <div class="section-head reveal">
            <div>
                <div class="eyebrow">Notre équipe</div>
                <h2>Nos Médecins Cardiologues</h2>
            </div>
            <p>Une équipe d'experts dédiés à votre santé cardiaque.</p>
        </div>
        <div class="doctors-grid">
            <?php if (count($doctors) > 0): ?>
                <?php foreach($doctors as $i => $doctor): ?>
                <article class="doctor-card reveal" style="transition-delay:<?php echo ($i % 4) * 0.08; ?>s">
                    <div class="doctor-thumb">
                        <?php
                        // استخدام الدالة الذكية للحصول على مسار الصورة
                        $imgSrc = getDoctorImage($doctor['image'] ?? '', $doctor['id'], $doctor['nom']);
                        ?>
                        <img src="<?php echo htmlspecialchars($imgSrc); ?>" alt="<?php echo htmlspecialchars($doctor['nom']); ?>" loading="lazy">
                        <div class="doctor-overlay">
                            <a href="doctor_detail.php?id=<?php echo (int)$doctor['id']; ?>" class="btn btn-white"><i class="fas fa-user-md"></i> Profil</a>
                            <a href="rendezvous.php" class="btn btn-filled"><i class="fas fa-calendar-check"></i> RDV</a>
                        </div>
                    </div>
                    <div class="doctor-body">
                        <div class="doctor-name"><?php echo htmlspecialchars($doctor['nom']); ?></div>
                        <div class="doctor-spec"><?php echo htmlspecialchars($doctor['specialite']); ?></div>
                        <div class="doctor-actions">
                            <a href="doctor_detail.php?id=<?php echo (int)$doctor['id']; ?>" class="btn btn-outline"><i class="fas fa-user-md"></i> Profil</a>
                            <a href="rendezvous.php" class="btn btn-filled"><i class="fas fa-calendar-check"></i> RDV</a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-state">Aucun médecin disponible pour le moment.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Services -->
<section id="services" class="services-section section-pad">
    <div class="container">
        <div class="section-head reveal">
            <div class="services-intro">
                <div class="eyebrow">Nos prestations</div>
                <h2>Services Cardiologiques</h2>
                <p>Des soins complets et modernes pour prendre soin de votre cœur.</p>
            </div>
        </div>
        <div class="services-grid">
            <?php foreach($services as $i => $service): ?>
            <div class="service-card reveal" style="transition-delay:<?php echo ($i % 3) * 0.1; ?>s" onclick="window.location.href='service_detail.php?id=<?php echo (int)$service['id']; ?>'">
                <div class="svc-icon-wrap"><i class="<?php echo htmlspecialchars($service['icon']); ?>"></i></div>
                <h3><?php echo htmlspecialchars($service['nom']); ?></h3>
                <p><?php echo htmlspecialchars($service['description']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<div class="cta-band">
    <div class="container">
        <div class="cta-inner">
            <div class="cta-copy reveal">
                <h2>Prenez soin de votre cœur dès aujourd'hui</h2>
                <p>Consultez nos spécialistes en ligne ou en cabinet.</p>
            </div>
            <a href="rendezvous.php" class="btn-cta-white reveal">
                <i class="fas fa-calendar-check"></i> Prendre rendez-vous
            </a>
        </div>
    </div>
</div>

<!-- Footer -->
<footer id="contact" class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="logo">Cardio<span>+</span></div>
                <p>Votre santé cardiaque, notre priorité absolue.</p>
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
                    <li><a href="#home">Accueil</a></li>
                    <li><a href="#doctors">Médecins</a></li>
                    <li><a href="#services">Services</a></li>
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
                <form class="newsletter-form" onsubmit="return false;">
                    <input type="email" placeholder="Votre e-mail">
                    <button type="submit">S'abonner</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 Clinique Cardiologue+ — Tous droits réservés</p>
        </div>
    </div>
</footer>

<script>
const doctorsData = <?php echo json_encode($doctors, JSON_UNESCAPED_UNICODE); ?>;
const servicesData = <?php echo json_encode($services, JSON_UNESCAPED_UNICODE); ?>;

const searchInput = document.getElementById('searchInput');
const searchResults = document.getElementById('searchResults');

function runSearch() {
    const q = searchInput.value.trim().toLowerCase();
    if (!q) { searchResults.classList.remove('open'); return; }

    const matchDocs = doctorsData.filter(d => (d.nom && d.nom.toLowerCase().includes(q)) || (d.specialite && d.specialite.toLowerCase().includes(q)));
    const matchSvc = servicesData.filter(s => (s.nom && s.nom.toLowerCase().includes(q)) || (s.description && s.description.toLowerCase().includes(q)));

    if (!matchDocs.length && !matchSvc.length) {
        searchResults.innerHTML = '<div class="sr-item">Aucun résultat trouvé</div>';
        searchResults.classList.add('open');
        return;
    }

    let html = '';
    matchDocs.forEach(d => {
        html += `<div class="sr-item" onclick="location.href='doctor_detail.php?id=${d.id}'">
                    <div class="sr-type">👨‍⚕️ Médecin</div>
                    <div class="sr-title">${d.nom} — ${d.specialite}</div>
                </div>`;
    });
    matchSvc.forEach(s => {
        html += `<div class="sr-item" onclick="location.href='service_detail.php?id=${s.id}'">
                    <div class="sr-type">🩺 Service</div>
                    <div class="sr-title">${s.nom}</div>
                </div>`;
    });
    searchResults.innerHTML = html;
    searchResults.classList.add('open');
}

searchInput.addEventListener('input', runSearch);
document.addEventListener('click', e => { if (!e.target.closest('.search-wrap')) searchResults.classList.remove('open'); });

const io = new IntersectionObserver((entries) => {
    entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('visible'); io.unobserve(entry.target); } });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach(el => io.observe(el));
</script>

</body>
</html>