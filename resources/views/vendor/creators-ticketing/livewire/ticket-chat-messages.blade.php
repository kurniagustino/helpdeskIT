<div
    x-data="{
        imageModal: false,
        imageUrl: '',
        currentImageIndex: 0,
        imageUrls: [],
        init() {
            this.scrollToBottom();
            this.$wire.on('scroll-to-bottom', () => this.scrollToBottom());
        },
        scrollToBottom() {
            this.$nextTick(() => {
                const container = this.$refs.chatContainer;
                if (container) container.scrollTop = container.scrollHeight;
            });
        },
        openImage(url, allImages = []) {
            this.imageUrls = allImages;
            this.currentImageIndex = allImages.indexOf(url);
            this.imageUrl = url;
            this.imageModal = true;
            document.body.style.overflow = 'hidden';
        },
        closeImage() {
            this.imageModal = false;
            this.imageUrl = '';
            this.imageUrls = [];
            this.currentImageIndex = 0;
            document.body.style.overflow = '';
        },
        nextImage() {
            if (this.imageUrls.length > 0) {
                this.currentImageIndex = (this.currentImageIndex + 1) % this.imageUrls.length;
                this.imageUrl = this.imageUrls[this.currentImageIndex];
            }
        },
        prevImage() {
            if (this.imageUrls.length > 0) {
                this.currentImageIndex = (this.currentImageIndex - 1 + this.imageUrls.length) % this.imageUrls.length;
                this.imageUrl = this.imageUrls[this.currentImageIndex];
            }
        }
    }"
    wire:poll.5s
    @keydown.escape.window="closeImage()"
    @keydown.arrow-right.window="if (imageModal) nextImage()"
    @keydown.arrow-left.window="if (imageModal) prevImage()"
>
    <div 
        x-ref="chatContainer"
        class="h-[500px] overflow-y-auto flex flex-col-reverse p-6 bg-gray-50 dark:bg-gray-900 rounded-lg border border-gray-200 dark:border-gray-700"
    >
        <div class="flex flex-col-reverse gap-4">
            @foreach($replies->reverse() as $reply)
                @php
                    $isRequester = $reply->user_id === $reply->ticket->user_id;
                    
                    preg_match_all('/<img[^>]+src="([^"]+)"[^>]*>/', $reply->content, $imageMatches);
                    $allImages = $imageMatches[1] ?? [];
                    $imageCount = count($allImages);
                    
                    $content = preg_replace_callback('/<img([^>]+)src="([^"]+)"([^>]*)>/', function($matches) use ($allImages, $imageCount) {
                        $escapedUrl = str_replace("'", "\\'", $matches[2]);
                        $escapedImages = str_replace('"', '&quot;', json_encode($allImages));
                        
                        $additionalClasses = '';
                        if ($imageCount > 1) {
                            $additionalClasses = 'border-2 border-amber-500 shadow-md';
                        }
                        
                        return '<img ' . $matches[1] . 'src="' . $matches[2] . '" ' . $matches[3] . ' class="cursor-pointer max-w-[300px] rounded-lg my-2 block ' . $additionalClasses . '" x-on:click="openImage(\'' . $escapedUrl . '\', ' . $escapedImages . ')">';
                    }, $reply->content);
                @endphp

                <div wire:key="reply-{{ $reply->id }}" class="flex items-end gap-2.5 {{ $isRequester ? 'flex-row' : 'flex-row-reverse' }}">
                    <div class="w-10 h-10 rounded-full bg-rose-500 flex items-center justify-center text-white font-semibold text-sm shrink-0 shadow-sm">
                        {{ strtoupper(substr($reply->user->name ?? 'U', 0, 1)) }}
                    </div>

                    <div class="flex flex-col gap-1 max-w-[70%] {{ $isRequester ? 'items-start' : 'items-end' }}">
                        <div class="px-4 py-2.5 rounded-2xl {{ $isRequester ? 'bg-gray-700 text-white rounded-tr-sm' : 'bg-emerald-600 text-white rounded-tl-sm' }} shadow-sm">
                            <div class="text-sm break-words relative">
                                {!! $content !!}
                                @if($imageCount > 1)
                                    <div class="absolute top-2 right-2 bg-black/70 text-white px-2 py-1 rounded-full text-xs font-semibold backdrop-blur-sm border border-white/20">
                                        {{ $imageCount }} <span class="text-[10px]">📷</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 px-2">
                            @php
                                $now = \Carbon\Carbon::now();
                                $diffInMinutes = $reply->created_at->diffInMinutes($now);
                            @endphp

                            @if($diffInMinutes < 60)
                                {{ $reply->created_at->diffForHumans() }}
                            @else
                                {{ $reply->created_at->format('M d, H:i') }}
                            @endif
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div 
        x-show="imageModal"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="closeImage()"
        class="fixed inset-0 bg-black/95 flex items-center justify-center z-[9999] p-8"
        x-cloak
    >
        <button 
            @click.stop="closeImage()"
            class="absolute top-8 right-8 w-14 h-14 bg-white/15 rounded-full flex items-center justify-center text-white text-3xl cursor-pointer border-2 border-white/30 backdrop-blur-md transition-all duration-200 z-[10000] font-light hover:bg-white/25 hover:scale-110 hover:border-white/50"
        >
            ×
        </button>
        
        <template x-if="imageUrls.length > 1">
            <button 
                @click.stop="prevImage()"
                class="absolute left-8 top-1/2 -translate-y-1/2 w-14 h-14 bg-white/15 rounded-full flex items-center justify-center text-white text-2xl cursor-pointer border-2 border-white/30 backdrop-blur-md transition-all duration-200 z-[10000] font-light hover:bg-white/25 hover:scale-110 hover:border-white/50"
            >
                ‹
            </button>
        </template>
        
        <template x-if="imageUrls.length > 1">
            <button 
                @click.stop="nextImage()"
                class="absolute right-8 top-1/2 -translate-y-1/2 w-14 h-14 bg-white/15 rounded-full flex items-center justify-center text-white text-2xl cursor-pointer border-2 border-white/30 backdrop-blur-md transition-all duration-200 z-[10000] font-light hover:bg-white/25 hover:scale-110 hover:border-white/50"
            >
                ›
            </button>
        </template>
        
        <template x-if="imageUrls.length > 1">
            <div class="absolute bottom-8 left-1/2 -translate-x-1/2 bg-black/70 text-white px-4 py-2 rounded-full text-sm backdrop-blur-md border border-white/20">
                <span x-text="currentImageIndex + 1"></span> / <span x-text="imageUrls.length"></span>
            </div>
        </template>
        
        <div class="relative flex items-center justify-center w-full h-full">
            <img 
                :src="imageUrl" 
                @click.stop
                class="max-w-full max-h-full object-contain rounded-lg shadow-2xl"
                x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="scale-95 opacity-0"
                x-transition:enter-end="scale-100 opacity-100"
            >
        </div>
    </div>
</div>