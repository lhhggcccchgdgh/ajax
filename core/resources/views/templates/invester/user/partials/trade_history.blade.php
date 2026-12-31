@forelse($trades as $trade)
<div class="px-3 py-2">
    <div class="bg-white border-2 @if($trade->status == 1) border-green-100 @elseif($trade->status == 2) border-red-100 @else border-blue-50 @endif rounded-[20px] overflow-hidden shadow-sm relative hover:shadow-md transition-all">
        <div class="p-4 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                {{-- Status Icon --}}
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 
                    @if($trade->status == 1) bg-green-50 border-green-100 
                    @elseif($trade->status == 2) bg-red-50 border-red-100 
                    @else bg-blue-50 border-blue-100 @endif border border-dashed">
                    <i class="fas @if($trade->status == 1) fa-trophy text-green-500 @elseif($trade->status == 2) fa-times-circle text-red-500 @else fa-sync fa-spin text-blue-500 @endif text-base"></i>
                </div>
                
                {{-- Asset Info --}}
                <div class="min-w-0">
                    <h4 class="text-xs font-black text-gray-800 uppercase tracking-tight mb-0.5 truncate">
                        {{ $trade->crypto_currency }} • <span class="@if($trade->type == 'up') text-green-500 @else text-red-500 @endif">{{ $trade->type == 'up' ? 'Call' : 'Put' }}</span>
                    </h4>
                    <div class="flex items-center gap-2">
                        <span class="text-[9px] text-gray-400 font-bold uppercase tracking-tighter">{{ $trade->finish_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>

            {{-- Outcome Info --}}
            <div class="text-right shrink-0">
                <p class="text-sm font-black @if($trade->status == 1) text-green-500 @elseif($trade->status == 2) text-red-500 @else text-blue-500 @endif">
                    {{ $trade->status == 1 ? '+' : ($trade->status == 2 ? '-' : '') }}{{ showAmount($trade->status == 1 ? $trade->profit : $trade->amount) }}
                </p>
                <p class="text-[8px] font-black text-gray-400 uppercase tracking-wider">
                    @if($trade->status == 0) @lang('Running') @elseif($trade->status == 1) @lang('Profit') @else @lang('Loss') @endif
                </p>
            </div>
        </div>
    </div>
</div>
@empty
<div class="text-center py-16 px-6 bg-white">
    <div class="w-16 h-16 bg-pink-50 rounded-full flex items-center justify-center mx-auto mb-4 border-2 border-dashed border-pink-100">
        <i class="fas fa-chart-line text-pink-200 text-2xl"></i>
    </div>
    <h3 class="font-black text-gray-600 mb-1 text-[11px] uppercase tracking-widest">@lang('No Market Activity')</h3>
    <p class="text-[10px] text-gray-400 px-4 leading-relaxed uppercase">@lang('Market records will appear here after your first trade concludes.')</p>
</div>
@endforelse
