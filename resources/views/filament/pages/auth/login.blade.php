<x-filament-panels::page.simple>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        /* Animated Gradient Background */
        @keyframes gradient-shift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        .animated-gradient-bg {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, 
                #667eea 0%, 
                #764ba2 25%, 
                #f093fb 50%, 
                #4facfe 75%, 
                #00f2fe 100%
            );
            background-size: 400% 400%;
            animation: gradient-shift 15s ease infinite;
            z-index: -1;
        }
        
        /* Floating Orbs */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.5;
            animation: float 20s ease-in-out infinite;
            pointer-events: none;
        }
        
        .orb-1 {
            width: 300px;
            height: 300px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            top: -150px;
            left: -150px;
            animation-delay: 0s;
        }
        
        .orb-2 {
            width: 250px;
            height: 250px;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            bottom: -125px;
            right: -125px;
            animation-delay: 7s;
        }
        
        .orb-3 {
            width: 200px;
            height: 200px;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            top: 50%;
            right: -100px;
            animation-delay: 14s;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }
        
        /* Logo Pulse Animation */
        @keyframes pulse-glow {
            0%, 100% { 
                box-shadow: 0 0 20px rgba(102, 126, 234, 0.4),
                            0 0 40px rgba(102, 126, 234, 0.2);
            }
            50% { 
                box-shadow: 0 0 30px rgba(102, 126, 234, 0.6),
                            0 0 60px rgba(102, 126, 234, 0.3);
            }
        }
        
        .logo-container {
            animation: pulse-glow 3s ease-in-out infinite;
        }
        
        /* Override Filament Styles */
        .fi-simple-page {
            background: transparent !important;
        }
        
        .fi-simple-main-ctn {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(30px) !important;
            -webkit-backdrop-filter: blur(30px) !important;
            border: 1px solid rgba(255, 255, 255, 0.4) !important;
            border-radius: 1.5rem !important;
            box-shadow: 
                0 8px 32px 0 rgba(31, 38, 135, 0.15) !important,
                0 0 0 1px rgba(255, 255, 255, 0.1) inset !important;
            padding: 2.5rem !important;
        }
        
        .fi-simple-header-heading {
            font-size: 1.875rem !important;
            font-weight: 700 !important;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem !important;
        }
        
        .fi-simple-header-subheading {
            color: #6b7280 !important;
            font-size: 0.95rem !important;
            font-weight: 400 !important;
        }
        
        /* Input Styling */
        .fi-input input {
            border-radius: 0.875rem !important;
            border: 2px solid #e5e7eb !important;
            padding: 0.875rem 1.125rem !important;
            font-size: 0.95rem !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            background: #ffffff !important;
        }
        
        .fi-input input:focus {
            border-color: #667eea !important;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1),
                        0 10px 25px -5px rgba(102, 126, 234, 0.2) !important;
            transform: translateY(-1px) !important;
            outline: none !important;
        }
        
        .fi-input input::placeholder {
            color: #9ca3af !important;
        }
        
        /* Label Styling */
        .fi-fo-field-wrp-label {
            font-weight: 600 !important;
            color: #374151 !important;
            font-size: 0.875rem !important;
            margin-bottom: 0.5rem !important;
        }
        
        /* Button Styling */
        .fi-btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            border: none !important;
            border-radius: 0.875rem !important;
            padding: 1rem 1.5rem !important;
            font-weight: 600 !important;
            font-size: 1rem !important;
            letter-spacing: 0.025em !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            box-shadow: 0 10px 25px -5px rgba(102, 126, 234, 0.4) !important;
            position: relative !important;
            overflow: hidden !important;
        }
        
        .fi-btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }
        
        .fi-btn-primary:hover::before {
            left: 100%;
        }
        
        .fi-btn-primary:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 15px 35px -5px rgba(102, 126, 234, 0.5) !important;
        }
        
        .fi-btn-primary:active {
            transform: translateY(0) !important;
        }
        
        /* Checkbox Styling */
        .fi-checkbox-input {
            border-radius: 0.375rem !important;
            border: 2px solid #d1d5db !important;
            transition: all 0.2s ease !important;
        }
        
        .fi-checkbox-input:checked {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            border-color: #667eea !important;
        }
        
        .fi-checkbox-label {
            font-size: 0.875rem !important;
            color: #4b5563 !important;
            font-weight: 500 !important;
        }
        
        /* Error Message */
        .fi-fo-field-wrp-error-message {
            color: #ef4444 !important;
            font-size: 0.875rem !important;
            margin-top: 0.375rem !important;
        }
    </style>
    
    <!-- Animated Background -->
    <div class="animated-gradient-bg"></div>
    
    <!-- Floating Orbs -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    
    <!-- Logo/Brand Section -->
    <div class="text-center mb-8 relative z-10">
        <div class="logo-container inline-flex items-center justify-center p-5 bg-white/20 backdrop-blur-xl rounded-3xl mb-5">
            <svg class="w-14 h-14 text-white drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
        </div>
        <p class="text-white/90 text-lg font-light">
            Sign in to continue admin panel
        </p>
    </div>
    
    <!-- Filament Content -->
    <div class="relative z-10">
        {{ $this->content }}
    </div>
    
    <!-- Footer -->
    <div class="text-center mt-8 relative z-10">
        <p class="text-white/80 text-sm font-light">
            © {{ date('Y') }} Help Desk System
        </p>
    </div>
</x-filament-panels::page.simple>
