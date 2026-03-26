<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-50" style="box-shadow: 0 1px 3px rgba(0,0,0,0.05)">

<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');
nav, nav * { font-family: 'DM Sans', sans-serif; }

.nav-link-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 500;
    color: #6b7280;
    text-decoration: none;
    transition: background 0.15s, color 0.15s;
    white-space: nowrap;
}
.nav-link-item:hover {
    background: #f5f3ff;
    color: #4f46e5;
}
.nav-link-item.active {
    background: #eef2ff;
    color: #4f46e5;
    font-weight: 600;
}

.admin-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 600;
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    color: #fff;
    text-decoration: none;
    transition: opacity 0.15s, transform 0.15s;
    letter-spacing: 0.01em;
}
.admin-badge:hover { opacity: 0.9; transform: translateY(-1px); }

.user-trigger {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 12px;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    background: #fff;
    cursor: pointer;
    transition: border-color 0.15s, box-shadow 0.15s;
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
}
.user-trigger:hover {
    border-color: #c7d2fe;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.08);
}

.avatar {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: #fff;
    font-size: 0.75rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    letter-spacing: 0.03em;
}

.mobile-nav-link {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    font-size: 0.9rem;
    font-weight: 500;
    color: #374151;
    border-radius: 8px;
    margin: 2px 8px;
    text-decoration: none;
    transition: background 0.15s, color 0.15s;
}
.mobile-nav-link:hover, .mobile-nav-link.active {
    background: #eef2ff;
    color: #4f46e5;
}

.wordmark {
    font-size: 1.1rem;
    font-weight: 700;
    color: #111827;
    letter-spacing: -0.02em;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 8px;
}
.wordmark span {
    display: inline-block;
    width: 30px;
    height: 30px;
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 0.85rem;
    font-weight: 800;
}
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-16 gap-4">

        {{-- Logo / Wordmark --}}
        <div class="flex items-center gap-6 flex-shrink-0">
            <a href="{{ route('dashboard') }}" class="wordmark">
                <span>A</span>
                AttendEase
            </a>

            {{-- Desktop Nav Links --}}
            <div class="hidden sm:flex items-center gap-1">
                <a href="{{ route('dashboard') }}"
                   class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    🏠 Dashboard
                </a>
                <a href="{{ route('records') }}"
                   class="nav-link-item {{ request()->routeIs('records') ? 'active' : '' }}">
                    📋 Attendance Records
                </a>
            </div>
        </div>

        {{-- Right Side --}}
        <div class="hidden sm:flex items-center gap-3">

            {{-- Admin Badge --}}
            @if(auth()->user()->role === 'admin')
            <a href="{{ url('/admin/dashboard') }}" class="admin-badge">
                ⚙️ Admin Panel
            </a>
            @endif

            {{-- User Dropdown --}}
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="user-trigger">
                        <div class="avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <span class="max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <div style="padding: 8px 14px 6px; border-bottom: 1px solid #f3f4f6; margin-bottom: 4px">
                        <p style="font-size:0.75rem; font-weight:600; color:#6b7280; text-transform:uppercase; letter-spacing:0.07em">Signed in as</p>
                        <p style="font-size:0.875rem; font-weight:600; color:#111827; margin-top:2px">{{ Auth::user()->name }}</p>
                        <p style="font-size:0.75rem; color:#9ca3af">{{ Auth::user()->email }}</p>
                    </div>

                    <x-dropdown-link :href="route('profile.edit')">
                        👤 &nbsp;{{ __('Profile') }}
                    </x-dropdown-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            🚪 &nbsp;{{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>

        </div>

        {{-- Hamburger --}}
        <div class="-me-2 flex items-center sm:hidden">
            <button @click="open = !open"
                class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition">
                <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

    </div>
</div>

{{-- Mobile Menu --}}
<div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden border-t border-gray-100"
     style="background:#fafafa">

    <div class="px-2 pt-3 pb-2 space-y-1">
        <a href="{{ route('dashboard') }}"
           class="mobile-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            🏠 Dashboard
        </a>
        <a href="{{ route('records') }}"
           class="mobile-nav-link {{ request()->routeIs('records') ? 'active' : '' }}">
            📋 Attendance Records
        </a>
        @if(auth()->user()->role === 'admin')
        <a href="{{ url('/admin/dashboard') }}" class="mobile-nav-link" style="color:#4f46e5; font-weight:600">
            ⚙️ Admin Panel
        </a>
        @endif
    </div>

    <div class="border-t border-gray-100 px-2 pt-3 pb-4">
        <div class="flex items-center gap-3 px-3 py-2 mb-2">
            <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
            <div>
                <p style="font-size:0.875rem; font-weight:600; color:#111827">{{ Auth::user()->name }}</p>
                <p style="font-size:0.75rem; color:#9ca3af">{{ Auth::user()->email }}</p>
            </div>
        </div>

        <a href="{{ route('profile.edit') }}" class="mobile-nav-link">👤 Profile</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="mobile-nav-link w-full text-left" style="background:none; border:none; cursor:pointer">
                🚪 Log Out
            </button>
        </form>
    </div>

</div>

</nav>
