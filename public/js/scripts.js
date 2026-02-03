/**
 * Script JavaScript pour le projet Gestion des Tâches
 * L2 GL 2026
 */

// Attendre que le DOM soit chargé
document.addEventListener('DOMContentLoaded', function() {
    
    // Auto-fermeture des alertes après 5 secondes
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
    
    // Confirmation de suppression
    const deleteButtons = document.querySelectorAll('a[href*="action=supprimer"]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?')) {
                e.preventDefault();
            }
        });
    });
    
    // Confirmation de changement de statut
    const statusButtons = document.querySelectorAll('a[href*="changer_statut"]');
    statusButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Voulez-vous vraiment changer le statut de cette tâche ?')) {
                e.preventDefault();
            }
        });
    });
    
    // Validation du formulaire
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
    
    // Mise en évidence des tâches en retard
    highlightLateTasks();
    
    // Tooltip Bootstrap
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

/**
 * Fonction pour mettre en évidence les tâches en retard
 */
function highlightLateTasks() {
    const rows = document.querySelectorAll('.table-danger');
    rows.forEach(row => {
        row.style.transition = 'all 0.3s ease';
    });
}

/**
 * Fonction pour afficher une notification
 */
function showNotification(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.role = 'alert';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    
    const container = document.querySelector('main');
    container.insertBefore(alertDiv, container.firstChild);
    
    setTimeout(() => {
        const bsAlert = new bootstrap.Alert(alertDiv);
        bsAlert.close();
    }, 5000);
}

/**
 * Fonction pour formater les dates
 */
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', options);
}

/**
 * Fonction pour compter les jours restants
 */
function daysUntil(dateString) {
    const today = new Date();
    const targetDate = new Date(dateString);
    const diffTime = targetDate - today;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return diffDays;
}

/**
 * Animation au scroll
 */
window.addEventListener('scroll', function() {
    const elements = document.querySelectorAll('.card');
    elements.forEach(element => {
        const position = element.getBoundingClientRect();
        if (position.top < window.innerHeight && position.bottom >= 0) {
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }
    });
});

/**
 * Recherche en temps réel (optionnel)
 */
const searchInput = document.querySelector('input[name="search"]');
if (searchInput) {
    searchInput.addEventListener('input', function() {
        // Fonction de recherche en temps réel (peut être activée)
        // console.log('Recherche:', this.value);
    });
}

/**
 * Dark mode toggle (optionnel)
 */
function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
}

// Charger la préférence de dark mode
if (localStorage.getItem('darkMode') === 'true') {
    document.body.classList.add('dark-mode');
}

/**
 * Export de données (optionnel)
 */
function exportToCSV() {
    // Fonction d'export en CSV
    console.log('Export en cours...');
}

/**
 * Impression de la page
 */
function printPage() {
    window.print();
}

// Logs de debug
console.log('Script chargé avec succès!');
console.log('Projet: Gestion des Tâches - L2 GL 2026');