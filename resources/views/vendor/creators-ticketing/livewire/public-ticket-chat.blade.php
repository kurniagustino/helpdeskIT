<div 
    x-data="{
        init() {
            this.$nextTick(() => this.scrollToBottom());
            this.$wire.on('scroll-to-bottom', () => this.scrollToBottom());
        },
        scrollToBottom() {
            setTimeout(() => {
                const container = this.$refs.chatContainer;
                if (container) {
                    container.scrollTo({ 
                        top: container.scrollHeight, 
                        behavior: 'smooth' 
                    });
                }
            }, 50);
        }
    }" 
    wire:poll.5s
    class="flex flex-col"
>
    {{-- Messages Container --}}
    <div 
        x-ref="chatContainer"
        class="h-[480px] overflow-y-auto p-6 bg-gray-50 space-y-4"
    >
        @forelse($replies as $reply)
            @php 
                $isUser = $reply->user_id === auth()->id();
                $isRequester = empty($reply->user_id) || ($reply->user_id === $ticket->user_id);
            @endphp
            
            <div class="flex {{ $isRequester ? 'justify-end' : 'justify-start' }} animate-in fade-in slide-in-from-bottom-2 duration-300">
                <div class="flex items-end gap-2 max-w-[80%] {{ $isRequester ? 'flex-row-reverse' : '' }}">
                    {{-- Avatar --}}
                    <div class="w-8 h-8 rounded-full {{ $isRequester ? 'bg-purple-600' : 'bg-indigo-700' }} flex items-center justify-center text-white text-xs font-bold flex-shrink-0 shadow-sm">
                        @if($isRequester)
                            🏥
                        @else
                            👨‍🔧
                        @endif
                    </div>
                    
                    {{-- Message Bubble --}}
                    <div class="flex flex-col {{ $isRequester ? 'items-end' : 'items-start' }}">
                        <div class="px-4 py-3 rounded-2xl shadow-sm {{ $isRequester ? 'bg-purple-600 text-white rounded-br-sm' : 'bg-white text-gray-900 rounded-bl-sm border border-gray-200' }}">
                            <div class="text-sm leading-relaxed prose prose-sm max-w-none {{ $isRequester ? 'prose-invert' : '' }}">
                                {!! \App\Helpers\TicketContentHelper::render($reply->content) !!}
                            </div>
                        </div>
                        
                        {{-- Sender & Timestamp --}}
                        <div class="flex items-center gap-2 mt-1 px-2">
                            <span class="text-xs font-semibold text-gray-600">
                                @if($isRequester)
                                    {{ $ticket->custom_fields['nama_pelapor'] ?? 'Staf Ruangan' }} (Pelapor)
                                @else
                                    {{ $reply->user->name ?? 'Petugas / Teknisi RS' }}
                                @endif
                            </span>
                            <span class="text-xs text-gray-400">•</span>
                            <span class="text-xs text-gray-500">
                                @php
                                    $now = \Carbon\Carbon::now();
                                    $diffInMinutes = $reply->created_at->diffInMinutes($now);
                                @endphp

                                @if($diffInMinutes < 60)
                                    {{ $reply->created_at->diffForHumans() }}
                                @else
                                    {{ $reply->created_at->format('d M Y, H:i') }} WIB
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="flex items-center justify-center h-full">
                <div class="text-center py-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-purple-100 text-purple-600 mb-3">
                        <i class="fas fa-comments text-2xl"></i>
                    </div>
                    <h3 class="mt-2 text-base font-bold text-gray-900">Ruang Percakapan & Koordinasi</h3>
                    <p class="mt-1 text-sm text-gray-500 max-w-sm mx-auto">Anda dapat mengirim pesan tambahan, kronologi baru, atau melampirkan foto kendala error di bawah.</p>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Message Input Area --}}
    @if($this->isTicketClosed())
        <div class="border-t border-gray-200 bg-gray-50 p-6 text-center">
            @php
                $statusName = $ticket->status?->name ?? 'Selesai';
                $isRejected = str_contains(strtolower($statusName), 'reject') || str_contains(strtolower($statusName), 'tolak') || str_contains(strtolower($statusName), 'batal') || str_contains(strtolower($statusName), 'gagal');
            @endphp
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full {{ $isRejected ? 'bg-red-100 text-red-600' : 'bg-emerald-100 text-emerald-600' }} mb-2 shadow-sm">
                <i class="fas {{ $isRejected ? 'fa-ban' : 'fa-check-circle' }} text-xl"></i>
            </div>
            <h4 class="text-sm font-bold text-gray-900">
                Tiket Pengaduan Telah {{ $statusName }}
            </h4>
            <p class="text-xs text-gray-500 mt-1 max-w-md mx-auto leading-relaxed">
                Laporan ini telah berstatus final (<strong>{{ $statusName }}</strong>). Kolom percakapan & pengiriman lampiran telah dinonaktifkan.
            </p>
        </div>
    @else
        <div class="border-t border-gray-200 bg-white p-4">
            {{-- Selected Attachments Preview Chips --}}
            @if(!empty($attachments))
                <div class="mb-3 p-3 bg-purple-50 rounded-xl border border-purple-200">
                    <div class="text-xs font-bold text-purple-900 mb-2 flex items-center gap-1.5">
                        <span>📎 Lampiran Foto / File yang akan dikirim ({{ count($attachments) }}):</span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($attachments as $idx => $att)
                            <div class="inline-flex items-center gap-2 bg-white border border-purple-200 px-3 py-1.5 rounded-lg text-xs font-semibold text-gray-800 shadow-sm">
                                @php
                                    $isImage = in_array(strtolower($att->getClientOriginalExtension()), ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                @endphp
                                @if($isImage)
                                    <span class="text-purple-600">🖼️</span>
                                @else
                                    <span class="text-indigo-600">📄</span>
                                @endif
                                <span class="truncate max-w-[150px]">{{ $att->getClientOriginalName() }}</span>
                                <span class="text-[10px] text-gray-500">({{ round($att->getSize() / 1024, 1) }} KB)</span>
                                <button 
                                    type="button" 
                                    wire:click="removeAttachment({{ $idx }})" 
                                    class="text-red-500 hover:text-red-700 font-bold ml-1 px-1 rounded hover:bg-red-50 transition"
                                    title="Hapus lampiran ini"
                                >
                                    ✕
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Upload Progress Indicator --}}
            <div wire:loading wire:target="attachments" class="mb-3 p-2 bg-blue-50 text-blue-700 text-xs font-semibold rounded-lg flex items-center gap-2 border border-blue-200">
                <svg class="animate-spin h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Sedang mengunggah lampiran foto/file... mohon tunggu sebentar.</span>
            </div>

            <form wire:submit.prevent="sendMessage" class="flex flex-col gap-3">
                <div class="flex items-end gap-2">
                    <div class="flex-1 relative">
                        <textarea 
                            wire:model="message" 
                            placeholder="Tulis pesan tindak lanjut, info ruangan, atau kendala tambahan..." 
                            rows="2"
                            class="block w-full px-4 py-3 rounded-xl border-gray-300 shadow-sm focus:border-purple-500 focus:ring-2 focus:ring-purple-500 focus:ring-opacity-50 resize-none transition text-sm"
                            @keydown.cmd.enter="$wire.sendMessage()"
                            @keydown.ctrl.enter="$wire.sendMessage()"
                        ></textarea>
                    </div>

                    {{-- Attachment Button (Triggers Hidden File Input) --}}
                    <label 
                        class="p-3 bg-gray-100 hover:bg-purple-100 text-gray-700 hover:text-purple-700 border border-gray-300 rounded-xl cursor-pointer transition flex items-center justify-center shadow-sm"
                        title="Lampirkan Foto / File Tambahan"
                    >
                        <i class="fas fa-paperclip text-lg"></i>
                        <input 
                            type="file" 
                            wire:model="attachments" 
                            multiple 
                            accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.zip" 
                            class="hidden"
                        >
                    </label>
                    
                    {{-- Send Button --}}
                    <button 
                        type="submit" 
                        wire:loading.attr="disabled"
                        wire:target="sendMessage, attachments"
                        class="px-5 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-xl hover:from-purple-700 hover:to-indigo-700 focus:outline-none focus:ring-4 focus:ring-purple-500 focus:ring-opacity-30 disabled:opacity-50 disabled:cursor-not-allowed shadow-md hover:shadow-lg transition-all duration-150 flex items-center gap-2 font-bold text-sm"
                    >
                        <i wire:loading.remove wire:target="sendMessage" class="fas fa-paper-plane"></i>
                        <svg wire:loading wire:target="sendMessage" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="sendMessage">Kirim</span>
                        <span wire:loading wire:target="sendMessage">Mengirim...</span>
                    </button>
                </div>

                {{-- Errors display --}}
                @error('message') 
                    <p class="text-xs text-red-600 font-semibold">{{ $message }}</p>
                @enderror
                @error('attachments.*') 
                    <p class="text-xs text-red-600 font-semibold">{{ $message }}</p>
                @enderror

                <div class="flex items-center justify-between text-xs text-gray-500">
                    <span class="flex items-center gap-1">
                        <i class="fas fa-camera text-purple-600"></i>
                        <span>Bisa lampirkan foto kerusakan/screenshot error (JPG, PNG, PDF, dll)</span>
                    </span>
                    <span class="text-[11px] text-gray-400">
                        Tekan <kbd class="px-1 py-0.5 bg-gray-100 border border-gray-300 rounded text-gray-600 font-mono text-[10px]">Ctrl+Enter</kbd> untuk kirim
                    </span>
                </div>
            </form>
        </div>
    @endif
</div>