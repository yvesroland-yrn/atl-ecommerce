@extends('layouts.shop')
@section('content')
<div class="max-w-md mx-auto px-4 mt-10">
    <div class="card p-6">
        <h1 class="text-2xl font-bold mb-4">@yield('heading')</h1>
        @yield('form')
    </div>
    @yield('below')
</div>
@endsection
