<div
    x-data="{
        imageModal: false,
        imageUrl: '',
        init() {
            this.scrollToBottom();
            this.$wire.on('scroll-to-bottom', () => this.scrollToBottom());
        },
        scrollToBottom() {
            this.$nextTick(() => {
                const container = this.$refs.chatContainer;
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            });
        },
        openImage(url) {
            this.imageUrl = url;
            this.imageModal = true;
            document.body.style.overflow = 'hidden';
        },
        closeImage() {
            this.imageModal = false;
            this.imageUrl = '';
            document.body.style.overflow = '';
        }
    }"
    wire:poll.4s
    @keydown.escape.window="closeImage()"
    style="width: 100%;"
>
    <!-- Chat Container -->
    <div 
        x-ref="chatContainer"
        style="
            height: 460px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
            padding: 20px;
            background-color: #f8fafc;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
        "
    >
        @if($replies->isEmpty())
            <div style="height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; color: #94a3b8; padding: 30px;">
                <div style="width: 56px; height: 56px; border-radius: 50%; background: #e2e8f0; display: flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                    <span style="font-size: 24px;">💬</span>
                </div>
                <p style="font-size: 14px; font-weight: 700; color: #475569; margin: 0 0 4px 0;">Belum Ada Percakapan / Tanggapan</p>
                <p style="font-size: 12px; color: #64748b; margin: 0;">Gunakan formulir balasan di bawah untuk mengirim pesan tindak lanjut ke staf pelapor.</p>
            </div>
        @else
            @foreach($replies as $reply)
                @php
                    $isInternal = (bool) ($reply->is_internal_note ?? false);
                    $isStaff = $reply->user_id && ($reply->user?->role === 'admin' || $reply->user?->role === 'agent');
                    $senderName = $reply->user?->name ?? 'Staf Pelapor (Unit)';
                    
                    $parsedContent = \App\Helpers\TicketContentHelper::render($reply->content);

                    // Format images
                    $formattedContent = preg_replace_callback('/<img([^>]+)src="([^"]+)"([^>]*)>/i', function($matches) {
                        $url = $matches[2];
                        return '<img src="' . $url . '" style="cursor: pointer; max-width: 100%; max-height: 200px; border-radius: 10px; margin-top: 8px; border: 1px solid #cbd5e1; box-shadow: 0 2px 4px rgba(0,0,0,0.05); display: block;" x-on:click="openImage(\'' . addslashes($url) . '\')">';
                    }, $parsedContent);
                @endphp

                <div 
                    wire:key="reply-{{ $reply->id }}" 
                    style="
                        display: flex; 
                        gap: 12px; 
                        align-items: flex-start;
                        justify-content: {{ $isStaff ? 'flex-end' : 'flex-start' }};
                        flex-direction: {{ $isStaff ? 'row-reverse' : 'row' }};
                    "
                >
                    <!-- Avatar Node -->
                    <div style="
                        width: 38px;
                        height: 38px;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-weight: 700;
                        font-size: 13px;
                        color: #ffffff;
                        flex-shrink: 0;
                        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
                        background: {{ $isInternal ? 'linear-gradient(135deg, #f59e0b, #d97706)' : ($isStaff ? 'linear-gradient(135deg, #7c3aed, #6366f1)' : 'linear-gradient(135deg, #2563eb, #0284c7)') }};
                    ">
                        @if($isInternal)
                            🔒
                        @elseif($isStaff)
                            👨‍🔧
                        @else
                            🏥
                        @endif
                    </div>

                    <!-- Message Box -->
                    <div style="
                        max-width: 78%;
                        display: flex;
                        flex-direction: column;
                        align-items: {{ $isStaff ? 'flex-end' : 'flex-start' }};
                        gap: 4px;
                    ">
                        <!-- Sender Name & Badge -->
                        <div style="display: flex; align-items: center; gap: 8px; font-size: 12px; margin-bottom: 2px;">
                            <span style="font-weight: 700; color: #1e293b;">{{ $senderName }}</span>
                            @if($isInternal)
                                <span style="background-color: #fef3c7; color: #92400e; font-weight: 700; font-size: 10px; padding: 2px 8px; border-radius: 9999px; border: 1px solid #fde68a;">
                                    Catatan Internal
                                </span>
                            @elseif($isStaff)
                                <span style="background-color: #f3e8ff; color: #6b21a8; font-weight: 700; font-size: 10px; padding: 2px 8px; border-radius: 9999px; border: 1px solid #e9d5ff;">
                                    Petugas / Teknisi
                                </span>
                            @else
                                <span style="background-color: #e0f2fe; color: #0369a1; font-weight: 700; font-size: 10px; padding: 2px 8px; border-radius: 9999px; border: 1px solid #bae6fd;">
                                    Staf Pelapor
                                </span>
                            @endif
                        </div>

                        <!-- Chat Bubble with Dark Crisp Text -->
                        <div style="
                            padding: 12px 16px;
                            border-radius: 16px;
                            font-size: 13.5px;
                            line-height: 1.6;
                            word-break: break-word;
                            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
                            {{ $isInternal 
                                ? 'background-color: #fffbeb; color: #78350f; border: 1px solid #fcd34d;' 
                                : ($isStaff 
                                    ? 'background-color: #f5f3ff; color: #1e1b4b; border: 1px solid #ddd6fe; border-top-right-radius: 4px;' 
                                    : 'background-color: #ffffff; color: #0f172a; border: 1px solid #e2e8f0; border-top-left-radius: 4px;') 
                            }}
                        ">
                            <div style="color: inherit; font-weight: 500;">
                                {!! $formattedContent !!}
                            </div>
                        </div>

                        <!-- Timestamp -->
                        <span style="font-size: 11px; color: #64748b; padding: 0 4px;">
                            {{ $reply->created_at->format('d M Y, H:i') }} ({{ $reply->created_at->diffForHumans() }})
                        </span>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Image Modal -->
    <div 
        x-show="imageModal"
        x-transition
        @click="closeImage()"
        style="
            position: fixed; 
            inset: 0; 
            background-color: rgba(0,0,0,0.85); 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            z-index: 99999; 
            padding: 24px;
        "
        x-cloak
    >
        <button 
            type="button"
            @click.stop="closeImage()"
            style="
                position: absolute; 
                top: 24px; 
                right: 24px; 
                width: 44px; 
                height: 44px; 
                border-radius: 50%; 
                background: rgba(255,255,255,0.25); 
                color: #ffffff; 
                border: 1px solid rgba(255,255,255,0.4); 
                font-size: 20px; 
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
            "
        >
            ✕
        </button>
        <img 
            :src="imageUrl" 
            @click.stop 
            style="max-width: 90vw; max-height: 85vh; border-radius: 12px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); object-fit: contain;"
        >
    </div>
</div>