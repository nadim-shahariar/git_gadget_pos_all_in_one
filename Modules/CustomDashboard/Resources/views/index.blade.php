@extends('layouts.app')
@section('title', 'Dashboard widgets')

@section('content')
<section class="content-header"><h1>Dashboard <small>your widgets</small></h1></section>
<section class="content">
    <div class="box box-solid">
        <div class="box-body">
            <strong>Show widgets:</strong>
            @foreach($widgets as $widget)
                <form method="POST" action="{{ route('widgets.toggle') }}" style="display:inline">
                    {{ csrf_field() }}
                    <input type="hidden" name="kind" value="{{ $widget->kind }}">
                    <button class="btn btn-xs {{ $widget->is_active ? 'btn-success' : 'btn-default' }}">
                        {{ \Modules\CustomDashboard\Entities\DashboardWidget::kinds()[$widget->kind] ?? $widget->kind }}
                    </button>
                </form>
            @endforeach
        </div>
    </div>

    <div class="row">
        @if(isset($data['sales_today']))
            <div class="col-md-4">
                <div class="info-box bg-green">
                    <span class="info-box-icon"><i class="fas fa-shopping-cart"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Sales today</span>
                        <span class="info-box-number">{{ number_format($data['sales_today']['total'], 2) }}</span>
                        <span class="progress-description">{{ $data['sales_today']['orders'] }} orders</span>
                    </div>
                </div>
            </div>
        @endif

        @if(isset($data['low_stock']))
            <div class="col-md-4">
                <div class="box box-warning">
                    <div class="box-header with-border"><h3 class="box-title">Low stock</h3></div>
                    <div class="box-body">
                        <ul class="list-unstyled" style="margin:0">
                            @forelse($data['low_stock'] as $row)
                                <li>{{ $row->name }} <span class="label label-warning pull-right">{{ (int) $row->stock }}</span></li>
                            @empty
                                <li class="text-muted">Everything is above the alert level.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        @if(isset($data['top_products']))
            <div class="col-md-4">
                <div class="box box-primary">
                    <div class="box-header with-border"><h3 class="box-title">Top products</h3></div>
                    <div class="box-body">
                        <ul class="list-unstyled" style="margin:0">
                            @forelse($data['top_products'] as $row)
                                <li>{{ $row->name }} <span class="label label-info pull-right">{{ (int) $row->qty }}</span></li>
                            @empty
                                <li class="text-muted">No sales yet.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
