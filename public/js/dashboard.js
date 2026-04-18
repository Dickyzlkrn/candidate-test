window.tailwind = window.tailwind || {};
window.tailwind.config = {
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
            },
        },
    },
};

function initializeIcons() {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
    }
}

function initializeOverviewChart() {
    const overviewCanvas = document.getElementById('overviewChart');

    if (!overviewCanvas || typeof window.Chart === 'undefined') {
        return;
    }

    const context = overviewCanvas.getContext('2d');
    const gradient = context.createLinearGradient(0, 0, 0, 260);

    gradient.addColorStop(0, 'rgba(16, 185, 129, 0.35)');
    gradient.addColorStop(1, 'rgba(16, 185, 129, 0.03)');

    new window.Chart(context, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Imported Layers',
                data: [12, 18, 16, 24, 21, 28],
                borderColor: '#059669',
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#059669',
                pointBorderWidth: 2,
                pointRadius: 4,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    backgroundColor: '#1f2937',
                    padding: 12,
                    cornerRadius: 8,
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: {
                        color: '#9ca3af',
                        font: {
                            family: 'Inter',
                            size: 12,
                            weight: '500',
                        },
                    },
                },
                y: {
                    grid: {
                        color: '#f3f4f6',
                        drawBorder: false,
                    },
                    border: { display: false },
                    ticks: {
                        color: '#9ca3af',
                        font: {
                            family: 'Inter',
                            size: 12,
                            weight: '500',
                        },
                    },
                },
            },
        },
    });
}

function initializeConflictNavigator() {
    const steps = Array.from(document.querySelectorAll('[data-conflict-step]'));

    if (steps.length === 0) {
        return;
    }

    let currentIndex = 0;
    const previousButton = document.querySelector('[data-conflict-prev]');
    const nextButton = document.querySelector('[data-conflict-next]');
    const counter = document.querySelector('[data-conflict-counter]');

    const render = () => {
        steps.forEach((step, index) => {
            step.classList.toggle('hidden', index !== currentIndex);
        });

        if (counter) {
            counter.textContent = `${currentIndex + 1} of ${steps.length} discrepancies`;
        }

        if (previousButton) {
            previousButton.disabled = currentIndex === 0;
            previousButton.classList.toggle('opacity-50', currentIndex === 0);
        }

        if (nextButton) {
            nextButton.disabled = currentIndex === steps.length - 1;
            nextButton.classList.toggle('opacity-50', currentIndex === steps.length - 1);
        }
    };

    previousButton?.addEventListener('click', () => {
        if (currentIndex > 0) {
            currentIndex -= 1;
            render();
        }
    });

    nextButton?.addEventListener('click', () => {
        if (currentIndex < steps.length - 1) {
            currentIndex += 1;
            render();
        }
    });

    render();
}

document.addEventListener('DOMContentLoaded', () => {
    initializeIcons();
    initializeOverviewChart();
    initializeConflictNavigator();
});
