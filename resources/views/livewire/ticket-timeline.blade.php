<div style="width: 100%; position: relative;">
    @forelse($activities as $index => $activity)
        @php
            $desc = $activity->description;
            $isProof = str_contains($desc, 'Bukti') || str_contains($desc, 'tindakan');
            $isStatus = str_contains($desc, 'Status') || str_contains($desc, 'status');
            $isAssign = str_contains($desc, 'delegasikan') || str_contains($desc, 'assigned') || str_contains($desc, 'Teknisi') || str_contains($desc, 'assign');
            $isReply = str_contains($desc, 'Balasan') || str_contains($desc, 'Reply') || str_contains($desc, 'Catatan') || str_contains($desc, 'note');
            $isLast = $index === (count($activities) - 1);
            
            $iconBg = $isProof ? '#10b981' : ($isStatus ? '#6366f1' : ($isAssign ? '#8b5cf6' : ($isReply ? '#3b82f6' : '#64748b')));
        @endphp

        <div style="position: relative; padding-left: 32px; padding-bottom: {{ $isLast ? '4px' : '22px' }};">
            <!-- Vertical Timeline Track -->
            @if(!$isLast)
                <div style="position: absolute; left: 12px; top: 16px; bottom: 0; width: 2px; background-color: #cbd5e1;"></div>
            @endif

            <!-- Event Node Icon -->
            <div style="
                position: absolute; 
                left: 0; 
                top: 2px; 
                width: 26px; 
                height: 26px; 
                border-radius: 50%; 
                background-color: {{ $iconBg }}; 
                color: #ffffff; 
                display: flex; 
                align-items: center; 
                justify-content: center; 
                font-size: 12px; 
                box-shadow: 0 0 0 3px #f8fafc, 0 1px 3px rgba(0,0,0,0.12);
                z-index: 2;
            ">
                @if($isProof)
                    📸
                @elseif($isStatus)
                    🏷️
                @elseif($isAssign)
                    👤
                @elseif($isReply)
                    💬
                @else
                    ⚡
                @endif
            </div>

            <!-- Event Card -->
            <div style="
                background-color: #ffffff; 
                border: 1px solid #e2e8f0; 
                border-radius: 12px; 
                padding: 12px 16px; 
                box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            ">
                <!-- Header -->
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; margin-bottom: 6px;">
                    <span style="font-weight: 700; font-size: 13px; color: #0f172a;">
                        {{ $activity->description }}
                    </span>
                    <span style="font-size: 11px; font-weight: 600; color: #6366f1; background-color: #eef2ff; padding: 3px 10px; border-radius: 9999px; border: 1px solid #e0e7ff;">
                        {{ $activity->created_at->diffForHumans() }}
                    </span>
                </div>

                <!-- User & Timestamp -->
                <div style="font-size: 12px; color: #64748b; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                    <span>Oleh: <strong style="color: #1e293b;">{{ $activity->user?->name ?? 'Sistem Helpdesk' }}</strong></span>
                    <span>•</span>
                    <span>{{ $activity->created_at->format('d M Y, H:i') }} WIB</span>
                </div>

                <!-- Values / Notes Box -->
                @if($activity->old_value || $activity->new_value)
                    <div style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #f1f5f9;">
                        @if($isReply && $activity->new_value)
                            <div style="padding: 8px 12px; background-color: #f8fafc; border-left: 3px solid #6366f1; border-radius: 6px; font-size: 12px; color: #334155; font-style: italic;">
                                "{!! \Illuminate\Support\Str::limit(strip_tags(\App\Helpers\TicketContentHelper::render($activity->new_value)), 120) !!}"
                            </div>
                        @else
                            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 8px; font-size: 11.5px;">
                                @if($activity->old_value)
                                    <span style="display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 6px; background-color: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;">
                                        Semula: <strong style="color: #0f172a; margin-left: 4px;">{{ $activity->old_value }}</strong>
                                    </span>
                                    <span style="color: #94a3b8; font-weight: bold;">➔</span>
                                @endif
                                
                                @if($activity->new_value)
                                    <span style="display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 6px; background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0;">
                                        Menjadi: <strong style="color: #047857; margin-left: 4px;">{{ $activity->new_value }}</strong>
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 28px 16px; background-color: #f8fafc; border-radius: 12px; border: 1px dashed #cbd5e1;">
            <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #e2e8f0; display: flex; align-items: center; justify-content: center; margin-bottom: 8px;">
                <span style="font-size: 20px;">📋</span>
            </div>
            <p style="font-size: 13px; font-weight: 700; color: #475569; margin: 0 0 2px 0;">Belum Ada Riwayat Aktivitas</p>
            <p style="font-size: 11.5px; color: #94a3b8; margin: 0;">Seluruh jejak tindakan petugas akan otomatis tercatat di sini.</p>
        </div>
    @endforelse

    @if(!$limit && method_exists($activities, 'hasPages') && $activities->hasPages())
        <div style="margin-top: 16px; padding-top: 12px; border-top: 1px solid #e2e8f0;">
            {{ $activities->links() }}
        </div>
    @endif
</div>