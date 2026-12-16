
@php
    $user = auth()->user();

    $totalBooks = $totalBooks ?? 0;
    $availableBooks = $availableBooks ?? 0;
    $totalCopies = $totalCopies ?? 0;

    $unavailableBooks = max(0, $totalBooks - $availableBooks);
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>BiblioSchool | Librarian Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #080d1b;
            --sidebar: #0c1322;
            --panel: #111b2e;
            --border: #27344b;
            --text: #edf2ff;
            --muted: #8491a9;
            --blue: #5586ff;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
        }

        a { color: inherit; text-decoration: none; }

        button { font-family: inherit; }

        .sidebar {
            width: 245px;
            position: fixed;
            inset: 0 auto 0 0;
            background: var(--sidebar);
            border-right: 1px solid #202b40;
            display: flex;
            flex-direction: column;
            z-index: 20;
            transition: transform .25s;
        }

        .brand {
            height: 72px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 20px;
            border-bottom: 1px solid #202b40;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #6496ff, #4057c8);
            display: grid;
            place-items: center;
            border-radius: 10px;
            font-size: 20px;
        }

        .brand-name { font-size: 18px; font-weight: 800; }
        .brand-sub { color: var(--muted); font-size: 9px; letter-spacing: 1.6px; margin-top: 3px; }

        .side-section { padding: 20px 13px 5px; }

        .side-heading {
            color: #68758d;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.7px;
            padding: 0 9px 10px;
        }

        .side-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 12px;
            border-radius: 8px;
            color: #a7b2c7;
            margin-bottom: 4px;
            transition: .2s;
        }

        .side-link:hover,
        .side-link.active {
            color: #9bb9ff;
            background: #1c2d50;
        }

        .side-link.active { box-shadow: inset 2px 0 #6290ff; }

        .side-icon { width: 19px; text-align: center; font-size: 15px; }

        .sidebar-bottom {
            margin-top: auto;
            padding: 17px 13px;
            border-top: 1px solid #202b40;
        }

        .profile-mini {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            margin-bottom: 8px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #5e8cff, #8458c9);
            font-weight: 800;
        }

        .profile-mini small {
            display: block;
            color: var(--muted);
            margin-top: 3px;
        }

        .logout-button {
            width: 100%;
            background: transparent;
            border: 0;
            cursor: pointer;
            text-align: left;
            color: #e5a0a8;
        }

        .main {
            margin-left: 245px;
            min-height: 100vh;
        }

        .topbar {
            height: 72px;
            position: sticky;
            top: 0;
            z-index: 10;
            background: #0c1322;
            border-bottom: 1px solid #202b40;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            gap: 20px;
        }

        .top-title strong { font-size: 15px; }
        .top-title small { display: block; color: var(--muted); margin-top: 4px; }

        .top-right { display: flex; align-items: center; gap: 12px; }

        .role-label {
            color: #9bb9ff;
            background: #1c2d50;
            border: 1px solid #314a76;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .top-avatar {
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #314b86;
            font-weight: 800;
        }

        .content {
            max-width: 1500px;
            padding: 28px 30px 40px;
            margin: auto;
        }

        .welcome {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .welcome h1 {
            font-size: 23px;
            margin: 0;
            font-weight: 800;
        }

        .welcome h1 span { color: #80a6ff; }

        .welcome p {
            color: var(--muted);
            margin: 8px 0 0;
        }

        .primary-button {
            background: #4f7ff0;
            color: white;
            border: 1px solid #6590ff;
            border-radius: 8px;
            padding: 11px 16px;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-weight: 700;
            transition: .2s;
        }

        .primary-button:hover { background: #3869da; }

        .section-label {
            color: #8795ad;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.6px;
            margin: 0 0 13px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
        }

        .stat-card {
            padding: 19px;
            background: linear-gradient(145deg, #121e33, #0f1728);
            border: 1px solid var(--border);
            border-radius: 12px;
            min-height: 145px;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-name { color: #aab7cc; font-size: 11px; font-weight: 600; }

        .stat-icon {
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            background: #20345b;
            color: #91b2ff;
            border-radius: 9px;
            font-size: 16px;
        }

        .stat-number {
            font-size: 29px;
            font-weight: 800;
            margin-top: 16px;
        }

        .stat-description {
            color: #8491a9;
            font-size: 10px;
            margin-top: 5px;
        }

        .middle-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 16px;
            margin-top: 20px;
        }

        .panel {
            background: linear-gradient(145deg, #111b2e, #0e1728);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            min-width: 0;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 17px;
        }

        .panel-heading h3 {
            font-size: 14px;
            margin: 0;
        }

        .panel-heading p {
            color: var(--muted);
            font-size: 10px;
            margin: 5px 0 0;
        }

        .text-link {
            color: #8eafff;
            font-size: 11px;
            font-weight: 700;
        }

        .catalogue-summary {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .summary-item {
            padding: 16px;
            border: 1px solid #293750;
            background: #131f34;
            border-radius: 9px;
        }

        .summary-item span {
            color: var(--muted);
            font-size: 10px;
        }

        .summary-item strong {
            display: block;
            font-size: 23px;
            margin-top: 8px;
        }

        .summary-progress {
            margin-top: 17px;
            height: 7px;
            border-radius: 10px;
            background: #29364c;
            overflow: hidden;
        }

        .summary-progress span {
            display: block;
            height: 100%;
            background: linear-gradient(90deg, #4f7ff0, #48c8e8);
            border-radius: 10px;
        }

        .summary-caption {
            color: var(--muted);
            font-size: 10px;
            margin-top: 9px;
        }

        .quick-actions {
            display: grid;
            gap: 10px;
        }

        .action-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px;
            background: #131f34;
            border: 1px solid #293750;
            border-radius: 9px;
            transition: .2s;
        }

        .action-card:hover {
            background: #1a2b49;
            border-color: #496cae;
        }

        .action-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: #20345b;
            color: #9ab7ff;
            font-size: 17px;
            flex-shrink: 0;
        }

        .action-card strong { display: block; font-size: 11px; }
        .action-card small { display: block; color: var(--muted); font-size: 9px; margin-top: 4px; }
        .action-arrow { margin-left: auto; color: #7f91ae; }

        .notice {
            margin-top: 18px;
            padding: 16px;
            border: 1px solid #34476b;
            background: #14223a;
            border-radius: 10px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .notice-icon { font-size: 20px; }
        .notice strong { font-size: 11px; }
        .notice p { color: #9aa9c1; font-size: 10px; line-height: 1.6; margin: 5px 0 0; }

        .footer {
            text-align: center;
            color: #65738b;
            padding: 30px 0 5px;
            font-size: 10px;
        }

        .mobile-menu {
            display: none;
            color: white;
            background: #17243b;
            border: 1px solid #34435c;
            padding: 8px 11px;
            border-radius: 7px;
            cursor: pointer;
        }

        @media (max-width: 1100px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 800px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; }
            .mobile-menu { display: block; }
            .topbar { padding: 0 16px; }
            .content { padding: 22px 16px; }
            .middle-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 520px) {
            .stats { grid-template-columns: 1fr 1fr; gap: 9px; }
            .stat-card { padding: 13px; }
            .stat-number { font-size: 24px; }
            .welcome { align-items: flex-start; flex-direction: column; }
            .welcome h1 { font-size: 19px; }
            .role-label { display: none; }
            .catalogue-summary { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>

<body>

<aside class="sidebar" id="sidebar">

    <div class="brand">
        <div class="brand-icon">▣</div>
        <div>
            <div class="brand-name">BiblioSchool</div>
            <div class="brand-sub">LIBRARY MANAGEMENT</div>
        </div>
    </div>

    <div class="side-section">
        <div class="side-heading">WORKSPACE</div>

        <a href="{{ route('librarian.dashboard') }}" class="side-link active">
            <span class="side-icon">▦</span> Dashboard
        </a>

        <a href="{{ route('books.index') }}" class="side-link">
            <span class="side-icon">▤</span> Book Catalogue
        </a>

        <a href="{{ route('books.create') }}" class="side-link">
            <span class="side-icon">＋</span> Add New Book
        </a>
    </div>

    <div class="side-section">
        <div class="side-heading">ACCOUNT</div>

        <a href="{{ route('profile.edit') }}" class="side-link">
            <span class="side-icon">♙</span> My Profile
        </a>
    </div>

    <div class="sidebar-bottom">
        <div class="profile-mini">
            <div class="avatar">{{ strtoupper(substr($user->name ?? 'L', 0, 1)) }}</div>
            <div>
                <strong>{{ $user->name ?? 'Librarian' }}</strong>
                <small>Administrator</small>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="side-link logout-button" type="submit">
                <span class="side-icon">↪</span> Sign out
            </button>
        </form>
    </div>

</aside>

<main class="main">

    <header class="topbar">
        <div style="display:flex;align-items:center;gap:13px;">
            <button class="mobile-menu" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>

            <div class="top-title">
                <strong>Librarian Dashboard</strong>
                <small>Manage your library from one place</small>
            </div>
        </div>

        <div class="top-right">
            <span class="role-label">LIBRARIAN ACCESS</span>
            <div class="top-avatar">{{ strtoupper(substr($user->name ?? 'L', 0, 1)) }}</div>
        </div>
    </header>

    <div class="content">

        <section class="welcome">
            <div>
                <h1>Welcome back, <span>{{ $user->name ?? 'Librarian' }}</span></h1>
                <p>Here is an overview of your library and catalogue.</p>
            </div>

            <a href="{{ route('books.create') }}" class="primary-button">
                <span>＋</span> Add New Book
            </a>
        </section>

        <div class="section-label">LIBRARY OVERVIEW</div>

        <section class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-name">Total Book Titles</span>
                    <div class="stat-icon">▤</div>
                </div>
                <div class="stat-number">{{ number_format($totalBooks) }}</div>
                <div class="stat-description">Books registered in your catalogue</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-name">Available Titles</span>
                    <div class="stat-icon">✓</div>
                </div>
                <div class="stat-number">{{ number_format($availableBooks) }}</div>
                <div class="stat-description">Titles with copies available</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-name">Total Physical Copies</span>
                    <div class="stat-icon">▣</div>
                </div>
                <div class="stat-number">{{ number_format($totalCopies) }}</div>
                <div class="stat-description">All registered book copies</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-name">Unavailable Titles</span>
                    <div class="stat-icon">◷</div>
                </div>
                <div class="stat-number">{{ number_format($unavailableBooks) }}</div>
                <div class="stat-description">Titles with no available copies</div>
            </div>

        </section>

        <section class="middle-grid">

            <div class="panel">
                <div class="panel-heading">
                    <div>
                        <h3>Catalogue Status</h3>
                        <p>Availability across your registered book titles</p>
                    </div>
                    <span style="color:#8eafff;font-size:18px;">◉</span>
                </div>

                <div class="catalogue-summary">
                    <div class="summary-item">
                        <span>Available titles</span>
                        <strong>{{ number_format($availableBooks) }}</strong>
                    </div>

                    <div class="summary-item">
                        <span>Unavailable titles</span>
                        <strong>{{ number_format($unavailableBooks) }}</strong>
                    </div>
                </div>

                <div class="summary-progress">
                    <span style="width:{{ $totalBooks > 0 ? min(100, ($availableBooks / $totalBooks) * 100) : 0 }}%"></span>
                </div>

                <div class="summary-caption">
                    {{ $totalBooks > 0 ? round(($availableBooks / $totalBooks) * 100) : 0 }}% of book titles currently have available copies.
                </div>
            </div>

            <div class="panel">
                <div class="panel-heading">
                    <div>
                        <h3>Quick Actions</h3>
                        <p>Common librarian activities</p>
                    </div>
                </div>

                <div class="quick-actions">

                    <a href="{{ route('books.create') }}" class="action-card">
                        <div class="action-icon">＋</div>
                        <div>
                            <strong>Add a New Book</strong>
                            <small>Register a book in the catalogue</small>
                        </div>
                        <span class="action-arrow">›</span>
                    </a>

                    <a href="{{ route('books.index') }}" class="action-card">
                        <div class="action-icon">▤</div>
                        <div>
                            <strong>Manage Book Catalogue</strong>
                            <small>View, edit and manage books</small>
                        </div>
                        <span class="action-arrow">›</span>
                    </a>

                    <a href="{{ route('profile.edit') }}" class="action-card">
                        <div class="action-icon">♙</div>
                        <div>
                            <strong>Account Settings</strong>
                            <small>Update your librarian profile</small>
                        </div>
                        <span class="action-arrow">›</span>
                    </a>

                </div>
            </div>

        </section>

        <div class="notice">
            <div class="notice-icon">💡</div>
            <div>
                <strong>Library management tip</strong>
                <p>Keep book titles, authors, ISBN numbers and copy quantities accurate. Review unavailable titles regularly so your catalogue reflects the books readers can actually borrow.</p>
            </div>
        </div>

        <footer class="footer">
            © {{ date('Y') }} BiblioSchool. Librarian Administration Portal.
        </footer>

    </div>
</main>

</body>
</html>
