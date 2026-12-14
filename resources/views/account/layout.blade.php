@extends('layouts.shop')
@section('content')
<div class="max-w-5xl mx-auto px-4 mt-6 grid grid-cols-1 md:grid-cols-4 gap-6">
    <aside class="card p-4 h-fit text-sm space-y-1">
        <p class="font-semibold px-3 pb-2">{{ auth()->user()->name }}</p>
        <a href="{{ route('account.orders') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('account.orders*') ? 'bg-brand-100' : 'hover:bg-slate-100' }}">📦 Mes commandes</a>
        <a href="{{ route('account.profile') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('account.profile') ? 'bg-brand-100' : 'hover:bg-slate-100' }}">⚙️ Mon profil</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full text-left px-3 py-2 rounded-lg hover:bg-slate-100">🚪 Se déconnecter</button></form>
    </aside>
    <div class="md:col-span-3">@yield('account')</div>
</div>
@endsection
