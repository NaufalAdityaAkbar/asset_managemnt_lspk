<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin Gedung') - LPSK Asset Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
    
    @include('admin.gedung.layouts.sidebar')

    <div class="md:pl-64 flex flex-col min-h-screen transition-all duration-300">
        <!-- Top Navbar -->
        <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
            <div class="flex items-center justify-between px-6 h-16">
                <!-- Mobile Menu Button & Title -->
                <div class="flex items-center gap-4">
                    <button id="mobile-menu-btn" class="md:hidden text-slate-600 hover:text-slate-900 focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>

                <!-- Right Side - User Profile -->
                <div class="flex items-center gap-3 ml-auto">
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">Admin Gedung</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-semibold text-sm shadow-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 p-6 md:p-8 bg-slate-50">
            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r shadow-sm">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r shadow-sm">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-200 p-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Lembaga Perlindungan Saksi dan Korban. All rights reserved.
        </footer>
    </div>

    <script>
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const sidebar = document.getElementById('sidebar');
        
        if(mobileMenuBtn && sidebar) {
            mobileMenuBtn.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
            });
        }

        // Load aktivitas widget data
        function loadAktivitasWidget() {
            fetch('{{ route("gedung.aktivitas.sidebarData") }}')
                .then(response => response.json())
                .then(data => {
                    document.querySelector('.widget-pending').textContent = data.pending || 0;
                    document.querySelector('.widget-proses').textContent = data.proses || 0;
                    document.querySelector('.widget-selesai').textContent = data.selesai || 0;
                    document.querySelector('.widget-overdue').textContent = data.overdue || 0;
                    document.querySelector('.widget-near-due').textContent = data.near_due || 0;
                    
                    // Show popup notifications for activities due within 1 day
                    if (data.due_soon && data.due_soon.length > 0) {
                        showDueSoonNotifications(data.due_soon);
                    }
                    
                    // Show popup for overdue activities
                    if (data.overdue_list && data.overdue_list.length > 0) {
                        showOverdueNotifications(data.overdue_list);
                    }
                })
                .catch(error => console.error('Error loading widget:', error));
        }

        // Show notifications for activities due within 1 day
        function showDueSoonNotifications(activities) {
            if (activities.length === 0) return;
            
            const activity = activities[0];
            Swal.fire({
                title: '⏰ Reminder: Jadwal Segera Jatuh Tempo',
                html: `<div class="text-left text-sm">
                    <p class="mb-2"><strong>Aktivitas:</strong> ${activity.aktivitas_1}</p>
                    <p class="mb-2"><strong>Aset:</strong> ${activity.aset_nama}</p>
                    <p class="mb-2"><strong>Jatuh Tempo:</strong> <span class="text-orange-600 font-semibold">${activity.tanggal_jatuh_tempo}</span></p>
                    <p class="text-yellow-600 font-semibold">${activity.time_remaining}</p>
                </div>`,
                icon: 'warning',
                iconColor: '#f59e0b',
                confirmButtonText: 'Lihat Detail',
                confirmButtonColor: '#3b82f6',
                allowOutsideClick: false,
                didClose: () => {
                    // Don't show this notification again for 1 hour
                    localStorage.setItem('last_notification_time', Date.now());
                }
            }).then(result => {
                if (result.isConfirmed) {
                    window.location.href = '/gedung/aktivitas/' + activity.id;
                }
            });
        }

        // Show notifications for overdue activities
        function showOverdueNotifications(activities) {
            if (activities.length === 0) return;
            
            const activity = activities[0];
            Swal.fire({
                title: '🚨 Alert: Jadwal Sudah Terlewat!',
                html: `<div class="text-left text-sm">
                    <p class="mb-2"><strong>Aktivitas:</strong> ${activity.aktivitas_1}</p>
                    <p class="mb-2"><strong>Aset:</strong> ${activity.aset_nama}</p>
                    <p class="mb-2"><strong>Jatuh Tempo:</strong> <span class="text-red-600 font-semibold">${activity.tanggal_jatuh_tempo}</span></p>
                    <p class="text-red-600 font-semibold">${activity.time_remaining}</p>
                </div>`,
                icon: 'error',
                iconColor: '#ef4444',
                confirmButtonText: 'Lihat Detail',
                confirmButtonColor: '#dc2626',
                allowOutsideClick: false,
                didClose: () => {
                    localStorage.setItem('last_notification_time', Date.now());
                }
            }).then(result => {
                if (result.isConfirmed) {
                    window.location.href = '/gedung/aktivitas/' + activity.id;
                }
            });
        }

        // Load on page load and refresh every 30 seconds
        loadAktivitasWidget();
        setInterval(loadAktivitasWidget, 30000);
    </script>
    
    @stack('scripts')
</body>
</html>
