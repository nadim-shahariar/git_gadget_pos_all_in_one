@extends('layouts.auth2')
@section('title', 'Live demo')

@section('content')
<style>
    .demo-card { transition: box-shadow .15s ease, transform .15s ease; }
    .demo-card:hover { box-shadow: 0 8px 24px rgba(0,0,0,.12); transform: translateY(-2px); }
    .demo-group-title { margin: 28px 0 10px; font-weight: 600; }
    .demo-badge { font-size: 11px; }
</style>

<div class="container" style="padding: 28px 15px 60px;">
    <div class="text-center" style="background:#fff;border-radius:12px;padding:22px;margin-bottom:8px;">
        <h2 style="margin:0 0 6px;color:#111827;">git_gadget Pos All in One — Live Demo</h2>
        <p style="margin:0;color:#4b5563;">
            Pick any business type. We build a ready shop with products, customers, purchases and
            sales, then log you straight in — no signup needed.
        </p>
    </div>

    @foreach($groups as $group => $categories)
        <h4 class="demo-group-title">{{ $group }}</h4>
        <div class="row">
            @foreach($categories as $category)
                <div class="col-md-3 col-sm-4 col-xs-6" style="margin-bottom:15px;">
                    <a href="{{ url('/demo/'.$category->slug) }}" style="text-decoration:none;color:inherit;">
                        <div class="demo-card" style="border:1px solid #e4e7ec;border-radius:10px;padding:14px;background:#fff;height:100%;">
                            <div style="font-weight:600;font-size:14px;line-height:1.3;">{{ $category->name }}</div>
                            <div class="text-muted demo-badge" style="margin-top:6px;">Try demo &rarr;</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endforeach

    <div class="text-center" style="margin-top:34px;">
        <a href="{{ url('/business/register') }}" class="btn btn-default">Register your own business</a>
    </div>
</div>
@endsection
