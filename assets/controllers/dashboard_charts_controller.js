import { Controller } from '@hotwired/stimulus';
import { Chart, DoughnutController, BarController, ArcElement, BarElement, CategoryScale, LinearScale, Tooltip, Legend } from 'chart.js';

Chart.register(DoughnutController, BarController, ArcElement, BarElement, CategoryScale, LinearScale, Tooltip, Legend);

const ESTADO_COLORS = {
    disponible: { bg: '#dcfce7', border: '#16a34a' },
    asignado:   { bg: '#dbeafe', border: '#2563eb' },
    reparaci:   { bg: '#fef3c7', border: '#d97706' },
};

function colorForEstado(nombre) {
    const n = nombre.toLowerCase();
    for (const [key, val] of Object.entries(ESTADO_COLORS)) {
        if (n.includes(key)) return val;
    }
    return { bg: '#e5e7eb', border: '#94a3b8' };
}

export default class extends Controller {
    static targets = ['donut', 'bar'];

    #donutChart = null;
    #barChart   = null;

    connect() {
        this.#buildDonut();
        this.#buildBar();
    }

    disconnect() {
        this.#donutChart?.destroy();
        this.#barChart?.destroy();
    }

    #buildDonut() {
        if (!this.hasDonutTarget) return;
        const data   = JSON.parse(this.donutTarget.dataset.chartData);
        const values = data.values.map(Number);
        const colors = data.labels.map(colorForEstado);

        this.#donutChart = new Chart(this.donutTarget, {
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors.map(c => c.bg),
                    borderColor:     colors.map(c => c.border),
                    borderWidth: 1.5,
                    hoverOffset: 4,
                }],
            },
            options: {
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font: { size: 12, family: 'Inter, sans-serif' }, padding: 14, boxWidth: 12 },
                    },
                    tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.parsed}` } },
                },
            },
        });
    }

    #buildBar() {
        if (!this.hasBarTarget) return;
        const data   = JSON.parse(this.barTarget.dataset.chartData);
        const values = data.values.map(Number);

        this.#barChart = new Chart(this.barTarget, {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [{
                    data: values,
                    backgroundColor: '#dbeafe',
                    borderColor:     '#2563eb',
                    borderWidth: 1.5,
                    borderRadius: 4,
                }],
            },
            options: {
                indexAxis: 'y',
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: ctx => ` ${ctx.parsed.x} activos` } },
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { precision: 0, font: { size: 11 } },
                        grid: { color: '#f1f5f9' },
                    },
                    y: {
                        ticks: { font: { size: 12, family: 'Inter, sans-serif' } },
                        grid: { display: false },
                    },
                },
            },
        });
    }
}
