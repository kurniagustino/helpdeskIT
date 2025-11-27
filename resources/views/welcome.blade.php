<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Helpdesk RS - Lapor Masalah IT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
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
    <div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            
            <!-- Header -->
            <div class="text-center mb-10 fade-in">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-white shadow-lg mb-4">
                    <i class="fas fa-headset text-4xl text-purple-600"></i>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-3">
                    Helpdesk IT Rumah Sakit
                </h1>
                <p class="text-lg text-purple-100">
                    Laporkan kendala IT atau pantau status tiket Anda dengan mudah
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Main Content Area with Livewire Component (2 kolom) -->
                <div class="lg:col-span-2 glass-card rounded-2xl overflow-hidden fade-in">
                    <livewire:guest-ticket-submit-form />
                </div>

                <!-- Sidebar (1 kolom) -->
                <div class="space-y-6">
                    
                    <!-- Login Admin/Pegawai -->
                    <div class="glass-card rounded-2xl p-6 fade-in">
                        <div class="icon-box bg-gradient-to-br from-gray-700 to-gray-900 text-white mb-4 mx-auto">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 text-center mb-2">Login Staff/Admin</h3>
                        <p class="text-sm text-gray-600 text-center mb-5">Untuk monitoring dan mengelola tiket</p>
                        
                        <a href="/admin" 
                            class="btn-dark block w-full text-white py-3 px-4 rounded-xl text-center font-bold flex items-center justify-center">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Masuk ke Dashboard
                        </a>
                    </div>

                    <!-- Info Card -->
                    <div class="glass-card rounded-2xl p-6 fade-in">
                        <h4 class="font-bold text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                            Informasi
                        </h4>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Tim IT akan merespons dalam 1x24 jam</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Simpan nomor tiket untuk tracking</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Isi form dengan lengkap untuk penanganan lebih cepat</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="mt-6 text-center text-sm text-purple-100">
                &copy; {{ date('Y') }} {{ config('app.name', 'Helpdesk RS') }}. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>
