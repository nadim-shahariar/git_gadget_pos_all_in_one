@extends('layouts.app')
@section('title', 'Product catalogue')

@section('content')
<section class="content-header"><h1>Catalogue links <small>share your products publicly</small></h1></section>
<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border"><h3 class="box-title">Links</h3></div>
        <div class="box-body">
            <table class="table table-condensed">
                <thead><tr><th>Title</th><th>Public link</th><th></th></tr></thead>
                <tbody>
                @forelse($links as $link)
                    <tr>
                        <td>{{ $link->title }}</td>
                        <td><a href="{{ route('catalogue.public', $link->token) }}" target="_blank">{{ route('catalogue.public', $link->token) }}</a></td>
                        <td>
                            <form method="POST" action="{{ route('catalogue.links.destroy', $link->id) }}">
                                {{ csrf_field() }}{{ method_field('DELETE') }}
                                <button class="btn btn-xs btn-danger">Revoke</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-muted">No links yet.</td></tr>
                @endforelse
                </tbody>
            </table>
            <hr/>
            <form method="POST" action="{{ route('catalogue.links.store') }}" class="form-inline">
                {{ csrf_field() }}
                <input type="text" name="title" class="form-control" placeholder="Catalogue title" required>
                <button class="btn btn-primary">Create public link</button>
            </form>
        </div>
    </div>
</section>
@endsection
