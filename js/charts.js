// js/charts.js

// Pie Chart Setup
const pieCtx = document.getElementById('pieChart');
if (pieCtx && typeof expenseBreakdownData !== 'undefined') {
    const labels = expenseBreakdownData.map(d => d.name);
    const data = expenseBreakdownData.map(d => parseFloat(d.total));
    
    // Vibrant dynamic color palette
    const bgColors = [
        '#ef4444', '#f97316', '#f59e0b', '#eab308', 
        '#ec4899', '#8b5cf6', '#6366f1', '#3b82f6', 
        '#0ea5e9', '#14b8a6', '#10b981', '#84cc16'
    ];
    
    if (data.length > 0) {
        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: bgColors.slice(0, data.length),
                    borderWidth: 2,
                    borderColor: '#1e293b', // Match card background
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { color: '#f8fafc', padding: 15, font: { family: 'Inter', size: 12 } }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) { label += ': '; }
                                if (context.parsed !== null) {
                                    label += '₹' + context.parsed.toFixed(2);
                                }
                                return label;
                            }
                        }
                    }
                },
                cutout: '70%'
            }
        });
    } else {
        const container = pieCtx.parentElement;
        container.innerHTML = '<div style="color: #94a3b8; text-align: center; width:100%;"><i class="fa-solid fa-chart-pie" style="font-size:2rem; margin-bottom:10px;"></i><br>No expenses recorded this month yet.</div>';
    }
}

// Bar Chart Setup
const barCtx = document.getElementById('barChart');
if (barCtx && typeof monthlyStatsData !== 'undefined') {
    const labels = monthlyStatsData.map(d => d.label);
    const incomeData = monthlyStatsData.map(d => d.income);
    const expenseData = monthlyStatsData.map(d => d.expense);
    
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Income',
                    data: incomeData,
                    backgroundColor: '#10b981',
                    borderRadius: 4
                },
                {
                    label: 'Expenses',
                    data: expenseData,
                    backgroundColor: '#ef4444',
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(51, 65, 85, 0.5)' },
                    ticks: { color: '#94a3b8', font: { family: 'Inter' } }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8', font: { family: 'Inter' } }
                }
            },
            plugins: {
                legend: {
                    labels: { color: '#f8fafc', font: { family: 'Inter' } }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.seriesName + '₹' + context.parsed.y.toFixed(2);
                        }
                    }
                }
            }
        }
    });
}
