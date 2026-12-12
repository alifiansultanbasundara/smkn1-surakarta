import Chart from 'chart.js/auto';

export function initCharts() {
    const canvases = document.querySelectorAll('canvas[data-chart]');
    if (!canvases.length) return;

    canvases.forEach((canvas) => {
        try {
            const payload = JSON.parse(canvas.dataset.chart || '{}');
            if (!payload || !payload.type || !payload.data) return;

            new Chart(canvas, {
                type: payload.type,
                data: payload.data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                    },
                    ...(payload.options || {}),
                },
            });
        } catch {
            // Abaikan konfigurasi chart yang tidak valid agar halaman tetap berjalan
        }
    });
}
