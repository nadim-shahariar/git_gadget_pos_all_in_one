@extends('layouts.app')
@section('title', 'AI assistance')

@section('content')
<section class="content-header">
    <h1>AI assistance <small>product copy, report summaries, SMS</small></h1>
</section>

<section class="content">
    @if(!$configured)
        <div class="callout callout-warning">
            <h4>OpenAI key missing</h4>
            <p>Add <code>OPENAI_API_KEY=sk-...</code> to <code>.env</code> and run <code>php artisan config:clear</code>. Until then drafts are disabled — nothing is faked.</p>
        </div>
    @endif

    <div class="row">
        <div class="col-md-5">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Generate</h3></div>
                <div class="box-body">
                    <form method="POST" action="{{ route('ai.generate') }}">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <select name="kind" class="form-control">
                                <option value="product_description">Product description</option>
                                <option value="report_summary">Report summary</option>
                                <option value="marketing_sms">Marketing SMS</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <textarea name="prompt" class="form-control" rows="6" placeholder="Product name, features, audience… or paste the numbers to summarise" required></textarea>
                        </div>
                        <button class="btn btn-primary" @if(!$configured) disabled @endif>Generate</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Recent drafts</h3></div>
                <div class="box-body">
                    @forelse($drafts as $draft)
                        <div class="well well-sm">
                            <small class="text-muted">{{ str_replace('_', ' ', $draft->kind) }} · {{ $draft->created_at->diffForHumans() }}</small>
                            <p style="white-space:pre-wrap;margin:6px 0;">{{ $draft->output }}</p>
                            <form method="POST" action="{{ route('ai.drafts.destroy', $draft->id) }}">
                                {{ csrf_field() }}{{ method_field('DELETE') }}
                                <button class="btn btn-xs btn-danger">Delete</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted">No drafts yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
