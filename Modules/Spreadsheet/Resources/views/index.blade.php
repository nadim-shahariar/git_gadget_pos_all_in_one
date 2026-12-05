@extends('layouts.app')
@section('title', 'Sheets')
@section('content')
<section class="content-header"><h1>Sheets <small>quick tables you can edit</small></h1></section>
<section class="content">
  <div class="box box-primary">
    <div class="box-body">
      <table class="table table-condensed">
        <tbody>
        @forelse($sheets as $sheet)
          <tr>
            <td><a href="{{ route('sheets.edit', $sheet->id) }}">{{ $sheet->name }}</a></td>
            <td><small class="text-muted">updated {{ $sheet->updated_at->diffForHumans() }}</small></td>
            <td>
              <form method="POST" action="{{ route('sheets.destroy', $sheet->id) }}">
                {{ csrf_field() }}{{ method_field('DELETE') }}
                <button class="btn btn-xs btn-danger">×</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td class="text-muted">No sheets yet.</td></tr>
        @endforelse
        </tbody>
      </table>
      <hr/>
      <form method="POST" action="{{ route('sheets.store') }}" class="form-inline">
        {{ csrf_field() }}
        <input type="text" name="name" class="form-control" placeholder="Sheet name" required>
        <button class="btn btn-primary">Create sheet</button>
      </form>
    </div>
  </div>
</section>
@endsection
