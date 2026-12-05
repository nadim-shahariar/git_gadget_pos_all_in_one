@extends('layouts.app')
@section('title', 'Manufacturing')

@section('content')
<section class="content-header">
    <h1>Manufacturing <small>recipes and production orders</small></h1>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-5">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Recipes</h3></div>
                <div class="box-body">
                    <table class="table table-condensed">
                        <thead><tr><th>Output</th><th>Qty</th><th>Ingredients</th><th></th></tr></thead>
                        <tbody>
                        @forelse($recipes as $recipe)
                            <tr>
                                <td>{{ $recipe->output_name }}</td>
                                <td>{{ $recipe->output_qty }}</td>
                                <td><small class="text-muted">{{ $recipe->ingredientLines()->count() }} items</small></td>
                                <td>
                                    <form method="POST" action="{{ route('manufacturing.recipes.destroy', $recipe->id) }}">
                                        {{ csrf_field() }}{{ method_field('DELETE') }}
                                        <button class="btn btn-xs btn-danger">×</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted">No recipes yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>

                    <hr/>
                    <form method="POST" action="{{ route('manufacturing.recipes.store') }}">
                        {{ csrf_field() }}
                        <div class="form-group"><input type="text" name="output_name" class="form-control" placeholder="Finished product *" required></div>
                        <div class="form-group"><input type="number" step="0.01" name="output_qty" class="form-control" value="1" placeholder="Output qty" required></div>
                        <div class="form-group">
                            <textarea name="ingredients" class="form-control" rows="4" placeholder="Ingredients, one per line&#10;Flour 2kg&#10;Sugar 500g"></textarea>
                        </div>
                        <button class="btn btn-primary btn-sm">Save recipe</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Production orders</h3></div>
                <div class="box-body table-responsive">
                    <table class="table table-striped">
                        <thead><tr><th>#</th><th>Product</th><th>Qty</th><th>Status</th><th>Completed</th><th></th></tr></thead>
                        <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ optional($order->recipe)->output_name }}</td>
                                <td>{{ $order->qty }}</td>
                                <td>
                                    <span class="label {{ $order->status === 'completed' ? 'label-success' : ($order->status === 'in_progress' ? 'label-warning' : 'label-default') }}">
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </td>
                                <td>{{ optional($order->completed_at)->format('d M Y H:i') }}</td>
                                <td>
                                    @if($order->status !== 'completed')
                                        <form method="POST" action="{{ route('manufacturing.orders.advance', $order->id) }}">
                                            {{ csrf_field() }}
                                            <button class="btn btn-xs btn-default">
                                                {{ $order->status === 'planned' ? 'Start' : 'Complete' }}
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-muted">No production orders yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>

                    <hr/>
                    <form method="POST" action="{{ route('manufacturing.orders.store') }}" class="row">
                        {{ csrf_field() }}
                        <div class="col-md-6">
                            <select name="recipe_id" class="form-control" required>
                                <option value="">Select recipe</option>
                                @foreach($recipes as $recipe)
                                    <option value="{{ $recipe->id }}">{{ $recipe->output_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3"><input type="number" step="0.01" name="qty" class="form-control" value="1" required></div>
                        <div class="col-md-3"><button class="btn btn-primary btn-block">Add order</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
