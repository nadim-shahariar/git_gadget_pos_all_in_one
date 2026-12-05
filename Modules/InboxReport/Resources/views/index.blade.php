@extends('layouts.app')
@section('title', 'Inbox')
@section('content')
<section class="content-header"><h1>Inbox <small>{{ $unread }} unread</small></h1></section>
<section class="content">
  <div class="row">
    <div class="col-md-4">
      <div class="box box-primary">
        <div class="box-header with-border"><h3 class="box-title">Save a report or note</h3></div>
        <div class="box-body">
          <form method="POST" action="{{ route('inbox.store') }}">
            {{ csrf_field() }}
            <div class="form-group"><input type="text" name="subject" class="form-control" placeholder="Subject" required></div>
            <div class="form-group"><textarea name="body" class="form-control" rows="6" placeholder="Paste a report, a note or an email body"></textarea></div>
            <button class="btn btn-primary btn-sm">Save to inbox</button>
          </form>
          <p class="help-block" style="margin-top:12px">IMAP ingestion can be wired to this list later — every item already carries its source.</p>
        </div>
      </div>
    </div>
    <div class="col-md-8">
      <div class="box box-primary">
        <div class="box-header with-border"><h3 class="box-title">Messages</h3></div>
        <div class="box-body">
          @forelse($items as $item)
            <div class="well well-sm" style="{{ $item->is_read ? 'opacity:.65' : '' }}">
              <strong>{{ $item->subject }}</strong>
              @if(!$item->is_read)<span class="label label-warning">unread</span>@endif
              <small class="text-muted pull-right">{{ $item->created_at->diffForHumans() }}</small>
              <p style="white-space:pre-wrap;margin:8px 0 6px;">{{ \Illuminate\Support\Str::limit($item->body, 400) }}</p>
              @if(!$item->is_read)
                <form method="POST" action="{{ route('inbox.read', $item->id) }}" style="display:inline">
                  {{ csrf_field() }}<button class="btn btn-xs btn-default">Mark read</button>
                </form>
              @endif
              <form method="POST" action="{{ route('inbox.destroy', $item->id) }}" style="display:inline">
                {{ csrf_field() }}{{ method_field('DELETE') }}
                <button class="btn btn-xs btn-danger">×</button>
              </form>
            </div>
          @empty
            <p class="text-muted">Inbox is empty.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
