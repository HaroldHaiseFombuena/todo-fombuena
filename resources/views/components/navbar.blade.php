@php
    $filter = $filter ?? 'all';
    $search = $search ?? '';
@endphp
<nav class="navbar navbar-top px-4 py-3 navbar-expand-lg d-flex align-items-center justify-content-between">
    <!-- Left Section: Mobile Toggle & Page Title -->
    <div class="d-flex align-items-center gap-3">
        <!-- Sidebar toggle for mobile -->
        <button onclick="toggleSidebar()" class="btn d-lg-none p-1 text-slate-400 hover:text-slate-100 border-0" style="color: var(--text-muted);">
            <i class="bi bi-list fs-3"></i>
        </button>
        
        <div class="d-none d-sm-block">
            <h5 class="mb-0 fw-bold capitalize" style="color: var(--text-main); font-size: 1.05rem;">
                @if($filter === 'today')
                    Today's Quests
                @elseif($filter === 'upcoming')
                    Upcoming Challenges
                @elseif($filter === 'completed')
                    Completed Tasks
                @elseif($filter === 'pending')
                    Pending Work
                @else
                    My Workspace
                @endif
            </h5>
        </div>
    </div>

    <!-- Center Section: Search Bar -->
    <div class="d-flex align-items-center flex-grow-1 justify-content-center px-4 max-w-lg">
        <form action="{{ route('todos.index') }}" method="GET" class="position-relative w-100" style="max-width: 380px;">
            <input type="hidden" name="filter" value="{{ $filter ?? 'all' }}">
            <input 
                type="text" 
                name="search" 
                value="{{ $search ?? '' }}"
                placeholder="Search tasks... (Ctrl + K)" 
                class="form-control glass-input ps-5 py-2 border-0 w-100"
                style="border-radius: 12px; font-size: 0.85rem;"
                id="search-input"
            >
            <i class="bi bi-search position-absolute start-0 top-50 translate-y-50 ms-3 text-muted" style="pointer-events: none; font-size: 0.85rem; transform: translateY(-50%);"></i>
            @if($search)
                <a href="{{ route('todos.index', ['filter' => $filter]) }}" class="position-absolute end-0 top-50 translate-y-50 me-3 text-muted hover:text-slate-200" style="transform: translateY(-50%); font-size: 0.85rem;">
                    <i class="bi bi-x-circle-fill"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- Right Section: Actions & Settings -->
    <div class="d-flex align-items-center gap-3">
        <!-- Theme Switch Toggle Button -->
        <button onclick="toggleTheme()" class="btn border-0 p-2 text-muted" style="border-radius: 10px; background: var(--border-color); color: var(--text-muted) !important;" title="Toggle Theme">
            <i class="bi bi-sun-fill theme-icon-light"></i>
            <i class="bi bi-moon-stars-fill theme-icon-dark"></i>
        </button>

        <!-- Notification Bell -->
        <button class="btn border-0 p-2 text-muted position-relative" style="border-radius: 10px; background: var(--border-color);" title="Notifications">
            <i class="bi bi-bell-fill"></i>
            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle" style="width: 8px; height: 8px;"></span>
        </button>

        <!-- Quick Create Button -->
        <button class="btn btn-primary d-none d-md-flex align-items-center gap-2 px-3 py-2" style="background: var(--accent-primary); border: none; border-radius: 12px; font-size: 0.85rem; font-weight: 600;" data-bs-toggle="modal" data-bs-target="#createTaskModal">
            <i class="bi bi-plus-lg"></i>
            <span>Add Quest</span>
        </button>
    </div>
</nav>

<!-- Custom styling helper for navbar icons -->
<style>
    /* CSS logic to toggle icons based on theme variable */
    [data-theme="dark"] .theme-icon-light { display: block; }
    [data-theme="dark"] .theme-icon-dark { display: none; }
    [data-theme="light"] .theme-icon-light { display: none; }
    [data-theme="light"] .theme-icon-dark { display: block; }
</style>

<script>
    // Add global hotkey listener for search focus (Ctrl + K)
    document.addEventListener('keydown', function(event) {
        if ((event.ctrlKey || event.metaKey) && event.key === 'k') {
            event.preventDefault();
            const searchInput = document.getElementById('search-input');
            if (searchInput) {
                searchInput.focus();
            }
        }
    });
</script>
