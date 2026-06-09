@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <!-- Breadcrumbs / Back navigation -->
            <div class="mb-4">
                <a href="{{ route('todos.index') }}" class="text-decoration-none d-inline-flex align-items-center gap-2" style="color: var(--accent-primary); font-weight: 600; font-size: 0.9rem; transition: transform 0.2s;" onmouseover="this.style.transform='translateX(-3px)'" onmouseout="this.style.transform='none'">
                    <i class="bi bi-arrow-left"></i> Back to Workspace
                </a>
            </div>

            <!-- Edit Form Glass Card -->
            <div class="glass-card p-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="d-flex align-items-center justify-content-center text-white" style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary)); box-shadow: 0 4px 15px rgba(108, 92, 231, 0.35);">
                        <i class="bi bi-pencil-square" style="font-size: 1.15rem;"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0" style="color: var(--text-main);">Modify Quest</h4>
                        <p class="text-muted mb-0" style="font-size: 0.8rem;">Update details for your quest below.</p>
                    </div>
                </div>

                <form action="{{ route('todos.update', $todo) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <!-- Title Input -->
                    <div class="mb-4">
                        <label class="form-label text-uppercase text-muted font-semibold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Quest Name</label>
                        <input type="text" name="title" value="{{ old('title', $todo->title) }}" class="form-control glass-input py-2.5 px-3 border-0" style="border-radius: 10px; font-size: 0.88rem;" required>
                    </div>

                    <div class="row g-3 mb-4">
                        <!-- Priority Select -->
                        <div class="col-md-6">
                            <label class="form-label text-uppercase text-muted font-semibold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Priority</label>
                            <select name="priority" class="form-select glass-input py-2.5 px-3 border-0" style="border-radius: 10px; font-size: 0.88rem;">
                                <option value="normal" {{ $todo->priority === 'normal' ? 'selected' : '' }}>Low</option>
                                <option value="medium" {{ $todo->priority === 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ $todo->priority === 'high' ? 'selected' : '' }}>High</option>
                            </select>
                        </div>

                        <!-- Status Select -->
                        <div class="col-md-6">
                            <label class="form-label text-uppercase text-muted font-semibold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Status</label>
                            <select name="status" class="form-select glass-input py-2.5 px-3 border-0" style="border-radius: 10px; font-size: 0.88rem;">
                                <option value="pending" {{ $todo->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="completed" {{ $todo->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                    </div>

                    <!-- Due Date Input -->
                    <div class="mb-5">
                        <label class="form-label text-uppercase text-muted font-semibold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Due Date</label>
                        <input type="datetime-local" name="due_date" value="{{ old('due_date', $todo->due_date ? $todo->due_date->format('Y-m-d\TH:i') : '') }}" class="form-control glass-input py-2.5 px-3 border-0" style="border-radius: 10px; font-size: 0.88rem;">
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-end gap-3">
                        <a href="{{ route('todos.index') }}" class="btn py-2 px-4 d-flex align-items-center justify-content-center" style="background: rgba(255, 255, 255, 0.05); border: 1px solid var(--border-color); border-radius: 10px; font-size: 0.88rem; font-weight: 600; color: var(--text-main); transition: all 0.2s;">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary py-2 px-4 d-flex align-items-center justify-content-center" style="background: var(--accent-primary); border: none; border-radius: 10px; font-size: 0.88rem; font-weight: 600; transition: all 0.2s;">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<style>
    /* Input element styling */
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

    /* Option Dropdowns contrast */
    .glass-input option {
        background-color: var(--bg-card) !important;
        color: var(--text-main) !important;
    }

    /* Select chevron icons */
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
