<?php

namespace Modules\Accounting\Http\Controllers;

use App\Account;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\Journal;
use Modules\Accounting\Entities\JournalLine;

class AccountingController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $business_id = $this->businessId();

        $accounts = Account::where('business_id', $business_id)->orderBy('name')->get();

        $journals = Journal::with('lines.account')
            ->where('business_id', $business_id)
            ->orderByDesc('entry_date')->orderByDesc('id')
            ->limit(50)
            ->get();

        // Trial balance: debit and credit totals per account.
        $totals = JournalLine::query()
            ->join('accounting_journals', 'accounting_journals.id', '=', 'accounting_journal_lines.journal_id')
            ->where('accounting_journals.business_id', $business_id)
            ->groupBy('accounting_journal_lines.account_id')
            ->selectRaw('accounting_journal_lines.account_id, SUM(debit) as total_debit, SUM(credit) as total_credit')
            ->get()
            ->keyBy('account_id');

        $sum_debit = $totals->sum('total_debit');
        $sum_credit = $totals->sum('total_credit');

        return view('accounting::index', compact('accounts', 'journals', 'totals', 'sum_debit', 'sum_credit'));
    }

    public function storeAccount(Request $request)
    {
        $request->validate([
            'name' => 'required|max:191',
            'account_number' => 'nullable|max:191',
        ]);

        $business_id = $this->businessId();
        $number = $request->account_number ?: 'ACC-'.str_pad(Account::where('business_id', $business_id)->count() + 1, 4, '0', STR_PAD_LEFT);

        Account::create([
            'business_id' => $business_id,
            'name' => $request->name,
            'account_number' => $number,
            'note' => $request->note,
            'created_by' => optional(auth()->user())->id,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Account created.']);
    }

    public function storeJournal(Request $request)
    {
        $request->validate([
            'entry_date' => 'required|date',
            'narration' => 'nullable|max:191',
            'account_id' => 'required|array|min:2',
            'debit' => 'required|array',
            'credit' => 'required|array',
        ], [
            'account_id.min' => 'A journal needs at least two lines.',
        ]);

        $business_id = $this->businessId();
        $lines = [];
        $total_debit = 0;
        $total_credit = 0;

        foreach ($request->account_id as $index => $account_id) {
            if (empty($account_id)) {
                continue;
            }

            $debit = (float) ($request->debit[$index] ?? 0);
            $credit = (float) ($request->credit[$index] ?? 0);

            if ($debit == 0 && $credit == 0) {
                continue;
            }

            // Account must belong to this business.
            Account::where('business_id', $business_id)->findOrFail($account_id);

            $lines[] = [
                'account_id' => $account_id,
                'debit' => $debit,
                'credit' => $credit,
            ];

            $total_debit += $debit;
            $total_credit += $credit;
        }

        if (count($lines) < 2) {
            return back()->with('status', ['success' => 0, 'msg' => 'Add at least two lines.'])->withInput();
        }

        if (round($total_debit, 2) !== round($total_credit, 2)) {
            return back()->with('status', [
                'success' => 0,
                'msg' => 'Journal is not balanced: debit '.number_format($total_debit, 2).' vs credit '.number_format($total_credit, 2),
            ])->withInput();
        }

        DB::transaction(function () use ($business_id, $request, $lines) {
            $journal = Journal::create([
                'business_id' => $business_id,
                'entry_date' => $request->entry_date,
                'ref_no' => $request->ref_no,
                'narration' => $request->narration,
                'created_by' => optional(auth()->user())->id,
            ]);

            foreach ($lines as $line) {
                JournalLine::create($line + ['journal_id' => $journal->id]);
            }
        });

        return back()->with('status', ['success' => 1, 'msg' => 'Journal posted.']);
    }

    public function ledger($account_id)
    {
        $business_id = $this->businessId();

        $account = Account::where('business_id', $business_id)->findOrFail($account_id);

        $lines = JournalLine::query()
            ->join('accounting_journals', 'accounting_journals.id', '=', 'accounting_journal_lines.journal_id')
            ->where('accounting_journals.business_id', $business_id)
            ->where('accounting_journal_lines.account_id', $account_id)
            ->orderBy('accounting_journals.entry_date')
            ->orderBy('accounting_journal_lines.id')
            ->select('accounting_journal_lines.*', 'accounting_journals.entry_date', 'accounting_journals.narration', 'accounting_journals.ref_no')
            ->get();

        $balance = 0;
        foreach ($lines as $line) {
            $balance += (float) $line->debit - (float) $line->credit;
            $line->running_balance = $balance;
        }

        return view('accounting::ledger', compact('account', 'lines', 'balance'));
    }
}
