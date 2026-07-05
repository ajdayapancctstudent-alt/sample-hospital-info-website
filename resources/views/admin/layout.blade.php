<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TCHI Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --tchi-green: #2d6a4f;
            --tchi-green-dark: #1b4332;
            --tchi-green-light: #52b788;
        }
        body { background: #f8f9fa; }
        .sidebar {
            width: 240px; min-height: 100vh;
            background: var(--tchi-green-dark);
            position: fixed; top: 0; left: 0; z-index: 100;
            transition: width .25s;
            overflow-x: hidden;
        }
        .sidebar.collapsed { width: 60px; }
        .sidebar .brand {
            padding: 1rem;
            border-bottom: 1px solid rgba(255,255,255,.15);
            display: flex; align-items: center; gap: .75rem;
            color: #fff; font-weight: 700; font-size: 1.1rem;
            white-space: nowrap;
        }
        .sidebar .brand .brand-text { transition: opacity .2s; }
        .sidebar.collapsed .brand-text { opacity: 0; width: 0; overflow: hidden; }
        .sidebar .nav-link {
            color: rgba(255,255,255,.75);
            padding: .65rem 1rem;
            display: flex; align-items: center; gap: .75rem;
            border-radius: 0; transition: background .15s, color .15s;
            white-space: nowrap;
        }
        .sidebar .nav-link i { font-size: 1.1rem; min-width: 20px; }
        .sidebar .nav-link span { transition: opacity .2s; }
        .sidebar.collapsed .nav-link span { opacity: 0; width: 0; overflow: hidden; }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active { background: var(--tchi-green); color: #fff; }
        .main-content { margin-left: 240px; transition: margin-left .25s; }
        .main-content.expanded { margin-left: 60px; }
        .topbar {
            background: #fff; border-bottom: 1px solid #dee2e6;
            padding: .75rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 99;
        }
        .btn-primary { background: var(--tchi-green); border-color: var(--tchi-green); }
        .btn-primary:hover { background: var(--tchi-green-dark); border-color: var(--tchi-green-dark); }
        .card { border: 1px solid #e9ecef; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
        .card-header { background: var(--tchi-green); color: #fff; font-weight: 600; }
        .table th { background: var(--tchi-green); color: #fff; }
        img.thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 6px; }
        .section-panel { display: none; }
        .section-panel.active { display: block; }
    </style>
</head>
<body>
<div class="sidebar" id="sidebar">
    <div class="brand">
        <i class="bi bi-hospital fs-5"></i>
        <span class="brand-text">TCHI Admin</span>
    </div>
    <nav class="nav flex-column mt-2">
        @php
        $tabs = [
            ['key'=>'mission',       'icon'=>'bi-heart',           'label'=>'Mission/Vision'],
            ['key'=>'services',      'icon'=>'bi-activity',        'label'=>'Services'],
            ['key'=>'buildings',     'icon'=>'bi-building',        'label'=>'Buildings'],
            ['key'=>'doctors',       'icon'=>'bi-people',          'label'=>'Doctors/Staff'],
            ['key'=>'equipment',     'icon'=>'bi-tools',           'label'=>'Equipment'],
            ['key'=>'rooms',         'icon'=>'bi-door-open',       'label'=>'Rooms'],
            ['key'=>'directory',     'icon'=>'bi-map',             'label'=>'Directory'],
            ['key'=>'history',       'icon'=>'bi-clock-history',   'label'=>'History'],
            ['key'=>'founder',       'icon'=>'bi-person-badge',    'label'=>'Founder'],
            ['key'=>'news',          'icon'=>'bi-newspaper',       'label'=>'News/Jobs'],
            ['key'=>'announcements', 'icon'=>'bi-megaphone',       'label'=>'Announcements'],
            ['key'=>'hmo',           'icon'=>'bi-shield-check',    'label'=>'PhilHealth & HMO'],
            ['key'=>'settings',      'icon'=>'bi-gear',            'label'=>'Site Settings'],
        ];
        @endphp
        @foreach($tabs as $t)
        <a href="#" class="nav-link {{ $activeTab === $t['key'] ? 'active' : '' }}"
            onclick="switchTab('{{ $t['key'] }}'); return false;"
            title="{{ $t['label'] }}">
            <i class="{{ $t['icon'] }}"></i>
            <span>{{ $t['label'] }}</span>
        </a>
        @endforeach
    </nav>
</div>

<div class="main-content" id="mainContent">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
            <span class="fw-semibold text-secondary" id="currentTabLabel">Admin Dashboard</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">{{ Auth::user()->email }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="px-4 pt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show py-2">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show py-2">
                <i class="bi bi-exclamation-triangle me-2"></i>
                @foreach($errors->all() as $e) {{ $e }}<br> @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <div class="p-4">
        @yield('panels')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    const main = document.getElementById('mainContent');
    document.getElementById('sidebarToggle').addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        main.classList.toggle('expanded');
    });

    const tabLabels = {
        mission: 'Mission/Vision', services: 'Services', buildings: 'Buildings',
        doctors: 'Doctors/Staff', equipment: 'Equipment', rooms: 'Rooms',
        directory: 'Directory', history: 'History', founder: 'Founder',
        news: 'News/Jobs', announcements: 'Announcements'
    };

    function switchTab(tab) {
        document.querySelectorAll('.section-panel').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.sidebar .nav-link').forEach(l => l.classList.remove('active'));
        const panel = document.getElementById('panel-' + tab);
        if (panel) panel.classList.add('active');
        document.querySelectorAll('.sidebar .nav-link').forEach(l => {
            if (l.getAttribute('onclick') && l.getAttribute('onclick').includes("'" + tab + "'")) {
                l.classList.add('active');
            }
        });
        document.getElementById('currentTabLabel').textContent = tabLabels[tab] || tab;
    }

    switchTab('{{ $activeTab }}');
</script>
</body>
</html>