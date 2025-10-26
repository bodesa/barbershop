// ==================== CUSTOMER DASHBOARD SCRIPTS ====================
document.addEventListener('DOMContentLoaded', function() {
    
    // Mobile menu toggle (reuse from home)
    const mobileToggle = document.querySelector('.mobile-toggle');
    const navLinks = document.querySelector('.nav-links');
    
    if (mobileToggle) {
        mobileToggle.addEventListener('click', function() {
            navLinks.classList.toggle('active');
            mobileToggle.classList.toggle('active');
        });
    }

    // Appointment form validation
    const appointmentForm = document.querySelector('#appointmentForm');
    if (appointmentForm) {
        appointmentForm.addEventListener('submit', function(e) {
            const date = document.querySelector('input[name="date"]').value;
            const time = document.querySelector('select[name="time"]').value;
            const service = document.querySelector('select[name="service"]').value;
            
            if (!date || !time || !service) {
                e.preventDefault();
                alert('Please fill in all required fields');
            }
        });
    }

    // Cancel appointment confirmation
    const cancelButtons = document.querySelectorAll('.btn-cancel');
    cancelButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to cancel this appointment?')) {
                e.preventDefault();
            }
        });
    });
});