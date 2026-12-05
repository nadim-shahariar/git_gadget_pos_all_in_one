@extends('layouts.app')
@section('title', 'CRM leads')

@section('content')
<section class="content-header">
    <h1>Leads <small>pipeline and follow-ups</small></h1>
</section>

<section class="content">
    <div class="row">
        @foreach($pipeline as $key => $stage)
            <div class="col-md-2 col-xs-6">
                <div class="info-box">
                    <span class="info-box-icon bg-aqua"><i class="fas fa-user-plus"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ $stage['label'] }}</span>
                        <span class="info-box-number">{{ $stage['count'] }}</span>
                        <span class="progress-description">{{ number_format($stage['value'], 2) }} value</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">New lead</h3></div>
                <div class="box-body">
                    <form method="POST" action="{{ route('crm.leads.store') }}">
                        {{ csrf_field() }}
                        <div class="form-group"><input type="text" name="name" class="form-control" placeholder="Name *" required></div>
                        <div class="form-group"><input type="text" name="mobile" class="form-control" placeholder="Mobile"></div>
                        <div class="form-group"><input type="email" name="email" class="form-control" placeholder="Email"></div>
                        <div class="form-group">
                            <select name="source" class="form-control">
                                <option value="">Source</option>
                                <option value="walk_in">Walk in</option>
                                <option value="phone">Phone</option>
                                <option value="facebook">Facebook</option>
                                <option value="website">Website</option>
                                <option value="referral">Referral</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-xs-6"><input type="number" step="0.01" name="value" class="form-control" placeholder="Deal value"></div>
                            <div class="col-xs-6"><input type="date" name="follow_up_date" class="form-control"></div>
                        </div>
                        <div class="form-group" style="margin-top:8px;"><textarea name="note" class="form-control" rows="2" placeholder="Note"></textarea></div>
                        <button class="btn btn-primary btn-sm">Add lead</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Pipeline</h3></div>
                <div class="box-body table-responsive">
                    <table class="table table-striped">
                        <thead>
                        <tr><th>Lead</th><th>Contact</th><th>Source</th><th>Follow up</th><th>Value</th><th>Status</th><th></th></tr>
                        </thead>
                        <tbody>
                        @forelse($leads as $lead)
                            <tr>
                                <td>{{ $lead->name }}</td>
                                <td>{{ $lead->mobile }}<br><small class="text-muted">{{ $lead->email }}</small></td>
                                <td>{{ $lead->source }}</td>
                                <td>
                                    {{ optional($lead->follow_up_date)->format('d M Y') }}
                                    @if($lead->follow_up_date && $lead->follow_up_date->isPast() && !in_array($lead->status, ['won','lost']))
                                        <span class="label label-warning">overdue</span>
                                    @endif
                                </td>
                                <td>{{ number_format($lead->value, 2) }}</td>
                                <td>
                                    <form method="POST" action="{{ route('crm.leads.status', $lead->id) }}">
                                        {{ csrf_field() }}
                                        <select name="status" class="form-control input-sm" onchange="this.form.submit()">
                                            @foreach($statuses as $value => $label)
                                                <option value="{{ $value }}" @if($lead->status === $value) selected @endif>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('crm.leads.destroy', $lead->id) }}">
                                        {{ csrf_field() }}{{ method_field('DELETE') }}
                                        <button class="btn btn-xs btn-danger">×</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-muted">No leads yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
