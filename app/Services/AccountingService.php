<?php

namespace App\Services;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use Illuminate\Support\Facades\DB;

class AccountingService
{
    /**
     * Create a double-entry journal entry.
     * Each entry must have balanced debits and credits.
     *
     * @param array $data ['date', 'voucher_type', 'voucher_no', 'narration', 'ref_type', 'ref_id']
     * @param array $lines [['account_id', 'debit', 'credit']]
     * @return JournalEntry
     */
    public function createJournalEntry(array $data, array $lines): JournalEntry
    {
        $totalDebit = array_sum(array_column($lines, 'debit'));
        $totalCredit = array_sum(array_column($lines, 'credit'));

        if (round($totalDebit, 2) !== round($totalCredit, 2)) {
            throw new \InvalidArgumentException(
                "Journal entry is not balanced. Debit: {$totalDebit}, Credit: {$totalCredit}"
            );
        }

        return DB::transaction(function () use ($data, $lines) {
            $entries = [];

            foreach ($lines as $line) {
                if (($line['debit'] ?? 0) == 0 && ($line['credit'] ?? 0) == 0) {
                    continue;
                }

                $entry = JournalEntry::create([
                    'date' => $data['date'],
                    'voucher_type' => $data['voucher_type'],
                    'voucher_no' => $data['voucher_no'],
                    'account_id' => $line['account_id'],
                    'debit' => $line['debit'] ?? 0,
                    'credit' => $line['credit'] ?? 0,
                    'narration' => $line['narration'] ?? $data['narration'] ?? null,
                    'ref_type' => $data['ref_type'] ?? null,
                    'ref_id' => $data['ref_id'] ?? null,
                    'contra_account_id' => $line['contra_account_id'] ?? null,
                    'chq_no' => $line['chq_no'] ?? $data['chq_no'] ?? null,
                    'chq_date' => $line['chq_date'] ?? $data['chq_date'] ?? null,
                    'created_by' => $data['created_by'] ?? auth()->id(),
                ]);

                $entries[] = $entry;

                // Update account balance
                $this->updateAccountBalance($line['account_id']);
            }

            return $entries[0] ?? new JournalEntry();
        });
    }

    /**
     * Post a sales invoice to the journal (double-entry).
     */
    public function postSalesInvoice($sale): void
    {
        $lines = [];

        // Debit: Customer Account (Accounts Receivable)
        $lines[] = [
            'account_id' => $sale->client->account_id,
            'debit' => $sale->net_amount,
            'credit' => 0,
        ];

        // Credit: Sales Account
        $salesAccount = $this->getSystemAccount('sales');
        if ($salesAccount) {
            $lines[] = [
                'account_id' => $salesAccount->id,
                'debit' => 0,
                'credit' => $sale->taxable_amount,
            ];
        }

        // Credit: SGST Output
        if ($sale->sgst_amount > 0) {
            $sgstAccount = $this->getSystemAccount('sgst_output');
            if ($sgstAccount) {
                $lines[] = ['account_id' => $sgstAccount->id, 'debit' => 0, 'credit' => $sale->sgst_amount];
            }
        }

        // Credit: CGST Output
        if ($sale->cgst_amount > 0) {
            $cgstAccount = $this->getSystemAccount('cgst_output');
            if ($cgstAccount) {
                $lines[] = ['account_id' => $cgstAccount->id, 'debit' => 0, 'credit' => $sale->cgst_amount];
            }
        }

        // Credit: IGST Output
        if ($sale->igst_amount > 0) {
            $igstAccount = $this->getSystemAccount('igst_output');
            if ($igstAccount) {
                $lines[] = ['account_id' => $igstAccount->id, 'debit' => 0, 'credit' => $sale->igst_amount];
            }
        }

        // Credit: Round-off
        if ($sale->round_off != 0) {
            $roundOffAccount = $this->getSystemAccount('round_off');
            if ($roundOffAccount) {
                if ($sale->round_off > 0) {
                    $lines[] = ['account_id' => $roundOffAccount->id, 'debit' => 0, 'credit' => $sale->round_off];
                } else {
                    $lines[] = ['account_id' => $roundOffAccount->id, 'debit' => abs($sale->round_off), 'credit' => 0];
                }
            }
        }

        // Credit: TCS
        if ($sale->tcs_amount > 0) {
            $tcsAccount = $this->getSystemAccount('tcs_payable');
            if ($tcsAccount) {
                $lines[] = ['account_id' => $tcsAccount->id, 'debit' => 0, 'credit' => $sale->tcs_amount];
            }
        }

        // If cash sale, debit Cash instead of customer account
        if ($sale->payment_mode === 'cash') {
            $lines[0]['account_id'] = $this->getSystemAccount('cash')->id ?? $lines[0]['account_id'];
        }

        $this->createJournalEntry([
            'date' => $sale->date,
            'voucher_type' => 'Sales',
            'voucher_no' => $sale->invoice_no,
            'narration' => "Sales Invoice {$sale->invoice_no} to {$sale->client->name}",
            'ref_type' => 'sales',
            'ref_id' => $sale->id,
        ], $lines);
    }

    /**
     * Post a purchase invoice to the journal (double-entry).
     */
    public function postPurchaseInvoice($purchase): void
    {
        $lines = [];

        // Debit: Purchase Account
        $purchaseAccount = $this->getSystemAccount('purchases');
        if ($purchaseAccount) {
            $lines[] = [
                'account_id' => $purchaseAccount->id,
                'debit' => $purchase->taxable_amount,
                'credit' => 0,
            ];
        }

        // Debit: SGST Input
        if ($purchase->sgst_amount > 0) {
            $sgstAccount = $this->getSystemAccount('sgst_input');
            if ($sgstAccount) {
                $lines[] = ['account_id' => $sgstAccount->id, 'debit' => $purchase->sgst_amount, 'credit' => 0];
            }
        }

        // Debit: CGST Input
        if ($purchase->cgst_amount > 0) {
            $cgstAccount = $this->getSystemAccount('cgst_input');
            if ($cgstAccount) {
                $lines[] = ['account_id' => $cgstAccount->id, 'debit' => $purchase->cgst_amount, 'credit' => 0];
            }
        }

        // Debit: IGST Input
        if ($purchase->igst_amount > 0) {
            $igstAccount = $this->getSystemAccount('igst_input');
            if ($igstAccount) {
                $lines[] = ['account_id' => $igstAccount->id, 'debit' => $purchase->igst_amount, 'credit' => 0];
            }
        }

        // Round-off
        if ($purchase->round_off != 0) {
            $roundOffAccount = $this->getSystemAccount('round_off');
            if ($roundOffAccount) {
                if ($purchase->round_off > 0) {
                    $lines[] = ['account_id' => $roundOffAccount->id, 'debit' => $purchase->round_off, 'credit' => 0];
                } else {
                    $lines[] = ['account_id' => $roundOffAccount->id, 'debit' => 0, 'credit' => abs($purchase->round_off)];
                }
            }
        }

        // Credit: Vendor Account (Accounts Payable)
        $lines[] = [
            'account_id' => $purchase->client->account_id,
            'debit' => 0,
            'credit' => $purchase->net_amount,
        ];

        $this->createJournalEntry([
            'date' => $purchase->date,
            'voucher_type' => 'Purchase',
            'voucher_no' => $purchase->invoice_no,
            'narration' => "Purchase Invoice {$purchase->invoice_no} from {$purchase->client->name}",
            'ref_type' => 'purchases',
            'ref_id' => $purchase->id,
        ], $lines);
    }

    /**
     * Post a receipt/collection entry.
     */
    public function postReceipt($collection): void
    {
        $lines = [];

        // Debit: Cash/Bank
        $cashBankAccountId = $collection->account_id;
        if (!$cashBankAccountId) {
            $account = $collection->payment_mode === 'cash'
                ? $this->getSystemAccount('cash')
                : $this->getSystemAccount('bank');
            $cashBankAccountId = $account?->id;
        }

        $lines[] = [
            'account_id' => $cashBankAccountId,
            'debit' => $collection->amount,
            'credit' => 0,
        ];

        // Credit: Customer Account
        $lines[] = [
            'account_id' => $collection->client->account_id,
            'debit' => 0,
            'credit' => $collection->amount,
        ];

        // Discount given
        if ($collection->discount > 0) {
            $discAccount = $this->getSystemAccount('discount_allowed');
            if ($discAccount) {
                $lines[] = ['account_id' => $discAccount->id, 'debit' => $collection->discount, 'credit' => 0];
                $lines[1]['credit'] += $collection->discount;
            }
        }

        $this->createJournalEntry([
            'date' => $collection->date,
            'voucher_type' => 'Receipt',
            'voucher_no' => $collection->receipt_no,
            'narration' => "Receipt from {$collection->client->name}",
            'ref_type' => 'collections',
            'ref_id' => $collection->id,
            'chq_no' => $collection->cheque_no,
            'chq_date' => $collection->cheque_date,
        ], $lines);
    }

    /**
     * Post a payment entry.
     */
    public function postPayment($payment): void
    {
        $lines = [];

        // Debit: Vendor Account
        $lines[] = [
            'account_id' => $payment->client->account_id,
            'debit' => $payment->amount,
            'credit' => 0,
        ];

        // Credit: Cash/Bank
        $cashBankAccountId = $payment->account_id;
        if (!$cashBankAccountId) {
            $account = $payment->payment_mode === 'cash'
                ? $this->getSystemAccount('cash')
                : $this->getSystemAccount('bank');
            $cashBankAccountId = $account?->id;
        }

        $lines[] = [
            'account_id' => $cashBankAccountId,
            'debit' => 0,
            'credit' => $payment->amount,
        ];

        // Discount received
        if ($payment->discount > 0) {
            $discAccount = $this->getSystemAccount('discount_received');
            if ($discAccount) {
                $lines[] = ['account_id' => $discAccount->id, 'debit' => 0, 'credit' => $payment->discount];
                $lines[0]['debit'] += $payment->discount;
            }
        }

        $this->createJournalEntry([
            'date' => $payment->date,
            'voucher_type' => 'Payment',
            'voucher_no' => $payment->payment_no,
            'narration' => "Payment to {$payment->client->name}",
            'ref_type' => 'payments',
            'ref_id' => $payment->id,
            'chq_no' => $payment->cheque_no,
            'chq_date' => $payment->cheque_date,
        ], $lines);
    }

    /**
     * Reverse journal entries for a given reference.
     */
    public function reverseEntries(string $refType, int $refId): void
    {
        DB::transaction(function () use ($refType, $refId) {
            $entries = JournalEntry::where('ref_type', $refType)->where('ref_id', $refId)->get();

            foreach ($entries as $entry) {
                JournalEntry::create([
                    'date' => now(),
                    'voucher_type' => 'Reversal',
                    'voucher_no' => 'REV-' . $entry->voucher_no,
                    'account_id' => $entry->account_id,
                    'debit' => $entry->credit,
                    'credit' => $entry->debit,
                    'narration' => 'Reversal: ' . $entry->narration,
                    'ref_type' => $refType,
                    'ref_id' => $refId,
                ]);

                $this->updateAccountBalance($entry->account_id);
            }
        });
    }

    /**
     * Recalculate and update account balance.
     */
    public function updateAccountBalance(int $accountId): void
    {
        $account = Account::find($accountId);
        if (!$account) return;

        $debits = JournalEntry::where('account_id', $accountId)->sum('debit');
        $credits = JournalEntry::where('account_id', $accountId)->sum('credit');

        $openingSign = $account->opening_type === 'Dr' ? 1 : -1;
        $balance = ($account->opening_balance * $openingSign) + $debits - $credits;

        $account->update([
            'current_balance' => abs($balance),
            'balance_type' => $balance >= 0 ? 'Dr' : 'Cr',
        ]);
    }

    /**
     * Get ledger entries for an account.
     */
    public function getLedger(int $accountId, ?string $fromDate = null, ?string $toDate = null)
    {
        $query = JournalEntry::where('account_id', $accountId)->orderBy('date')->orderBy('id');

        if ($fromDate) $query->where('date', '>=', $fromDate);
        if ($toDate) $query->where('date', '<=', $toDate);

        return $query->get();
    }

    /**
     * Get Trial Balance data.
     */
    public function getTrialBalance(?string $asOfDate = null): array
    {
        $accounts = Account::with('group.bsGroup')->where('active', true)->get();
        $result = [];

        foreach ($accounts as $account) {
            $query = JournalEntry::where('account_id', $account->id);
            if ($asOfDate) $query->where('date', '<=', $asOfDate);

            $debits = (clone $query)->sum('debit');
            $credits = (clone $query)->sum('credit');

            $openingSign = $account->opening_type === 'Dr' ? 1 : -1;
            $balance = ($account->opening_balance * $openingSign) + $debits - $credits;

            if ($balance != 0 || $debits != 0 || $credits != 0) {
                $result[] = [
                    'account' => $account,
                    'debit' => $debits + ($account->opening_type === 'Dr' ? $account->opening_balance : 0),
                    'credit' => $credits + ($account->opening_type === 'Cr' ? $account->opening_balance : 0),
                    'balance' => abs($balance),
                    'balance_type' => $balance >= 0 ? 'Dr' : 'Cr',
                ];
            }
        }

        return $result;
    }

    /**
     * Get Profit & Loss statement.
     */
    public function getProfitAndLoss(string $fromDate, string $toDate): array
    {
        $incomeGroups = \App\Models\AccountGroupBs::where('type', 'Income')->pluck('id');
        $expenseGroups = \App\Models\AccountGroupBs::where('type', 'Expense')->pluck('id');

        $incomeAccountGroups = \App\Models\AccountGroup::whereIn('bs_group_id', $incomeGroups)->pluck('id');
        $expenseAccountGroups = \App\Models\AccountGroup::whereIn('bs_group_id', $expenseGroups)->pluck('id');

        $incomeAccounts = Account::whereIn('group_id', $incomeAccountGroups)->get();
        $expenseAccounts = Account::whereIn('group_id', $expenseAccountGroups)->get();

        $incomes = [];
        $totalIncome = 0;
        foreach ($incomeAccounts as $account) {
            $credits = JournalEntry::where('account_id', $account->id)
                ->whereBetween('date', [$fromDate, $toDate])->sum('credit');
            $debits = JournalEntry::where('account_id', $account->id)
                ->whereBetween('date', [$fromDate, $toDate])->sum('debit');
            $amount = $credits - $debits;
            if ($amount != 0) {
                $incomes[] = ['account' => $account, 'amount' => $amount];
                $totalIncome += $amount;
            }
        }

        $expenses = [];
        $totalExpense = 0;
        foreach ($expenseAccounts as $account) {
            $debits = JournalEntry::where('account_id', $account->id)
                ->whereBetween('date', [$fromDate, $toDate])->sum('debit');
            $credits = JournalEntry::where('account_id', $account->id)
                ->whereBetween('date', [$fromDate, $toDate])->sum('credit');
            $amount = $debits - $credits;
            if ($amount != 0) {
                $expenses[] = ['account' => $account, 'amount' => $amount];
                $totalExpense += $amount;
            }
        }

        return [
            'incomes' => $incomes,
            'expenses' => $expenses,
            'total_income' => $totalIncome,
            'total_expense' => $totalExpense,
            'net_profit' => $totalIncome - $totalExpense,
        ];
    }

    /**
     * Get Balance Sheet.
     */
    public function getBalanceSheet(string $asOfDate): array
    {
        $groups = \App\Models\AccountGroupBs::with('accountGroups.accounts')->orderBy('sort_order')->get();
        $data = ['Asset' => [], 'Liability' => [], 'Equity' => []];
        $totals = ['Asset' => 0, 'Liability' => 0, 'Equity' => 0];

        foreach ($groups as $group) {
            if (!isset($data[$group->type])) continue;

            foreach ($group->accountGroups as $ag) {
                foreach ($ag->accounts as $account) {
                    $debits = JournalEntry::where('account_id', $account->id)
                        ->where('date', '<=', $asOfDate)->sum('debit');
                    $credits = JournalEntry::where('account_id', $account->id)
                        ->where('date', '<=', $asOfDate)->sum('credit');

                    $openingSign = $account->opening_type === 'Dr' ? 1 : -1;
                    $balance = ($account->opening_balance * $openingSign) + $debits - $credits;

                    if ($balance != 0) {
                        $data[$group->type][] = [
                            'account' => $account,
                            'group' => $ag->name,
                            'bs_group' => $group->name,
                            'balance' => abs($balance),
                            'type' => $balance >= 0 ? 'Dr' : 'Cr',
                        ];
                        $totals[$group->type] += $balance;
                    }
                }
            }
        }

        return ['data' => $data, 'totals' => $totals];
    }

    /**
     * Get a system account by its configured key.
     */
    protected function getSystemAccount(string $key): ?Account
    {
        $accountId = \App\Models\Setting::getValue($key . '_account_id', 'accounts');
        if ($accountId) {
            return Account::find($accountId);
        }

        // Fallback: try to find by name pattern
        $nameMap = [
            'sales' => 'Sales Account',
            'purchases' => 'Purchase Account',
            'cash' => 'Cash',
            'bank' => 'Bank Account',
            'sgst_output' => 'SGST Output',
            'cgst_output' => 'CGST Output',
            'igst_output' => 'IGST Output',
            'sgst_input' => 'SGST Input',
            'cgst_input' => 'CGST Input',
            'igst_input' => 'IGST Input',
            'round_off' => 'Round Off',
            'discount_allowed' => 'Discount Allowed',
            'discount_received' => 'Discount Received',
            'tcs_payable' => 'TCS Payable',
        ];

        $name = $nameMap[$key] ?? null;
        if ($name) {
            return Account::where('name', 'LIKE', "%{$name}%")->first();
        }

        return null;
    }
}
