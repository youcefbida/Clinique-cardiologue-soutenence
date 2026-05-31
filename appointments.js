// Gestion des rendez-vous
document.addEventListener('DOMContentLoaded', function() {
    // Récupérer le formulaire
    const appointmentForm = document.getElementById('appointmentForm');
    
    if (appointmentForm) {
        // Initialiser la date minimum (aujourd'hui)
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('appointmentDate').min = today;
        
        // Gérer la soumission du formulaire
        appointmentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Récupérer les données du formulaire
            const formData = {
                patientName: document.getElementById('patientName').value,
                patientCIN: document.getElementById('patientCIN').value,
                doctor: document.getElementById('doctor').value,
                doctorName: document.getElementById('doctor').options[document.getElementById('doctor').selectedIndex].text,
                date: document.getElementById('appointmentDate').value,
                time: document.getElementById('appointmentTime').value,
                reason: document.getElementById('reason').value,
                status: 'Confirmé'
            };
            
            // Sauvegarder dans le localStorage
            saveAppointment(formData);
            
            // Ajouter à la liste
            addAppointmentToList(formData);
            
            // Réinitialiser le formulaire
            appointmentForm.reset();
            
            // Afficher un message de succès
            alert('Rendez-vous confirmé avec succès!');
        });
    }
    
    // Charger les rendez-vous existants
    loadAppointments();
});

// Fonction pour sauvegarder un rendez-vous
function saveAppointment(appointment) {
    let appointments = JSON.parse(localStorage.getItem('appointments')) || [];
    appointments.push(appointment);
    localStorage.setItem('appointments', JSON.stringify(appointments));
}

// Fonction pour charger les rendez-vous
function loadAppointments() {
    const appointmentsList = document.getElementById('appointmentsList');
    if (!appointmentsList) return;
    
    const appointments = JSON.parse(localStorage.getItem('appointments')) || [];
    
    if (appointments.length === 0) {
        appointmentsList.innerHTML = '<p class="no-appointments">Aucun rendez-vous programmé</p>';
        return;
    }
    
    appointmentsList.innerHTML = '';
    appointments.forEach(appointment => {
        addAppointmentToList(appointment);
    });
}

// Fonction pour ajouter un rendez-vous à la liste
function addAppointmentToList(appointment) {
    const appointmentsList = document.getElementById('appointmentsList');
    if (!appointmentsList) return;
    
    const appointmentItem = document.createElement('div');
    appointmentItem.className = 'appointment-item';
    
    // Formater la date
    const dateObj = new Date(appointment.date);
    const formattedDate = dateObj.toLocaleDateString('fr-FR', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
    
    appointmentItem.innerHTML = `
        <div class="appointment-header">
            <span class="appointment-doctor">${appointment.doctorName}</span>
            <span class="appointment-status status-confirmed">${appointment.status}</span>
        </div>
        <div class="appointment-details">
            <p><i class="fas fa-calendar"></i> ${formattedDate} à ${appointment.time}</p>
            <p><i class="fas fa-user"></i> ${appointment.patientName}</p>
            <p><i class="fas fa-stethoscope"></i> ${appointment.reason}</p>
        </div>
        <div class="appointment-actions">
            <button class="btn-cancel" onclick="cancelAppointment(this)">
                <i class="fas fa-times"></i> Annuler
            </button>
        </div>
    `;
    
    appointmentsList.appendChild(appointmentItem);
}

// Fonction pour annuler un rendez-vous
function cancelAppointment(button) {
    if (confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous ?')) {
        const appointmentItem = button.closest('.appointment-item');
        const doctorName = appointmentItem.querySelector('.appointment-doctor').textContent;
        
        // Supprimer du localStorage
        let appointments = JSON.parse(localStorage.getItem('appointments')) || [];
        appointments = appointments.filter(apt => apt.doctorName !== doctorName);
        localStorage.setItem('appointments', JSON.stringify(appointments));
        
        // Supprimer de l'affichage
        appointmentItem.remove();
        
        alert('Rendez-vous annulé avec succès');
    }
}

// Menu toggle pour mobile
document.querySelector('.menu-toggle')?.addEventListener('click', function() {
    document.querySelector('.nav-links').classList.toggle('active');
    document.querySelector('.auth-buttons').classList.toggle('active');
});