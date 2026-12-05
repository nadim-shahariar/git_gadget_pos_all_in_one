@extends('layouts.app')
@section('title', 'API access')

@section('content')
<section class="content-header">
    <h1>API access <small>tokens for the Connector API</small></h1>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-5">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Tokens</h3></div>
                <div class="box-body">
                    <table class="table table-condensed">
                        <thead><tr><th>Name</th><th>Token</th><th>Last used</th><th></th></tr></thead>
                        <tbody>
                        @forelse($tokens as $token)
                            <tr>
                                <td>{{ $token->name }}</td>
                                <td><code style="font-size:11px">{{ substr($token->token, 0, 12) }}…</code></td>
                                <td><small class="text-muted">{{ optional($token->last_used_at)->diffForHumans() ?: 'never' }}</small></td>
                                <td>
                                    <form method="POST" action="{{ route('connector.tokens.destroy', $token->id) }}">
                                        {{ csrf_field() }}{{ method_field('DELETE') }}
                                        <button class="btn btn-xs btn-danger">Revoke</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted">No tokens yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                    <hr/>
                    <form method="POST" action="{{ route('connector.tokens.store') }}">
                        {{ csrf_field() }}
                        <div class="form-group"><input type="text" name="name" class="form-control" placeholder="Token name (e.g. Mobile app)" required></div>
                        <button class="btn btn-primary btn-sm">Generate token</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Endpoints</h3></div>
                <div class="box-body">
                    <p>Send the token as <code>Authorization: Bearer &lt;token&gt;</code> or <code>?token=</code>.</p>
                    <table class="table table-condensed">
                        <tr><td><code>GET /api/connector/products</code></td><td>Products with price and stock</td></tr>
                        <tr><td><code>GET /api/connector/customers</code></td><td>Customers with balance</td></tr>
                        <tr><td><code>GET /api/connector/sales</code></td><td>Recent sales with totals</td></tr>
                    </table>
                    <pre style="font-size:11px">curl -H "Authorization: Bearer &lt;token&gt;" {{ url('/api/connector/products') }}</pre>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
