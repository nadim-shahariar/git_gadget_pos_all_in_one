@extends('layouts.app')
@section('title', 'Repair jobs')

@section('content')
<section class="content-header">
    <h1>Repair jobs <small>intake, status tracking and delivery</small></h1>
</section>

<section class="content">
    <div class="row">
        @foreach(['pending' => 'bg-yellow', 'in_progress' => 'bg-aqua', 'ready' => 'bg-green', 'delivered' => 'bg-gray'] as $key => $theme)
            <div class="col-md-3">
                <div class="info-box {{ $theme }}">
                    <span class="info-box-icon"><i class="fas fa-tools"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ ucfirst(str_replace('_', ' ', $key)) }}</span>
                        <span class="info-box-number">{{ $stats[$key] }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">New job</h3></div>
                <div class="box-body">
                    <form method="POST" action="{{ route('repair.jobs.store') }}">
                        {{ csrf_field() }}
                        <div class="form-group"><input type="text" name="customer_name" class="form-control" placeholder="Customer name *" required></div>
                        <div class="form-group"><input type="text" name="mobile" class="form-control" placeholder="Mobile"></div>
                        <div class="form-group"><input type="text" name="device" class="form-control" placeholder="Device (e.g. iPhone 13) *" required></div>
                        <div class="row">
                            <div class="col-xs-6"><input type="text" name="brand" class="form-control" placeholder="Brand"></div>
                            <div class="col-xs-6"><input type="text" name="model" class="form-control" placeholder="Model"></div>
                        </div>
                        <div class="form-group" style="margin-top:8px;"><input type="text" name="serial_no" class="form-control" placeholder="IMEI / serial"></div>
                        <div class="form-group"><textarea name="problem" class="form-control" rows="2" placeholder="Reported problem"></textarea></div>
                        <div class="form-group"><input type="number" step="0.01" name="estimated_cost" class="form-control" placeholder="Estimated cost"></div>
                        <button class="btn btn-primary btn-sm">Create job</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">All jobs</h3></div>
                <div class="box-body table-responsive">
                    <table class="table table-striped">
                        <thead>
                        <tr><th>Job</th><th>Customer</th><th>Device</th><th>Problem</th><th>Status</th><th>Cost</th><th></th></tr>
                        </thead>
                        <tbody>
                        @forelse($jobs as $job)
                            <tr>
                                <td>{{ $job->job_no }}<br><small class="text-muted">{{ optional($job->received_date)->format('d M') }}</small></td>
                                <td>{{ $job->customer_name }}<br><small class="text-muted">{{ $job->mobile }}</small></td>
                                <td>{{ $job->device }}<br><small class="text-muted">{{ trim($job->brand.' '.$job->model) }}</small></td>
                                <td>{{ \Illuminate\Support\Str::limit($job->problem, 40) }}</td>
                                <td>
                                    <form method="POST" action="{{ route('repair.jobs.status', $job->id) }}">
                                        {{ csrf_field() }}
                                        <select name="status" class="form-control input-sm" onchange="this.form.submit()">
                                            @foreach($statuses as $value => $label)
                                                <option value="{{ $value }}" @if($job->status === $value) selected @endif>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td>{{ number_format($job->final_cost ?: $job->estimated_cost, 2) }}</td>
                                <td>
                                    <form method="POST" action="{{ route('repair.jobs.destroy', $job->id) }}">
                                        {{ csrf_field() }}{{ method_field('DELETE') }}
                                        <button class="btn btn-xs btn-danger">×</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-muted">No repair jobs yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
