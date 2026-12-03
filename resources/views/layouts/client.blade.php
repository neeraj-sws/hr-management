<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php($user = auth()->user())
    <title>{{ $title ?? 'Client portal' }} · {{ $user->client?->name }}</title>
    @include('partials.favicon')
    <link rel="stylesheet" href="{{ asset('css/sws.css') }}?v={{ filemtime(public_path('css/sws.css')) }}">
    @livewireStyles
    <style>
        .portal-top{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:12px 22px;background:#1f3a5f;color:#fff;flex-wrap:wrap}
        .portal-top .nav{display:inline-flex;align-items:center;gap:6px;flex-wrap:wrap}
        .portal-top a{color:#fff;text-decoration:none;opacity:.85;font-weight:600;display:inline-flex;align-items:center;gap:9px;padding:9px 14px;border-radius:10px}.portal-top a svg{width:20px;height:20px}
        .portal-top a.on{opacity:1;background:rgba(255,255,255,.14);box-shadow:inset 0 -3px 0 #6f9bff}.portal-top a:hover{opacity:1}
        .portal-top .who{font-size:14px;opacity:.95;display:inline-flex;align-items:center;gap:12px}.portal-top .who svg{width:18px;height:18px}
        .portal-top button{background:transparent;border:1px solid rgba(255,255,255,.5);color:#fff;border-radius:10px;padding:8px 14px;cursor:pointer;display:inline-flex;align-items:center;gap:8px;font:inherit;font-weight:600}.portal-top button svg{width:17px;height:17px}
        .portal-main{max-width:1400px;margin:0 auto;padding:45px 16px}
    </style>
</head>
<body>
    <header class="portal-top">
        <div style="display:flex;align-items:center;gap:26px;flex-wrap:wrap"><strong style="font-size:17px">{{ $user->client?->name }} · Client Portal</strong>
            <nav class="nav">
                <a href="{{ route('client.dashboard') }}" @class(['on' => request()->routeIs('client.dashboard')])><x-icon name="home" />Dashboard</a>
                <a href="{{ route('client.tasks') }}" @class(['on' => request()->routeIs('client.tasks')])><x-icon name="check-square" />Tasks</a>
                <a href="{{ route('client.timesheet') }}" @class(['on' => request()->routeIs('client.timesheet')])><x-icon name="clock" />Timesheet</a>
                <a href="{{ route('client.invoices') }}" @class(['on' => request()->routeIs('client.invoices')])><x-icon name="file" />Invoices</a>
            </nav></div>
        <div class="who">@php($tel = $user->client?->phone ?: $user->name)<span style="display:inline-flex;align-items:center;gap:8px">@if(preg_match('/^[+\d][\d\s()-]{6,}$/', (string) $tel))<x-icon name="phone" />@endif{{ $tel }}</span> <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf <button type="submit"><x-icon name="logout" />Log out</button></form></div>
    </header>
    <main class="portal-main">{{ $slot }}</main>
    <div class="toasts" x-data="{ items: [] }"
         x-on:toast.window="const id = Date.now() + Math.random(); items.push({ id, ...$event.detail }); setTimeout(() => items = items.filter(i => i.id !== id), 4200)">
        <template x-for="item in items" :key="item.id">
            <div class="toast" :class="item.type" role="status"><span x-text="item.message"></span></div>
        </template>
    </div>
    @livewireScripts
</body>
</html>
