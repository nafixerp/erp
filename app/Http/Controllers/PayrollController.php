<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Payroll;
use App\Models\PayrollComponent;
use App\Models\PayrollDetail;
use App\Models\Staff;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService,
    ) {}

    public function index(Request $request)
    {
        $query = Payroll::with('staff');

        if ($request->filled('month')) {
            $query->where('month', $request->month);
        }
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }

        $payrolls = $query->orderByDesc('year')->orderByDesc('month')->orderByDesc('id')->paginate(25);
        $staffList = Staff::where('active', true)->orderBy('name')->get();

        return view('payroll.index', compact('payrolls', 'staffList'));
    }

    public function create()
    {
        $staffList = Staff::where('active', true)->orderBy('name')->get();
        $components = PayrollComponent::where('active', true)->orderBy('type')->orderBy('name')->get();
        $nextNo = $this->getNextPayrollNo();

        return view('payroll.create', compact('staffList', 'components', 'nextNo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2000|max:2099',
            'staff_id' => 'required|exists:staff,id',
            'working_days' => 'nullable|integer|min:0',
            'present_days' => 'nullable|integer|min:0',
            'components' => 'nullable|array',
            'components.*.component_id' => 'required|exists:payroll_components,id',
            'components.*.amount' => 'required|numeric|min:0',
        ]);

        $payroll = DB::transaction(function () use ($request) {
            $staff = Staff::findOrFail($request->staff_id);

            $totalEarnings = 0;
            $totalDeductions = 0;

            // Calculate from components
            $componentLines = $request->components ?? [];
            foreach ($componentLines as $line) {
                $component = PayrollComponent::find($line['component_id']);
                if (!$component) continue;

                $amount = $line['amount'];
                if ($component->type === 'earning') {
                    $totalEarnings += $amount;
                } else {
                    $totalDeductions += $amount;
                }
            }

            $netSalary = $totalEarnings - $totalDeductions;

            $payroll = Payroll::create([
                'payroll_no' => $request->payroll_no ?: $this->getNextPayrollNo(),
                'month' => $request->month,
                'year' => $request->year,
                'staff_id' => $request->staff_id,
                'basic_salary' => $staff->salary ?? 0,
                'total_earnings' => $totalEarnings,
                'total_deductions' => $totalDeductions,
                'net_salary' => $netSalary,
                'working_days' => $request->working_days ?? 0,
                'present_days' => $request->present_days ?? 0,
                'leave_days' => ($request->working_days ?? 0) - ($request->present_days ?? 0),
                'payment_mode' => $request->payment_mode ?? 'bank',
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);

            // Create payroll detail lines
            foreach ($componentLines as $line) {
                $component = PayrollComponent::find($line['component_id']);
                if (!$component) continue;

                PayrollDetail::create([
                    'payroll_id' => $payroll->id,
                    'component_id' => $line['component_id'],
                    'type' => $component->type,
                    'amount' => $line['amount'],
                ]);
            }

            return $payroll;
        });

        return redirect()->route('payroll.show', $payroll)->with('success', 'Payroll record created successfully.');
    }

    public function show(Payroll $payroll)
    {
        $payroll->load('staff', 'details.component');
        return view('payroll.show', compact('payroll'));
    }

    public function edit(Payroll $payroll)
    {
        $payroll->load('details');
        $staffList = Staff::where('active', true)->orderBy('name')->get();
        $components = PayrollComponent::where('active', true)->orderBy('type')->orderBy('name')->get();

        return view('payroll.edit', compact('payroll', 'staffList', 'components'));
    }

    public function update(Request $request, Payroll $payroll)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2000|max:2099',
            'staff_id' => 'required|exists:staff,id',
            'working_days' => 'nullable|integer|min:0',
            'present_days' => 'nullable|integer|min:0',
            'components' => 'nullable|array',
            'components.*.component_id' => 'required|exists:payroll_components,id',
            'components.*.amount' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $payroll) {
            $staff = Staff::findOrFail($request->staff_id);

            $totalEarnings = 0;
            $totalDeductions = 0;

            $componentLines = $request->components ?? [];
            foreach ($componentLines as $line) {
                $component = PayrollComponent::find($line['component_id']);
                if (!$component) continue;

                if ($component->type === 'earning') {
                    $totalEarnings += $line['amount'];
                } else {
                    $totalDeductions += $line['amount'];
                }
            }

            $netSalary = $totalEarnings - $totalDeductions;

            $payroll->update([
                'month' => $request->month,
                'year' => $request->year,
                'staff_id' => $request->staff_id,
                'basic_salary' => $staff->salary ?? 0,
                'total_earnings' => $totalEarnings,
                'total_deductions' => $totalDeductions,
                'net_salary' => $netSalary,
                'working_days' => $request->working_days ?? 0,
                'present_days' => $request->present_days ?? 0,
                'leave_days' => ($request->working_days ?? 0) - ($request->present_days ?? 0),
                'payment_mode' => $request->payment_mode ?? 'bank',
            ]);

            // Replace payroll details
            $payroll->details()->delete();
            foreach ($componentLines as $line) {
                $component = PayrollComponent::find($line['component_id']);
                if (!$component) continue;

                PayrollDetail::create([
                    'payroll_id' => $payroll->id,
                    'component_id' => $line['component_id'],
                    'type' => $component->type,
                    'amount' => $line['amount'],
                ]);
            }
        });

        return redirect()->route('payroll.show', $payroll)->with('success', 'Payroll record updated successfully.');
    }

    public function approve(Payroll $payroll)
    {
        $payroll->update(['status' => 'approved']);

        return redirect()->route('payroll.show', $payroll)->with('success', 'Payroll approved successfully.');
    }

    public function markPaid(Request $request, Payroll $payroll)
    {
        DB::transaction(function () use ($request, $payroll) {
            $payroll->update([
                'status' => 'paid',
                'paid_date' => now(),
            ]);

            // Post journal entry: Dr Salary Expense, Cr Bank/Cash
            $salaryAccount = Account::where('name', 'LIKE', '%Salary%')
                ->orWhere('name', 'LIKE', '%Salaries%')
                ->first();

            $paymentAccount = null;
            if ($payroll->payment_mode === 'cash') {
                $paymentAccount = Account::where('name', 'LIKE', '%Cash%')->first();
            } else {
                $paymentAccount = Account::where('name', 'LIKE', '%Bank%')->first();
            }

            if ($salaryAccount && $paymentAccount) {
                $this->accountingService->createJournalEntry([
                    'date' => $payroll->paid_date,
                    'voucher_type' => 'Payroll',
                    'voucher_no' => $payroll->payroll_no,
                    'narration' => "Salary payment to {$payroll->staff->name} for {$payroll->month}/{$payroll->year}",
                    'ref_type' => 'payroll',
                    'ref_id' => $payroll->id,
                ], [
                    ['account_id' => $salaryAccount->id, 'debit' => $payroll->net_salary, 'credit' => 0],
                    ['account_id' => $paymentAccount->id, 'debit' => 0, 'credit' => $payroll->net_salary],
                ]);
            }
        });

        return redirect()->route('payroll.show', $payroll)->with('success', 'Payroll marked as paid successfully.');
    }

    protected function getNextPayrollNo(): string
    {
        $lastPayroll = Payroll::orderByDesc('id')->first();
        $lastNum = $lastPayroll ? intval(preg_replace('/[^0-9]/', '', $lastPayroll->payroll_no)) : 0;
        return 'PAY-' . str_pad($lastNum + 1, 6, '0', STR_PAD_LEFT);
    }
}
