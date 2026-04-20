// js/form.js
document.addEventListener('DOMContentLoaded', () => {
    const contactForm = document.getElementById('contactForm');
    if(contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const msgDiv = document.getElementById('form-message');
            msgDiv.innerHTML = '<p style="color:green;">✓ Message sent! We’ll reply within 48 hours.</p>';
            contactForm.reset();
            setTimeout(() => msgDiv.innerHTML = '', 3000);
        });
    }
});