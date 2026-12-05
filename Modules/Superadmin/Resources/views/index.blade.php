@extends('layouts.app')
@section('title', 'SaaS packages')

@section('content')
<section class="content-header">
    <h1>SaaS <small>packages, subscriptions and tenants</small></h1>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-3">
            <div class="info-box bg-aqua"><span class="info-box-icon"><i class="fas fa-cubes"></i></span>
                <div class="info-box-content"><span class="info-box-text">Packages</span><span class="info-box-number">{{ $packages->count() }}</span></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box bg-green"><span class="info-box-icon"><i class="fas fa-check"></i></span>
                <div class="info-box-content"><span class="info-box-text">Active subscriptions</span><span class="info-box-number">{{ $active }}</span></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box bg-yellow"><span class="info-box-icon"><i class="fas fa-coins"></i></span>
                <div class="info-box-content"><span class="info-box-text">Est. MRR</span><span class="info-box-number">{{ number_format($mrr, 2) }}</span></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box bg-blue"><span class="info-box-icon"><i class="fas fa-store"></i></span>
                <div class="info-box-content"><span class="info-box-text">Tenants</span><span class="info-box-number">{{ $tenants->count() }}</span></div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-5">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Packages</h3></div>
                <div class="box-body table-responsive">
                    <table class="table table-condensed">
                        <thead><tr><th>Package</th><th>Price</th><th>Days</th><th></th></tr></thead>
                        <tbody>
                        @forelse($packages as $package)
                            <tr>
                                <td>{{ $package->name }}
                                    @if($package->featureLines()->count())
                                        <br><small class="text-muted">{{ $package->featureLines()->implode(', ') }}</small>
                                    @endif
                                </td>
                                <td>{{ number_format($package->price, 2) }}</td>
                                <td>{{ $package->duration_days }}</td>
                                <td>
                                    <form method="POST" action="{{ route('saas.packages.destroy', $package->id) }}">
                                        {{ csrf_field() }}{{ method_field('DELETE') }}
                                        <button class="btn btn-xs btn-danger">×</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted">No packages yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                    <hr/>
                    <form method="POST" action="{{ route('saas.packages.store') }}">
                        {{ csrf_field() }}
                        <div class="form-group"><input type="text" name="name" class="form-control" placeholder="Package name *" required></div>
                        <div class="row">
                            <div class="col-xs-4"><input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required></div>
                            <div class="col-xs-4"><input type="number" name="duration_days" class="form-control" value="30" placeholder="Days"></div>
                            <div class="col-xs-4"><input type="number" name="max_locations" class="form-control" value="1" placeholder="Locations"></div>
                        </div>
                        <div class="form-group" style="margin-top:8px;"><textarea name="features" class="form-control" rows="2" placeholder="Features, one per line"></textarea></div>
                        <button class="btn btn-primary btn-sm">Add package</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Subscriptions</h3></div>
                <div class="box-body table-responsive">
                    <table class="table table-striped">
                        <thead><tr><th>Tenant</th><th>Package</th><th>Ends</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                        @forelse($subscriptions as $sub)
                            @php $tenant = $tenants->firstWhere('id', $sub->business_id); @endphp
                            <tr>
                                <td>{{ optional($tenant)->name ?? ('#'.$sub->business_id) }}</td>
                                <td>{{ optional($sub->package)->name }}</td>
                                <td>{{ optional($sub->ends_at)->format('d M Y') }}</td>
                                <td><span class="label {{ $sub->status === 'active' ? 'label-success' : 'label-default' }}">{{ ucfirst($sub->status) }}</span></td>
                                <td>
                                    @if($sub->status === 'active')
                                        <form method="POST" action="{{ route('saas.subscriptions.cancel', $sub->id) }}">
                                            {{ csrf_field() }}
                                            <button class="btn btn-xs btn-default">Cancel</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-muted">No subscriptions yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                    <hr/>
                    <form method="POST" action="{{ route('saas.subscriptions.store') }}" class="row">
                        {{ csrf_field() }}
                        <div class="col-md-5">
                            <select name="business_id" class="form-control" required>
                                <option value="">Select tenant</option>
                                @foreach($tenants as $tenant)
                                    <option value="{{ $tenant->id }}">{{ $tenant->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select name="package_id" class="form-control" required>
                                <option value="">Select package</option>
                                @foreach($packages as $package)
                                    <option value="{{ $package->id }}">{{ $package->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3"><button class="btn btn-primary btn-block">Subscribe</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
