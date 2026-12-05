@extends('layouts.app')
@section('title', 'Pages')
@section('content')
<section class="content-header"><h1>Pages <small>CMS content with public URLs</small></h1></section>
<section class="content">
  <div class="row">
    <div class="col-md-5">
      <div class="box box-primary">
        <div class="box-header with-border"><h3 class="box-title">New page</h3></div>
        <div class="box-body">
          <form method="POST" action="{{ route('cms.pages.store') }}">
            {{ csrf_field() }}
            <div class="form-group"><input type="text" name="title" class="form-control" placeholder="Page title" required></div>
            <div class="form-group"><textarea name="body" class="form-control" rows="8" placeholder="Page content" required></textarea></div>
            <label><input type="checkbox" name="is_published" value="1" checked> Published</label>
            <div style="margin-top:10px"><button class="btn btn-primary btn-sm">Save page</button></div>
          </form>
        </div>
      </div>
    </div>
    <div class="col-md-7">
      <div class="box box-primary">
        <div class="box-header with-border"><h3 class="box-title">Pages</h3></div>
        <div class="box-body">
          <table class="table table-condensed">
            <thead><tr><th>Title</th><th>Public URL</th><th></th></tr></thead>
            <tbody>
            @forelse($pages as $page)
              <tr>
                <td>{{ $page->title }} @if(!$page->is_published)<span class="label label-default">draft</span>@endif</td>
                <td><a href="{{ route('cms.public', $page->slug) }}" target="_blank">/p/{{ $page->slug }}</a></td>
                <td>
                  <form method="POST" action="{{ route('cms.pages.destroy', $page->id) }}">
                    {{ csrf_field() }}{{ method_field('DELETE') }}
                    <button class="btn btn-xs btn-danger">×</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="3" class="text-muted">No pages yet.</td></tr>
            @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
