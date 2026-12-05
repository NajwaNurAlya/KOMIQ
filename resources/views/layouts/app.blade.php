<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KOMIQ - Platform Baca & Publikasi Komik')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@600;700;800;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        brand: ['Outfit', 'sans-serif'],
                    },
                },
            },
        };
    </script>
    <style type="text/tailwindcss">
        :root {
            --bg-primary: #121318;
            --bg-secondary: #181920;
            --bg-card: #1a1b23;
            --bg-card-hover: #22232d;
            --border-color: #27272a;
            --text-primary: #f4f4f5;
            --text-secondary: #a1a1aa;
            --text-muted: #71717a;
            --accent-primary: #dc2626;
            --accent-primary-hover: #b91c1c;
            --accent-text: #f87171;
            --status-draft-bg: rgba(113, 113, 122, 0.2);
            --status-draft-text: #d4d4d8;
            --status-pending-bg: rgba(245, 158, 11, 0.15);
            --status-pending-text: #fbbf24;
            --status-approved-bg: rgba(16, 185, 129, 0.15);
            --status-approved-text: #34d399;
            --status-rejected-bg: rgba(239, 68, 68, 0.15);
            --status-rejected-text: #f87171;
        }

        @layer base {
            body { @apply bg-[var(--bg-primary)] text-[var(--text-primary)] leading-[1.6]; }
            h1, h2, h3, h4, h5, h6 { @apply font-brand font-bold tracking-[-0.02em]; }
            a { @apply text-[var(--accent-text)] transition-[color] duration-200; }
            ::selection { @apply bg-[var(--accent-primary)] text-white; }
        }

        @layer components {
            .main-container { @apply max-w-[1200px] w-full mx-auto my-8 px-6 flex-1; }
            .card { @apply bg-[var(--bg-card)] border border-[var(--border-color)] rounded-2xl p-6 mb-6; }

            .alert { @apply flex items-center gap-3 py-[0.9rem] px-[1.1rem] rounded-[10px] mb-6 text-[0.875rem]; }
            .alert-success { @apply bg-emerald-500/10 border border-emerald-500/[0.35] text-emerald-400; }
            .alert-warning { @apply bg-amber-500/10 border border-amber-500/[0.35] text-amber-400; }
            .alert-error { @apply bg-red-500/10 border border-red-500/[0.35] text-red-400; }

            .badge { @apply inline-flex items-center gap-[0.3rem] py-[0.2rem] px-[0.7rem] rounded-full text-[0.7rem] font-bold uppercase tracking-[0.05em] whitespace-nowrap; }
            .badge-draft { @apply bg-[var(--status-draft-bg)] text-[var(--status-draft-text)] border border-zinc-400/30; }
            .badge-pending { @apply bg-[var(--status-pending-bg)] text-[var(--status-pending-text)] border border-amber-500/40; }
            .badge-approved { @apply bg-[var(--status-approved-bg)] text-[var(--status-approved-text)] border border-emerald-500/40; }
            .badge-rejected { @apply bg-[var(--status-rejected-bg)] text-[var(--status-rejected-text)] border border-red-500/40; }
            .badge-premium { @apply bg-amber-500/[0.15] text-amber-400 border border-amber-500/40; }

            .btn { @apply inline-flex items-center justify-center gap-2 py-[0.6rem] px-[1.15rem] rounded-lg text-[0.875rem] font-semibold cursor-pointer transition-[background-color,color] duration-200; }
            .btn-primary { @apply bg-[var(--accent-primary)] text-white hover:bg-[var(--accent-primary-hover)] hover:text-white; }
            .btn-success { @apply bg-emerald-600 text-white hover:bg-emerald-700 hover:text-white; }
            .btn-danger { @apply bg-red-600 text-white hover:bg-red-700 hover:text-white; }
            .btn-secondary { @apply bg-zinc-800 text-[var(--text-primary)] border border-zinc-700 hover:bg-zinc-700 hover:text-white; }
            .btn-sm { @apply py-[0.4rem] px-3 text-[0.8rem] rounded-md; }

            .form-group { @apply mb-5; }
            .form-label { @apply block mb-[0.4rem] text-[0.8rem] font-semibold text-zinc-300; }
            .form-control {
                @apply w-full py-[0.65rem] px-[0.9rem] bg-[var(--bg-primary)] border border-zinc-700 rounded-lg text-[var(--text-primary)] text-[0.875rem]
                    transition-[border-color,box-shadow] duration-200 placeholder:text-[var(--text-muted)]
                    focus:outline-none focus:border-[var(--accent-primary)] focus:shadow-[0_0_0_1px_var(--accent-primary)];
            }
            .form-control.is-invalid { @apply border-red-500; }
            select.form-control {
                @apply appearance-none cursor-pointer pr-11 bg-no-repeat bg-[length:1rem] bg-[position:right_1rem_center];
                /* ikon panah bawah; data URI tidak praktis ditulis sebagai kelas */
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23a1a1aa' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            }
            .form-error { @apply mt-[0.3rem] text-[0.75rem] text-red-400; }

            .table { @apply w-full border-collapse text-left text-[0.9rem]; }
            .table th { @apply py-[0.9rem] px-5 bg-[var(--bg-secondary)] text-[var(--text-muted)] font-semibold text-left border-b border-[var(--border-color)]; }
            .table td { @apply p-5 border-b border-[var(--border-color)]; }

            .admin-page-header { @apply flex flex-wrap justify-between items-start gap-4 mb-8; }
            .admin-back-link { @apply inline-flex mb-3 text-[var(--text-muted)] text-[0.875rem]; }
            .admin-stat-grid { @apply grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-4 mb-8; }
            .admin-stat-card { @apply mb-0 p-5; }
            .admin-stat-label { @apply text-[0.8rem] text-[var(--text-muted)] uppercase; }
            .admin-stat-value { @apply mt-1 text-white text-[2rem] font-bold; }
            .admin-table-card { @apply p-0 overflow-hidden; }
            .admin-table-title { @apply flex justify-between items-center gap-4 py-5 px-6 border-b border-[var(--border-color)]; }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col @yield('body_class')">
    <header class="bg-[var(--bg-secondary)] border-b border-[var(--border-color)] sticky top-0 z-50">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-2 sm:gap-4">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-xl sm:text-2xl font-black font-brand tracking-wider text-white hover:text-white">KOMIQ<span class="text-red-500">.</span></a>
                <nav class="hidden md:flex items-center gap-6 text-xs font-semibold">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-white' : 'text-zinc-400' }} hover:text-white">Beranda</a>
                    <a href="{{ route('comics.index') }}" class="{{ request()->routeIs('comics.index') ? 'text-white' : 'text-zinc-400' }} hover:text-white">Jelajah</a>
                </nav>
            </div>

            <form action="{{ route('comics.index') }}" method="GET" class="hidden sm:flex flex-1 max-w-xs mx-4 relative">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari..."
                    class="w-full bg-[var(--bg-primary)] border border-[var(--border-color)] rounded-full px-4 py-1.5 text-xs text-zinc-200 placeholder-zinc-600 focus:outline-none focus:border-zinc-500">
                <button type="submit" class="absolute right-3 top-1.5 text-zinc-500 hover:text-white text-xs" aria-label="Cari"><x-icon name="search" /></button>
            </form>
            <a href="{{ route('comics.index') }}" class="sm:hidden text-zinc-300 hover:text-white" aria-label="Jelajah dan cari komik"><x-icon name="search" size="1.25em" /></a>

            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" title="Admin" class="btn btn-sm rounded-full bg-white text-zinc-900 hover:bg-zinc-200 hover:text-zinc-900 whitespace-nowrap"><x-icon name="shield" /><span class="hidden sm:inline">Admin</span></a>
                    @elseif(auth()->user()->isKreator())
                        <a href="{{ route('creator.comics.index') }}" title="Kreator Hub" class="btn btn-sm rounded-full bg-white text-zinc-900 hover:bg-zinc-200 hover:text-zinc-900 whitespace-nowrap"><x-icon name="palette" /><span class="hidden sm:inline">Kreator Hub</span></a>
                    @endif
                    <a href="{{ route('coins.index') }}" title="Top Up Koin" class="flex shrink-0 items-center gap-1.5 whitespace-nowrap bg-[var(--bg-primary)] border border-[var(--border-color)] px-2.5 sm:px-3 py-1 rounded-full text-xs font-bold text-amber-300 hover:border-amber-400 hover:text-amber-200">
                        <x-icon name="coins" /> {{ number_format(auth()->user()->coin_balance) }}<span class="hidden sm:inline">Koin</span> <span class="hidden sm:inline-flex"><x-icon name="plus" /></span>
                    </a>
                    <a href="{{ route('profile.show') }}" class="flex items-center gap-2 text-xs font-bold text-white hover:text-white">
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 shrink-0 rounded-full object-cover border border-red-600">
                        <span class="hidden md:inline">{{ auth()->user()->name }}</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        <button type="submit" title="Keluar" class="btn btn-secondary btn-sm"><span class="sm:hidden"><x-icon name="log-out" /></span><span class="hidden sm:inline">Keluar</span></button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="main-container">
        @if(session('success'))
            <div class="alert alert-success">
                <x-icon name="circle-check" />
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning">
                <x-icon name="triangle-alert" />
                <div>{{ session('warning') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <x-icon name="circle-x" />
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @sectionMissing('inline-errors')
            @if ($errors->any())
                <div class="alert alert-error">
                    <x-icon name="triangle-alert" />
                    <div>
                        <strong>Terdapat kesalahan pengisian data:</strong>
                        <ul class="list-disc mt-2 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        @endif

        @yield('content')
    </main>

    @sectionMissing('tanpa-footer')
        <footer class="border-t border-[var(--border-color)] bg-[var(--bg-secondary)] py-6 text-center text-xs text-zinc-400">
            <p class="font-bold text-zinc-300">KOMIQ &copy; {{ date('Y') }}</p>
        </footer>
        <div class="h-1.5 bg-red-600"></div>
    @endif

    @yield('scripts')
</body>
</html>
