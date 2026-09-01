<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Helpdesk Layanan Terpadu Rumah Sakit</title>

    <!-- PWA Settings -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#7c3aed">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Helpdesk RS">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/icons/icon-192x192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="/icons/icon-512x512.png">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
            -webkit-tap-highlight-color: transparent;
        }
        
        body {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #6366f1 100%);
            min-height: 100vh;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 10px 35px 0 rgba(31, 38, 135, 0.18);
        }
        
        .fade-in {
            animation: fadeIn 0.6s ease-in;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
        
        .btn-dark {
            background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
            transition: all 0.3s ease;
        }
        
        .btn-dark:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(31, 41, 55, 0.3);
        }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen py-6 px-3 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            
            <!-- PWA Install Banner (Appears on Mobile / Supported Browsers) -->
            <div id="pwa-install-banner" class="hidden mb-6 p-4 bg-white/95 rounded-2xl shadow-xl backdrop-blur-md border border-white/40 flex flex-col sm:flex-row items-center justify-between gap-4 fade-in">
                <div class="flex items-center gap-3.5">
                    <img src="/icons/icon-192x192.png" alt="Helpdesk RS Logo" class="w-12 h-12 rounded-xl shadow-md">
                    <div>
                        <h4 class="font-bold text-gray-900 text-sm sm:text-base flex items-center gap-1.5">
                            <span>📱 Install Aplikasi Helpdesk RS</span>
                            <span class="text-[10px] bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full font-bold">Mobile PWA</span>
                        </h4>
                        <p class="text-xs text-gray-600">Pasang di layar utama HP untuk akses cepat laporan & kamera perbaikan</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <button id="pwa-install-btn" class="flex-1 sm:flex-none bg-purple-600 hover:bg-purple-700 text-white text-xs sm:text-sm font-bold py-2.5 px-5 rounded-xl shadow-md transition flex items-center justify-center gap-1.5">
                        <i class="fas fa-download"></i>
                        <span>Install Sekarang</span>
                    </button>
                    <button id="pwa-close-btn" class="text-gray-400 hover:text-gray-600 p-2 text-sm" title="Tutup">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <!-- Header -->
            <div class="text-center mb-8 sm:mb-10 fade-in">
                <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-white shadow-xl mb-3 sm:mb-4 text-purple-700">
                    <i class="fas fa-hospital text-3xl sm:text-4xl"></i>
                </div>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white mb-2 sm:mb-3 tracking-tight">
                    Helpdesk & Layanan Rumah Sakit
                </h1>
                <p class="text-sm sm:text-base md:text-lg text-purple-100 max-w-3xl mx-auto leading-relaxed px-2">
                    Pusat layanan bantuan & pengaduan terpadu untuk seluruh unit rumah sakit: <strong>IT & SIMRS</strong>, <strong>IPSRS / Prakarya & Sarana Gedung</strong>, <strong>Elektromedik / Alat Medis</strong>, serta <strong>Logistik & Sarpras</strong>
                </p>
                
                <!-- Layanan Badges -->
                <div class="mt-4 flex flex-wrap justify-center gap-1.5 sm:gap-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm border border-white/20">
                        <i class="fas fa-laptop-code mr-1.5"></i> IT & SIMRS
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm border border-white/20">
                        <i class="fas fa-tools mr-1.5"></i> IPSRS & Prakarya Gedung
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm border border-white/20">
                        <i class="fas fa-heart-pulse mr-1.5"></i> Elektromedik / Alat Medis
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm border border-white/20">
                        <i class="fas fa-boxes-stacked mr-1.5"></i> Logistik & Sarpras
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Main Content Area with Livewire Component (2 kolom) -->
                <div class="lg:col-span-2 glass-card rounded-2xl overflow-hidden fade-in shadow-2xl">
                    <livewire:guest-ticket-submit-form />
                </div>

                <!-- Sidebar (1 kolom) -->
                <div class="space-y-6">
                    
                    <!-- Login Petugas & Administrator -->
                    <div class="glass-card rounded-2xl p-6 fade-in">
                        <div class="icon-box bg-gradient-to-br from-gray-800 to-gray-950 text-white mb-4 mx-auto shadow-md">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 text-center mb-1">Portal Petugas & Admin</h3>
                        <p class="text-xs text-gray-600 text-center mb-5 leading-relaxed">
                            Khusus teknisi IT, teknisi IPSRS/prakarya gedung, elektromedik, dan penanggung jawab unit untuk menindaklanjuti tiket
                        </p>
                        
                        <a href="/admin" 
                            class="btn-dark block w-full text-white py-3 px-4 rounded-xl text-center font-bold flex items-center justify-center shadow-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Masuk ke Dashboard Petugas
                        </a>
                    </div>

                    <!-- Panduan Pengaduan Card -->
                    <div class="glass-card rounded-2xl p-6 fade-in">
                        <h4 class="font-bold text-gray-800 mb-3 flex items-center text-base">
                            <i class="fas fa-clipboard-check text-purple-600 mr-2"></i>
                            Panduan Alur Pelaporan
                        </h4>
                        <ul class="space-y-3 text-xs sm:text-sm text-gray-600">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5 flex-shrink-0"></i>
                                <span><strong>Pilih Bagian Tujuan:</strong> Pilih IT, IPSRS/Prakarya, Elektromedik, atau Umum sesuai kendala.</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5 flex-shrink-0"></i>
                                <span><strong>Tuliskan Ruangan:</strong> Cantumkan nama unit, kamar, atau lantai ruangan Anda secara spesifik.</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5 flex-shrink-0"></i>
                                <span><strong>Simpan Nomor Tiket:</strong> Gunakan kode tiket untuk mengecek progres pengerjaan teknisi.</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5 flex-shrink-0"></i>
                                <span><strong>Sertakan Foto:</strong> Unggah foto kerusakan fisik/layar error untuk mempercepat penanganan.</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Layanan Cepat RS -->
                    <div class="glass-card rounded-2xl p-5 fade-in bg-gradient-to-br from-indigo-50/90 to-purple-50/90 border border-indigo-100">
                        <div class="flex items-center space-x-3 mb-2">
                            <i class="fas fa-kit-medical text-indigo-600 text-lg"></i>
                            <h5 class="font-bold text-gray-800 text-sm">Prioritas Pelayanan Pasien</h5>
                        </div>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Laporan yang berdampak langsung pada keselamatan & pelayanan pasien (IGD, ICU, Kamar Operasi, Rawat Inap) akan diprioritaskan untuk penanganan darurat segera.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="mt-8 text-center text-sm text-purple-100 pb-4">
                &copy; {{ date('Y') }} {{ config('app.name', 'Helpdesk Layanan Rumah Sakit') }}. Sistem Informasi Manajemen Layanan & Pengaduan Terpadu RS.
            </div>
        </div>
    </div>

    <!-- PWA Registration Script -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then((reg) => console.log('PWA Service Worker registered:', reg.scope))
                    .catch((err) => console.error('PWA Service Worker registration failed:', err));
            });
        }
    </script>

    <!-- Reusable PWA Install Prompt Modal -->
    <x-pwa-install-prompt />
</body>
</html>
