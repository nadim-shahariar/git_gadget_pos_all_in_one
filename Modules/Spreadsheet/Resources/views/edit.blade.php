@extends('layouts.app')
@section('title', $sheet->name)
@section('content')
<section class="content-header"><h1>{{ $sheet->name }} <small>10 × 6 grid</small></h1></section>
<section class="content">
  <form method="POST" action="{{ route('sheets.save', $sheet->id) }}">
    {{ csrf_field() }}
    <div class="box box-primary">
      <div class="box-body table-responsive">
        <table class="table table-bordered" style="table-layout:fixed">
          <tbody>
          @for($r = 0; $r < 10; $r++)
            <tr>
              @for($c = 0; $c < 6; $c++)
                <td style="padding:2px">
                  <input type="text" name="cells[{{ $r }}][{{ $c }}]" value="{{ $sheet->cell($r, $c) }}"
                         class="form-control input-sm" style="border:0;box-shadow:none">
                </td>
              @endfor
            </tr>
          @endfor
          </tbody>
        </table>
      </div>
      <div class="box-footer">
        <button class="btn btn-primary">Save sheet</button>
        <a href="{{ route('sheets.index') }}" class="btn btn-default">Back</a>
      </div>
    </div>
  </form>
</section>
@endsection
