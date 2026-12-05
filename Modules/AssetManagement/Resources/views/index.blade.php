@extends('layouts.app')
@section('title', 'Assets')

@section('content')
<section class="content-header">
    <h1>Assets <small>equipment, value and status</small></h1>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-4">
            <div class="info-box bg-aqua">
                <span class="info-box-icon"><i class="fas fa-boxes"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Assets in use</span>
                    <span class="info-box-number">{{ $assets->where('status', '!=', 'disposed')->count() }}</span>
                </div>
            </div>
            <div class="info-box bg-green">
                <span class="info-box-icon"><i class="fas fa-coins"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Purchase value</span>
                    <span class="info-box-number">{{ number_format($totalValue, 2) }}</span>
                </div>
            </div>

            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">New asset</h3></div>
                <div class="box-body">
                    <form method="POST" action="{{ route('asset.store') }}">
                        {{ csrf_field() }}
                        <div class="form-group"><input type="text" name="name" class="form-control" placeholder="Asset name *" required></div>
                        <div class="row">
                            <div class="col-xs-6"><input type="text" name="code" class="form-control" placeholder="Code"></div>
                            <div class="col-xs-6"><input type="text" name="category" class="form-control" placeholder="Category"></div>
                        </div>
                        <div class="form-group" style="margin-top:8px;"><input type="text" name="location" class="form-control" placeholder="Location / branch"></div>
                        <div class="row">
                            <div class="col-xs-6"><input type="date" name="purchase_date" class="form-control"></div>
                            <div class="col-xs-6"><input type="number" step="0.01" name="purchase_cost" class="form-control" placeholder="Cost"></div>
                        </div>
                        <button class="btn btn-primary btn-sm" style="margin-top:8px;">Add asset</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Asset register</h3></div>
                <div class="box-body table-responsive">
                    <table class="table table-striped">
                        <thead><tr><th>Asset</th><th>Code</th><th>Category</th><th>Location</th><th>Purchased</th><th>Cost</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                        @forelse($assets as $asset)
                            <tr>
                                <td>{{ $asset->name }}</td>
                                <td>{{ $asset->code }}</td>
                                <td>{{ $asset->category }}</td>
                                <td>{{ $asset->location }}</td>
                                <td>{{ optional($asset->purchase_date)->format('d M Y') }}</td>
                                <td>{{ number_format($asset->purchase_cost, 2) }}</td>
                                <td>
                                    <form method="POST" action="{{ route('asset.status', $asset->id) }}">
                                        {{ csrf_field() }}
                                        <select name="status" class="form-control input-sm" onchange="this.form.submit()">
                                            @foreach($statuses as $value => $label)
                                                <option value="{{ $value }}" @if($asset->status === $value) selected @endif>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('asset.destroy', $asset->id) }}">
                                        {{ csrf_field() }}{{ method_field('DELETE') }}
                                        <button class="btn btn-xs btn-danger">×</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-muted">No assets yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
