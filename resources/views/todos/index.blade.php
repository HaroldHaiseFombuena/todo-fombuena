@extends('layouts.app')

@section('content')
@php
    $hour = now()->hour;
    $greeting = 'Good evening';
    if ($hour < 12) {
        $greeting = 'Good morning';
    } elseif ($hour < 18) {
        $greeting = 'Good afternoon';
    }
@endphp

<div class="container-fluid px-0">
    <!-- Welcome Header Banner -->
    <div class="row mb-5 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-extrabold mb-1" style="font-size: 2.2rem; font-weight: 800; tracking-wide: -0.5px;">
                {{ $greeting }}, <span class="bg-gradient-to-r" style="background: linear-gradient(135deg, var(--accent-primary) 0%, var(--accent-secondary) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Harold</span>
            </h2>
            <p class="text-muted mb-0" style="font-size: 0.95rem; color: var(--text-muted) !important;">
                Here is your productivity brief. You have completed <span class="fw-bold text-success" style="color: var(--color-success) !important;">{{ $completedCount }}</span> tasks so far.
            </p>
        </div>
        <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
            <button class="btn btn-primary d-md-none py-2 px-4 w-100" style="background: var(--accent-primary); border: none; border-radius: 12px; font-weight: 600;" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                <i class="bi bi-plus-lg me-2"></i>New Quest
            </button>
        </div>
    </div>

    <!-- Productivity Statistics Grid -->
    <div class="row g-4 mb-5">
        <div class="col-sm-6 col-xl-3">
            <div class="glass-card p-4 d-flex align-items-center gap-4">
                <div class="d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success" style="width: 48px; height: 48px; border-radius: 12px; color: var(--color-success) !important; background-color: rgba(0, 200, 150, 0.12) !important;">
                    <i class="bi bi-check2-circle fs-3"></i>
                </div>
                <div>
                    <span class="text-uppercase text-muted fw-bold d-block" style="font-size: 0.72rem; letter-spacing: 1px;">Completed</span>
                    <span class="fs-3 fw-bold" style="color: var(--text-main);">{{ $completedCount }}</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="glass-card p-4 d-flex align-items-center gap-4">
                <div class="d-flex align-items-center justify-content-center text-primary" style="width: 48px; height: 48px; border-radius: 12px; color: var(--accent-primary) !important; background-color: rgba(108, 92, 231, 0.12) !important;">
                    <i class="bi bi-hourglass-split fs-3"></i>
                </div>
                <div>
                    <span class="text-uppercase text-muted fw-bold d-block" style="font-size: 0.72rem; letter-spacing: 1px;">Pending</span>
                    <span class="fs-3 fw-bold" style="color: var(--text-main);">{{ $pendingCount }}</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="glass-card p-4 d-flex align-items-center gap-4">
                <div class="d-flex align-items-center justify-content-center text-warning" style="width: 48px; height: 48px; border-radius: 12px; color: var(--color-warning) !important; background-color: rgba(255, 176, 32, 0.12) !important;">
                    <i class="bi bi-lightning-charge-fill fs-3"></i>
                </div>
                <div>
                    <span class="text-uppercase text-muted fw-bold d-block" style="font-size: 0.72rem; letter-spacing: 1px;">Streak</span>
                    <span class="fs-3 fw-bold" style="color: var(--text-main);">{{ $streak }} {{ Str::plural('Day', $streak) }}</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="glass-card p-4 d-flex align-items-center gap-4">
                <div class="d-flex align-items-center justify-content-center text-info" style="width: 48px; height: 48px; border-radius: 12px; color: var(--accent-secondary) !important; background-color: rgba(0, 210, 255, 0.12) !important;">
                    <i class="bi bi-activity fs-3"></i>
                </div>
                <div>
                    <span class="text-uppercase text-muted fw-bold d-block" style="font-size: 0.72rem; letter-spacing: 1px;">Progress</span>
                    <span class="fs-3 fw-bold" style="color: var(--text-main);">{{ $completionRate }}%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Panel Rows -->
    <div class="row g-4">
        <!-- Left 8-col: Main Tasks Workspace -->
        <div class="col-lg-8">
            <!-- Focus of the Day Task (Featured Widget) -->
            @if($focusTask)
                <div class="glass-card p-4 mb-4 position-relative overflow-hidden focus-glow-card" style="border-left: 4px solid var(--accent-primary) !important;">
                    <div class="position-absolute end-0 top-0 p-3 opacity-10">
                        <i class="bi bi-bullseye text-white" style="font-size: 6rem; transform: translate(20px, -2px);"></i>
                    </div>
                    
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge" style="background: linear-gradient(135deg, var(--accent-primary) 0%, var(--accent-secondary) 100%); font-size: 0.7rem; font-weight: 700; text-transform: uppercase;">Focus of the Day</span>
                        @if($focusTask->due_date)
                            <span class="text-muted font-medium" style="font-size: 0.75rem;">Due {{ $focusTask->due_date->diffForHumans() }}</span>
                        @endif
                    </div>
                    
                    <div class="d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <h4 class="fw-bold mb-1" style="color: var(--text-main);">{{ $focusTask->title }}</h4>
                            <p class="text-muted mb-0" style="font-size: 0.85rem;">Concentrate fully on this target to maintain your streak.</p>
                        </div>
                        
                        <!-- Toggle Complete -->
                        <form action="{{ route('todos.update', $focusTask) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="title" value="{{ $focusTask->title }}">
                            <input type="hidden" name="priority" value="{{ $focusTask->priority }}">
                            <input type="hidden" name="status" value="completed">
                            <input type="hidden" name="due_date" value="{{ $focusTask->due_date ? $focusTask->due_date->format('Y-m-d\TH:i') : '' }}">
                            
                            <button type="submit" class="btn btn-light px-4 py-2" style="border-radius: 10px; font-size: 0.85rem; font-weight: 600; background: var(--text-main); color: var(--bg-primary); border: none;">
                                Complete
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Task List Title/Stats Header -->
            <div class="d-flex items-center justify-content-between mb-4 px-2">
                <h6 class="text-uppercase text-muted fw-bold mb-0" style="font-size: 0.78rem; letter-spacing: 1px;">Quests List ({{ $todos->count() }})</h6>
            </div>

            <!-- Validation alerts -->
            @if ($errors->any())
                <div class="alert alert-danger glass-card p-3 mb-4 text-xs" style="border-color: rgba(239, 68, 68, 0.2); background: rgba(239, 68, 68, 0.08);">
                    <ul class="mb-0 list-unstyled">
                        @foreach ($errors->all() as $error)
                            <li class="text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Tasks items listing -->
            <div class="tasks-container">
                @forelse($todos as $todo)
                    @include('components.task-card', ['todo' => $todo])
                @empty
                    <!-- Empty State -->
                    <div class="glass-card p-5 text-center">
                        <div class="d-flex align-items-center justify-content-center bg-opacity-10 text-muted mx-auto mb-4" style="width: 64px; height: 64px; border-radius: 50%; background: var(--border-color);">
                            <i class="bi bi-folder2-open fs-2 text-muted"></i>
                        </div>
                        <h5 class="fw-bold" style="color: var(--text-main);">Workspace is empty</h5>
                        <p class="text-muted" style="font-size: 0.88rem;">No quests match your selected view. Create a task to get rolling.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right 4-col: Analytics & Timelines -->
        <div class="col-lg-4">
            <!-- Weekly Chart Card -->
            <div class="glass-card p-4 mb-4">
                <h6 class="text-uppercase text-muted fw-bold mb-3" style="font-size: 0.72rem; letter-spacing: 1px;">Weekly Momentum</h6>
                <div style="height: 180px;">
                    <canvas id="analyticsChart"></canvas>
                </div>
            </div>

            <!-- Recent Tasks Timeline -->
            <div class="glass-card p-4">
                <h6 class="text-uppercase text-muted fw-bold mb-3" style="font-size: 0.72rem; letter-spacing: 1px;">Recent Activities</h6>
                <div class="timeline-container ps-3" style="border-left: 2px solid var(--border-color); margin-left: 8px;">
                    @forelse($recentTasks as $recent)
                        <div class="position-relative mb-4">
                            <span class="position-absolute start-0 translate-middle-x rounded-circle" style="width: 8px; height: 8px; left: -17px; top: 6px; background: {{ $recent->status === 'completed' ? 'var(--color-success)' : 'var(--accent-primary)' }};"></span>
                            <h6 class="mb-0 text-truncate font-semibold {{ $recent->status === 'completed' ? 'text-decoration-line-through opacity-50' : '' }}" style="font-size: 0.84rem; color: var(--text-main);">
                                {{ $recent->title }}
                            </h6>
                            <span class="text-muted" style="font-size: 0.7rem;">Modified {{ $recent->modified_date->diffForHumans() }}</span>
                        </div>
                    @empty
                        <p class="text-muted text-center py-3 mb-0" style="font-size: 0.8rem;">No recent activities logged.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Action Button for Quick Add on Mobile -->
<button class="fab d-md-none" data-bs-toggle="modal" data-bs-target="#createTaskModal">
    <i class="bi bi-plus-lg"></i>
</button>

<!-- Task Creation Modal -->
<div class="modal fade" id="createTaskModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card p-2 border-0" style="background-color: var(--bg-card); color: var(--text-main);">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Embark on a New Quest</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body border-0">
                <form action="{{ route('todos.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="status" value="pending">
                    
                    <div class="mb-3">
                        <label class="form-label text-uppercase text-muted font-semibold" style="font-size: 0.68rem; letter-spacing: 0.5px;">Quest Name</label>
                        <input type="text" name="title" class="form-control glass-input border-0 py-2.5" style="border-radius: 10px; font-size: 0.88rem;" placeholder="e.g. Prepare system test templates..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-uppercase text-muted font-semibold" style="font-size: 0.68rem; letter-spacing: 0.5px;">Priority</label>
                        <select name="priority" class="form-select glass-input border-0 py-2.5" style="border-radius: 10px; font-size: 0.88rem;">
                            <option value="normal">Low Priority</option>
                            <option value="medium">Medium Priority</option>
                            <option value="high">High Priority</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-uppercase text-muted font-semibold" style="font-size: 0.68rem; letter-spacing: 0.5px;">Due Date</label>
                        <input type="datetime-local" name="due_date" class="form-control glass-input border-0 py-2.5" style="border-radius: 10px; font-size: 0.88rem;">
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-0">
                        <button type="button" class="btn py-2 px-4" style="background: rgba(255, 255, 255, 0.05); border: 1px solid var(--border-color); border-radius: 10px; font-size: 0.85rem; color: var(--text-main);" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary py-2 px-4" style="background: var(--accent-primary); border: none; border-radius: 10px; font-size: 0.85rem; font-weight: 600;">Launch Quest</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Inline edit selectors toggling */
    .edit-form-container {
        display: none;
    }
    .task-item.is-editing .display-container {
        display: none !important;
    }
    .task-item.is-editing .edit-form-container {
        display: block !important;
    }

    /* Glow animation helper for Focus task card */
    .focus-glow-card {
        box-shadow: 0 0 25px rgba(108, 92, 231, 0.15) !important;
        animation: cardGlow 3s infinite alternate;
    }
    @keyframes cardGlow {
        0% { box-shadow: 0 0 20px rgba(108, 92, 231, 0.15) !important; }
        100% { box-shadow: 0 0 35px rgba(108, 92, 231, 0.3) !important; }
    }

    /* Bootstrap theme inputs */
    .glass-input {
        background-color: rgba(15, 23, 42, 0.35);
        border: 1px solid var(--border-color);
        color: var(--text-main);
        transition: all 0.25s ease;
    }
    .glass-input:focus {
        background-color: rgba(15, 23, 42, 0.5);
        border-color: var(--accent-primary);
        box-shadow: 0 0 10px rgba(108, 92, 231, 0.2);
        color: var(--text-main);
        outline: none;
    }
    [data-theme="light"] .glass-input {
        background-color: rgba(255, 255, 255, 0.7);
        color: var(--text-main);
    }
    [data-theme="light"] .glass-input:focus {
        background-color: #FFFFFF;
        color: var(--text-main);
    }

    /* Select option styling for contrast */
    .glass-input option {
        background-color: var(--bg-card) !important;
        color: var(--text-main) !important;
    }

    /* Placeholders high contrast styling */
    .glass-input::placeholder {
        color: var(--text-muted) !important;
        opacity: 0.7;
    }

    /* Form select arrow indicator contrast */
    .form-select.glass-input {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23f8fafc' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: right 0.75rem center !important;
        background-size: 16px 12px !important;
    }
    [data-theme="light"] .form-select.glass-input {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%230b1220' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: right 0.75rem center !important;
        background-size: 16px 12px !important;
    }
</style>
@endsection

@section('scripts')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let analyticsChart;

    function renderChart() {
        const ctx = document.getElementById('analyticsChart').getContext('2d');
        const theme = document.documentElement.getAttribute('data-theme');
        
        // Define colors matching dark/light themes
        const gridColor = theme === 'light' ? 'rgba(0, 0, 0, 0.05)' : 'rgba(255, 255, 255, 0.05)';
        const textColor = theme === 'light' ? '#64748B' : '#94A3B8';
        const accentColor = '#6C5CE7';
        const secondaryColor = '#00D2FF';

        if(analyticsChart) {
            analyticsChart.destroy();
        }

        analyticsChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartData['labels']) !!},
                datasets: [
                    {
                        label: 'Completed',
                        data: {!! json_encode($chartData['completed']) !!},
                        borderColor: accentColor,
                        backgroundColor: 'rgba(108, 92, 231, 0.1)',
                        fill: true,
                        tension: 0.38,
                        borderWidth: 2
                    },
                    {
                        label: 'Created',
                        data: {!! json_encode($chartData['created']) !!},
                        borderColor: secondaryColor,
                        backgroundColor: 'rgba(0, 210, 255, 0.05)',
                        fill: true,
                        tension: 0.38,
                        borderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: gridColor
                        },
                        ticks: {
                            color: textColor,
                            font: {
                                family: 'Outfit',
                                size: 10
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: gridColor
                        },
                        ticks: {
                            color: textColor,
                            precision: 0,
                            font: {
                                family: 'Outfit',
                                size: 10
                            }
                        }
                    }
                }
            }
        });
    }

    // Initialize Chart
    document.addEventListener("DOMContentLoaded", function() {
        renderChart();
        
        // Re-render chart on theme changes
        window.addEventListener('themeChanged', function() {
            renderChart();
        });
    });

    // Inline edit workflow logic helper
    function toggleEditMode(todoId) {
        const taskElement = document.getElementById(todoId);
        if (taskElement) {
            taskElement.classList.toggle('is-editing');
        }
    }
</script>
@endsection
