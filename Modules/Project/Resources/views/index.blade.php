@extends('layouts.app')
@section('title', 'Projects')

@section('content')
<section class="content-header">
    <h1>Projects <small>tasks and progress</small></h1>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-4">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">New project</h3></div>
                <div class="box-body">
                    <form method="POST" action="{{ route('project.store') }}">
                        {{ csrf_field() }}
                        <div class="form-group"><input type="text" name="name" class="form-control" placeholder="Project name *" required></div>
                        <div class="form-group"><input type="text" name="client" class="form-control" placeholder="Client"></div>
                        <div class="form-group"><input type="number" step="0.01" name="budget" class="form-control" placeholder="Budget"></div>
                        <div class="row">
                            <div class="col-xs-6"><input type="date" name="start_date" class="form-control"></div>
                            <div class="col-xs-6"><input type="date" name="due_date" class="form-control"></div>
                        </div>
                        <div class="form-group" style="margin-top:8px;"><textarea name="note" class="form-control" rows="2" placeholder="Note"></textarea></div>
                        <button class="btn btn-primary btn-sm">Create project</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            @forelse($projects as $project)
                @php
                    $total = $project->tasks->count();
                    $done = $project->tasks->where('is_done', true)->count();
                    $percent = $total ? round($done * 100 / $total) : 0;
                @endphp
                <div class="box box-solid">
                    <div class="box-header with-border">
                        <h3 class="box-title">{{ $project->name }}
                            <small class="text-muted">{{ $project->client }}</small>
                        </h3>
                        <div class="box-tools">
                            <form method="POST" action="{{ route('project.destroy', $project->id) }}" style="display:inline">
                                {{ csrf_field() }}{{ method_field('DELETE') }}
                                <button class="btn btn-xs btn-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="progress progress-xs">
                            <div class="progress-bar progress-bar-success" style="width: {{ $percent }}%"></div>
                        </div>
                        <small class="text-muted">{{ $done }}/{{ $total }} tasks · Budget {{ number_format($project->budget, 2) }}
                            @if($project->due_date) · due {{ $project->due_date->format('d M Y') }} @endif
                        </small>

                        <ul class="list-unstyled" style="margin-top:10px;">
                            @foreach($project->tasks as $task)
                                <li style="margin-bottom:4px;">
                                    <form method="POST" action="{{ route('project.tasks.toggle', $task->id) }}" style="display:inline">
                                        {{ csrf_field() }}
                                        <button class="btn btn-xs {{ $task->is_done ? 'btn-success' : 'btn-default' }}">
                                            {{ $task->is_done ? '✓' : '○' }}
                                        </button>
                                    </form>
                                    <span style="{{ $task->is_done ? 'text-decoration:line-through;color:#999' : '' }}">{{ $task->title }}</span>
                                    @if($task->assigned_to)<small class="text-muted">· {{ $task->assigned_to }}</small>@endif
                                    @if($task->due_date)<small class="text-muted">· {{ $task->due_date->format('d M') }}</small>@endif
                                </li>
                            @endforeach
                        </ul>

                        <form method="POST" action="{{ route('project.tasks.store', $project->id) }}" class="row">
                            {{ csrf_field() }}
                            <div class="col-xs-6"><input type="text" name="title" class="form-control input-sm" placeholder="New task" required></div>
                            <div class="col-xs-3"><input type="text" name="assigned_to" class="form-control input-sm" placeholder="Assignee"></div>
                            <div class="col-xs-2"><input type="date" name="due_date" class="form-control input-sm"></div>
                            <div class="col-xs-1"><button class="btn btn-sm btn-primary">+</button></div>
                        </form>
                    </div>
                </div>
            @empty
                <div class="box box-solid"><div class="box-body text-muted">No projects yet.</div></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
