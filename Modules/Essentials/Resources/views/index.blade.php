@extends('layouts.app')
@section('title', 'HR')
@section('content')
<section class="content-header"><h1>HR <small>employees and today's attendance</small></h1></section>
<section class="content">
  <div class="row">
    @foreach(['present'=>'bg-green','absent'=>'bg-red','late'=>'bg-yellow','leave'=>'bg-aqua'] as $k=>$t)
      <div class="col-md-3">
        <div class="info-box {{ $t }}">
          <div class="info-box-content">
            <span class="info-box-text">{{ ucfirst($k) }} today</span>
            <span class="info-box-number">{{ $stats[$k] }}</span>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  <div class="row">
    <div class="col-md-4">
      <div class="box box-primary">
        <div class="box-header with-border"><h3 class="box-title">New employee</h3></div>
        <div class="box-body">
          <form method="POST" action="{{ route('hr.employees.store') }}">
            {{ csrf_field() }}
            <div class="form-group"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
            <div class="form-group"><input type="text" name="designation" class="form-control" placeholder="Designation"></div>
            <div class="form-group"><input type="text" name="phone" class="form-control" placeholder="Phone"></div>
            <div class="form-group"><input type="number" step="0.01" name="salary" class="form-control" placeholder="Monthly salary"></div>
            <button class="btn btn-primary btn-sm">Add employee</button>
          </form>
          <p class="help-block" style="margin-top:10px">Monthly payroll: <strong>{{ number_format($monthlyPayroll,2) }}</strong></p>
        </div>
      </div>
    </div>
    <div class="col-md-8">
      <div class="box box-primary">
        <div class="box-header with-border"><h3 class="box-title">Attendance · {{ \Carbon\Carbon::parse($today)->format('d M Y') }}</h3></div>
        <div class="box-body table-responsive">
          <table class="table table-striped">
            <thead><tr><th>Employee</th><th>Designation</th><th>Salary</th><th>Today</th></tr></thead>
            <tbody>
            @forelse($employees as $employee)
              @php $row = $attendance->get($employee->id); @endphp
              <tr>
                <td>
                  {{ $employee->name }}
                  <form method="POST" action="{{ route('hr.employees.destroy', $employee->id) }}" style="display:inline">
                    {{ csrf_field() }}{{ method_field('DELETE') }}
                    <button class="btn btn-xs btn-danger">×</button>
                  </form>
                </td>
                <td>{{ $employee->designation }}</td>
                <td>{{ number_format($employee->salary, 2) }}</td>
                <td>
                  <form method="POST" action="{{ route('hr.attendance.mark') }}">
                    {{ csrf_field() }}
                    <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                    <select name="status" class="form-control input-sm" onchange="this.form.submit()">
                      @foreach(['present','absent','late','leave'] as $s)
                        <option value="{{ $s }}" @if($row && $row->status === $s) selected @endif>{{ ucfirst($s) }}</option>
                      @endforeach
                    </select>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-muted">No employees yet.</td></tr>
            @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
