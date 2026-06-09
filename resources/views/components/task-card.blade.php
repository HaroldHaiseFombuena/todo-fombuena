@props(['todo'])

<div id="todo-{{ $todo->id }}" class="task-item glass-card mb-3 p-3" style="border: 1px solid var(--border-color); background-color: var(--bg-card); border-radius: 16px;">
    
    <!-- Read-Only View -->
    <div class="display-container d-flex align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3 min-w-0 flex-grow-1">
            <!-- Text Content -->
            <div class="min-w-0">
                <span class="fw-semibold text-truncate d-block {{ $todo->status === 'completed' ? 'text-decoration-line-through opacity-50' : '' }}" 
                      style="color: var(--text-main); font-size: 0.95rem;">
                    {{ $todo->title }}
                </span>
                
                <!-- Badges & Indicators -->
                <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                    <!-- Priority badge -->
                    @if($todo->priority === 'high')
                        <span class="badge text-uppercase font-semibold px-2 py-1" style="background: rgba(255, 176, 32, 0.12); color: var(--color-warning); font-size: 0.65rem; border: 1px solid rgba(255, 176, 32, 0.25); border-radius: 6px;">High</span>
                    @elseif($todo->priority === 'medium')
                        <span class="badge text-uppercase font-semibold px-2 py-1" style="background: rgba(108, 92, 231, 0.12); color: var(--accent-primary); font-size: 0.65rem; border: 1px solid rgba(108, 92, 231, 0.25); border-radius: 6px;">Medium</span>
                    @else
                        <span class="badge text-uppercase font-semibold px-2 py-1" style="background: rgba(0, 210, 255, 0.12); color: var(--accent-secondary); font-size: 0.65rem; border: 1px solid rgba(0, 210, 255, 0.25); border-radius: 6px;">Low</span>
                    @endif

                    <!-- Due date display -->
                    @if($todo->due_date)
                        @php
                            $isOverdue = $todo->due_date->isPast() && $todo->status === 'pending';
                        @endphp
                        <span class="d-flex align-items-center gap-1 font-medium" style="font-size: 0.75rem; color: {{ $isOverdue ? 'var(--color-warning)' : 'var(--text-muted)' }};">
                            <i class="bi bi-clock{{ $isOverdue ? '-fill text-warning' : '' }}"></i>
                            {{ $todo->due_date->format('M d, Y g:i A') }}
                            @if($isOverdue)
                                <span class="fw-bold">(Overdue)</span>
                            @endif
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Task Actions (Edit / Delete) -->
        <div class="d-flex align-items-center gap-2 shrink-0">
            <!-- Navigate to Edit Page -->
            <a href="{{ route('todos.edit', $todo) }}" class="btn btn-sm py-1.5 px-3 d-flex align-items-center gap-1.5 btn-action-edit text-decoration-none" style="border-radius: 10px; border: 1px solid var(--border-color); background: rgba(108, 92, 231, 0.08); color: var(--accent-primary); font-size: 0.82rem; font-weight: 600; transition: all 0.2s;" title="Edit Quest">
                <i class="bi bi-pencil-square"></i>
                <span>Edit</span>
            </a>
            
            <!-- Delete Form -->
            <form action="{{ route('todos.destroy', $todo) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm py-1.5 px-3 d-flex align-items-center gap-1.5 hover-danger-btn" style="border-radius: 10px; border: 1px solid var(--border-color); background: rgba(239, 68, 68, 0.08); color: #ef4444; font-size: 0.82rem; font-weight: 600; transition: all 0.2s;" title="Delete Quest">
                    <i class="bi bi-trash3"></i>
                    <span>Delete</span>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    /* Styling adjustments for actions */
    .btn-action-edit:hover {
        background: rgba(108, 92, 231, 0.16) !important;
        border-color: var(--accent-primary) !important;
        transform: translateY(-1px);
    }
    .hover-danger-btn:hover {
        color: #FFFFFF !important;
        background: #ef4444 !important;
        border-color: #ef4444 !important;
        transform: translateY(-1px);
    }
</style>
