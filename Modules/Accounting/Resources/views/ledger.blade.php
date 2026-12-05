@extends('layouts.app')
@section('title', 'Ledger')

@section('content')
<section class="content-header">
    <h1>Ledger <small>{{ $account->name }} ({{ $account->account_number }})</small></h1>
</section>

<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Entries</h3>
            <div class="box-tools"><a href="{{ route('accounting.index') }}" class="btn btn-xs btn-default">Back</a></div>
        </div>
        <div class="box-body table-responsive">
            <table class="table table-striped">
                <thead><tr><th>Date</th><th>Ref</th><th>Narration</th><th class="text-right">Debit</th><th class="text-right">Credit</th><th class="text-right">Balance</th></tr></thead>
                <tbody>
                @forelse($lines as $line)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($line->entry_date)->format('d M Y') }}</td>
                        <td>{{ $line->ref_no }}</td>
                        <td>{{ $line->narration }}</td>
                        <td class="text-right">{{ number_format($line->debit, 2) }}</td>
                        <td class="text-right">{{ number_format($line->credit, 2) }}</td>
                        <td class="text-right">{{ number_format($line->running_balance, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted">No entries for this account.</td></tr>
                @endforelse
                </tbody>
            </table>
            <h4 class="text-right">Closing balance: {{ number_format($balance, 2) }}</h4>
        </div>
    </div>
</section>
@endsection
