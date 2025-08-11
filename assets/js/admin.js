document.addEventListener('DOMContentLoaded', function () {
    // Total Sales Line Chart
    const salesChartCtx = document.getElementById('salesChart').getContext('2d');
    new Chart(salesChartCtx, {
        type: 'line',
        data: {
            labels: ['Jan 2024', 'Mar 2024', 'May 2024', 'Jul 2024', 'Sep 2024', 'Nov 2024'],
            datasets: [
                {
                    label: 'Total Sales (₱)',
                    data: [500, 1000, 2000, 2500, 3000, 3500], // Sample sales data in PHP
                    borderColor: '#8A4AF3',
                    backgroundColor: 'rgba(138, 74, 243, 0.2)',
                    fill: true,
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Sales (₱)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Date'
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });

    // Orders Over Time Line Chart
    const ordersOverTimeCtx = document.getElementById('ordersOverTimeChart').getContext('2d');
    new Chart(ordersOverTimeCtx, {
        type: 'line',
        data: {
            labels: ['Jan 2024', 'Mar 2024', 'May 2024', 'Jul 2024', 'Sep 2024', 'Nov 2024'],
            datasets: [
                {
                    label: 'Orders',
                    data: [10, 15, 25, 20, 30, 35], // Sample data
                    borderColor: '#8A4AF3',
                    backgroundColor: 'rgba(138, 74, 243, 0.2)',
                    fill: true,
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Orders'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Date'
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });

    // Placeholder for date filter logic (to be implemented with database integration)
    // const applyButton = document.getElementById('applyDateFilter');
    // applyButton.addEventListener('click', function () {
    //     // Update chart data based on selected dates
    // });

    document.getElementById('logoutLink').addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: "You will be logged out of your account",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f4005e',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, logout!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '?logout=1';
            }
        });
    });
});