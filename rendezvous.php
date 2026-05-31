<?php
// rendezvous.php
session_start();

// =============================================
// CONNEXION À LA BASE DE DONNÉES
// =============================================
$host = 'localhost';
$dbname = 'clinique_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("<div style='background:#f8d7da; color:#721c24; padding:15px; margin:20px; border-radius:10px; text-align:center;'>
         ❌ Erreur de connexion: " . $e->getMessage() . "</div>");
}

// =============================================
// معالجة إضافة الموعد
// =============================================
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'confirm_rdv') {
    
    $patient_nom = trim($_POST['patient_nom'] ?? '');
    $patient_prenom = trim($_POST['patient_prenom'] ?? '');
    $patient_tel = trim($_POST['patient_tel'] ?? '');
    $patient_email = trim($_POST['patient_email'] ?? '');
    $patient_sexe = $_POST['patient_sexe'] ?? '';
    $docteur_id = $_POST['docteur_id'] ?? 0;
    $docteur_nom = $_POST['docteur_nom'] ?? '';
    $date_rdv = $_POST['date_rdv'] ?? '';
    $heure_rdv = $_POST['heure_rdv'] ?? '';
    $motif = $_POST['motif'] ?? 'Consultation';
    
    $errors = [];
    if (empty($patient_nom)) $errors[] = "Nom requis";
    if (empty($patient_prenom)) $errors[] = "Prénom requis";
    if (empty($patient_tel)) $errors[] = "Téléphone requis";
    if (empty($docteur_id)) $errors[] = "Médecin requis";
    if (empty($date_rdv)) $errors[] = "Date requise";
    if (empty($heure_rdv)) $errors[] = "Heure requise";
    
    if (empty($errors)) {
        try {
            $check = $pdo->prepare("SELECT id FROM patients WHERE telephone = ?");
            $check->execute([$patient_tel]);
            $existing = $check->fetch();
            
            if ($existing) {
                $patient_id = $existing['id'];
            } else {
                $insert = $pdo->prepare("INSERT INTO patients (nom, prenom, telephone, email, sexe) VALUES (?, ?, ?, ?, ?)");
                $insert->execute([$patient_nom, $patient_prenom, $patient_tel, $patient_email, $patient_sexe]);
                $patient_id = $pdo->lastInsertId();
            }
            
            $insert_rdv = $pdo->prepare("INSERT INTO rendezvous (patient_id, docteur_id, date_rdv, heure_rdv, motif, statut) VALUES (?, ?, ?, ?, ?, 'en_attente')");
            $insert_rdv->execute([$patient_id, $docteur_id, $date_rdv, $heure_rdv, $motif]);
            
            $message = "✅ Rendez-vous ajouté avec succès!";
            $message_type = 'success';
            
            session_destroy();
            session_start();
            
        } catch(PDOException $e) {
            $message = "❌ Erreur: " . $e->getMessage();
            $message_type = 'error';
        }
    } else {
        $message = "❌ " . implode(", ", $errors);
        $message_type = 'error';
    }
}

// =============================================
// جلب بيانات الأطباء مع الصورة
// =============================================
$docteurs = $pdo->query("SELECT id, nom, specialite, image FROM docteurs ORDER BY nom")->fetchAll();

function getBookedSlots($pdo, $docteur_id, $date_rdv) {
    $stmt = $pdo->prepare("SELECT heure_rdv FROM rendezvous WHERE docteur_id = ? AND date_rdv = ?");
    $stmt->execute([$docteur_id, $date_rdv]);
    $booked = [];
    while($row = $stmt->fetch()) {
        $booked[] = substr($row['heure_rdv'], 0, 5);
    }
    return $booked;
}

$available_slots = [
    '08:00', '08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
    '12:00', '12:30', '13:00', '13:30', '14:00', '14:30', '15:00', '15:30',
    '16:00', '16:30', '17:00', '17:30'
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prendre Rendez-vous - Clinique Cardiologue+</title>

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

/* Page Header */
.page-header {
    margin-top: 80px;
    padding: 3rem 0 2rem;
    background: linear-gradient(135deg, var(--clr-light) 0%, var(--clr-white) 100%);
    border-bottom: 1px solid var(--clr-border);
    text-align: center;
}
.page-header h1 {
    font-family: var(--font-display);
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--clr-navy);
}
.page-header p {
    color: var(--clr-mid);
    margin-top: 0.5rem;
}

/* Booking Card */
.booking-card {
    background: var(--clr-white);
    border-radius: var(--radius);
    padding: 2rem;
    margin: 2rem 0;
    box-shadow: var(--shadow-card);
    border: 1px solid var(--clr-border);
}

/* Step Indicator */
.step-indicator {
    display: flex;
    justify-content: center;
    gap: 2rem;
    margin-bottom: 2rem;
    flex-wrap: wrap;
}
.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    opacity: 0.5;
    transition: all var(--dur) var(--ease);
}
.step.active { opacity: 1; }
.step.completed { opacity: 1; }
.step-number {
    width: 45px;
    height: 45px;
    background: var(--clr-light);
    border: 2px solid var(--clr-border);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1.2rem;
    margin-bottom: 0.5rem;
    color: var(--clr-dark);
}
.step.active .step-number {
    background: var(--clr-brand);
    border-color: var(--clr-brand);
    color: white;
    box-shadow: 0 0 20px rgba(19,190,191,0.3);
}
.step.completed .step-number {
    background: #27ae60;
    border-color: #27ae60;
    color: white;
}
.step.completed .step-number::before {
    content: '✓';
    font-size: 1.2rem;
}
.step.completed .step-number span { display: none; }
.step-label {
    font-size: 0.75rem;
    color: var(--clr-mid);
}
.step.active .step-label { color: var(--clr-brand); font-weight: 600; }

/* Step Content */
.step-content { display: none; animation: fadeIn 0.3s ease; }
.step-content.active { display: block; }
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.section-title {
    font-family: var(--font-display);
    font-size: 1.3rem;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--clr-border);
    display: inline-block;
    color: var(--clr-navy);
}
.section-title i { color: var(--clr-brand); margin-right: 0.5rem; }

/* Form */
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
}
.form-group { margin-bottom: 1rem; }
.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: var(--clr-dark);
    font-size: 0.85rem;
}
.form-group label i { color: var(--clr-brand); margin-right: 0.5rem; }
.form-group input, .form-group select {
    width: 100%;
    padding: 0.8rem 1rem;
    background: var(--clr-white);
    border: 1px solid var(--clr-border);
    border-radius: var(--radius-sm);
    color: var(--clr-dark);
    font-family: var(--font-body);
    font-size: 0.9rem;
    transition: all var(--dur) var(--ease);
}
.form-group input:focus, .form-group select:focus {
    outline: none;
    border-color: var(--clr-brand);
    box-shadow: 0 0 0 3px rgba(19,190,191,0.1);
}

/* Doctors Grid avec images */
.doctors-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-top: 1rem;
    max-height: 500px;
    overflow-y: auto;
    padding: 0.5rem;
}
.doctor-option {
    background: var(--clr-white);
    border: 1px solid var(--clr-border);
    border-radius: var(--radius);
    padding: 1.5rem;
    cursor: pointer;
    transition: all var(--dur) var(--ease);
    text-align: center;
}
.doctor-option:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-hover);
    border-color: var(--clr-brand);
}
.doctor-option.selected {
    border-color: var(--clr-brand);
    background: var(--clr-brand-light);
    box-shadow: 0 0 20px rgba(19,190,191,0.15);
}
.doctor-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    overflow: hidden;
    margin: 0 auto 1rem;
    background: var(--clr-light);
    border: 2px solid var(--clr-border);
}
.doctor-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.doctor-option h3 {
    font-family: var(--font-display);
    font-size: 1rem;
    margin-bottom: 0.3rem;
    color: var(--clr-navy);
}
.doctor-option .specialty {
    color: var(--clr-brand);
    font-size: 0.75rem;
}

/* Date Picker */
.date-picker {
    display: flex;
    gap: 1rem;
    overflow-x: auto;
    padding: 0.5rem 0;
}
.date-option {
    min-width: 100px;
    padding: 1rem;
    background: var(--clr-white);
    border: 1px solid var(--clr-border);
    border-radius: var(--radius-sm);
    text-align: center;
    cursor: pointer;
    transition: all var(--dur) var(--ease);
}
.date-option:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-card);
    border-color: var(--clr-brand);
}
.date-option.selected {
    background: var(--clr-brand);
    border-color: var(--clr-brand);
    color: white;
}
.date-option.selected .date-day,
.date-option.selected .date-num { color: white; }
.date-day { font-weight: bold; font-size: 0.8rem; color: var(--clr-dark); }
.date-num { font-size: 1.1rem; font-weight: bold; color: var(--clr-dark); }

/* Time Slots */
.time-slots {
    display: flex;
    flex-wrap: wrap;
    gap: 0.8rem;
    margin-top: 1rem;
    max-height: 300px;
    overflow-y: auto;
    padding: 0.5rem;
}
.time-slot {
    padding: 0.7rem 1.2rem;
    background: var(--clr-white);
    border: 1px solid var(--clr-border);
    border-radius: var(--radius-pill);
    cursor: pointer;
    transition: all var(--dur) var(--ease);
    font-size: 0.85rem;
    min-width: 85px;
    text-align: center;
    color: var(--clr-dark);
}
.time-slot:hover:not(.disabled) {
    background: var(--clr-brand-light);
    transform: translateY(-2px);
    border-color: var(--clr-brand);
}
.time-slot.selected {
    background: var(--clr-brand);
    border-color: var(--clr-brand);
    color: white;
}
.time-slot.disabled {
    background: rgba(231,76,60,0.08);
    border-color: rgba(231,76,60,0.3);
    color: #e74c3c;
    cursor: not-allowed;
    text-decoration: line-through;
}

/* Summary Section */
.summary-section {
    background: var(--clr-brand-light);
    border-radius: var(--radius);
    padding: 1.5rem;
    margin: 1.5rem 0;
}
.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 0.6rem 0;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}
.summary-item:last-child { border-bottom: none; }
.summary-label { color: var(--clr-mid); font-size: 0.85rem; }
.summary-value { font-weight: 600; color: var(--clr-brand-dark); }

/* Buttons */
.btn {
    padding: 0.8rem 1.8rem;
    border-radius: var(--radius-pill);
    font-weight: 600;
    transition: all var(--dur) var(--ease);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: none;
    cursor: pointer;
    font-size: 0.9rem;
}
.btn-primary {
    background: var(--clr-brand);
    color: white;
}
.btn-primary:hover {
    background: var(--clr-brand-dark);
    transform: translateY(-2px);
    box-shadow: var(--shadow-card);
}
.btn-success {
    background: #27ae60;
    color: white;
}
.btn-success:hover {
    background: #1e8449;
    transform: translateY(-2px);
}
.btn-outline {
    background: transparent;
    border: 1px solid var(--clr-brand);
    color: var(--clr-brand);
}
.btn-outline:hover {
    background: var(--clr-brand-light);
    transform: translateY(-2px);
}

.navigation-buttons {
    display: flex;
    justify-content: space-between;
    margin-top: 2rem;
    gap: 1rem;
}

/* Alert */
.alert {
    position: fixed;
    top: 100px;
    right: 20px;
    padding: 1rem 1.5rem;
    border-radius: var(--radius-sm);
    background: white;
    color: var(--clr-dark);
    font-weight: 500;
    z-index: 2000;
    animation: slideIn 0.3s ease;
    border-left: 4px solid;
    box-shadow: var(--shadow-hover);
}
.alert.success { border-left-color: #27ae60; }
.alert.error { border-left-color: #e74c3c; }
@keyframes slideIn {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

/* Footer */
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
    .form-grid { grid-template-columns: 1fr; }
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
    .page-header {
        margin-top: 70px;
        padding: 2rem 0;
    }
    .page-header h1 {
        font-size: 1.8rem;
    }
    .step-indicator {
        gap: 1rem;
    }
    .step-label {
        font-size: 0.6rem;
    }
    .footer-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        text-align: center;
    }
    .doctors-grid {
        grid-template-columns: 1fr;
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
            <li><a href="services.html">Services</a></li>
            <li><a href="index.php#contact">Contact</a></li>
        </ul>
    </div>
</nav>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Prendre un Rendez-vous</h1>
        <p>Remplissez le formulaire en plusieurs étapes pour réserver votre consultation</p>
    </div>
</section>

<?php if ($message): ?>
<div class="alert <?php echo $message_type; ?>" style="display: block;">
    <i class="fas <?php echo $message_type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i> <?php echo htmlspecialchars($message); ?>
</div>
<script>
    setTimeout(function() { 
        document.querySelector('.alert').style.display = 'none'; 
        if ('<?php echo $message_type; ?>' === 'success') { 
            window.location.href = 'index.php'; 
        } 
    }, 3000);
</script>
<?php endif; ?>

<div class="container">
    <div class="booking-card">
        <div class="step-indicator">
            <div class="step active" id="step1Indicator"><div class="step-number"><span>1</span></div><div class="step-label">Informations personnelles</div></div>
            <div class="step" id="step2Indicator"><div class="step-number"><span>2</span></div><div class="step-label">Choisir un médecin</div></div>
            <div class="step" id="step3Indicator"><div class="step-number"><span>3</span></div><div class="step-label">Date et heure</div></div>
            <div class="step" id="step4Indicator"><div class="step-number"><span>4</span></div><div class="step-label">Confirmation</div></div>
        </div>

        <!-- Step 1 -->
        <div id="step1" class="step-content active">
            <h3 class="section-title"><i class="fas fa-user-circle"></i> Vos informations</h3>
            <div class="form-grid">
                <div class="form-group"><label><i class="fas fa-user"></i> Nom *</label><input type="text" id="nom" placeholder="Votre nom" required></div>
                <div class="form-group"><label><i class="fas fa-user"></i> Prénom *</label><input type="text" id="prenom" placeholder="Votre prénom" required></div>
                <div class="form-group"><label><i class="fas fa-phone"></i> Téléphone *</label><input type="tel" id="telephone" placeholder="+213 XX XXX XXX" required></div>
                <div class="form-group"><label><i class="fas fa-envelope"></i> Email</label><input type="email" id="email" placeholder="exemple@email.com"></div>
                <div class="form-group"><label><i class="fas fa-venus-mars"></i> Sexe</label><select id="sexe"><option value="M">Homme</option><option value="F">Femme</option></select></div>
            </div>
            <div class="navigation-buttons"><div></div><button class="btn btn-primary" onclick="nextStep(2)">Suivant <i class="fas fa-arrow-right"></i></button></div>
        </div>

        <!-- Step 2 - Médecins avec images -->
        <div id="step2" class="step-content">
            <h3 class="section-title"><i class="fas fa-user-md"></i> Choisissez votre médecin</h3>
            <div class="doctors-grid" id="doctorsGrid">
                <?php foreach($docteurs as $d): 
                    $imgSrc = 'images/default-doctor.jpg';
                    $imagePath = $d['image'] ?? '';
                    if (!empty($imagePath)) {
                        if (file_exists($imagePath)) { $imgSrc = $imagePath; }
                        elseif (file_exists('uploads/doctors/' . basename($imagePath))) { $imgSrc = 'uploads/doctors/' . basename($imagePath); }
                        elseif (file_exists('images/' . basename($imagePath))) { $imgSrc = 'images/' . basename($imagePath); }
                    }
                ?>
                <div class="doctor-option" data-id="<?php echo $d['id']; ?>" data-nom="<?php echo htmlspecialchars($d['nom']); ?>" onclick="selectDoctor(this)">
                    <div class="doctor-avatar">
                        <img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($d['nom']); ?>">
                    </div>
                    <h3><?php echo htmlspecialchars($d['nom']); ?></h3>
                    <div class="specialty"><i class="fas fa-stethoscope"></i> <?php echo htmlspecialchars($d['specialite']); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="navigation-buttons"><button class="btn btn-outline" onclick="prevStep(1)"><i class="fas fa-arrow-left"></i> Précédent</button><button class="btn btn-primary" onclick="nextStep(3)">Suivant <i class="fas fa-arrow-right"></i></button></div>
        </div>

        <!-- Step 3 -->
        <div id="step3" class="step-content">
            <h3 class="section-title"><i class="fas fa-calendar-alt"></i> Date et horaire</h3>
            <div class="form-group"><label><i class="fas fa-calendar-day"></i> Choisissez une date</label><div class="date-picker" id="datePicker"></div></div>
            <div class="form-group" style="margin-top: 1.5rem;"><label><i class="fas fa-clock"></i> Choisissez une heure (toutes les 30 minutes)</label><div class="time-slots" id="timeSlots"></div>
                <p style="font-size: 0.7rem; margin-top: 0.5rem; color: var(--clr-mid);"><i class="fas fa-info-circle"></i> Les créneaux en <span style="color: #e74c3c;">rouge</span> sont déjà réservés</p>
            </div>
            <div class="navigation-buttons"><button class="btn btn-outline" onclick="prevStep(2)"><i class="fas fa-arrow-left"></i> Précédent</button><button class="btn btn-primary" onclick="nextStep(4)">Suivant <i class="fas fa-arrow-right"></i></button></div>
        </div>

        <!-- Step 4 -->
        <div id="step4" class="step-content">
            <h3 class="section-title"><i class="fas fa-check-circle"></i> Confirmation du rendez-vous</h3>
            <div class="summary-section">
                <div class="summary-item"><span class="summary-label">Patient</span><span class="summary-value" id="summaryNom">-</span></div>
                <div class="summary-item"><span class="summary-label">Email</span><span class="summary-value" id="summaryEmail">-</span></div>
                <div class="summary-item"><span class="summary-label">Téléphone</span><span class="summary-value" id="summaryTel">-</span></div>
                <div class="summary-item"><span class="summary-label">Sexe</span><span class="summary-value" id="summarySexe">-</span></div>
                <div class="summary-item"><span class="summary-label">Médecin</span><span class="summary-value" id="summaryMedecin">-</span></div>
                <div class="summary-item"><span class="summary-label">Date</span><span class="summary-value" id="summaryDate">-</span></div>
                <div class="summary-item"><span class="summary-label">Horaire</span><span class="summary-value" id="summaryHeure">-</span></div>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="confirm_rdv">
                <input type="hidden" name="patient_nom" id="hiddenNom">
                <input type="hidden" name="patient_prenom" id="hiddenPrenom">
                <input type="hidden" name="patient_tel" id="hiddenTel">
                <input type="hidden" name="patient_email" id="hiddenEmail">
                <input type="hidden" name="patient_sexe" id="hiddenSexe">
                <input type="hidden" name="docteur_id" id="hiddenDocteurId">
                <input type="hidden" name="docteur_nom" id="hiddenDocteurNom">
                <input type="hidden" name="date_rdv" id="hiddenDate">
                <input type="hidden" name="heure_rdv" id="hiddenHeure">
                <div class="navigation-buttons"><button type="button" class="btn btn-outline" onclick="prevStep(3)"><i class="fas fa-arrow-left"></i> Précédent</button><button type="submit" class="btn btn-success"><i class="fas fa-calendar-check"></i> Confirmer le rendez-vous</button></div>
            </form>
        </div>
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

<script>
    let currentStep = 1;
    let selectedDoctorId = null;
    let selectedDoctorName = null;
    let selectedDate = null;
    let selectedTime = null;
    let availableSlots = <?php echo json_encode($available_slots); ?>;

    function updateSteps() {
        for (let i = 1; i <= 4; i++) {
            const stepContent = document.getElementById(`step${i}`);
            const stepIndicator = document.getElementById(`step${i}Indicator`);
            if (i === currentStep) {
                stepContent.classList.add('active');
                stepIndicator.classList.add('active');
                stepIndicator.classList.remove('completed');
            } else if (i < currentStep) {
                stepContent.classList.remove('active');
                stepIndicator.classList.remove('active');
                stepIndicator.classList.add('completed');
            } else {
                stepContent.classList.remove('active');
                stepIndicator.classList.remove('active', 'completed');
            }
        }
    }

    function nextStep(step) {
        if (step === 2 && !validateStep1()) return;
        if (step === 3 && !selectedDoctorId) { alert('Veuillez sélectionner un médecin'); return; }
        if (step === 4) {
            if (!selectedDate) { alert('Veuillez sélectionner une date'); return; }
            if (!selectedTime) { alert('Veuillez sélectionner une heure'); return; }
            updateSummary();
        }
        currentStep = step;
        updateSteps();
        if (step === 3 && selectedDoctorId && selectedDate) { loadBookedSlots(); }
    }

    function prevStep(step) { currentStep = step; updateSteps(); }

    function validateStep1() {
        const nom = document.getElementById('nom').value;
        const prenom = document.getElementById('prenom').value;
        const telephone = document.getElementById('telephone').value;
        if (!nom || !prenom || !telephone) { alert('Veuillez remplir tous les champs obligatoires'); return false; }
        return true;
    }

    function selectDoctor(element) {
        document.querySelectorAll('.doctor-option').forEach(opt => opt.classList.remove('selected'));
        element.classList.add('selected');
        selectedDoctorId = element.getAttribute('data-id');
        selectedDoctorName = element.getAttribute('data-nom');
    }

    function generateDates() {
        const container = document.getElementById('datePicker');
        container.innerHTML = '';
        const today = new Date();
        for (let i = 0; i < 14; i++) {
            const date = new Date();
            date.setDate(today.getDate() + i);
            const dayNames = ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'];
            const option = document.createElement('div');
            option.className = 'date-option';
            if (i === 0) option.classList.add('selected');
            option.onclick = () => selectDate(date, option);
            option.innerHTML = `<div class="date-day">${dayNames[date.getDay()]}</div><div class="date-num">${date.getDate()}</div><div style="font-size:0.65rem">${date.toLocaleString('fr', { month: 'short' })}</div>`;
            container.appendChild(option);
        }
        selectedDate = new Date();
    }

    function selectDate(date, element) {
        selectedDate = date;
        document.querySelectorAll('.date-option').forEach(opt => opt.classList.remove('selected'));
        element.classList.add('selected');
        loadBookedSlots();
    }

    function loadBookedSlots() {
        if (!selectedDoctorId || !selectedDate) return;
        const dateStr = selectedDate.toISOString().split('T')[0];
        fetch(`get_booked_slots.php?doctor_id=${selectedDoctorId}&date=${dateStr}`)
            .then(response => response.json())
            .then(data => displayTimeSlots(data.booked || []))
            .catch(() => displayTimeSlots([]));
    }

    function displayTimeSlots(bookedSlots) {
        const container = document.getElementById('timeSlots');
        if (!container) return;
        container.innerHTML = '';
        availableSlots.forEach(time => {
            const slot = document.createElement('div');
            slot.className = 'time-slot';
            if (bookedSlots.includes(time)) {
                slot.classList.add('disabled');
                slot.textContent = time + ' ❌';
            } else {
                slot.textContent = time;
                slot.onclick = () => selectTime(time, slot);
            }
            container.appendChild(slot);
        });
    }

    function selectTime(time, element) {
        if (element.classList.contains('disabled')) return;
        selectedTime = time;
        document.querySelectorAll('.time-slot').forEach(slot => slot.classList.remove('selected'));
        element.classList.add('selected');
    }

    function updateSummary() {
        document.getElementById('summaryNom').textContent = document.getElementById('nom').value + ' ' + document.getElementById('prenom').value;
        document.getElementById('summaryEmail').textContent = document.getElementById('email').value || 'Non renseigné';
        document.getElementById('summaryTel').textContent = document.getElementById('telephone').value;
        const sexeMap = { M: 'Homme', F: 'Femme' };
        document.getElementById('summarySexe').textContent = sexeMap[document.getElementById('sexe').value];
        document.getElementById('summaryMedecin').textContent = selectedDoctorName;
        document.getElementById('summaryDate').textContent = selectedDate.toLocaleDateString('fr-FR');
        document.getElementById('summaryHeure').textContent = selectedTime;
        
        document.getElementById('hiddenNom').value = document.getElementById('nom').value;
        document.getElementById('hiddenPrenom').value = document.getElementById('prenom').value;
        document.getElementById('hiddenTel').value = document.getElementById('telephone').value;
        document.getElementById('hiddenEmail').value = document.getElementById('email').value;
        document.getElementById('hiddenSexe').value = document.getElementById('sexe').value;
        document.getElementById('hiddenDocteurId').value = selectedDoctorId;
        document.getElementById('hiddenDocteurNom').value = selectedDoctorName;
        document.getElementById('hiddenDate').value = selectedDate.toISOString().split('T')[0];
        document.getElementById('hiddenHeure').value = selectedTime;
    }

    document.addEventListener('DOMContentLoaded', () => { generateDates(); });
</script>
</body>
</html>