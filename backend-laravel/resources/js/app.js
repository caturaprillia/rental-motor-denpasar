import './bootstrap';
import Chart from 'chart.js/auto';

const bookingChartElement = document.getElementById('bookingChart');

if (bookingChartElement && window.bookingChartData) {

    const bookingData = window.bookingChartData;

    new Chart(bookingChartElement, {
        type: 'line',

        data: {
            labels: bookingData.map(item => item.month),

            datasets: [
                {
                    label: 'Booking',
                    data: bookingData.map(item => item.count),
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
}