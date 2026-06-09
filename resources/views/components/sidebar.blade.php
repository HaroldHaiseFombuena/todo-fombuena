@php
    $filter = $filter ?? 'all';
@endphp
<aside id="sidebar" class="sidebar d-flex flex-column justify-content-between p-3">
    <div>
        <!-- Brand Header -->
        <div class="d-flex align-items-center justify-content-between px-3 py-4 mb-3 border-bottom" style="border-color: var(--border-color) !important;">
            <div class="d-flex align-items-center gap-2">
                <div class="d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; border-radius: 8px; background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary)); box-shadow: 0 4px 10px rgba(108, 92, 231, 0.3);">
                    <i class="bi bi-rocket-takeoff-fill text-white" style="font-size: 0.95rem;"></i>
                </div>
                <span class="fs-5 fw-bold tracking-wider" style="color: var(--text-main); font-weight: 700; letter-spacing: 0.5px;">questBoard</span>
            </div>
            <!-- Close button for mobile screen -->
            <button onclick="toggleSidebar()" class="btn d-lg-none p-1 text-slate-400 hover:text-slate-100 border-0" style="color: var(--text-muted);">
                <i class="bi bi-x-lg" style="font-size: 1.2rem;"></i>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="nav flex-column px-1">
            <a href="{{ route('todos.index', ['filter' => 'all']) }}" 
               class="sidebar-link {{ $filter === 'all' || empty($filter) ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
            
            <a href="{{ route('todos.index', ['filter' => 'pending']) }}" 
               class="sidebar-link {{ $filter === 'pending' ? 'active' : '' }}">
                <i class="bi bi-card-checklist"></i>
                <span>My Tasks</span>
            </a>
            
            <a href="{{ route('todos.index', ['filter' => 'today']) }}" 
               class="sidebar-link {{ $filter === 'today' ? 'active' : '' }}">
                <i class="bi bi-calendar-event"></i>
                <span>Today</span>
            </a>
            
            <a href="{{ route('todos.index', ['filter' => 'upcoming']) }}" 
               class="sidebar-link {{ $filter === 'upcoming' ? 'active' : '' }}">
                <i class="bi bi-calendar-week"></i>
                <span>Upcoming</span>
            </a>
            
            <a href="{{ route('todos.index', ['filter' => 'completed']) }}" 
               class="sidebar-link {{ $filter === 'completed' ? 'active' : '' }}">
                <i class="bi bi-check2-all"></i>
                <span>Completed</span>
            </a>

            <!-- Divider -->
            <hr class="my-3 mx-2" style="border-color: var(--border-color) !important;">

            <!-- Placeholders links -->
            <a href="#" class="sidebar-link opacity-75 position-relative">
                <i class="bi bi-folder2-open"></i>
                <span>Projects</span>
                <span class="badge position-absolute end-0 me-3 bg-secondary text-2xs" style="font-size: 0.65rem;">SaaS</span>
            </a>
            
            <a href="#" class="sidebar-link opacity-75">
                <i class="bi bi-calendar3"></i>
                <span>Calendar</span>
            </a>
            
            <a href="#" class="sidebar-link opacity-75">
                <i class="bi bi-bar-chart-line"></i>
                <span>Analytics</span>
            </a>
            
            <a href="#" class="sidebar-link opacity-75">
                <i class="bi bi-sliders2"></i>
                <span>Settings</span>
            </a>
        </nav>
    </div>

    <!-- User Profile Footer -->
    <div class="px-2 py-3 border-top d-flex align-items-center gap-3" style="border-color: var(--border-color) !important;">
        <div style="width: 36px; height: 36px; border-radius: 50%; background: #6C5CE7; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white;">
            H
        </div>
        <div class="overflow-hidden">
            <h6 class="mb-0 text-truncate" style="font-size: 0.88rem; font-weight: 600; color: var(--text-main);">Harold Fombuena</h6>
            <p class="mb-0 text-truncate text-muted" style="font-size: 0.75rem;">Premium Workspace</p>
        </div>
    </div>
</aside>
