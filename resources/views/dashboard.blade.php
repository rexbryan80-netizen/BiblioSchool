
@php
    $user = auth()->user();

    $discoverBooks = [
        ['title' => 'Inner System', 'author' => 'James King', 'color' => 'cover-red', 'tag' => 'FICTION'],
        ['title' => 'Killing Darlings', 'author' => 'Karen Johnson', 'color' => 'cover-pink', 'tag' => 'ROMANCE'],
        ['title' => 'One Kiss at a Time', 'author' => 'Karen Johnson', 'color' => 'cover-purple', 'tag' => 'LOVE'],
        ['title' => 'Lord of the Fading Kingdom', 'author' => 'J. R. Tolkien', 'color' => 'cover-brown', 'tag' => 'FANTASY'],
        ['title' => 'Have Some Confidence', 'author' => 'Rebecca', 'color' => 'cover-blue', 'tag' => 'MOTIVATION'],
        ['title' => 'The Raven', 'author' => 'Unknown', 'color' => 'cover-black', 'tag' => 'MYSTERY'],
        ['title' => "His Wife's Sister", 'author' => 'A. J. Williams', 'color' => 'cover-green', 'tag' => 'THRILLER'],
        ['title' => 'Resurrection', 'author' => 'J. Smith', 'color' => 'cover-orange', 'tag' => 'DRAMA'],
        ['title' => 'Resident Evil', 'author' => 'S. D. Perry', 'color' => 'cover-red', 'tag' => 'HORROR'],
    ];

    $recentBooks = [
        ['title' => 'Love and Forge', 'author' => 'C. R. Peters', 'color' => 'cover-brown', 'tag' => 'NEW'],
        ['title' => 'Harry Potter', 'author' => 'J. K. Rowling', 'color' => 'cover-purple', 'tag' => 'NEW'],
        ['title' => 'Bad Things Queen', 'author' => 'A. Collins', 'color' => 'cover-black', 'tag' => 'NEW'],
        ['title' => 'Nemesis', 'author' => 'Agatha Christie', 'color' => 'cover-orange', 'tag' => 'NEW'],
        ['title' => 'As the Wicked Watch', 'author' => 'Tamron Hall', 'color' => 'cover-green', 'tag' => 'NEW'],
        ['title' => 'A Little Life', 'author' => 'Hanya Yanagihara', 'color' => 'cover-blue', 'tag' => 'NEW'],
        ['title' => 'Alistair MacLean Circus', 'author' => 'Alistair MacLean', 'color' => 'cover-green', 'tag' => 'NEW'],
        ['title' => 'The Last Book', 'author' => 'Unknown', 'color' => 'cover-black', 'tag' => 'NEW'],
        ['title' => 'The Lion and the Witch', 'author' => 'C. S. Lewis', 'color' => 'cover-brown', 'tag' => 'NEW'],
        ['title' => 'The Things That Will Not Change', 'author' => 'Rebecca', 'color' => 'cover-blue', 'tag' => 'NEW'],
    ];
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BiblioSchool | Reading Space</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #080d1b;
            --panel: #101727;
            --panel2: #121c30;
            --border: #27334a;
            --muted: #8491a9;
            --text: #edf2ff;
            --blue: #5586ff;
            --cyan: #48c8e8;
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

        .app {
            min-height: 100vh;
            display: flex;
        }

        .sidebar {
            width: 230px;
            flex-shrink: 0;
            background: #0c1322;
            border-right: 1px solid #202b40;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 20;
            overflow-y: auto;
        }

        .brand {
            height: 67px;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 19px;
            border-bottom: 1px solid #202b40;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            background: linear-gradient(140deg, #6496ff, #4057c8);
            border-radius: 10px;
            font-size: 19px;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 17px;
            font-weight: 700;
        }

        .brand-sub {
            color: #8290a8;
            font-size: 8px;
            letter-spacing: 1.7px;
            margin-top: 2px;
        }

        .side-section { padding: 17px 12px 5px; }

        .side-heading {
            color: #68758d;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.7px;
            padding: 0 8px 9px;
        }

        .side-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 9px 10px;
            margin-bottom: 3px;
            border-radius: 7px;
            color: #a7b2c7;
            font-size: 12px;
            transition: .2s;
        }

        .side-link:hover,
        .side-link.active {
            background: #1c2d50;
            color: #8fb1ff;
        }

        .side-link.active {
            box-shadow: inset 2px 0 #6290ff;
        }

        .side-icon {
            width: 17px;
            text-align: center;
            color: #91a3c3;
            font-size: 14px;
        }

        .side-count {
            margin-left: auto;
            color: #aab6cc;
            background: #202b40;
            border-radius: 5px;
            padding: 2px 6px;
            font-size: 10px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 15px 13px;
            border-top: 1px solid #202b40;
        }

        .user-mini {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
        }

        .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #5e8cff, #8458c9);
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .user-mini small { color: var(--muted); display: block; margin-top: 3px; }

        .main {
            margin-left: 230px;
            width: calc(100% - 230px);
            min-width: 0;
        }

        .topbar {
            height: 67px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 0 25px;
            border-bottom: 1px solid #202b40;
            background: #0c1322;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .search {
            width: min(430px, 55%);
            display: flex;
            align-items: center;
            gap: 10px;
            background: #111c30;
            border: 1px solid #27344b;
            border-radius: 8px;
            padding: 10px 13px;
            color: #8190aa;
        }

        .search input {
            width: 100%;
            color: white;
            background: transparent;
            border: 0;
            outline: 0;
            font: inherit;
        }

        .search input::placeholder { color: #78869f; }

        .top-actions { display: flex; align-items: center; gap: 9px; }

        .top-button {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            border: 1px solid #2b3850;
            color: #b4c1d7;
            background: #131e32;
        }

        .top-avatar {
            width: 31px;
            height: 31px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #314b86;
            font-weight: 800;
        }

        .content { padding: 23px 25px 35px; max-width: 1700px; margin: auto; }

        .greeting {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .greeting h2 {
            font-size: 17px;
            font-weight: 700;
            margin: 0;
        }

        .greeting h2 span { color: #78a2ff; }

        .greeting p { color: var(--muted); margin: 5px 0 0; font-size: 11px; }

        .overview {
            display: grid;
            grid-template-columns: 1fr 1.45fr 1fr 1.35fr 1fr;
            gap: 12px;
        }

        .panel {
            background: linear-gradient(145deg, #111b2e, #0e1728);
            border: 1px solid var(--border);
            border-radius: 12px;
            min-width: 0;
        }

        .stat-card {
            min-height: 157px;
            padding: 13px;
        }

        .panel-title {
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 7px;
            color: #d9e2f5;
        }

        .panel-title .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #638eff;
            box-shadow: 0 0 8px #638eff;
        }

        .streak {
            text-align: center;
            padding-top: 16px;
        }

        .streak strong { font-size: 28px; }
        .streak .flame { font-size: 20px; }
        .streak p { margin: 4px 0; color: var(--muted); font-size: 10px; }
        .streak .best { color: #d7bd77; margin-top: 9px; }

        .week-dots {
            display: flex;
            justify-content: center;
            gap: 5px;
            margin-top: 10px;
        }

        .week-dots span {
            width: 9px;
            height: 9px;
            background: #527fdf;
            border-radius: 50%;
        }

        .week-dots span:last-child { background: #39465f; }

        .reading-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 14px;
        }

        .mini-cover {
            width: 32px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 3px;
            display: grid;
            place-items: center;
            font-family: Georgia, serif;
            font-size: 7px;
            text-align: center;
            padding: 3px;
            color: white;
            box-shadow: 2px 2px 6px #0008;
        }

        .reading-info { flex: 1; min-width: 0; }
        .reading-info strong { display: block; font-size: 10px; line-height: 1.4; }
        .reading-info small { color: var(--muted); font-size: 9px; }
        .progress-track { height: 4px; background: #29364c; border-radius: 5px; margin-top: 6px; }
        .progress-fill { height: 100%; border-radius: 5px; background: #5c91ff; }
        .progress-number { color: #9ba9c0; font-size: 9px; }

        .goal-body { display: flex; align-items: center; justify-content: center; gap: 12px; padding-top: 16px; }

        .circle-progress {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: conic-gradient(#66a1ff 0 41%, #26344d 41% 100%);
            position: relative;
        }

        .circle-progress::before {
            content: "";
            position: absolute;
            inset: 8px;
            border-radius: 50%;
            background: #111b2e;
        }

        .circle-progress div { position: relative; text-align: center; }
        .circle-progress strong { font-size: 17px; display: block; }
        .circle-progress small { color: var(--muted); font-size: 9px; }
        .goal-caption { font-size: 10px; color: var(--muted); text-align: center; margin-top: 8px; }

        .dna-list { padding-top: 14px; }
        .dna-row { display: grid; grid-template-columns: 47px 1fr 37px; align-items: center; gap: 5px; margin: 9px 0; font-size: 9px; color: #aebbd0; }
        .dna-line { height: 4px; background: #29364c; border-radius: 5px; overflow: hidden; }
        .dna-line span { display: block; height: 100%; border-radius: 5px; }
        .dna-row small { text-align: right; color: var(--muted); }

        .challenge { text-align: center; padding-top: 13px; }
        .challenge h3 { font-size: 11px; margin: 10px 0 5px; }
        .challenge p { color: var(--muted); font-size: 9px; margin: 4px 0; }
        .challenge-score { margin-top: 12px; font-size: 10px; color: #9fb7ff; }

        .section-panel { margin-top: 16px; padding: 14px 15px 16px; }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 13px;
        }

        .section-heading {
            font-size: 13px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .section-heading span {
            font-size: 9px;
            color: #a9b7cf;
            background: #26344c;
            border-radius: 10px;
            padding: 3px 7px;
        }

        .section-actions { display: flex; gap: 7px; }
        .section-actions button {
            border: 1px solid #2c3a52;
            color: #aebbd0;
            background: #172238;
            width: 25px;
            height: 25px;
            border-radius: 6px;
            cursor: pointer;
        }

        .book-row {
            display: grid;
            grid-template-columns: repeat(9, minmax(0, 1fr));
            gap: 12px;
        }

        .book-card { min-width: 0; }

        .book-cover {
            height: 137px;
            border-radius: 5px;
            overflow: hidden;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 10px 8px;
            box-shadow: 3px 4px 9px #0008;
            border: 1px solid #ffffff20;
            transition: transform .2s;
        }

        .book-card:hover .book-cover { transform: translateY(-4px); }

        .book-cover .cover-tag {
            font-size: 7px;
            letter-spacing: 1.2px;
            opacity: .8;
        }

        .book-cover strong {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 13px;
            line-height: 1.15;
            text-transform: uppercase;
            text-shadow: 1px 2px 4px #0009;
        }

        .book-cover small { font-size: 7px; opacity: .8; }

        .cover-red { background: linear-gradient(145deg, #7f2528, #170d16 75%); }
        .cover-pink { background: linear-gradient(145deg, #d94d9b, #30153e); }
        .cover-purple { background: linear-gradient(145deg, #62408d, #17112e); }
        .cover-brown { background: linear-gradient(145deg, #a16d43, #281b1a); }
        .cover-blue { background: linear-gradient(145deg, #247fa7, #101d45); }
        .cover-black { background: linear-gradient(145deg, #3a414d, #080a12); }
        .cover-green { background: linear-gradient(145deg, #44846e, #112b2a); }
        .cover-orange { background: linear-gradient(145deg, #c66a38, #361b1b); }

        .book-title {
            font-size: 10px;
            font-weight: 700;
            line-height: 1.35;
            margin-top: 7px;
            color: #e4eaf6;
        }

        .book-author {
            color: #8290a8;
            font-size: 9px;
            margin-top: 3px;
        }

        .bottom-note {
            text-align: center;
            padding: 23px 0 5px;
            color: #64728a;
            font-size: 10px;
        }

        .mobile-menu {
            display: none;
            border: 1px solid #2b3850;
            color: #dce6f7;
            background: #131e32;
            border-radius: 7px;
            padding: 7px 10px;
            cursor: pointer;
        }

        @media (max-width: 1200px) {
            .overview { grid-template-columns: repeat(3, 1fr); }
            .book-row { grid-template-columns: repeat(6, minmax(0, 1fr)); }
        }

        @media (max-width: 850px) {
            .sidebar { transform: translateX(-100%); transition: transform .25s; }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; width: 100%; }
            .mobile-menu { display: block; }
            .topbar { padding: 0 14px; }
            .content { padding: 18px 14px; }
        }

        @media (max-width: 600px) {
            .overview { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .book-row { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .book-cover { height: 155px; }
            .search { width: 100%; }
            .top-actions .top-button:nth-child(-n+2) { display: none; }
            .greeting { align-items: flex-start; }
        }
    </style>
</head>

<body>
<div class="app">

    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-icon">▣</div>
            <div>
                <div class="brand-name">BiblioSchool</div>
                <div class="brand-sub">YOUR READING SPACE</div>
            </div>
        </div>

        <div class="side-section">
            <div class="side-heading">MENU</div>

            <a href="{{ route('dashboard') }}" class="side-link active">
                <span class="side-icon">▦</span> Dashboard
            </a>
            <a href="{{ route('books.index') }}" class="side-link">
                <span class="side-icon">▤</span> Books
            </a>
            <a href="#" class="side-link"><span class="side-icon">♙</span> Authors</a>
            <a href="#" class="side-link"><span class="side-icon">▧</span> Series</a>
            <a href="#" class="side-link"><span class="side-icon">⚒</span> Tools</a>
        </div>

        <div class="side-section">
            <div class="side-heading">LIBRARIES</div>
            <a href="#" class="side-link"><span class="side-icon">▣</span> Audiobooks <span class="side-count">26</span></a>
            <a href="{{ route('books.index') }}" class="side-link"><span class="side-icon">▤</span> Books <span class="side-count">195</span></a>
            <a href="#" class="side-link"><span class="side-icon">▧</span> Comics <span class="side-count">23</span></a>
            <a href="#" class="side-link"><span class="side-icon">▥</span> PDFs <span class="side-count">9</span></a>
        </div>

        <div class="side-section">
            <div class="side-heading">SMART SCOPES</div>
            <a href="#" class="side-link"><span class="side-icon">◉</span> Ancient Wisdom</a>
            <a href="#" class="side-link"><span class="side-icon">◉</span> Format Hoarders</a>
            <a href="#" class="side-link"><span class="side-icon">◉</span> ISBN Mysteries</a>
            <a href="#" class="side-link"><span class="side-icon">◉</span> Metadata Ghosts</a>
            <a href="#" class="side-link"><span class="side-icon">◉</span> Puzzled Shelf</a>
        </div>

        <div class="side-section">
            <div class="side-heading">COLLECTIONS</div>
            <a href="#" class="side-link"><span class="side-icon">▣</span> Backlog <span class="side-count">19</span></a>
            <a href="#" class="side-link"><span class="side-icon">▣</span> Hardcover <span class="side-count">7</span></a>
        </div>

        <div class="sidebar-bottom">
            <div class="user-mini">
                <div class="avatar">{{ strtoupper(substr($user->name ?? 'B', 0, 1)) }}</div>
                <div>
                    <strong>{{ $user->name ?? 'Member' }}</strong>
                    <small>Library Member</small>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="side-link" style="width:100%;border:0;background:transparent;cursor:pointer;text-align:left;">
                    <span class="side-icon">↪</span> Sign out
                </button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <button class="mobile-menu" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>

            <div class="search">
                <span>⌕</span>
                <input type="search" placeholder="Search all books...">
                <small>⌘ K</small>
            </div>

            <div class="top-actions">
                <div class="top-button">◉</div>
                <div class="top-button">♧</div>
                <div class="top-button">♧</div>
                <div class="top-button">◉</div>
                <div class="top-avatar">{{ strtoupper(substr($user->name ?? 'B', 0, 1)) }}</div>
            </div>
        </header>

        <div class="content">

            <div class="greeting">
                <div>
                    <h2>✦ Good morning, <span>{{ $user->name ?? 'Reader' }}</span></h2>
                    <p>Welcome back to your personal reading space.</p>
                </div>
            </div>

            <!-- STATIC OVERVIEW CARDS -->
            <section class="overview">

                <div class="panel stat-card">
                    <div class="panel-title"><span class="dot"></span> Reading Streak</div>
                    <div class="streak">
                        <div><span class="flame">🔥</span> <strong>6</strong></div>
                        <p>days streak</p>
                        <p class="best">★ Best: 24 days</p>
                        <div class="week-dots">
                            <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
                        </div>
                        <p>Last 7 days</p>
                    </div>
                </div>

                <div class="panel stat-card">
                    <div class="panel-title"><span class="dot"></span> Currently Reading</div>

                    <div class="reading-item">
                        <div class="mini-cover cover-purple">THE<br>QUEEN</div>
                        <div class="reading-info">
                            <strong>Katheryn Howard, The Scandalous Queen</strong>
                            <small>Alison Weir</small>
                            <div class="progress-track"><div class="progress-fill" style="width:72%"></div></div>
                        </div>
                        <span class="progress-number">72%</span>
                    </div>

                    <div class="reading-item">
                        <div class="mini-cover cover-orange">SHADOW</div>
                        <div class="reading-info">
                            <strong>The Shadow of What Was Lost</strong>
                            <small>James Islington</small>
                            <div class="progress-track"><div class="progress-fill" style="width:35%"></div></div>
                        </div>
                        <span class="progress-number">35%</span>
                    </div>
                </div>

                <div class="panel stat-card">
                    <div class="panel-title"><span class="dot"></span> Reading Goal 2026</div>
                    <div class="goal-body">
                        <div class="circle-progress">
                            <div><strong>5</strong><small>of 12</small></div>
                        </div>
                    </div>
                    <div class="goal-caption">41% complete</div>
                </div>

                <div class="panel stat-card">
                    <div class="panel-title"><span class="dot"></span> Reading DNA</div>
                    <div class="dna-list">
                        <div class="dna-row"><span>Length</span><div class="dna-line"><span style="width:75%;background:#4aa8d9"></span></div><small>Short</small></div>
                        <div class="dna-row"><span>Variety</span><div class="dna-line"><span style="width:82%;background:#46c58b"></span></div><small>Mixed</small></div>
                        <div class="dna-row"><span>Rhythm</span><div class="dna-line"><span style="width:65%;background:#e7a43e"></span></div><small>Steady</small></div>
                        <div class="dna-row"><span>Theme</span><div class="dna-line"><span style="width:58%;background:#dc5b91"></span></div><small>Even</small></div>
                        <div class="dna-row"><span>Speed</span><div class="dna-line"><span style="width:88%;background:#8c73e9"></span></div><small>Steady</small></div>
                    </div>
                    <div class="goal-caption">Based on your books</div>
                </div>

                <div class="panel stat-card">
                    <div class="panel-title"><span class="dot"></span> Monthly Challenge</div>
                    <div class="challenge">
                        <div style="font-size:24px">🏆</div>
                        <h3>Page Turner</h3>
                        <p>Read 500 pages this month</p>
                        <div class="progress-track"><div class="progress-fill" style="width:30%"></div></div>
                        <div class="challenge-score">150 / 500</div>
                    </div>
                </div>

            </section>

            <!-- DISCOVER BOOKS -->
            <section class="panel section-panel">
                <div class="section-header">
                    <div class="section-heading">✧ Discover Something New <span>20</span></div>
                    <div class="section-actions">
                        <button type="button">‹</button>
                        <button type="button">›</button>
                    </div>
                </div>

                <div class="book-row">
                    @foreach($discoverBooks as $book)
                        <div class="book-card">
                            <div class="book-cover {{ $book['color'] }}">
                                <small class="cover-tag">{{ $book['tag'] }}</small>
                                <strong>{{ $book['title'] }}</strong>
                                <small>{{ $book['author'] }}</small>
                            </div>
                            <div class="book-title">{{ $book['title'] }}</div>
                            <div class="book-author">{{ $book['author'] }}</div>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- RECENTLY ADDED -->
            <section class="panel section-panel">
                <div class="section-header">
                    <div class="section-heading">◷ Recently Added <span>20</span></div>
                    <div class="section-actions">
                        <button type="button">‹</button>
                        <button type="button">›</button>
                    </div>
                </div>

                <div class="book-row">
                    @foreach($recentBooks as $book)
                        <div class="book-card">
                            <div class="book-cover {{ $book['color'] }}">
                                <small class="cover-tag">{{ $book['tag'] }}</small>
                                <strong>{{ $book['title'] }}</strong>
                                <small>{{ $book['author'] }}</small>
                            </div>
                            <div class="book-title">{{ $book['title'] }}</div>
                            <div class="book-author">{{ $book['author'] }}</div>
                        </div>
                    @endforeach
                </div>
            </section>

            <div class="bottom-note">
                BiblioSchool · Your reading space · © {{ date('Y') }}
            </div>

        </div>
    </main>
</div>
</body>
</html>
