<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
    // Pastikan Alpine.js sudah dimuat sebelum menggunakan Alpine.data
    // Ini adalah cara standar untuk mendaftarkan komponen data Alpine.js
    document.addEventListener('alpine:init', () => {
        Alpine.data('dashboard', () => ({
            // sidebarOpen harus berada di scope yang lebih tinggi (misal: di <body>)
            // Jadi, kita hapus dari sini.
            // Jika Anda ingin sidebarOpen dikelola di dalam 'dashboard' data,
            // maka elemen yang mengaktifkan/menonaktifkan sidebar harus berada di dalam
            // elemen dengan x-data="dashboard".
            // Jika tidak, biarkan di scope global atau parent layout.

            // Inisialisasi Chart.js ketika komponen Alpine.js diinisialisasi
            // atau ketika elemen yang berisi grafik sudah tersedia
            init() {
                // Memanggil fungsi inisialisasi chart dan animasi angka
                // saat x-data="dashboard" diinisialisasi.
                this.animateNumbers();
                this.initCharts();
            },

            // Animasi statistik dashboard
            animateNumbers() {
                const counters = document.querySelectorAll('.counter');
                counters.forEach(counter => {
                    const target = parseInt(counter.getAttribute('data-target'));
                    const duration = 1500; // Durasi animasi dalam milidetik
                    const start = performance.now(); // Waktu mulai animasi

                    const updateCounter = (currentTime) => {
                        const elapsed = currentTime - start;
                        const progress = Math.min(elapsed / duration, 1); // Batasi progress hingga 1
                        const current = target * progress;

                        counter.textContent = Math.floor(current).toLocaleString();

                        if (progress < 1) {
                            requestAnimationFrame(updateCounter);
                        } else {
                            counter.textContent = target.toLocaleString(); // Pastikan mencapai target akhir
                        }
                    };
                    requestAnimationFrame(updateCounter);
                });
            },

            // Inisialisasi Chart.js
            initCharts() {
                // Chart Statistik Bulanan
                const monthlyCtx = document.getElementById('monthlyChart');
                if (monthlyCtx) {
                    new Chart(monthlyCtx, {
                        type: 'line',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                            datasets: [{
                                label: 'Sertifikat Terbit',
                                data: [120, 150, 180, 200, 160, 190],
                                borderColor: '#10b981', // emerald-500
                                backgroundColor: 'rgba(16, 185, 129, 0.1)', // emerald-500 dengan transparansi
                                fill: true,
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    mode: 'index',
                                    intersect: false,
                                    // Customizing tooltip for dark theme
                                    backgroundColor: 'rgba(51, 65, 85, 0.9)', // slate-700
                                    titleColor: '#e2e8f0', // slate-200
                                    bodyColor: '#cbd5e1', // slate-300
                                    borderColor: '#059669', // emerald-600
                                    borderWidth: 1,
                                    cornerRadius: 6,
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: {
                                        color: 'rgba(45, 212, 191, 0.1)', // Warna grid yang lebih terang untuk dark theme (emerald-400 dengan transparansi)
                                        drawBorder: false, // Sembunyikan border di sumbu
                                    },
                                    ticks: {
                                        color: '#cbd5e1' // Warna teks sumbu Y
                                    }
                                },
                                x: {
                                    grid: {
                                        color: 'rgba(45, 212, 191, 0.1)', // Warna grid yang lebih terang
                                        drawBorder: false,
                                    },
                                    ticks: {
                                        color: '#cbd5e1' // Warna teks sumbu X
                                    }
                                }
                            }
                        }
                    });
                }

                // Chart Distribusi Status
                const statusCtx = document.getElementById('statusChart');
                if (statusCtx) {
                    new Chart(statusCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Selesai', 'Proses', 'Pending', 'Ditolak'],
                            datasets: [{
                                data: [65, 20, 10, 5],
                                backgroundColor: [
                                    '#10b981', // emerald-500
                                    '#3b82f6', // blue-500
                                    '#f59e0b', // amber-500
                                    '#ef4444'  // red-500
                                ],
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        padding: 20,
                                        usePointStyle: true,
                                        color: '#cbd5e1' // Warna teks legend
                                    }
                                },
                                tooltip: {
                                    backgroundColor: 'rgba(51, 65, 85, 0.9)',
                                    titleColor: '#e2e8f0',
                                    bodyColor: '#cbd5e1',
                                    borderColor: '#059669',
                                    borderWidth: 1,
                                    cornerRadius: 6,
                                }
                            }
                        }
                    });
                }
            }
        }));
    });

    // Inisialisasi saat DOM dimuat
    // Bagian ini berada di luar Alpine.data karena tidak memerlukan state Alpine.js
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi Tooltip Kustom (Alpine.js-like functionality for tooltips)
        // Jika Anda menggunakan library tooltip terpisah (misal: Tippy.js), gunakan itu.
        // Untuk tooltips sederhana, ini bisa dipertahankan atau diintegrasikan ke Alpine.js.
        // Saya akan meninggalkan ini karena ini sudah berfungsi dan mungkin digunakan di banyak tempat.
        const tooltipTriggerList = document.querySelectorAll('[data-tooltip]');
        tooltipTriggerList.forEach(tooltipTriggerEl => {
            let tooltipInstance = null; // Variable to hold the current tooltip element

            tooltipTriggerEl.addEventListener('mouseenter', function() {
                const tooltipText = this.getAttribute('data-tooltip');
                tooltipInstance = document.createElement('div'); // Create a new tooltip element
                tooltipInstance.className = 'tooltip absolute z-50 px-2 py-1 text-xs text-white bg-gray-900 rounded shadow-lg opacity-0 transition-opacity duration-200';
                tooltipInstance.textContent = tooltipText;
                document.body.appendChild(tooltipInstance);

                // Position the tooltip dynamically
                const rect = this.getBoundingClientRect();
                const tooltipRect = tooltipInstance.getBoundingClientRect(); // Get tooltip's dimensions
                
                // Calculate centered position above the element
                tooltipInstance.style.top = (rect.top + window.scrollY - tooltipRect.height - 8) + 'px'; // 8px padding
                tooltipInstance.style.left = (rect.left + window.scrollX + (rect.width / 2) - (tooltipRect.width / 2)) + 'px';
                
                // Add class to show after positioning to avoid jump
                tooltipInstance.classList.add('opacity-100');
            });

            tooltipTriggerEl.addEventListener('mouseleave', function() {
                if (tooltipInstance) {
                    tooltipInstance.classList.remove('opacity-100');
                    // Give time for transition before removing
                    setTimeout(() => {
                        if (tooltipInstance && tooltipInstance.parentNode) {
                             tooltipInstance.parentNode.removeChild(tooltipInstance);
                             tooltipInstance = null; // Reset instance
                        }
                    }, 200);
                }
            });
        });


        // Smooth scrolling (tetap di sini karena ini adalah DOM manipulation umum)
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Notifikasi auto-hide (tetap di sini)
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert-auto-hide');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease-out';
                alert.style.opacity = '0';
                setTimeout(() => {
                    alert.remove();
                }, 500);
            });
        }, 5000); // Sembunyikan setelah 5 detik
    });
</script>