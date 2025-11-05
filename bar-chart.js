document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('myBarChart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');

    fetch('/highest-supply-month') 
        .then(response => response.json())
        .then(result => {
            if (!Array.isArray(result) || result.length === 0) {
                console.warn('⚠️ No bar chart data returned from controller.');
                return;
            }

            const monthNames = [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ];

            result.sort((a, b) => monthNames.indexOf(a.label) - monthNames.indexOf(b.label));

            const labels = result.map(item => item.label);
            const monthlyData = result.map(item => item.value);

            // Highest species quantities per month
            const highestSpeciesData = result.map(item =>
                item.species ? item.species.quantity : 0
            );

            // Species names for tooltips
            const highestSpeciesNames = result.map(item =>
                item.species ? item.species.species : 'N/A'
            );

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Monthly Supplied Quantity',
                            data: monthlyData,
                            backgroundColor: '#4CAF50',
                            borderRadius: 3,
                            barThickness: 25
                        },
                        {
                            label: 'Highest Species Supply',
                            data: highestSpeciesData,
                            backgroundColor: '#2E4733', // darker green
                            borderRadius: 3,
                            barThickness: 25
                        }
                    ]
                },
                options: {
                    responsive: false,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: true },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    if (context.dataset.label === 'Highest Species Supply') {
                                        const speciesName = highestSpeciesNames[context.dataIndex];
                                        const quantity = context.raw;
                                        return `${speciesName}: ${quantity} pieces`;
                                    } else {
                                        return `${context.dataset.label}: ${context.raw} pieces`;
                                    }
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 50 }
                        }
                    }
                }
            });
        })
        .catch(error => console.error('❌ Error loading bar chart data:', error));
});
