@auth
    @if(in_array(auth()->user()->role, ['admin', 'agent']))
        <div 
            x-data="{
                soundEnabled: localStorage.getItem('hospital_notification_sound') !== 'false',
                lastNotificationCount: 0,
                init() {
                    // Audio Chime Synthesizer using Web Audio API
                    this.playChime = () => {
                        try {
                            const AudioContext = window.AudioContext || window.webkitAudioContext;
                            if (!AudioContext) return;
                            const ctx = new AudioContext();
                            
                            // Two-tone hospital notification chime (D5 -> A5)
                            const playTone = (freq, start, duration) => {
                                const osc = ctx.createOscillator();
                                const gain = ctx.createGain();
                                
                                osc.type = 'sine';
                                osc.frequency.setValueAtTime(freq, ctx.currentTime + start);
                                
                                gain.gain.setValueAtTime(0, ctx.currentTime + start);
                                gain.gain.linearRampToValueAtTime(0.25, ctx.currentTime + start + 0.05);
                                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + start + duration);
                                
                                osc.connect(gain);
                                gain.connect(ctx.destination);
                                
                                osc.start(ctx.currentTime + start);
                                osc.stop(ctx.currentTime + start + duration);
                            };

                            playTone(587.33, 0, 0.35);    // D5
                            playTone(880.00, 0.12, 0.55);  // A5
                        } catch (e) {
                            console.error('Audio chime error:', e);
                        }
                    };
                    window.hospitalPlayChime = this.playChime;

                    // Listen for Livewire commits
                    Livewire.hook('commit', ({ component, commit, respond, succeed, fail }) => {
                        succeed(() => {
                            this.$nextTick(() => {
                                this.checkForNewNotifications();
                            });
                        });
                    });

                    // Listen to custom browser event
                    window.addEventListener('play-notification-sound', () => {
                        if (this.soundEnabled) {
                            this.playChime();
                        }
                    });

                    // Initial count
                    setTimeout(() => {
                        this.updateCount();
                    }, 1200);
                },
                toggleSound() {
                    this.soundEnabled = !this.soundEnabled;
                    localStorage.setItem('hospital_notification_sound', this.soundEnabled);
                    if (this.soundEnabled) {
                        this.playChime();
                    }
                },
                updateCount() {
                    const badge = document.querySelector('.fi-topbar-database-notifications-btn .fi-badge');
                    if (badge) {
                        const count = parseInt(badge.textContent.trim()) || 0;
                        this.lastNotificationCount = count;
                    }
                },
                checkForNewNotifications() {
                    const badge = document.querySelector('.fi-topbar-database-notifications-btn .fi-badge');
                    if (badge) {
                        const count = parseInt(badge.textContent.trim()) || 0;
                        if (count > this.lastNotificationCount) {
                            if (this.soundEnabled) {
                                this.playChime();
                            }
                        }
                        this.lastNotificationCount = count;
                    }
                }
            }"
            style="display: inline-flex; align-items: center; margin-right: 8px;"
        >
            <button 
                type="button" 
                @click="toggleSound()" 
                :title="soundEnabled ? 'Suara Lonceng Notifikasi: AKTIF (Klik untuk nonaktifkan / uji bunyi)' : 'Suara Lonceng Notifikasi: NONAKTIF (Klik untuk aktifkan)'"
                style="
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                    padding: 6px 12px;
                    border-radius: 9999px;
                    font-size: 11.5px;
                    font-weight: 600;
                    border: 1px solid #e2e8f0;
                    cursor: pointer;
                    transition: all 0.2s ease;
                "
                :style="soundEnabled 
                    ? 'background-color: #f5f3ff; color: #6d28d9; border-color: #ddd6fe;' 
                    : 'background-color: #f8fafc; color: #94a3b8; border-color: #e2e8f0;'"
            >
                <span x-text="soundEnabled ? '🔔 Suara RS: Aktif' : '🔕 Suara RS: Senyap'"></span>
            </button>
        </div>
    @endif
@endauth
