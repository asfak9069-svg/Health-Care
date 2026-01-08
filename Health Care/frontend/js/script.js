// Global scripts for Health Care Pharmacy

document.addEventListener('DOMContentLoaded', () => {
    console.log('Health Care Pharmacy System Initialized');

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Simple observer for animation on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate');
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.scroll-animate').forEach(el => observer.observe(el));

    // Card Ripple Effect
    document.addEventListener('click', (e) => {
        const card = e.target.closest('.medicine-card, .card');
        if (card) {
            const ripple = document.createElement('div');
            ripple.classList.add('ripple');
            card.appendChild(ripple);

            const rect = card.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            ripple.style.width = ripple.style.height = `${size}px`;
            ripple.style.left = `${e.clientX - rect.left - size / 2}px`;
            ripple.style.top = `${e.clientY - rect.top - size / 2}px`;

            setTimeout(() => ripple.remove(), 600);
        }
    });

    // Global Session Check
    checkSession();
});

async function checkSession() {
    const navLinks = document.querySelector('.nav-links');
    const authAction = document.getElementById('user-info') || document.querySelector('nav .btn');

    try {
        const response = await fetch('../backend/check_session.php');
        const user = await response.json();

        if (user.status === 'logged_in') {
            // Update nav for logged in user
            let html = `<li><a href="index.html">Home</a></li>
                        <li><a href="medicines.html">Medicines</a></li>
                        <li><a href="cart.html">Cart</a></li>`;

            if (user.role === 'admin') {
                html += `<li><a href="admin_dashboard.html" style="color: var(--accent-color); font-weight: bold;">Dashboard</a></li>`;
            }

            if (navLinks) navLinks.innerHTML = html;

            // Update Login/Join button to Logout
            if (authAction) {
                if (authAction.id === 'user-info') {
                    authAction.innerHTML = `<span style="margin-right: 15px;">Hi, ${user.name}</span><a href="../backend/logout.php" class="btn btn-primary">Logout</a>`;
                } else {
                    authAction.outerHTML = `<a href="../backend/logout.php" class="btn btn-primary">Logout</a>`;
                }
            }
        }
    } catch (error) {
        console.error('Session check failed:', error);
    }
}
