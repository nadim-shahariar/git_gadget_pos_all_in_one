<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $link->title }} — {{ $business->name }}</title>
<style>body{font-family:-apple-system,Segoe UI,Roboto,sans-serif;background:#f5f7fa;margin:0;padding:24px;color:#1f2937}
.wrap{max-width:720px;margin:0 auto}label{display:block;font-size:13px;color:#6b7280;margin:10px 0 4px}
input,select,textarea{width:100%;padding:9px 11px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;box-sizing:border-box}
button{margin-top:14px;background:#2563eb;color:#fff;border:0;border-radius:8px;padding:11px 18px;font-size:14px;cursor:pointer}
.ok{background:#ecfdf5;border:1px solid #a7f3d0;color:#047857;padding:10px 14px;border-radius:8px;margin-bottom:14px}
.bad{background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:10px 14px;border-radius:8px;margin-bottom:14px}
.card{background:#fff;border-radius:12px;padding:22px;box-shadow:0 2px 12px rgba(0,0,0,.06)}h1{margin:0 0 4px;font-size:22px}</style>
</head><body><div class="wrap">
<div class="card">
  <h1>{{ $link->title }}</h1>
  <p style="color:#6b7280;margin-top:0">{{ $business->name }}</p>
  @php $status = session('status'); @endphp
  @if($status)<div class="{{ $status['success'] ? 'ok' : 'bad' }}">{{ $status['msg'] }}</div>@endif
  <form method="POST" action="{{ route('ecommerce.order', $link->token) }}">
    {{ csrf_field() }}
    <label>Your name</label><input type="text" name="customer_name" required>
    <label>Mobile</label><input type="text" name="mobile" required>
    <label>Address</label><textarea name="address" rows="2"></textarea>
    <label>Product</label>
    <select name="variation_id" required>
      @foreach($products as $product)
        <option value="{{ $product->variation_id }}" @if($product->stock <= 0) disabled @endif>
          {{ $product->name }} — {{ number_format($product->price, 2) }}@if($product->stock <= 0) (out of stock)@endif
        </option>
      @endforeach
    </select>
    <label>Quantity</label><input type="number" name="qty" value="1" min="1" required>
    <button>Place order</button>
  </form>
</div></div></body></html>
