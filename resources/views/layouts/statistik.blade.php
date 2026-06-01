@extends('layouts.app')
@section('title', 'Statistik — DoubleTap Agency')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-10">

        {{-- Header --}}
        <div class="mb-10">
            <p class="text-zinc-500 text-sm mb-1">Selamat datang kembali 👋</p>
            <h1 class="text-3xl font-bold text-white">{{ auth()->user()->name }}</h1>
            <p class="text-zinc-400 mt-1 text-sm">Performa media sosial kamu — Juni 2025</p>
        </div>

        {{-- Stat Cards --}}
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-10">
            @foreach($stats as $stat)
                <div class="stat-card bg-zinc-900 border border-zinc-800 hover:border-zinc-700 rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 bg-zinc-800 rounded-xl flex items-center justify-center">
                            @if($stat['icon'] === 'eye')
                                <svg class="w-5 h-5 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            @elseif($stat['icon'] === 'heart')
                                <svg class="w-5 h-5 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            @elseif($stat['icon'] === 'photo')
                                <svg class="w-5 h-5 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            @elseif($stat['icon'] === 'users')
                                <svg class="w-5 h-5 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            @elseif($stat['icon'] === 'chart-bar')
                                <svg class="w-5 h-5 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            @else
                                <svg class="w-5 h-5 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                            @endif
                        </div>
                        <span class="text-xs font-medium px-2 py-1 rounded-lg {{ $stat['up'] ? 'bg-emerald-900/40 text-emerald-400' : 'bg-red-900/40 text-red-400' }}">
                    {{ $stat['up'] ? '▲' : '▼' }} {{ $stat['growth'] }}
                </span>
                    </div>
                    <div class="text-2xl font-bold text-white mb-1">{{ $stat['value'] }}</div>
                    <div class="text-zinc-500 text-xs">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>

        {{-- Grafik Sederhana (pure CSS bar chart) --}}
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 mb-8">
            <h2 class="font-semibold text-white mb-1">Tren Reach Bulanan</h2>
            <p class="text-zinc-500 text-xs mb-6">Jan — Jun 2025</p>
            <div class="flex items-end gap-3 h-32">
                @php $maxReach = max(array_column($bulan, 'reach')); @endphp
                @foreach($bulan as $b)
                    <div class="flex-1 flex flex-col items-center gap-2">
                        <span class="text-zinc-500 text-xs">{{ number_format($b['reach']/1000, 0) }}K</span>
                        <div class="w-full bg-brand-500/80 hover:bg-brand-500 rounded-t-lg transition"
                             style="height: {{ round(($b['reach'] / $maxReach) * 80) }}px;"></div>
                        <span class="text-zinc-500 text-xs">{{ $b['nama'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Tabel Konten --}}
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-hidden">
            <div class="p-6 border-b border-zinc-800">
                <h2 class="font-semibold text-white">Konten Bulan Ini</h2>
                <p class="text-zinc-500 text-xs mt-1">8 konten dipublikasi — Juni 2025</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                    <tr class="border-b border-zinc-800">
                        <th class="text-left text-zinc-500 font-medium px-6 py-3 text-xs uppercase tracking-wide">Tanggal</th>
                        <th class="text-left text-zinc-500 font-medium px-6 py-3 text-xs uppercase tracking-wide">Judul Konten</th>
                        <th class="text-left text-zinc-500 font-medium px-4 py-3 text-xs uppercase tracking-wide hidden md:table-cell">Jenis</th>
                        <th class="text-right text-zinc-500 font-medium px-4 py-3 text-xs uppercase tracking-wide">Reach</th>
                        <th class="text-right text-zinc-500 font-medium px-4 py-3 text-xs uppercase tracking-wide hidden sm:table-cell">Like</th>
                        <th class="text-right text-zinc-500 font-medium px-6 py-3 text-xs uppercase tracking-wide hidden sm:table-cell">Komen</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800/50">
                    @foreach($konten as $k)
                        <tr class="hover:bg-zinc-800/30 transition">
                            <td class="px-6 py-4 text-zinc-500 text-xs whitespace-nowrap">{{ $k['tgl'] }}</td>
                            <td class="px-6 py-4 text-zinc-200 font-medium">{{ $k['judul'] }}</td>
                            <td class="px-4 py-4 hidden md:table-cell">
                                <span class="text-xs bg-zinc-800 text-zinc-400 px-2.5 py-1 rounded-lg">{{ $k['jenis'] }}</span>
                            </td>
                            <td class="px-4 py-4 text-right text-white font-semibold">{{ $k['reach'] }}</td>
                            <td class="px-4 py-4 text-right text-zinc-400 hidden sm:table-cell">{{ $k['like'] }}</td>
                            <td class="px-6 py-4 text-right text-zinc-400 hidden sm:table-cell">{{ $k['komen'] }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Info dummy --}}
        <p class="text-center text-zinc-700 text-xs mt-6">Data statistik diperbarui setiap awal bulan oleh tim DoubleTap Agency.</p>

    </div>
@endsection
