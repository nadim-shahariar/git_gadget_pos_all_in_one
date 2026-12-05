@extends('layouts.app')
@section('title', 'To-dos')
@section('content')
<section class="content-header"><h1>To-dos <small>quick reminders</small></h1></section>
<section class="content">
  <div class="box box-primary">
    <div class="box-body">
      <form method="POST" action="{{ route('essentials.todo.store') }}" class="row">
        {{ csrf_field() }}
        <div class="col-md-6"><input type="text" name="title" class="form-control" placeholder="What needs doing?" required></div>
        <div class="col-md-3"><input type="date" name="due_date" class="form-control"></div>
        <div class="col-md-3"><button class="btn btn-primary btn-block">Add to-do</button></div>
      </form>
      <hr/>
      <ul class="list-unstyled">
        @forelse($todos as $todo)
          <li style="margin-bottom:6px">
            <form method="POST" action="{{ route('essentials.todo.toggle', $todo->id) }}" style="display:inline">
              {{ csrf_field() }}
              <button class="btn btn-xs {{ $todo->is_done ? 'btn-success' : 'btn-default' }}">{{ $todo->is_done ? '✓' : '○' }}</button>
            </form>
            <span style="{{ $todo->is_done ? 'text-decoration:line-through;color:#999' : '' }}">{{ $todo->title }}</span>
            @if($todo->due_date)<small class="text-muted">· due {{ $todo->due_date->format('d M') }}</small>@endif
          </li>
        @empty
          <li class="text-muted">Nothing to do.</li>
        @endforelse
      </ul>
    </div>
  </div>
</section>
@endsection
