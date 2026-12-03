@extends('layouts.dashboard')
@section('title', 'Virtual Numbers')
@section('page-title', 'Virtual Numbers')
@section('content')

@if(!$enabled)
<div class="flex flex-col items-center justify-center py-24 text-center">
    <div class="w-16 h-16 rounded-2xl bg-slate-700 flex items-center justify-center mb-4">
        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
    </div>
    <h2 class="text-xl font-semibold text-white mb-2">Virtual Numbers Unavailable</h2>
    <p class="text-slate-400 max-w-sm">This feature is currently disabled. Please check back later.</p>
</div>
@elseif(!$configured)
<div class="flex flex-col items-center justify-center py-24 text-center">
    <div class="w-16 h-16 rounded-2xl bg-yellow-900/40 flex items-center justify-center mb-4">
        <svg class="w-8 h-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
    </div>
    <h2 class="text-xl font-semibold text-white mb-2">Setup Required</h2>
    <p class="text-slate-400 max-w-sm">The virtual number API hasn't been configured yet. Please contact support.</p>
</div>
@else

{{-- ── Top bar ────────────────────────────────────────────────────────────── --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-brand/20 flex items-center justify-center">
            <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
        </div>
        <div>
            <div class="flex items-center gap-2">
                <p class="font-bold text-white text-base">Virtual Numbers</p>
                <span class="text-xs font-semibold bg-emerald-500/20 text-emerald-400 px-2 py-0.5 rounded-full border border-emerald-500/30">Server 1</span>
            </div>
            <p class="text-xs text-slate-400">Receive SMS codes for any service worldwide</p>
        </div>
    </div>
    <div class="flex items-center gap-3 bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5">
        <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
        <span class="text-sm text-slate-400">Balance:</span>
        <span class="font-bold text-white" id="wallet-display">₦{{ number_format($wallet->balance, 2) }}</span>
        <a href="{{ route('dashboard.wallet') }}" class="text-xs text-brand hover:underline ml-1">Top up</a>
    </div>
</div>

{{-- ── Tabs ──────────────────────────────────────────────────────────────── --}}
<div class="flex items-center gap-1 border-b border-slate-700 mb-6">
    <button onclick="switchTab('browse')" id="tab-browse"
        class="tab-btn flex items-center gap-2 px-4 py-3 text-sm font-semibold border-b-2 border-brand text-brand transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
        Available Services
    </button>
    <button onclick="switchTab('active')" id="tab-active"
        class="tab-btn flex items-center gap-2 px-4 py-3 text-sm font-semibold border-b-2 border-transparent text-slate-400 hover:text-white transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
        Active Rentals
        @if($activeOrders->count())
        <span id="active-badge" class="bg-brand text-white text-xs rounded-full px-1.5 py-0.5 leading-none">{{ $activeOrders->count() }}</span>
        @endif
    </button>
    <button onclick="switchTab('history')" id="tab-history"
        class="tab-btn flex items-center gap-2 px-4 py-3 text-sm font-semibold border-b-2 border-transparent text-slate-400 hover:text-white transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Rental History
    </button>
</div>

{{-- ═══════════════════════════════════════════════════════════
     TAB: AVAILABLE SERVICES
════════════════════════════════════════════════════════════ --}}
<div id="pane-browse">

    {{-- Filters --}}
    <div class="flex flex-wrap gap-3 mb-5">
        {{-- Server badge --}}
        <div class="flex items-center gap-2 bg-slate-800 border border-slate-700 rounded-xl px-3 py-2">
            <span class="w-2 h-2 rounded-full bg-emerald-400 flex-shrink-0"></span>
            <span class="text-xs font-semibold text-slate-300">Server 1</span>
        </div>

        {{-- Search --}}
        <div class="relative flex-1 min-w-[180px]">
            <svg class="absolute left-3 top-2.5 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input id="svc-search" type="text" placeholder="Search services…" oninput="handleSearchInput()"
                style="font-size:16px"
                class="w-full pl-9 pr-8 py-2 bg-slate-800 border border-slate-700 text-white rounded-xl text-sm focus:outline-none focus:border-brand placeholder-slate-500">
            <button id="svc-search-clear" onclick="clearSearch()" class="hidden absolute right-2.5 top-2.5 text-slate-500 hover:text-white transition-colors" title="Clear search">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Country dropdown --}}
        <div class="relative">
            <select id="country-select" onchange="loadServices()"
                class="appearance-none bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-2 pr-8 text-sm focus:outline-none focus:border-brand">
                <option value="">All Countries</option>
            </select>
            <svg class="pointer-events-none absolute right-2.5 top-2.5 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </div>

        {{-- Sort --}}
        <div class="relative">
            <select id="svc-sort" onchange="applyFilter()"
                class="appearance-none bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-2 pr-8 text-sm focus:outline-none focus:border-brand">
                <option value="name">Sort: A–Z</option>
                <option value="price_asc">Price: Low–High</option>
                <option value="price_desc">Price: High–Low</option>
            </select>
            <svg class="pointer-events-none absolute right-2.5 top-2.5 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </div>

        <span id="svc-count" class="self-center text-xs text-slate-400 whitespace-nowrap"></span>
    </div>

    {{-- Services state --}}
    <div id="svc-state" class="flex flex-col items-center justify-center py-24 bg-slate-800/40 rounded-2xl border border-slate-700">
        <div class="w-10 h-10 border-4 border-brand border-t-transparent rounded-full animate-spin mb-4"></div>
        <p class="text-slate-400 text-sm">Loading services…</p>
    </div>

    {{-- Services grid (populated by JS) --}}
    <div id="svc-grid" class="hidden space-y-6"></div>
</div>

{{-- ═══════════════════════════════════════════════════════════
     TAB: ACTIVE RENTALS
════════════════════════════════════════════════════════════ --}}
<div id="pane-active" class="hidden">
    @if($activeOrders->isEmpty())
    <div class="flex flex-col items-center justify-center py-24 bg-slate-800/40 rounded-2xl border border-slate-700">
        <svg class="w-10 h-10 text-slate-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
        <p class="text-white font-semibold mb-1">No active rentals</p>
        <p class="text-slate-400 text-sm">Order a number from Available Services to get started.</p>
        <button onclick="switchTab('browse')" class="mt-4 px-4 py-2 bg-brand text-white rounded-xl text-sm font-semibold">Browse Services</button>
    </div>
    @else
    <div class="space-y-3" id="active-orders-list">
        @foreach($activeOrders as $order)
        <div id="active-card-{{ $order->id }}"
            class="bg-slate-800 border border-slate-700 rounded-2xl p-4 flex flex-col gap-3">

            {{-- Service header --}}
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse flex-shrink-0"></span>
                <p class="font-bold text-white capitalize truncate">{{ $order->service }}</p>
                @if($order->country)
                <span class="text-xs text-slate-400 uppercase flex-shrink-0">({{ $order->country }})</span>
                @endif
                <span class="ml-auto text-xs text-slate-500 flex-shrink-0">₦{{ number_format($order->cost, 2) }}</span>
            </div>

            {{-- Phone number row with copy --}}
            <div class="flex items-center gap-2 bg-slate-700/40 rounded-xl px-3 py-2.5">
                <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                <span class="font-mono text-base text-brand flex-1 select-all min-w-0 truncate" id="phone-{{ $order->id }}">{{ $order->phone_number ?? 'Assigning…' }}</span>
                <button onclick="copyText('phone-{{ $order->id }}', this)" title="Copy number"
                    class="flex-shrink-0 p-1.5 rounded-lg text-slate-400 hover:text-brand hover:bg-brand/10 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                </button>
            </div>

            {{-- SMS code row with copy --}}
            <div class="flex items-center gap-2 bg-slate-700/40 rounded-xl px-3 py-2.5">
                <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                <div class="flex-1 min-w-0">
                    <p class="text-xs text-slate-400 leading-none mb-0.5">SMS Code</p>
                    <p id="sms-code-{{ $order->id }}" class="font-mono font-bold text-lg text-green-400 tracking-widest leading-tight">{{ $order->sms_code ?? '—' }}</p>
                </div>
                <button onclick="copyText('sms-code-{{ $order->id }}', this)" title="Copy code"
                    class="flex-shrink-0 p-1.5 rounded-lg text-slate-400 hover:text-green-400 hover:bg-green-400/10 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                </button>
            </div>

            {{-- Status row --}}
            <div class="flex items-center justify-between">
                <p id="poll-status-{{ $order->id }}" class="text-xs text-slate-500">Auto-checking…</p>
                <p class="text-xs text-slate-600">{{ $order->created_at->diffForHumans() }}</p>
            </div>

            {{-- Action buttons --}}
            <div class="flex gap-2">
                <button onclick="checkSmsOnce({{ $order->id }}, this)"
                    class="flex-1 flex items-center justify-center gap-1.5 px-3 py-2 bg-brand/10 hover:bg-brand/20 text-brand border border-brand/30 rounded-xl text-sm font-semibold transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Check Now
                </button>
                <form method="POST" action="{{ route('dashboard.virtual-numbers.cancel', $order->id) }}"
                    onsubmit="return confirm('Cancel this rental?')" class="flex-1">
                    @csrf @method('DELETE')
                    <button type="submit"
                        data-created-at="{{ $order->created_at->timestamp }}"
                        disabled
                        class="cancel-countdown-btn w-full flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold transition-colors">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span class="cancel-btn-text">Cancel (<span class="cancel-countdown">2:00</span>)</span>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    <p class="text-xs text-slate-500 text-center mt-4">SMS codes are checked automatically every 5 seconds.</p>

    {{-- ── No-code tips ──────────────────────────────────────────────────── --}}
    <div class="mt-5 bg-slate-800/60 border border-slate-700 rounded-2xl p-4">
        <button onclick="this.nextElementSibling.classList.toggle('hidden');this.querySelector('svg').classList.toggle('rotate-180')"
                class="w-full flex items-center gap-2 text-left group">
            <span class="flex-shrink-0 w-6 h-6 rounded-full bg-yellow-500/15 flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
            </span>
            <span class="text-sm font-semibold text-yellow-400 flex-1">What to do if no code is delivered?</span>
            <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <ul class="hidden mt-3 space-y-2.5 text-sm text-slate-300">
            <li class="flex items-start gap-2.5">
                <span class="flex-shrink-0 w-5 h-5 mt-0.5 rounded-full bg-brand/15 flex items-center justify-center text-brand text-xs font-bold">1</span>
                <span><span class="font-medium text-white">Change the number</span> — cancel this rental and order a new one.</span>
            </li>
            <li class="flex items-start gap-2.5">
                <span class="flex-shrink-0 w-5 h-5 mt-0.5 rounded-full bg-brand/15 flex items-center justify-center text-brand text-xs font-bold">2</span>
                <span><span class="font-medium text-white">Use a high-quality VPN / Proxy</span> — many services block registrations from datacenter IPs.</span>
            </li>
            <li class="flex items-start gap-2.5">
                <span class="flex-shrink-0 w-5 h-5 mt-0.5 rounded-full bg-brand/15 flex items-center justify-center text-brand text-xs font-bold">3</span>
                <span><span class="font-medium text-white">Match VPN country to the number's country</span> — a mismatch is a common reason codes are blocked.</span>
            </li>
            <li class="flex items-start gap-2.5">
                <span class="flex-shrink-0 w-5 h-5 mt-0.5 rounded-full bg-brand/15 flex items-center justify-center text-brand text-xs font-bold">4</span>
                <span><span class="font-medium text-white">Pick a high-delivery country</span> — refer to the <span class="text-brand">Top 10 countries by SMS delivery rate</span> when choosing your number's country.</span>
            </li>
            <li class="flex items-start gap-2.5">
                <span class="flex-shrink-0 w-5 h-5 mt-0.5 rounded-full bg-brand/15 flex items-center justify-center text-brand text-xs font-bold">5</span>
                <span><span class="font-medium text-white">Use an anti-detect browser</span> — when registering manually, many services fingerprint your browser to spot non-unique users.</span>
            </li>
            <li class="flex items-start gap-2.5">
                <span class="flex-shrink-0 w-5 h-5 mt-0.5 rounded-full bg-brand/15 flex items-center justify-center text-brand text-xs font-bold">6</span>
                <span><span class="font-medium text-white">Use a mobile app or emulator</span> — some services (e.g., Telegram) require registration via a mobile app or Android emulator, not a browser.</span>
            </li>
        </ul>
    </div>
    @endif
</div>

{{-- ═══════════════════════════════════════════════════════════
     TAB: RENTAL HISTORY
════════════════════════════════════════════════════════════ --}}
<div id="pane-history" class="hidden">
    @if($historyOrders->isEmpty())
    <div class="flex flex-col items-center justify-center py-24 bg-slate-800/40 rounded-2xl border border-slate-700">
        <svg class="w-10 h-10 text-slate-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p class="text-slate-400 text-sm">No rental history yet.</p>
    </div>
    @else
    <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-slate-700 text-left">
                    <th class="px-5 py-3 text-xs text-slate-400 font-medium">Service</th>
                    <th class="px-5 py-3 text-xs text-slate-400 font-medium">Number</th>
                    <th class="px-5 py-3 text-xs text-slate-400 font-medium">SMS Code</th>
                    <th class="px-5 py-3 text-xs text-slate-400 font-medium">Cost</th>
                    <th class="px-5 py-3 text-xs text-slate-400 font-medium">Status</th>
                    <th class="px-5 py-3 text-xs text-slate-400 font-medium">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/50">
                @foreach($historyOrders as $order)
                <tr class="hover:bg-slate-700/30 transition-colors">
                    <td class="px-5 py-3">
                        <p class="font-medium text-white capitalize">{{ $order->service }}</p>
                        @if($order->country)<p class="text-xs text-slate-500 uppercase">{{ $order->country }}</p>@endif
                    </td>
                    <td class="px-5 py-3 font-mono text-sm text-slate-300">{{ $order->phone_number ?? '—' }}</td>
                    <td class="px-5 py-3 font-mono font-bold text-green-400">{{ $order->sms_code ?? '—' }}</td>
                    <td class="px-5 py-3 text-white">₦{{ number_format($order->cost, 2) }}</td>
                    <td class="px-5 py-3">
                        @php $badge = match($order->status) {
                            'completed' => 'bg-green-900/50 text-green-300 border-green-700/50',
                            'cancelled' => 'bg-slate-700/50 text-slate-400 border-slate-600',
                            default     => 'bg-yellow-900/50 text-yellow-300 border-yellow-700/50',
                        }; @endphp
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs border {{ $badge }}">{{ ucfirst($order->status) }}</span>
                    </td>
                    <td class="px-5 py-3 text-xs text-slate-400">{{ $order->created_at->format('M d, H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- ═══════════════════════════════════════════════════════════
     CONFIRMATION MODAL
════════════════════════════════════════════════════════════ --}}
<div id="rent-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeModal()"></div>
    <div class="relative w-full max-w-sm bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl p-6 z-10">
        <button onclick="closeModal()" class="absolute top-4 right-4 text-slate-400 hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-brand/20 flex items-center justify-center">
                <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            </div>
            <div>
                <p class="font-bold text-white text-base">Rent a Number</p>
                <p class="text-xs text-slate-400">Confirm your order below</p>
            </div>
        </div>

        <div class="bg-slate-800 rounded-xl p-4 mb-5 space-y-2.5">
            <div class="flex justify-between items-center">
                <span class="text-sm text-slate-400">Service</span>
                <span id="modal-svc-name" class="text-sm font-semibold text-white text-right max-w-[180px]"></span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-slate-400">Country</span>
                <span id="modal-country" class="text-sm text-white"></span>
            </div>
            <div class="border-t border-slate-700 pt-2.5 flex justify-between items-center">
                <span class="text-sm text-slate-400">Cost</span>
                <span id="modal-price" class="text-lg font-bold text-white"></span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-slate-400">Your balance</span>
                <span id="modal-balance" class="text-sm font-semibold text-green-400"></span>
            </div>
        </div>

        <p id="modal-warn" class="hidden text-xs text-red-400 bg-red-900/20 border border-red-700/30 rounded-lg p-2 mb-4">
            ⚠️ Insufficient balance. Please top up your wallet first.
        </p>

        <form method="POST" action="{{ route('dashboard.virtual-numbers.order') }}" id="rent-form">
            @csrf
            <input type="hidden" name="provider"     id="f-provider">
            <input type="hidden" name="server"       id="f-server">
            <input type="hidden" name="service_id"   id="f-service-id">
            <input type="hidden" name="country"      id="f-country">
            <input type="hidden" name="price"        id="f-price">
            <input type="hidden" name="service_name" id="f-svc-name">

            <button type="submit" id="rent-confirm-btn"
                class="w-full py-3 rounded-xl font-bold text-white text-sm flex items-center justify-center gap-2 transition-all"
                style="background: linear-gradient(135deg, #3b82f6, #8b5cf6)">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Rent Number
            </button>
        </form>

        <p class="text-xs text-slate-500 text-center mt-3">Valid for ~20 min to receive one SMS code</p>
    </div>
</div>

@endif

<style>
.service-card { transition: transform 0.15s, box-shadow 0.15s; }
.service-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.3); }
.rent-btn {
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    transition: opacity 0.15s, transform 0.1s;
}
.rent-btn:hover { opacity: 0.9; transform: scale(1.02); }
.rent-btn:active { transform: scale(0.98); }

/* Cancel countdown button */
.cancel-countdown-btn:disabled {
    background: rgba(51, 65, 85, 0.4);
    color: rgb(100, 116, 139);
    border: 1px solid rgba(71, 85, 105, 0.3);
    cursor: not-allowed;
    opacity: 1;
}
.cancel-countdown-btn:not(:disabled) {
    background: rgba(127, 29, 29, 0.2);
    color: rgb(248, 113, 113);
    border: 1px solid rgba(185, 28, 28, 0.3);
    cursor: pointer;
}
.cancel-countdown-btn:not(:disabled):hover {
    background: rgba(127, 29, 29, 0.4);
}
</style>

<script>
// ── State ─────────────────────────────────────────────────────────────────────
const COUNTRIES_URL     = '/dashboard/virtual-numbers/api/countries';
const SERVICES_URL      = '/dashboard/virtual-numbers/api/services';
let currentServer    = 'grizzlysms';
let currentProvider  = 'grizzlysms';
const USD_TO_NGN     = {{ $usdToNgn }};
let allServices      = [];
let walletBalance    = {{ $wallet->balance }};
let pollInterval     = null;
let countriesCache   = {};  // code → { name, flag }
const COMM_TYPE      = '{{ $commissionType }}';
const COMM_VALUE     = {{ $commissionValue }};
const XMAS_OFF = {{ \App\Models\Setting::christmasDiscountPercent() }};

// ── Social-media service keywords ─────────────────────────────────────────────
const SOCIAL_MEDIA_KEYWORDS = [
    'whatsapp','telegram','tiktok','instagram','facebook','twitter','snapchat',
    'discord','viber','wechat','signal','youtube','linkedin','pinterest',
    'threads','reddit','twitch','skype','imo','line','zalo','clubhouse',
    'tumblr','kik','vk','weibo','hike','bigo','likee','kwai','shein',
    'x.com','messenger','fbmessenger'
];
function isSocialMedia(name) {
    const n = (name || '').toLowerCase();
    return SOCIAL_MEDIA_KEYWORDS.some(k => n.includes(k));
}
function isWhatsApp(name) {
    return (name || '').toLowerCase().includes('whatsapp');
}

// ── Tab switching ─────────────────────────────────────────────────────────────
function switchTab(tab) {
    ['browse','active','history'].forEach(t => {
        document.getElementById('pane-' + t)?.classList.add('hidden');
        const btn = document.getElementById('tab-' + t);
        if (btn) {
            btn.classList.remove('border-brand','text-brand');
            btn.classList.add('border-transparent','text-slate-400');
        }
    });
    document.getElementById('pane-' + tab)?.classList.remove('hidden');
    const active = document.getElementById('tab-' + tab);
    if (active) {
        active.classList.add('border-brand','text-brand');
        active.classList.remove('border-transparent','text-slate-400');
    }

    if (tab === 'active') startPolling();
    else stopPolling();
}

// Server 1 is always GrizzlySMS — no switching needed

// ── Load countries ────────────────────────────────────────────────────────────
async function loadCountries() {
    showState('loading');
    try {
        const url  = COUNTRIES_URL + '?server=' + currentServer + '&provider=' + currentProvider;
        const res  = await fetch(url, {
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) { showState('error', 'API error (' + res.status + ').'); return; }
        const data = await res.json();

        if (data.success && data.data?.length) {
            const sel = document.getElementById('country-select');
            sel.innerHTML = '<option value="">— All Countries —</option>';

            // GrizzlySMS: [{code, name, iso}]
            data.data.forEach(c => {
                const code = String(c.code);
                countriesCache[code] = { name: c.name, iso: c.iso || '' };
                const opt  = document.createElement('option');
                opt.value  = code;
                opt.textContent = c.name;
                sel.appendChild(opt);
            });

            // Auto-load all services immediately (no country filter)
            loadServices('');
        } else {
            showState('empty', data.message || 'No countries returned.');
        }
    } catch(e) {
        console.error('Countries error:', e);
        showState('error', 'Could not load countries. Check your connection.');
    }
}

// Extract 2-letter ISO code from flagcdn URL e.g. "https://flagcdn.com/w80/ao.png" → "ao"
function flagFromUrl(url) {
    if (!url) return '';
    const m = url.match(/\/([a-z]{2})\.png$/);
    return m ? m[1] : '';
}

// Generate flag emoji from 2-letter ISO code
function flagEmoji(iso) {
    if (!iso || iso.length !== 2) return '🌍';
    return iso.toUpperCase().split('').map(c =>
        String.fromCodePoint(c.charCodeAt(0) - 65 + 0x1F1E6)
    ).join('');
}

// ── Search helpers ────────────────────────────────────────────────────────────
let searchDebounceTimer = null;

function handleSearchInput() {
    const q        = document.getElementById('svc-search').value;
    const clearBtn = document.getElementById('svc-search-clear');
    clearBtn.classList.toggle('hidden', q.length === 0);

    // If services aren't loaded yet and user is typing, auto-load (no country filter)
    if (allServices.length === 0 && q.length >= 2) {
        clearTimeout(searchDebounceTimer);
        searchDebounceTimer = setTimeout(() => loadServices(), 400);
        return;
    }
    applyFilter();
}

function clearSearch() {
    const input    = document.getElementById('svc-search');
    const clearBtn = document.getElementById('svc-search-clear');
    input.value    = '';
    clearBtn.classList.add('hidden');
    applyFilter();
    input.focus();
}

// ── USA ↔ Canada cross-listing helpers ────────────────────────────────────────
function isUSA(name) {
    const n = (name || '').toLowerCase();
    return n.includes('usa') || n.includes('united states') || n === 'us';
}
function isCanada(name) {
    const n = (name || '').toLowerCase();
    return n.includes('canada') || n === 'ca';
}
function findCountryCodeByPredicate(predicate) {
    return Object.entries(countriesCache).find(([code, info]) => predicate(info.name))?.[0] || null;
}

// ── Load services ─────────────────────────────────────────────────────────────
async function loadServices() {
    showState('loading');

    const country      = document.getElementById('country-select').value;
    const selectedName = country ? (countriesCache[country]?.name || '') : '';
    const displayLabel = country ? selectedName : 'All Countries';
    const usaSelected  = country && isUSA(selectedName);

    async function fetchForCode(code) {
        let url = SERVICES_URL + '?server=' + currentServer + '&provider=' + currentProvider;
        if (code) url += '&country=' + encodeURIComponent(code);
        const res = await fetch(url, {
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) return null;
        return await res.json();
    }

    function mapServices(data, label, code) {
        return (data?.success && Array.isArray(data.data)) ? data.data.map(s => {
            // When fetched without a country, API returns best_country_code
            const bestCode = s.best_country_code ? String(s.best_country_code) : code;
            const bestName = s.best_country_name
                || (bestCode && countriesCache[bestCode]?.name)
                || label
                || 'International';
            return {
                serviceId:   String(s.serviceId ?? ''),
                name:        s.name ?? '',
                apiPrice:    parseFloat(s.cost_ngn ?? 0),
                count:       parseInt(s.count ?? 0, 10),
                country:     bestName,
                countryCode: bestCode,
                _provider:   currentProvider,
            };
        }) : [];
    }

    try {
        let primaryData = await fetchForCode(country);
        if (!primaryData) { showState('error', 'API error.'); return; }

        let services = mapServices(primaryData, displayLabel, country || '');

        if (usaSelected) {
            // For USA: keep all USA services AND add Canada's WhatsApp as a fallback
            // (Canada numbers work for US WhatsApp verification)
            try {
                const canadaCode = findCountryCodeByPredicate(isCanada);
                if (canadaCode && canadaCode !== country) {
                    const canadaData     = await fetchForCode(canadaCode);
                    const canadaAll      = mapServices(canadaData, displayLabel, country || '');
                    const canadaWhatsApp = canadaAll.filter(s => isWhatsApp(s.name));
                    const existingIds    = new Set(services.map(s => s.serviceId));
                    // Add Canada WhatsApp variants not already in USA list
                    canadaWhatsApp.forEach(s => {
                        if (!existingIds.has(s.serviceId)) {
                            services.push(s);
                            existingIds.add(s.serviceId);
                        }
                    });
                }
            } catch(e) { /* ignore */ }

        } else if (country && isCanada(selectedName)) {
            // Canada selected: also merge all USA services
            try {
                const usaCode = findCountryCodeByPredicate(isUSA);
                if (usaCode && usaCode !== country) {
                    const usaData       = await fetchForCode(usaCode);
                    const usaAll        = mapServices(usaData, displayLabel, country || '');
                    const existingIds   = new Set(services.map(s => s.serviceId));
                    usaAll.forEach(s => {
                        if (!existingIds.has(s.serviceId)) {
                            services.push(s);
                            existingIds.add(s.serviceId);
                        }
                    });
                }
            } catch(e) { /* ignore */ }
        }

        if (services.length) {
            allServices = services;
            applyFilter();
        } else {
            allServices = [];
            showState('empty', primaryData.message || 'No services available for this selection.');
        }
    } catch(e) {
        console.error('Services error:', e);
        showState('error', 'Could not load services. Please try again.');
    }
}

// ── Filter + render ───────────────────────────────────────────────────────────
function applyFilter() {
    const q       = document.getElementById('svc-search').value.toLowerCase().trim();
    const sort    = document.getElementById('svc-sort').value;
    const country = document.getElementById('country-select').value;

    let list = allServices.filter(s => {
        if (!q) return true;
        const name = (s.name ?? '').toLowerCase();
        const c    = (s.country ?? '').toLowerCase();
        return name.includes(q) || c.includes(q);
    });

    if (sort === 'price_asc')  list.sort((a,b) => (a.apiPrice||0) - (b.apiPrice||0));
    if (sort === 'price_desc') list.sort((a,b) => (b.apiPrice||0) - (a.apiPrice||0));
    if (sort === 'name')       list.sort((a,b) => (a.name||'').localeCompare(b.name||''));

    renderServices(list);
}

function renderServices(list) {
    const grid  = document.getElementById('svc-grid');
    const state = document.getElementById('svc-state');
    const count = document.getElementById('svc-count');

    if (!list.length) {
        grid.classList.add('hidden');
        state.classList.remove('hidden');
        state.innerHTML = `
            <svg class="w-10 h-10 text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <p class="text-slate-400 text-sm">No services match your search.</p>`;
        count.textContent = '';
        return;
    }

    state.classList.add('hidden');
    grid.classList.remove('hidden');
    count.textContent = list.length + ' service' + (list.length !== 1 ? 's' : '');

    // Group by country
    const grouped = {};
    list.forEach(s => {
        const key = s.country || 'Unknown';
        if (!grouped[key]) grouped[key] = { countryCode: s.countryCode, services: [] };
        grouped[key].services.push(s);
    });

    grid.innerHTML = Object.entries(grouped).map(([country, g]) => {
        const code  = g.countryCode;
        const info  = countriesCache[code] || {};
        const emoji = info.iso ? flagEmoji(info.iso) : '🌍';
        const rows  = g.services.map(s => buildCard(s, country, emoji)).join('');
        return `
        <div class="mb-2">
            <div class="flex items-center gap-2 mb-2 px-1">
                <span class="text-base">${emoji}</span>
                <h3 class="font-semibold text-slate-300 text-sm">${escHtml(country)}</h3>
                <span class="text-[11px] bg-slate-700/60 text-slate-400 px-2 py-0.5 rounded-full">${g.services.length}</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                ${rows}
            </div>
        </div>`;
    }).join('');
}

// Deterministic avatar color from service id
const AVATAR_COLORS = [
    '#6366f1','#8b5cf6','#ec4899','#f59e0b',
    '#10b981','#3b82f6','#ef4444','#14b8a6',
    '#f97316','#06b6d4','#a855f7','#84cc16',
];
function avatarColor(str) {
    const h = (str || '').split('').reduce((a,c) => a + c.charCodeAt(0), 0);
    return AVATAR_COLORS[h % AVATAR_COLORS.length];
}

function buildCard(s, countryName, emoji) {
    const id         = s.serviceId ?? '';
    const name       = s.name ?? id;
    const apiPrice   = parseFloat(s.apiPrice ?? 0);
    const commission = calcCommission(apiPrice);
    const total      = Math.round((apiPrice + commission) * (1 - XMAS_OFF / 100) * 100) / 100;
    const country    = s.country ?? countryName;
    const code       = s.countryCode ?? '';
    const stock      = parseInt(s.count ?? 0, 10);
    const color      = avatarColor(id);
    const initial    = (name[0] || '?').toUpperCase();
    const priceStr   = total > 0
        ? '₦' + total.toLocaleString('en-NG', {minimumFractionDigits: 0, maximumFractionDigits: 0})
        : 'Free';

    // Stock pill: green if plenty, yellow if low, red if critical
    const stockColor = stock > 100 ? 'text-emerald-400 bg-emerald-400/10'
                     : stock > 10  ? 'text-yellow-400 bg-yellow-400/10'
                     : stock > 0   ? 'text-red-400 bg-red-400/10'
                     : 'text-slate-500 bg-slate-700/40';
    const stockLabel = stock > 0 ? stock.toLocaleString() + ' pcs' : 'Check live';

    return `
    <div class="service-card group flex items-center gap-3 bg-[#0d1526] border border-slate-700/40 rounded-xl px-4 py-3 hover:border-brand/50 hover:bg-[#111d35] transition-all cursor-default">

        <!-- Avatar -->
        <div class="flex-shrink-0 w-9 h-9 rounded-lg flex items-center justify-center text-white font-bold text-sm select-none" style="background:${color}20;color:${color};border:1.5px solid ${color}40">
            ${initial}
        </div>

        <!-- Info -->
        <div class="flex-1 min-w-0">
            <p class="font-semibold text-white text-[13px] truncate leading-tight">${escHtml(name)}</p>
            <div class="flex items-center gap-1.5 mt-0.5 flex-wrap">
                <span class="text-xs">${emoji}</span>
                <span class="text-[11px] text-slate-400 truncate max-w-[90px]">${escHtml(country)}</span>
                <span class="text-slate-700 text-[10px]">·</span>
                <span class="text-[11px] font-medium px-1.5 py-px rounded-full ${stockColor}">${stockLabel}</span>
            </div>
        </div>

        <!-- Price + Button -->
        <div class="flex-shrink-0 flex flex-col items-end gap-1.5">
            <span class="flex items-center gap-1">${XMAS_OFF > 0 && total > 0 ? `<span class="text-[11px] text-slate-500 line-through tabular-nums">₦${(apiPrice + commission).toLocaleString('en-NG',{maximumFractionDigits:0})}</span><span class="text-[10px] font-bold text-white bg-red-600 rounded px-1">-${XMAS_OFF}%</span>` : ''}<span class="text-brand font-bold text-sm tabular-nums">${priceStr}</span></span>
            <button onclick="openModalFromData(this)"
                data-id="${escHtml(id)}"
                data-name="${escHtml(name)}"
                data-price="${apiPrice}"
                data-country="${escHtml(country)}"
                data-code="${escHtml(code)}"
                class="rent-btn text-white text-[11px] font-bold px-3 py-1 rounded-lg flex items-center gap-1 whitespace-nowrap">
                Buy
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>

    </div>`;
}

function escHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ── State placeholder ─────────────────────────────────────────────────────────
function showState(type, msg) {
    const grid  = document.getElementById('svc-grid');
    const state = document.getElementById('svc-state');
    grid.classList.add('hidden');
    state.classList.remove('hidden');
    document.getElementById('svc-count').textContent = '';

    if (type === 'loading') {
        state.innerHTML = `<div class="w-10 h-10 border-4 border-brand border-t-transparent rounded-full animate-spin mb-4"></div><p class="text-slate-400 text-sm">Loading services…</p>`;
    } else if (type === 'empty') {
        state.innerHTML = `<svg class="w-10 h-10 text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><p class="text-slate-400 text-sm">${escHtml(msg||'No services available.')}</p><button onclick="loadServices()" class="mt-3 text-xs text-brand hover:underline">Retry</button>`;
    } else {
        state.innerHTML = `<svg class="w-10 h-10 text-red-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg><p class="text-red-400 text-sm">${escHtml(msg||'Error loading services.')}</p><button onclick="loadServices()" class="mt-3 text-xs text-brand hover:underline">Retry</button>`;
    }
}

// ── Confirmation modal ────────────────────────────────────────────────────────
function openModalFromData(btn) {
    openModal(btn.dataset.id, btn.dataset.name, parseFloat(btn.dataset.price), btn.dataset.country, btn.dataset.code);
}

function calcCommission(price) {
    if (COMM_VALUE <= 0) return 0;
    return COMM_TYPE === 'percent' ? Math.round(price * COMM_VALUE / 100 * 100) / 100 : COMM_VALUE;
}

function openModal(serviceId, serviceName, price, country, countryCode) {
    const commission = calcCommission(price);
    const total      = Math.round((price + commission) * (1 - XMAS_OFF / 100) * 100) / 100;

    document.getElementById('modal-svc-name').textContent = serviceName;
    document.getElementById('modal-country').textContent  = country;

    const priceEl = document.getElementById('modal-price');
    priceEl.innerHTML = total > 0 ? (XMAS_OFF > 0 ? '<span class="text-sm text-slate-500 line-through font-normal mr-2">₦' + (price + commission).toLocaleString('en-NG', { minimumFractionDigits: 2 }) + '</span>' : '') + '₦' + total.toLocaleString('en-NG', { minimumFractionDigits: 2 }) + (XMAS_OFF > 0 ? ' <span class="text-[10px] font-bold text-white bg-red-600 rounded px-1 align-middle">-' + XMAS_OFF + '%</span>' : '') : 'Free';

    document.getElementById('modal-balance').textContent  = '₦' + walletBalance.toLocaleString('en-NG', { minimumFractionDigits: 2 });

    const warn = document.getElementById('modal-warn');
    const btn  = document.getElementById('rent-confirm-btn');
    if (total > walletBalance) {
        warn.classList.remove('hidden');
        btn.disabled = true;
        btn.classList.add('opacity-50','cursor-not-allowed');
    } else {
        warn.classList.add('hidden');
        btn.disabled = false;
        btn.classList.remove('opacity-50','cursor-not-allowed');
    }

    document.getElementById('f-provider').value   = currentProvider;
    // grizzlysms, herosms and fivesim use their own servers — pass 'server2' as a neutral fallback
    document.getElementById('f-server').value     = (currentProvider === 'herosms' || currentProvider === 'fivesim' || currentProvider === 'grizzlysms') ? 'server2' : currentServer;
    document.getElementById('f-service-id').value = serviceId;
    document.getElementById('f-country').value    = countryCode;
    document.getElementById('f-price').value      = price;
    document.getElementById('f-svc-name').value   = serviceName;

    const modal = document.getElementById('rent-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    const modal = document.getElementById('rent-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

document.getElementById('rent-form')?.addEventListener('submit', function () {
    const btn = document.getElementById('rent-confirm-btn');
    btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg> Processing…';
    btn.disabled = true;
});

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

// ── SMS polling ───────────────────────────────────────────────────────────────
const activeOrderIds = [{{ $activeOrders->pluck('id')->join(', ') }}];

async function checkSmsOnce(orderId, btn) {
    const orig = btn?.innerHTML;
    if (btn) { btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg> Checking…'; btn.disabled = true; }
    try {
        const res  = await fetch(`/dashboard/virtual-numbers/${orderId}/sms`, {
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if (data.success) {
            const codeEl   = document.getElementById('sms-code-' + orderId);
            const statusEl = document.getElementById('poll-status-' + orderId);
            if (data.sms_code && codeEl) {
                codeEl.textContent = data.sms_code;
                codeEl.classList.add('animate-pulse');
                setTimeout(() => codeEl.classList.remove('animate-pulse'), 3000);
            }
            if (statusEl) {
                statusEl.textContent = data.sms_code ? '✓ Code received!' : 'Waiting for SMS…';
            }
            if (data.status === 'completed' || data.status === 'cancelled') {
                const card = document.getElementById('active-card-' + orderId);
                if (card) {
                    card.classList.add('opacity-50');
                    setTimeout(() => { card.remove(); updateActiveBadge(); }, 2000);
                }
            }
        }
    } catch(e) { console.error('SMS check error:', e); }
    finally {
        if (btn) { setTimeout(() => { btn.innerHTML = orig; btn.disabled = false; }, 3000); }
    }
}

function startPolling() {
    if (pollInterval || !activeOrderIds.length) return;
    // Run once immediately then every 5s
    activeOrderIds.forEach(id => checkSmsOnce(id, null));
    pollInterval = setInterval(() => {
        activeOrderIds.forEach(id => checkSmsOnce(id, null));
    }, 5000);
}

function stopPolling() {
    if (pollInterval) { clearInterval(pollInterval); pollInterval = null; }
}

function copyText(elementId, btn) {
    const el = document.getElementById(elementId);
    if (!el) return;
    const text = el.textContent.trim();
    if (text === '—' || text === 'Assigning…' || !text) return;
    const orig      = btn.innerHTML;
    const checkIcon = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
    function markDone() { btn.innerHTML = checkIcon; setTimeout(() => { btn.innerHTML = orig; }, 2000); }
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(markDone).catch(() => fallbackCopyText(text, markDone));
    } else {
        fallbackCopyText(text, markDone);
    }
}
function fallbackCopyText(text, cb) {
    const ta = document.createElement('textarea');
    ta.value = text; ta.style.cssText = 'position:fixed;top:0;left:0;opacity:0;pointer-events:none;';
    document.body.appendChild(ta); ta.focus(); ta.select();
    try { document.execCommand('copy'); if (cb) cb(); } catch(e) {}
    document.body.removeChild(ta);
}

function updateActiveBadge() {
    const remaining = document.querySelectorAll('#active-orders-list > [id^="active-card-"]').length;
    const badge = document.getElementById('active-badge');
    if (badge) badge.textContent = remaining;
}

// ── Cancel countdown ──────────────────────────────────────────────────────────
function initCancelCountdowns() {
    const WAIT_MS = 2 * 60 * 1000; // 2 minutes
    document.querySelectorAll('.cancel-countdown-btn[data-created-at]').forEach(btn => {
        if (btn.dataset.countdownStarted) return;
        btn.dataset.countdownStarted = '1';

        const createdAt = parseInt(btn.dataset.createdAt) * 1000;

        function tick() {
            const remaining = Math.max(0, WAIT_MS - (Date.now() - createdAt));
            const totalSecs = Math.ceil(remaining / 1000);
            const mins = Math.floor(totalSecs / 60);
            const secs = totalSecs % 60;

            const countdownEl = btn.querySelector('.cancel-countdown');
            const labelEl     = btn.querySelector('.cancel-btn-text');

            if (remaining <= 0) {
                btn.disabled = false;
                if (labelEl) labelEl.innerHTML = 'Cancel';
                return;
            }

            if (countdownEl) {
                countdownEl.textContent = mins + ':' + String(secs).padStart(2, '0');
            }
            setTimeout(tick, 1000);
        }
        tick();
    });
}

// ── Init ──────────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    loadCountries();
    initCancelCountdowns();

    // Auto-go to active tab if there are active orders and we just ordered
    @if(session('success') && $activeOrders->count())
    setTimeout(() => switchTab('active'), 300);
    @endif
});
</script>
@endsection
