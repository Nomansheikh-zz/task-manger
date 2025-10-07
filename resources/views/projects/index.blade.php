@extends('layouts.app')

@section('title', 'Projects')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-folder me-2"></i>Projects</h1>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProjectModal">
                <i class="fas fa-plus me-1"></i>Add Project
            </button>
        </div>

        <!-- Projects List -->
        <div class="row">
            @if($projects->count() > 0)
                @foreach($projects as $project)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-folder me-2 text-primary"></i>
                                        {{ $project->name }}
                                    </h5>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary" type="button" 
                                                data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="#" 
                                                   data-bs-toggle="modal" data-bs-target="#editProjectModal{{ $project->id }}">
                                                    <i class="fas fa-edit me-2"></i>Edit
                                                </a>
                                            </li>
                                            <li>
                                                <form class="d-inline" method="POST" 
                                                      action="{{ route('projects.destroy', $project->id) }}" 
                                                      onsubmit="return confirm('Are you sure? This will delete all tasks in this project.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="fas fa-trash me-2"></i>Delete
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                
                                @if($project->description)
                                    <p class="card-text text-muted">{{ $project->description }}</p>
                                @else
                                    <p class="card-text text-muted">No description provided.</p>
                                @endif
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="fas fa-tasks me-1"></i>
                                        {{ $project->tasks_count }} task{{ $project->tasks_count != 1 ? 's' : '' }}
                                    </small>
                                    <a href="{{ route('tasks.index', ['project_id' => $project->id]) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        View Tasks
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12">
                    <div class="text-center p-5">
                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No projects found</h5>
                        <p class="text-muted">Create your first project to organize your tasks!</p>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProjectModal">
                            <i class="fas fa-plus me-1"></i>Create Project
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Add Project Modal -->
<div class="modal fade" id="addProjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('projects.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add New Project</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="projectName" class="form-label">Project Name</label>
                        <input type="text" class="form-control" id="projectName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="projectDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="projectDescription" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Project</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Project Modals -->
@foreach($projects as $project)
<div class="modal fade" id="editProjectModal{{ $project->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('projects.update', $project->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Project</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editProjectName{{ $project->id }}" class="form-label">Project Name</label>
                        <input type="text" class="form-control" id="editProjectName{{ $project->id }}" 
                               name="name" value="{{ $project->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="editProjectDescription{{ $project->id }}" class="form-label">Description</label>
                        <textarea class="form-control" id="editProjectDescription{{ $project->id }}" 
                                  name="description" rows="3">{{ $project->description }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Project</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection