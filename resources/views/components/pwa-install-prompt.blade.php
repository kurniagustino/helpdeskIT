<!-- Center Pop-up Modal PWA Install Prompt -->
<div 
    x-data="{
        showModal: false,
        deferredPrompt: null,
        isIos: false,
        isStandalone: false,
        init() {
            // Check if already running in standalone mode (already installed on homescreen)
            this.isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
            if (this.isStandalone) {
                return;
            }

            // Check iOS Safari
            const userAgent = window.navigator.userAgent.toLowerCase();
            this.isIos = /iphone|ipad|ipod/.test(userAgent) && !window.MSStream;

            // Check dismissal cooldown (1 day snooze)
            const snoozedUntil = localStorage.getItem('pwa_prompt_snoozed_until');
            const isSnoozed = snoozedUntil && parseInt(snoozedUntil) > Date.now();

            if (!isSnoozed) {
                // Listen for native install prompt event (Android Chrome / Edge / Desktop)
                window.addEventListener('beforeinstallprompt', (e) => {
                    e.preventDefault();
                    this.deferredPrompt = e;
                    setTimeout(() => {
                        this.showModal = true;
                    }, 1200);
                });

                // Fallback for iOS or mobile if beforeinstallprompt is not dispatched
                if (this.isIos) {
                    setTimeout(() => {
                        this.showModal = true;
                    }, 2000);
                }
            }
        },
        installApp() {
            if (this.deferredPrompt) {
                this.deferredPrompt.prompt();
                this.deferredPrompt.userChoice.then((choiceResult) => {
                    this.deferredPrompt = null;
                    this.showModal = false;
                });
            } else if (this.isIos) {
                alert('📱 Cara Pasang di iPhone/iPad:\n1. Tekan tombol Bagikan (Share / ikon kotak panah ke atas) di browser Safari.\n2. Gulir ke bawah dan pilih \'Add to Home Screen\' (Tambah ke Layar Utama).\n3. Tekan \'Add\' di pojok kanan atas.');
                this.dismiss(1);
            }
        },
        dismiss(days = 1) {
            this.showModal = false;
            // Snooze for 1 day (24 hours)
            const snoozeTime = Date.now() + (days * 24 * 60 * 60 * 1000);
            localStorage.setItem('pwa_prompt_snoozed_until', snoozeTime.toString());
        }
    }"
    x-show="showModal"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    style="
        position: fixed;
        inset: 0;
        z-index: 999999;
        background-color: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
    "
    @keydown.escape.window="dismiss(1)"
    x-cloak
>
    <!-- Modal Dialog Card -->
    <div 
        x-show="showModal"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-90 translate-y-4"
        @click.outside="dismiss(1)"
        style="
            background: #ffffff;
            border-radius: 24px;
            max-width: 440px;
            width: 100%;
            padding: 28px 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(0, 0, 0, 0.05);
            position: relative;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.8);
        "
    >
        <!-- Close Button (Top Right) -->
        <button 
            type="button" 
            @click="dismiss(1)"
            style="
                position: absolute;
                top: 16px;
                right: 16px;
                width: 32px;
                height: 32px;
                border-radius: 50%;
                background: #f1f5f9;
                border: none;
                color: #64748b;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                font-size: 14px;
                font-weight: 700;
                transition: all 0.2s;
            "
            title="Tutup penawaran"
        >
            ✕
        </button>

        <!-- App Icon with Glowing Halo -->
        <div style="position: relative; display: inline-block; margin-bottom: 16px;">
            <div style="
                position: absolute;
                inset: -6px;
                border-radius: 22px;
                background: linear-gradient(135deg, #7c3aed, #6366f1);
                filter: blur(12px);
                opacity: 0.4;
            "></div>
            <img 
                src="/icons/icon-192x192.png" 
                alt="Logo Helpdesk RS" 
                style="
                    width: 72px;
                    height: 72px;
                    border-radius: 18px;
                    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.3);
                    position: relative;
                    z-index: 1;
                    display: block;
                    margin: 0 auto;
                "
            >
        </div>

        <!-- Badge Tag -->
        <div style="margin-bottom: 8px;">
            <span style="
                display: inline-flex;
                align-items: center;
                gap: 5px;
                font-size: 11px;
                font-weight: 700;
                color: #6d28d9;
                background: #f5f3ff;
                padding: 4px 12px;
                border-radius: 9999px;
                border: 1px solid #ddd6fe;
                text-transform: uppercase;
                letter-spacing: 0.04em;
            ">
                📱 Aplikasi Mobile RS (PWA)
            </span>
        </div>

        <!-- Heading -->
        <h3 style="font-size: 19px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0; line-height: 1.3;">
            Pasang Aplikasi Helpdesk RS?
        </h3>

        <!-- Subtitle -->
        <p style="font-size: 13px; color: #64748b; line-height: 1.5; margin: 0 0 18px 0;">
            Tambahkan ke layar utama HP Anda agar akses pengaduan, notifikasi laporan, dan upload foto perbaikan jauh lebih praktis tanpa perlu buka browser.
        </p>

        <!-- Feature List -->
        <div style="
            background: #f8fafc;
            border-radius: 16px;
            padding: 12px 16px;
            margin-bottom: 22px;
            border: 1px solid #e2e8f0;
            text-align: left;
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: 12px;
            color: #334155;
        ">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="color: #10b981; font-weight: bold; font-size: 14px;">✓</span>
                <span><strong>Akses Cepat 1-Sentuhan</strong> dari Layar Utama HP</span>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="color: #10b981; font-weight: bold; font-size: 14px;">✓</span>
                <span><strong>Mudah Foto Perbaikan</strong> langsung dari kamera HP</span>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="color: #10b981; font-weight: bold; font-size: 14px;">✓</span>
                <span><strong>Ringan & Cepat</strong> di jaringan WiFi RS</span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div style="display: flex; flex-direction: column; gap: 10px;">
            <button 
                type="button" 
                @click="installApp()"
                style="
                    width: 100%;
                    background: linear-gradient(135deg, #7c3aed 0%, #6366f1 100%);
                    color: #ffffff;
                    border: none;
                    padding: 13px 20px;
                    border-radius: 14px;
                    font-size: 14px;
                    font-weight: 700;
                    cursor: pointer;
                    box-shadow: 0 8px 20px -4px rgba(124, 58, 237, 0.45);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 8px;
                    transition: all 0.2s;
                "
            >
                <span>📲 Ya, Pasang Aplikasi Sekarang</span>
            </button>

            <button 
                type="button" 
                @click="dismiss(1)"
                style="
                    width: 100%;
                    background: #f8fafc;
                    color: #64748b;
                    border: 1px solid #e2e8f0;
                    padding: 11px 20px;
                    border-radius: 14px;
                    font-size: 13px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.2s;
                "
            >
                Belum Sekarang
            </button>
        </div>

        <!-- Snooze Notification Text -->
        <p style="font-size: 10.5px; color: #94a3b8; margin: 12px 0 0 0;">
            *Pilihan <em>'Belum Sekarang'</em> akan menunda penawaran ini hingga <strong>besok (1 hari)</strong>.
        </p>
    </div>
</div>
