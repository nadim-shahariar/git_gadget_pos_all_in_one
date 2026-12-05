@extends('layouts.app')
@section('title', 'Accounting')

@section('content')
<section class="content-header">
    <h1>Accounting <small>accounts, journals and trial balance</small></h1>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-4">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Chart of accounts</h3></div>
                <div class="box-body">
                    <table class="table table-condensed">
                        <thead><tr><th>Account</th><th>No.</th><th></th></tr></thead>
                        <tbody>
                        @forelse($accounts as $account)
                            <tr>
                                <td>{{ $account->name }}</td>
                                <td><small class="text-muted">{{ $account->account_number }}</small></td>
                                <td><a href="{{ route('accounting.ledger', $account->id) }}" class="btn btn-xs btn-default">Ledger</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted">No accounts yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                    <hr/>
                    <form method="POST" action="{{ route('accounting.accounts.store') }}">
                        {{ csrf_field() }}
                        <div class="form-group"><input type="text" name="name" class="form-control" placeholder="Account name (e.g. Cash)" required></div>
                        <div class="form-group"><input type="text" name="account_number" class="form-control" placeholder="Account number (optional)"></div>
                        <button class="btn btn-primary btn-sm">Add account</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">New journal entry</h3></div>
                <div class="box-body">
                    <form method="POST" action="{{ route('accounting.journals.store') }}">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-md-3"><input type="date" name="entry_date" class="form-control" value="{{ now()->toDateString() }}" required></div>
                            <div class="col-md-3"><input type="text" name="ref_no" class="form-control" placeholder="Ref no."></div>
                            <div class="col-md-6"><input type="text" name="narration" class="form-control" placeholder="Narration"></div>
                        </div>
                        <table class="table table-condensed" style="margin-top:10px;">
                            <thead><tr><th style="width:55%">Account</th><th>Debit</th><th>Credit</th></tr></thead>
                            <tbody>
                            @for($i = 0; $i < 3; $i++)
                                <tr>
                                    <td>
                                        <select name="account_id[]" class="form-control input-sm">
                                            <option value="">—</option>
                                            @foreach($accounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->account_number }} · {{ $account->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><input type="number" step="0.01" name="debit[]" class="form-control input-sm" placeholder="0.00"></td>
                                    <td><input type="number" step="0.01" name="credit[]" class="form-control input-sm" placeholder="0.00"></td>
                                </tr>
                            @endfor
                            </tbody>
                        </table>
                        <p class="help-block">Total debit must equal total credit.</p>
                        <button class="btn btn-primary btn-sm">Post journal</button>
                    </form>
                </div>
            </div>

            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Trial balance</h3></div>
                <div class="box-body table-responsive">
                    <table class="table table-condensed">
                        <thead><tr><th>Account</th><th class="text-right">Debit</th><th class="text-right">Credit</th></tr></thead>
                        <tbody>
                        @foreach($accounts as $account)
                            @php $row = $totals->get($account->id); @endphp
                            @if($row)
                                <tr>
                                    <td>{{ $account->name }}</td>
                                    <td class="text-right">{{ number_format($row->total_debit, 2) }}</td>
                                    <td class="text-right">{{ number_format($row->total_credit, 2) }}</td>
                                </tr>
                            @endif
                        @endforeach
                        <tr style="font-weight:600;border-top:2px solid #ddd;">
                            <td>Total</td>
                            <td class="text-right">{{ number_format($sum_debit, 2) }}</td>
                            <td class="text-right">{{ number_format($sum_credit, 2) }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Recent journals</h3></div>
                <div class="box-body table-responsive">
                    <table class="table table-striped">
                        <thead><tr><th>Date</th><th>Ref</th><th>Narration</th><th>Lines</th></tr></thead>
                        <tbody>
                        @forelse($journals as $journal)
                            <tr>
                                <td>{{ $journal->entry_date->format('d M Y') }}</td>
                                <td>{{ $journal->ref_no }}</td>
                                <td>{{ $journal->narration }}</td>
                                <td>
                                    @foreach($journal->lines as $line)
                                        <small>{{ optional($line->account)->name }}: Dr {{ number_format($line->debit, 2) }} / Cr {{ number_format($line->credit, 2) }}</small><br>
                                    @endforeach
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted">No journals posted yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
