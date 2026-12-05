@extends('layouts.app')
@section('title', 'Gym')

@section('content')
<section class="content-header">
    <h1>Gym <small>plans, members and renewals</small></h1>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-4">
            <div class="info-box bg-green">
                <span class="info-box-icon"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Active members</span>
                    <span class="info-box-number">{{ $active }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-yellow">
                <span class="info-box-icon"><i class="fas fa-clock"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Expiring in 7 days</span>
                    <span class="info-box-number">{{ $expiring }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-aqua">
                <span class="info-box-icon"><i class="fas fa-money-bill"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Collected from active members</span>
                    <span class="info-box-number">{{ number_format($monthly, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Plans</h3></div>
                <div class="box-body">
                    <table class="table table-condensed">
                        <thead><tr><th>Plan</th><th>Price</th><th>Days</th><th></th></tr></thead>
                        <tbody>
                        @forelse($plans as $plan)
                            <tr>
                                <td>{{ $plan->name }}</td>
                                <td>{{ number_format($plan->price, 2) }}</td>
                                <td>{{ $plan->duration_days }}</td>
                                <td>
                                    <form method="POST" action="{{ route('gym.plans.destroy', $plan->id) }}">
                                        {{ csrf_field() }}{{ method_field('DELETE') }}
                                        <button class="btn btn-xs btn-danger">×</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted">No plans yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>

                    <hr/>
                    <form method="POST" action="{{ route('gym.plans.store') }}">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <input type="text" name="name" class="form-control" placeholder="Plan name (e.g. Monthly)" required>
                        </div>
                        <div class="form-group">
                            <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required>
                        </div>
                        <div class="form-group">
                            <input type="number" name="duration_days" class="form-control" placeholder="Duration in days" value="30" required>
                        </div>
                        <button class="btn btn-primary btn-sm">Add plan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Members</h3></div>
                <div class="box-body">
                    <table class="table table-striped">
                        <thead>
                        <tr><th>Member</th><th>Mobile</th><th>Plan</th><th>Expiry</th><th>Paid</th><th>Status</th><th></th></tr>
                        </thead>
                        <tbody>
                        @forelse($members as $member)
                            <tr>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->mobile }}</td>
                                <td>{{ optional($member->plan)->name }}</td>
                                <td>
                                    {{ optional($member->expiry_date)->format('d M Y') }}
                                    @if($member->expiry_date && $member->expiry_date->isPast())
                                        <span class="label label-danger">expired</span>
                                    @endif
                                </td>
                                <td>{{ number_format($member->amount_paid, 2) }}</td>
                                <td>
                                    <span class="label {{ $member->status === 'active' ? 'label-success' : 'label-default' }}">
                                        {{ ucfirst($member->status) }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <form method="POST" action="{{ route('gym.members.renew', $member->id) }}" style="display:inline">
                                        {{ csrf_field() }}
                                        <button class="btn btn-xs btn-default">Renew</button>
                                    </form>
                                    <form method="POST" action="{{ route('gym.members.destroy', $member->id) }}" style="display:inline">
                                        {{ csrf_field() }}{{ method_field('DELETE') }}
                                        <button class="btn btn-xs btn-danger">×</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-muted">No members yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>

                    <hr/>
                    <form method="POST" action="{{ route('gym.members.store') }}" class="row">
                        {{ csrf_field() }}
                        <div class="col-md-4">
                            <input type="text" name="name" class="form-control" placeholder="Member name" required>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="mobile" class="form-control" placeholder="Mobile">
                        </div>
                        <div class="col-md-3">
                            <select name="gym_plan_id" class="form-control" required>
                                <option value="">Select plan</option>
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}">{{ $plan->name }} ({{ number_format($plan->price, 2) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary btn-block">Add member</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
