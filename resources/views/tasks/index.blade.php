@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-tasks me-2"></i>Task Management</h1>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                <i class="fas fa-plus me-1"></i>Add Task
            </button>
        </div>

        <!-- Project Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('tasks.index') }}" class="row g-3">
                    <div class="col-md-6">
                        <label for="project_filter" class="form-label">Filter by Project</label>
                        <select name="project_id" id="project_filter" class="form-select" onchange="this.form.submit()">
                            <option value="">All Projects</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tasks List -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Tasks 
                    @if(request('project_id'))
                        - {{ $projects->find(request('project_id'))->name ?? 'Unknown Project' }}
                    @endif
                    <small class="text-muted">(Drag to reorder)</small>
                </h5>
            </div>
            <div class="card-body p-0">
                @if($tasks->count() > 0)
                    <div id="tasksList">
                        @foreach($tasks as $task)
                            <div class="task-item p-3 border-bottom" data-task-id="{{ $task->id }}">
                                <div class="row align-items-center">
                                    <div class="col-1">
                                        <span class="badge bg-secondary priority-badge">{{ $task->priority }}</span>
                                    </div>
                                    <div class="col-6">
                                        <h6 class="mb-1">{{ $task->name }}</h6>
                                        @if($task->project)
                                            <small class="text-muted">
                                                <i class="fas fa-folder me-1"></i>{{ $task->project->name }}
                                            </small>
                                        @endif
                                    </div>
                                    <div class="col-3">
                                        <small class="text-muted">
                                            Created: {{ $task->created_at->format('M d, Y') }}
                                        </small>
                                    </div>
                                    <div class="col-2 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-1" 
                                                data-bs-toggle="modal" data-bs-target="#editTaskModal{{ $task->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form class="d-inline" method="POST" action="{{ route('tasks.destroy', $task->id) }}" 
                                              onsubmit="return confirm('Are you sure you want to delete this task?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center p-5">
                        <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No tasks found</h5>
                        <p class="text-muted">Create your first task to get started!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Add Task Modal -->
<div class="modal fade" id="addTaskModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('tasks.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add New Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="taskName" class="form-label">Task Name</label>
                        <input type="text" class="form-control" id="taskName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="taskProject" class="form-label">Project</label>
                        <select class="form-select" id="taskProject" name="project_id">
                            <option value="">No Project</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Task</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Task Modals -->
@foreach($tasks as $task)
<div class="modal fade" id="editTaskModal{{ $task->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('tasks.update', $task->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editTaskName{{ $task->id }}" class="form-label">Task Name</label>
                        <input type="text" class="form-control" id="editTaskName{{ $task->id }}" 
                               name="name" value="{{ $task->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="editTaskProject{{ $task->id }}" class="form-label">Project</label>
                        <select class="form-select" id="editTaskProject{{ $task->id }}" name="project_id">
                            <option value="">No Project</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" 
                                        {{ $task->project_id == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Task</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize SortableJS for drag and drop
    const tasksList = document.getElementById('tasksList');
    if (tasksList) {
        new Sortable(tasksList, {
            animation: 150,
            ghostClass: 'sortable-ghost',
            onEnd: function(evt) {
                const taskIds = [];
                tasksList.querySelectorAll('.task-item').forEach(function(item) {
                    taskIds.push(item.getAttribute('data-task-id'));
                });
                
                // Send AJAX request to update priorities
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                
                $.post('{{ route("tasks.reorder") }}', {
                    task_ids: taskIds
                })
                .done(function(response) {
                    // Update priority badges
                    tasksList.querySelectorAll('.task-item').forEach(function(item, index) {
                        const priorityBadge = item.querySelector('.priority-badge');
                        if (priorityBadge) {
                            priorityBadge.textContent = index + 1;
                        }
                    });
                })
                .fail(function() {
                    alert('Error updating task order. Please refresh the page.');
                });
            }
        });
    }
});
</script>
@endpush