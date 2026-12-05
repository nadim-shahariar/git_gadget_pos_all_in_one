@extends('layouts.app')
@section('title', 'Field force')
@section('content')
<section class="content-header"><h1>Field force <small>reps and customer visits</small></h1></section>
<section class="content">
  <div class="row">
    <div class="col-md-4">
      <div class="box box-primary">
        <div class="box-header with-border"><h3 class="box-title">Reps</h3></div>
        <div class="box-body">
          <ul class="list-unstyled">
            @forelse($reps as $rep)
              <li>{{ $rep->name }} <small class="text-muted">{{ $rep->phone }}</small></li>
            @empty
              <li class="text-muted">No reps yet.</li>
            @endforelse
          </ul>
          <hr/>
          <form method="POST" action="{{ route('fieldforce.reps.store') }}">
            {{ csrf_field() }}
            <div class="form-group"><input type="text" name="name" class="form-control" placeholder="Rep name" required></div>
            <div class="form-group"><input type="text" name="phone" class="form-control" placeholder="Phone"></div>
            <button class="btn btn-primary btn-sm">Add rep</button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-md-8">
      <div class="box box-primary">
        <div class="box-header with-border"><h3 class="box-title">Visits</h3></div>
        <div class="box-body table-responsive">
          <table class="table table-striped">
            <thead><tr><th>Date</th><th>Rep</th><th>Customer</th><th>Outcome</th><th>Note</th></tr></thead>
            <tbody>
            @forelse($visits as $visit)
              <tr>
                <td>{{ $visit->visit_date->format('d M Y') }}</td>
                <td>{{ optional($visit->rep)->name }}</td>
                <td>{{ $visit->customer_name }}</td>
                <td><span class="label label-info">{{ ucfirst($visit->outcome) }}</span></td>
                <td><small>{{ $visit->note }}</small></td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-muted">No visits logged.</td></tr>
            @endforelse
            </tbody>
          </table>
          <hr/>
          <form method="POST" action="{{ route('fieldforce.visits.store') }}" class="row">
            {{ csrf_field() }}
            <div class="col-md-3">
              <select name="rep_id" class="form-control" required>
                <option value="">Rep</option>
                @foreach($reps as $rep)<option value="{{ $rep->id }}">{{ $rep->name }}</option>@endforeach
              </select>
            </div>
            <div class="col-md-3"><input type="text" name="customer_name" class="form-control" placeholder="Customer" required></div>
            <div class="col-md-2"><input type="date" name="visit_date" class="form-control" value="{{ now()->toDateString() }}" required></div>
            <div class="col-md-2">
              <select name="outcome" class="form-control">
                <option value="interested">Interested</option>
                <option value="order">Order placed</option>
                <option value="follow_up">Follow up</option>
                <option value="not_interested">Not interested</option>
              </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary btn-block">Log visit</button></div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
