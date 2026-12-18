(() => {
    'use strict';

    const carousel = document.querySelector('[data-pg-carousel]');
    if (carousel) {
        const slides = [...carousel.querySelectorAll('.pg-carousel__slide')];
        let current = slides.findIndex(slide => !slide.hidden);
        if (current < 0) current = 0;
        const show = index => {
            current = (index + slides.length) % slides.length;
            slides.forEach((slide, position) => {
                slide.hidden = position !== current;
                slide.classList.toggle('is-active', position === current);
            });
        };
        carousel.querySelectorAll('[data-pg-slide]').forEach(button => {
            button.addEventListener('click', () => show(current + (button.dataset.pgSlide === 'next' ? 1 : -1)));
        });
        if (slides.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            let timer;
            const pause = () => window.clearInterval(timer);
            const play = () => { pause(); timer = window.setInterval(() => show(current + 1), 5000); };
            carousel.addEventListener('mouseenter', pause);
            carousel.addEventListener('mouseleave', play);
            carousel.addEventListener('focusin', pause);
            carousel.addEventListener('focusout', event => {
                if (!carousel.contains(event.relatedTarget)) play();
            });
            document.addEventListener('visibilitychange', () => document.hidden ? pause() : play());
            play();
        }
    }

    const canvas = document.getElementById('chart-line');
    if (!canvas || typeof window.Chart === 'undefined') return;
    const context = canvas.getContext('2d');
    if (!context) return;
    const gradient = context.createLinearGradient(0, 230, 0, 50);
    gradient.addColorStop(1, 'rgba(251, 99, 64, 0.2)');
    gradient.addColorStop(0.2, 'rgba(251, 99, 64, 0)');
    gradient.addColorStop(0, 'rgba(251, 99, 64, 0)');
    new window.Chart(context, {
        type: 'line',
        data: {
            labels: ['Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Mobile apps', tension: 0.4, borderWidth: 3, pointRadius: 0,
                borderColor: '#fb6340', backgroundColor: gradient, fill: true,
                data: [50, 40, 300, 220, 500, 250, 400, 230, 500], maxBarThickness: 6
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            interaction: { intersect: false, mode: 'index' },
            scales: {
                y: {
                    grid: { drawBorder: false, display: true, drawOnChartArea: true, drawTicks: false, borderDash: [5, 5] },
                    ticks: { display: true, padding: 10, color: '#67748e', font: { size: 11, family: 'Open Sans', style: 'normal', lineHeight: 2 } }
                },
                x: {
                    grid: { drawBorder: false, display: false, drawOnChartArea: false, drawTicks: false, borderDash: [5, 5] },
                    ticks: { display: true, color: '#67748e', padding: 20, font: { size: 11, family: 'Open Sans', style: 'normal', lineHeight: 2 } }
                }
            }
        }
    });
})();
