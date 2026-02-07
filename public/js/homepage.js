/**
 * FAQ Accordion (Vanilla JS)
 * Solusi Net Nusantara - Public Website
 */
document.addEventListener('DOMContentLoaded', function() {
    const faqContainer = document.getElementById('faq-accordion');
    if (!faqContainer) return;

    const items = faqContainer.querySelectorAll('.faq-item');

    items.forEach((item, index) => {
        const button = item.querySelector('.faq-toggle');
        const content = item.querySelector('.faq-content');
        const icon = item.querySelector('.faq-icon');

        // Open first item by default
        if (index === 0) {
            content.style.maxHeight = content.scrollHeight + 'px';
            item.classList.add('is-open');
            icon.classList.add('rotate-180');
        }

        button.addEventListener('click', () => {
            const isOpen = item.classList.contains('is-open');

            // Close all items
            items.forEach(otherItem => {
                const otherContent = otherItem.querySelector('.faq-content');
                const otherIcon = otherItem.querySelector('.faq-icon');
                otherContent.style.maxHeight = null;
                otherItem.classList.remove('is-open');
                otherIcon.classList.remove('rotate-180');
            });

            // Toggle current item
            if (!isOpen) {
                content.style.maxHeight = content.scrollHeight + 'px';
                item.classList.add('is-open');
                icon.classList.add('rotate-180');
            }
        });
    });
});

/**
 * Counter Animation on Scroll
 */
function animateCounter(el) {
    const target = parseInt(el.getAttribute('data-target'), 10);
    const suffix = el.getAttribute('data-suffix') || '';
    const duration = 2000;
    const step = target / (duration / 16);
    let current = 0;

    const update = () => {
        current += step;
        if (current < target) {
            el.textContent = Math.floor(current) + suffix;
            requestAnimationFrame(update);
        } else {
            el.textContent = target + suffix;
        }
    };
    update();
}

document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('.counter-value');
    
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
                    entry.target.classList.add('counted');
                    animateCounter(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(counter => observer.observe(counter));
    } else {
        // Fallback for old browsers
        counters.forEach(counter => animateCounter(counter));
    }
});
