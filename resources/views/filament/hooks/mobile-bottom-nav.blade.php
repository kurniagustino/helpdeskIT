@auth
<div 
    x-data="{
        showMenuSheet: false,
        unreadCount: 0,
        soundEnabled: localStorage.getItem('hospital_notification_sound') !== 'false',
        init() {
            this.syncUnread();
            Livewire.hook('commit', () => {
                this.$nextTick(() => this.syncUnread());
            });
        },
        syncUnread() {
            const badge = document.querySelector('.fi-topbar-database-notifications-btn .fi-badge');
            if (badge) {
                this.unreadCount = parseInt(badge.textContent.trim()) || 0;
            } else {
                this.unreadCount = 0;
            }
        },
        openNotifications() {
            const btn = document.querySelector('.fi-topbar-database-notifications-btn');
            if (btn) {
                btn.click();
            } else {
                this.$dispatch('open-modal', { id: 'database-notifications' });
            }
        },
        toggleSound() {
            this.soundEnabled = !this.soundEnabled;
            localStorage.setItem('hospital_notification_sound', this.soundEnabled);
            if (this.soundEnabled && window.hospitalPlayChime) {
                window.hospitalPlayChime();
            }
        }
    }"
    class="hospital-mobile-app-wrapper"
>
    <!-- Modern Mobile Bottom Navigation Bar (4 Clean Items) -->
    <div class="hospital-mobile-bottom-nav">
        <div class="bottom-nav-container">
            <!-- 1. Tab Dasbor -->
            <a 
                href="/admin" 
                class="nav-item {{ request()->is('admin') ? 'active' : '' }}"
            >
                <div class="nav-icon-wrap">
                    <svg class="nav-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <span class="nav-label">Dasbor</span>
            </a>

            <!-- 2. Tab Tiket -->
            <a 
                href="/admin/tickets" 
                class="nav-item {{ request()->is('admin/tickets*') ? 'active' : '' }}"
            >
                <div class="nav-icon-wrap">
                    <svg class="nav-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                    </svg>
                </div>
                <span class="nav-label">Tiket</span>
            </a>

            <!-- 3. Tab Notifikasi -->
            <button 
                type="button" 
                @click="openNotifications()" 
                class="nav-item"
            >
                <div class="nav-icon-wrap relative">
                    <svg class="nav-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <template x-if="unreadCount > 0">
                        <span 
                            class="nav-badge" 
                            x-text="unreadCount > 99 ? '99+' : unreadCount"
                        ></span>
                    </template>
                </div>
                <span class="nav-label">Notifikasi</span>
            </button>

            <!-- 4. Tab Menu & Akun -->
            <button 
                type="button" 
                @click="showMenuSheet = true" 
                class="nav-item"
                :class="showMenuSheet ? 'active' : ''"
            >
                <div class="nav-icon-wrap">
                    <svg class="nav-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                    </svg>
                </div>
                <span class="nav-label">Menu</span>
            </button>
        </div>
    </div>

    <!-- Bottom Sheet / Slide-up Menu Drawer for Mobile -->
    <div 
        x-show="showMenuSheet" 
        x-cloak
        style="position: fixed; inset: 0; z-index: 10000;"
    >
        <!-- Backdrop -->
        <div 
            x-show="showMenuSheet"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="showMenuSheet = false"
            style="position: fixed; inset: 0; background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(4px);"
        ></div>

        <!-- Sheet Panel -->
        <div 
            x-show="showMenuSheet"
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="translate-y-full"
            x-transition:enter-end="translate-y-0"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="translate-y-0"
            x-transition:leave-end="translate-y-full"
            style="
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: #ffffff;
                border-top-left-radius: 24px;
                border-top-right-radius: 24px;
                box-shadow: 0 -10px 40px rgba(0, 0, 0, 0.2);
                max-height: 85vh;
                overflow-y: auto;
                padding: 16px 20px 32px 20px;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            "
        >
            <!-- Drag Handle Bar -->
            <div style="width: 44px; height: 5px; background: #e2e8f0; border-radius: 999px; margin: 0 auto 16px auto;"></div>

            <!-- User Info Header -->
            <div style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 16px; border-bottom: 1px solid #f1f5f9; margin-bottom: 16px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 44px; height: 44px; border-radius: 50%; background: linear-gradient(135deg, #7c3aed, #4f46e5); color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 16px; shadow: 0 4px 10px rgba(124, 58, 237, 0.3);">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: #0f172a;">{{ auth()->user()->name }}</h4>
                        <p style="margin: 2px 0 0 0; font-size: 12px; color: #64748b;">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <span style="background: #f5f3ff; color: #7c3aed; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; text-transform: uppercase; border: 1px solid #ddd6fe;">
                    {{ auth()->user()->role ?? 'Petugas' }}
                </span>
            </div>

            <!-- Sound Alert Toggle -->
            <div style="margin-bottom: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 12px 14px; display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 18px;">🔔</span>
                    <div>
                        <div style="font-size: 13px; font-weight: 700; color: #1e293b;">Suara Lonceng Notifikasi RS</div>
                        <div style="font-size: 11px; color: #64748b;" x-text="soundEnabled ? 'Bunyi aktif saat ada tiket/chat baru' : 'Mode hening/senyap'"></div>
                    </div>
                </div>
                <button 
                    type="button" 
                    @click="toggleSound()" 
                    style="padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; border: none; cursor: pointer; transition: all 0.2s;"
                    :style="soundEnabled ? 'background: #7c3aed; color: #ffffff;' : 'background: #cbd5e1; color: #475569;'"
                >
                    <span x-text="soundEnabled ? 'AKTIF' : 'SENYAP'"></span>
                </button>
            </div>

            <!-- Admin Master Data Links (if admin) -->
            @if(auth()->user()->role === 'admin')
                <div style="margin-bottom: 16px;">
                    <div style="font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; padding-left: 4px;">
                        Master Data Sistem
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                        <a href="/admin/users" style="display: flex; align-items: center; gap: 8px; background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px 12px; border-radius: 12px; text-decoration: none; color: #334155; font-size: 12px; font-weight: 600;">
                            <span>👥</span>
                            <span>Pengguna RS</span>
                        </a>
                        <a href="/admin/departments" style="display: flex; align-items: center; gap: 8px; background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px 12px; border-radius: 12px; text-decoration: none; color: #334155; font-size: 12px; font-weight: 600;">
                            <span>🏢</span>
                            <span>Bagian/Unit RS</span>
                        </a>
                        <a href="/admin/forms" style="display: flex; align-items: center; gap: 8px; background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px 12px; border-radius: 12px; text-decoration: none; color: #334155; font-size: 12px; font-weight: 600;">
                            <span>📋</span>
                            <span>Formulir Tiket</span>
                        </a>
                        <a href="/admin/ticket-statuses" style="display: flex; align-items: center; gap: 8px; background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px 12px; border-radius: 12px; text-decoration: none; color: #334155; font-size: 12px; font-weight: 600;">
                            <span>⚙️</span>
                            <span>Status Tiket</span>
                        </a>
                    </div>
                </div>
            @endif

            <!-- Quick Action Links -->
            <div style="margin-bottom: 20px; display: flex; flex-direction: column; gap: 8px;">
                <a 
                    href="/" 
                    target="_blank"
                    style="display: flex; align-items: center; justify-content: space-between; background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px 14px; border-radius: 12px; text-decoration: none; color: #334155; font-size: 13px; font-weight: 600;"
                >
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span>🌐</span>
                        <span>Portal Pelaporan Publik RS</span>
                    </div>
                    <span style="color: #94a3b8; font-size: 12px;">↗</span>
                </a>
            </div>

            <!-- Logout Button -->
            <form action="{{ route('filament.admin.auth.logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button 
                    type="submit" 
                    style="
                        width: 100%;
                        background: #fee2e2;
                        color: #dc2626;
                        border: 1px solid #fecaca;
                        padding: 12px;
                        border-radius: 12px;
                        font-size: 13.5px;
                        font-weight: 700;
                        cursor: pointer;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        gap: 8px;
                        transition: all 0.2s;
                    "
                >
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar dari Akun (Logout)</span>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    /* Bottom Nav Styles */
    .hospital-mobile-bottom-nav {
        display: none;
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 9999;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-top: 1px solid rgba(226, 232, 240, 0.85);
        box-shadow: 0 -4px 25px rgba(0, 0, 0, 0.07);
        padding-bottom: env(safe-area-inset-bottom, 6px);
    }

    .dark .hospital-mobile-bottom-nav {
        background: rgba(24, 24, 27, 0.95);
        border-top: 1px solid rgba(63, 63, 70, 0.6);
        box-shadow: 0 -4px 25px rgba(0, 0, 0, 0.35);
    }

    .bottom-nav-container {
        display: flex;
        align-items: center;
        justify-content: space-around;
        height: 62px;
        max-width: 600px;
        margin: 0 auto;
        padding: 0 12px;
    }

    .nav-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        flex: 1;
        height: 100%;
        color: #71717a;
        text-decoration: none;
        background: none;
        border: none;
        cursor: pointer;
        padding: 4px 0;
        transition: all 0.2s ease;
        -webkit-tap-highlight-color: transparent;
    }

    .nav-item:hover, .nav-item:focus {
        color: #7c3aed;
        text-decoration: none;
    }

    .nav-item.active {
        color: #7c3aed;
        font-weight: 700;
    }

    .dark .nav-item.active {
        color: #a78bfa;
    }

    .nav-icon-wrap {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 2px;
    }

    .nav-svg {
        width: 22px;
        height: 22px;
        transition: transform 0.2s ease;
    }

    .nav-item.active .nav-svg {
        transform: translateY(-2px);
        stroke-width: 2.3;
    }

    .nav-label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: -0.01em;
        white-space: nowrap;
    }

    /* Notification Badge */
    .nav-badge {
        position: absolute;
        top: -4px;
        right: -8px;
        background: #ef4444;
        color: #ffffff;
        font-size: 9.5px;
        font-weight: 800;
        min-width: 17px;
        height: 17px;
        border-radius: 9999px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 4px;
        border: 2px solid #ffffff;
        box-shadow: 0 2px 5px rgba(239, 68, 68, 0.4);
    }

    .dark .nav-badge {
        border-color: #18181b;
    }

    /* =========================================================
       Mobile Responsive Overrides for Filament Tables & Pages 
       ========================================================= */
    @media (max-width: 768px) {
        .hospital-mobile-bottom-nav {
            display: block !important;
        }

        /* HIDE TOPBAR & SIDEBAR ON MOBILE */
        .fi-topbar,
        header.fi-topbar,
        .fi-topbar-header,
        [data-filament-topbar],
        .fi-sidebar {
            display: none !important;
        }

        /* Body and main layout padding */
        body {
            padding-bottom: 78px !important;
        }

        .fi-main {
            padding-top: 14px !important;
            padding-bottom: 30px !important;
            padding-left: 10px !important;
            padding-right: 10px !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .fi-page-header {
            margin-bottom: 12px !important;
        }

        .fi-header-heading {
            font-size: 20px !important;
            font-weight: 800 !important;
            line-height: 1.3 !important;
        }

        /* Tabs Container: Horizontal scrollable pills with smooth touch */
        .fi-ta-tabs,
        .fi-tabs,
        nav[role="tablist"],
        .fi-tabs-item-ctn {
            display: flex !important;
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
            scrollbar-width: none !important;
            gap: 6px !important;
            padding: 4px 2px 8px 2px !important;
            margin-bottom: 10px !important;
        }

        .fi-ta-tabs::-webkit-scrollbar,
        .fi-tabs::-webkit-scrollbar,
        nav[role="tablist"]::-webkit-scrollbar {
            display: none !important;
        }

        .fi-ta-tab,
        .fi-tabs-item,
        button[role="tab"] {
            flex-shrink: 0 !important;
            white-space: nowrap !important;
            padding: 8px 14px !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            border-radius: 12px !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05) !important;
        }

        /* Table Card Container */
        .fi-ta-ctn {
            border-radius: 18px !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06) !important;
            overflow: hidden !important;
            border: 1px solid #e2e8f0 !important;
        }

        /* Table Header / Search toolbar */
        .fi-ta-header-toolbar,
        .fi-ta-toolbar {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 8px !important;
            padding: 10px 12px !important;
        }

        .fi-ta-search-input-field {
            width: 100% !important;
        }

        .fi-ta-actions-ctn {
            width: 100% !important;
            justify-content: flex-end !important;
        }

        /* Table horizontally scrollable without breaking page container */
        .fi-ta-content {
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
        }

        .fi-ta-table {
            min-width: 540px !important;
        }

        /* Widget Stats cards on mobile */
        .fi-wi-stats-overview {
            grid-template-columns: 1fr !important;
            gap: 10px !important;
        }

        .fi-wi-stats-overview-stat {
            padding: 14px !important;
            border-radius: 14px !important;
        }
    }
</style>
@endauth
