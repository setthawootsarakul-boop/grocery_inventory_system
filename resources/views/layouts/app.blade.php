<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/inventory.css') }}">
</head>

<body class="font-sans antialiased">
    <div class="app-container" x-data="{ sidebarOpen: false }">
        <!-- Sidebar (Desktop View) -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="flex items-center gap-2 font-bold text-white">
                    <span>🏪</span>
                    <span>Inventory</span>
                </div>
            </div>
            <nav class="flex-1">
                <ul class="side-nav">
                    <li><a href="{{ route('dashboard') }}"
                            class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">📊 แดชบอร์ด</a></li>
                    <li><a href="{{ route('products.index') }}"
                            class="{{ request()->routeIs('products.*') ? 'active' : '' }}">📦 สินค้า</a></li>
                    <li><a href="{{ route('categories.index') }}"
                            class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">📂 หมวดหมู่</a></li>
                    <li><a href="{{ route('stock.history') }}"
                            class="{{ request()->routeIs('stock.history') ? 'active' : '' }}">📜 ประวัติสต๊อก</a></li>
                    <li style="margin-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem;">
                        <a href="{{ route('game') }}" class="{{ request()->routeIs('game') ? 'active' : '' }}" style="color: #fbbf24;">🎮 มุมพักผ่อน</a>
                    </li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" class="side-nav-logout"
                        style="color: #94a3b8; text-decoration: none; display: flex; align-items: center; gap: 0.75rem; padding: 0.875rem 1rem; border-radius: 0.75rem; font-weight: 500; transition: all 0.2s;"
                        onmouseover="this.style.background='rgba(239, 68, 68, 0.1)'; this.style.color='#ef4444'"
                        onmouseout="this.style.background='transparent'; this.style.color='#94a3b8'"
                        onclick="event.preventDefault(); this.closest('form').submit();">🚪 ออกจากระบบ</a>
                </form>
            </div>
        </aside>

        <!-- Mobile Bottom Tab Navigation -->
        <nav class="mobile-bottom-tabs">
            <a href="{{ route('dashboard') }}" class="tab-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="tab-icon">📊</span>
                <span class="tab-label">แดชบอร์ด</span>
            </a>
            <a href="{{ route('products.index') }}"
                class="tab-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <span class="tab-icon">📦</span>
                <span class="tab-label">สินค้า</span>
            </a>
            <a href="{{ route('categories.index') }}"
                class="tab-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <span class="tab-icon">📂</span>
                <span class="tab-label">หมวดหมู่</span>
            </a>
            <a href="{{ route('game') }}"
                class="tab-item {{ request()->routeIs('game') ? 'active' : '' }}">
                <span class="tab-icon">🎮</span>
                <span class="tab-label">พักผ่อน</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="tab-item">
                @csrf
                <a href="{{ route('logout') }}" class="flex flex-col items-center no-underline text-secondary"
                    onclick="event.preventDefault(); this.closest('form').submit();" style="color: inherit;">
                    <span class="tab-icon">🚪</span>
                    <span class="tab-label">ออก</span>
                </a>
            </form>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            @isset($header)
                <header class="mb-4">
                    {{ $header }}
                </header>
            @endisset

            <div class="content-body">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>

</html>