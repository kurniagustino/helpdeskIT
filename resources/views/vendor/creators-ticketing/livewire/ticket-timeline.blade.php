<div class="space-y-8 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-slate-300 before:to-transparent">
    @forelse($activities as $index => $activity)
        @php
            $isLast = $limit ? ($index === count($activities) - 1) : ($activities->hasMorePages() ? false : ($index === $activities->count() - 1));
            $isReplyOrNote = str_contains($activity->description, 'Reply') || str_contains($activity->description, 'Internal note');
        @endphp
        
        <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
            <!-- Icon -->
            <div class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-slate-300 group-[.is-active]:bg-emerald-500 text-slate-500 group-[.is-active]:text-emerald-50 shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                <svg class="fill-current" xmlns="http://www.w3.org/2000/svg" width="12" height="10">
                    <path fill-rule="nonzero" d="M10.422 1.257 4.655 7.025 2.553 4.923A.916.916 0 0 0 1.257 6.22l2.75 2.75a.916.916 0 0 0 1.296 0l6.415-6.416a.916.916 0 0 0-1.296-1.296Z" />
                </svg>
            </div>
            
            <!-- Card -->
            <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white dark:bg-gray-800 p-4 rounded border border-slate-200 dark:border-gray-700 shadow">
                <div class="flex items-center justify-between space-x-2 mb-1">
                    <div class="font-bold text-slate-900 dark:text-white">{{ $activity->description }}</div>
                    <time class="font-caveat font-medium text-indigo-500 text-xs">{{ $activity->created_at->diffForHumans() }}</time>
                </div>
                <div class="text-slate-500 dark:text-slate-400 text-sm">
                    <span class="font-medium text-slate-900 dark:text-white">
                        👤 {{ $activity->user?->name ?? 'System' }}
                    </span>
                    
                    @if($activity->old_value || $activity->new_value)
                        <div class="mt-2 pt-2 border-t border-slate-100 dark:border-gray-700">
                            @if($isReplyOrNote && $activity->new_value)
                                <div class="bg-slate-50 dark:bg-gray-900/50 p-3 rounded text-sm text-slate-600 dark:text-slate-300 border-l-4 border-indigo-500 italic">
                                    {!! \Illuminate\Support\Str::limit(strip_tags($activity->new_value), 150) !!}
                                </div>
                            @else
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    @if($activity->old_value)
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded bg-slate-100 dark:bg-gray-700 text-slate-600 dark:text-slate-300">
                                            From: <strong>{{ $activity->old_value }}</strong>
                                        </span>
                                    @endif
                                    
                                    @if($activity->old_value && $activity->new_value)
                                        <span class="text-slate-400">→</span>
                                    @endif
                                    
                                    @if($activity->new_value)
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-900/30">
                                            To: <strong>{{ $activity->new_value }}</strong>
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="flex flex-col items-center justify-center py-12 text-center">
            <div class="w-16 h-16 bg-slate-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">No activity yet</p>
            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">Timeline will appear here as actions are taken</p>
        </div>
    @endforelse
    
    @if(!$limit && method_exists($activities, 'hasPages') && $activities->hasPages())
        <div class="mt-6 pt-6 border-t border-slate-200 dark:border-gray-700">
            {{ $activities->links() }}
        </div>
    @endif
</div>