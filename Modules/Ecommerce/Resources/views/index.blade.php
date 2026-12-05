@extends('layouts.app')
@section('title', 'Online orders')
@section('content')
<section class="content-header"><h1>Online orders <small>storefront links and incoming orders</small></h1></section>
<section class="content">
  <div class="row">
    <div class="col-md-4">
      <div class="box box-primary">
        <div class="box-header with-border"><h3 class="box-title">Shop links</h3></div>
        <div class="box-body">
          <table class="table table-condensed">
            <tbody>
            @forelse($links as $link)
              <tr>
                <td>{{ $link->title }}<br><small><a href="{{ route('ecommerce.shop', $link->token) }}" target="_blank">/shop/{{ substr($link->token,0,8) }}…</a></small></td>
              </tr>
            @empty
              <tr><td class="text-muted">No shop links yet.</td></tr>
            @endforelse
            </tbody>
          </table>
          <hr/>
          <form method="POST" action="{{ route('ecommerce.links.store') }}">
            {{ csrf_field() }}
            <div class="form-group"><input type="text" name="title" class="form-control" placeholder="Shop title" required></div>
            <button class="btn btn-primary btn-sm">Create shop</button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-md-8">
      <div class="box box-primary">
        <div class="box-header with-border"><h3 class="box-title">Orders</h3></div>
        <div class="box-body table-responsive">
          <table class="table table-striped">
            <thead><tr><th>Order</th><th>Customer</th><th>Item</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($orders as $order)
              <tr>
                <td>{{ $order->order_no }}<br><small class="text-muted">{{ $order->created_at->format('d M H:i') }}</small></td>
                <td>{{ $order->customer_name }}<br><small class="text-muted">{{ $order->mobile }}</small></td>
                <td>{{ $order->product_name }} × {{ (int) $order->qty }}</td>
                <td>{{ number_format($order->total, 2) }}</td>
                <td>
                  <form method="POST" action="{{ route('ecommerce.orders.status', $order->id) }}">
                    {{ csrf_field() }}
                    <select name="status" class="form-control input-sm" onchange="this.form.submit()">
                      @foreach(\Modules\Ecommerce\Entities\Order::statuses() as $v => $l)
                        <option value="{{ $v }}" @if($order->status === $v) selected @endif>{{ $l }}</option>
                      @endforeach
                    </select>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-muted">No online orders yet.</td></tr>
            @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
