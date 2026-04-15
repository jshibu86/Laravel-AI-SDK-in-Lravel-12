<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AI Assistant')</title>

    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-base:     #0a0a0f;
            --bg-surface:  #111118;
            --bg-card:     #16161f;
            --bg-hover:    #1e1e2a;
            --border:      rgba(255,255,255,0.06);
            --accent:      #7c6aff;
            --accent-glow: rgba(124,106,255,0.25);
            --accent-soft: rgba(124,106,255,0.12);
            --text-primary:#f0f0f8;
            --text-muted:  #6b6b80;
            --text-dim:    #3a3a4a;
            --user-bg:     #7c6aff;
            --ai-bg:       #1e1e2a;
            --success:     #4ade80;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg-base);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Ambient background */
        body::before {
            content: '';
            position: fixed;
            top: -200px;
            left: -200px;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(124,106,255,0.08) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* Navbar */
        .app-navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(10,10,15,0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 24px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .app-brand {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 18px;
            color: var(--text-primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -0.3px;
        }

        .app-brand .brand-dot {
            width: 8px;
            height: 8px;
            background: var(--accent);
            border-radius: 50%;
            box-shadow: 0 0 10px var(--accent);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(0.8); }
        }

        .main-content {
            position: relative;
            z-index: 1;
            padding: 24px;
        }
        .navbar-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-username {
            font-size: 13px;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .logout-form {
            margin: 0;
        }
    </style>

    @yield('style')
</head>
<body>

<nav class="app-navbar">
    <a class="app-brand" href="#">
        <div class="brand-dot"></div>
        AI Assistant
    </a>
    @auth
        <div class="navbar-user">

            <span class="navbar-username">
                <i class="mdi mdi-account-circle"></i>
                {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">
                    <i class="mdi mdi-logout"></i>
                    Logout
                </button>
            </form>

        </div>
    @endauth
</nav>

<div class="main-content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.js"></script>
<script>
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    toastr.options = { positionClass: 'toast-top-right', timeOut: 3000 };
</script>

@yield('script')
</body>
</html>