<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use App\Models\AccountGroupBs;
use App\Models\AccountGroup;
use App\Models\Account;
use App\Models\TaxGroup;
use App\Models\Unit;
use App\Models\BillType;
use App\Models\RateType;
use App\Models\Place;
use App\Models\State;
use App\Models\FinancialYear;
use App\Models\Currency;
use App\Models\ExpenseCategory;
use App\Models\PayrollComponent;
use App\Models\NumberSeries;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@erp.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'active' => true,
        ]);

        // Company
        Company::create([
            'name' => 'My Company',
            'taxtype' => 'GST',
        ]);

        // Financial Year
        FinancialYear::create([
            'start_date' => now()->month >= 4 ? now()->startOfYear()->addMonths(3)->toDateString() : now()->subYear()->startOfYear()->addMonths(3)->toDateString(),
            'end_date' => now()->month >= 4 ? now()->addYear()->startOfYear()->addMonths(2)->endOfMonth()->toDateString() : now()->startOfYear()->addMonths(2)->endOfMonth()->toDateString(),
            'label' => now()->month >= 4 ? now()->year . '-' . (now()->year + 1) : (now()->year - 1) . '-' . now()->year,
            'is_active' => true,
        ]);

        // Balance Sheet Groups
        $bsGroups = [
            ['name' => 'Capital Account', 'type' => 'Equity', 'sort_order' => 1],
            ['name' => 'Loans (Liability)', 'type' => 'Liability', 'sort_order' => 2],
            ['name' => 'Current Liabilities', 'type' => 'Liability', 'sort_order' => 3],
            ['name' => 'Fixed Assets', 'type' => 'Asset', 'sort_order' => 4],
            ['name' => 'Investments', 'type' => 'Asset', 'sort_order' => 5],
            ['name' => 'Current Assets', 'type' => 'Asset', 'sort_order' => 6],
            ['name' => 'Sales / Revenue', 'type' => 'Income', 'sort_order' => 7],
            ['name' => 'Direct Income', 'type' => 'Income', 'sort_order' => 8],
            ['name' => 'Indirect Income', 'type' => 'Income', 'sort_order' => 9],
            ['name' => 'Purchase / Cost', 'type' => 'Expense', 'sort_order' => 10],
            ['name' => 'Direct Expenses', 'type' => 'Expense', 'sort_order' => 11],
            ['name' => 'Indirect Expenses', 'type' => 'Expense', 'sort_order' => 12],
        ];

        foreach ($bsGroups as $bg) {
            AccountGroupBs::create($bg);
        }

        // Account Groups
        $groups = [
            ['name' => 'Capital Account', 'bs_group' => 'Capital Account', 'type' => null],
            ['name' => 'Reserves & Surplus', 'bs_group' => 'Capital Account', 'type' => null],
            ['name' => 'Secured Loans', 'bs_group' => 'Loans (Liability)', 'type' => null],
            ['name' => 'Unsecured Loans', 'bs_group' => 'Loans (Liability)', 'type' => null],
            ['name' => 'Sundry Creditors', 'bs_group' => 'Current Liabilities', 'type' => 'Sundry Creditors'],
            ['name' => 'Duties & Taxes', 'bs_group' => 'Current Liabilities', 'type' => 'Duties & Taxes'],
            ['name' => 'Provisions', 'bs_group' => 'Current Liabilities', 'type' => null],
            ['name' => 'Fixed Assets', 'bs_group' => 'Fixed Assets', 'type' => null],
            ['name' => 'Investments', 'bs_group' => 'Investments', 'type' => null],
            ['name' => 'Sundry Debtors', 'bs_group' => 'Current Assets', 'type' => 'Sundry Debtors'],
            ['name' => 'Cash-in-Hand', 'bs_group' => 'Current Assets', 'type' => 'Cash'],
            ['name' => 'Bank Accounts', 'bs_group' => 'Current Assets', 'type' => 'Bank'],
            ['name' => 'Deposits (Asset)', 'bs_group' => 'Current Assets', 'type' => null],
            ['name' => 'Stock-in-Hand', 'bs_group' => 'Current Assets', 'type' => null],
            ['name' => 'Loans & Advances', 'bs_group' => 'Current Assets', 'type' => null],
            ['name' => 'Sales Account', 'bs_group' => 'Sales / Revenue', 'type' => 'Sales'],
            ['name' => 'Purchase Account', 'bs_group' => 'Purchase / Cost', 'type' => 'Purchase'],
            ['name' => 'Direct Income', 'bs_group' => 'Direct Income', 'type' => null],
            ['name' => 'Indirect Income', 'bs_group' => 'Indirect Income', 'type' => null],
            ['name' => 'Direct Expenses', 'bs_group' => 'Direct Expenses', 'type' => null],
            ['name' => 'Indirect Expenses', 'bs_group' => 'Indirect Expenses', 'type' => null],
        ];

        foreach ($groups as $g) {
            $bsGroup = AccountGroupBs::where('name', $g['bs_group'])->first();
            AccountGroup::create([
                'name' => $g['name'],
                'bs_group_id' => $bsGroup->id,
                'type' => $g['type'],
            ]);
        }

        // Default Accounts
        $defaultAccounts = [
            ['name' => 'Sales Account', 'group' => 'Sales Account'],
            ['name' => 'Purchase Account', 'group' => 'Purchase Account'],
            ['name' => 'Cash', 'group' => 'Cash-in-Hand'],
            ['name' => 'Bank Account', 'group' => 'Bank Accounts'],
            ['name' => 'SGST Output', 'group' => 'Duties & Taxes'],
            ['name' => 'CGST Output', 'group' => 'Duties & Taxes'],
            ['name' => 'IGST Output', 'group' => 'Duties & Taxes'],
            ['name' => 'SGST Input', 'group' => 'Duties & Taxes'],
            ['name' => 'CGST Input', 'group' => 'Duties & Taxes'],
            ['name' => 'IGST Input', 'group' => 'Duties & Taxes'],
            ['name' => 'VAT Output', 'group' => 'Duties & Taxes'],
            ['name' => 'VAT Input', 'group' => 'Duties & Taxes'],
            ['name' => 'TCS Payable', 'group' => 'Duties & Taxes'],
            ['name' => 'Round Off', 'group' => 'Indirect Expenses'],
            ['name' => 'Discount Allowed', 'group' => 'Indirect Expenses'],
            ['name' => 'Discount Received', 'group' => 'Indirect Income'],
            ['name' => 'Freight Charges', 'group' => 'Direct Expenses'],
            ['name' => 'Salary & Wages', 'group' => 'Indirect Expenses'],
            ['name' => 'Rent', 'group' => 'Indirect Expenses'],
            ['name' => 'Electricity', 'group' => 'Indirect Expenses'],
            ['name' => 'Telephone', 'group' => 'Indirect Expenses'],
            ['name' => 'Office Supplies', 'group' => 'Indirect Expenses'],
            ['name' => 'Travel & Transportation', 'group' => 'Indirect Expenses'],
            ['name' => 'Insurance', 'group' => 'Indirect Expenses'],
            ['name' => 'Professional Fees', 'group' => 'Indirect Expenses'],
            ['name' => 'Opening Stock', 'group' => 'Stock-in-Hand'],
            ['name' => 'Closing Stock', 'group' => 'Stock-in-Hand'],
        ];

        foreach ($defaultAccounts as $acc) {
            $group = AccountGroup::where('name', $acc['group'])->first();
            if ($group) {
                Account::create(['name' => $acc['name'], 'group_id' => $group->id]);
            }
        }

        // Tax Groups - GST (India)
        $taxGroups = [
            ['name' => 'GST 5%', 'sgst_rate' => 2.5, 'cgst_rate' => 2.5, 'igst_rate' => 5, 'type' => 'GST'],
            ['name' => 'GST 12%', 'sgst_rate' => 6, 'cgst_rate' => 6, 'igst_rate' => 12, 'type' => 'GST'],
            ['name' => 'GST 18%', 'sgst_rate' => 9, 'cgst_rate' => 9, 'igst_rate' => 18, 'type' => 'GST'],
            ['name' => 'GST 28%', 'sgst_rate' => 14, 'cgst_rate' => 14, 'igst_rate' => 28, 'type' => 'GST'],
            ['name' => 'GST Exempt', 'sgst_rate' => 0, 'cgst_rate' => 0, 'igst_rate' => 0, 'type' => 'GST'],
            // VAT (Saudi Arabia, UAE, etc.)
            ['name' => 'VAT 5%', 'sgst_rate' => 0, 'cgst_rate' => 0, 'igst_rate' => 5, 'type' => 'VAT'],
            ['name' => 'VAT 15%', 'sgst_rate' => 0, 'cgst_rate' => 0, 'igst_rate' => 15, 'type' => 'VAT'],
            ['name' => 'VAT Exempt', 'sgst_rate' => 0, 'cgst_rate' => 0, 'igst_rate' => 0, 'type' => 'VAT'],
            ['name' => 'Zero Rated', 'sgst_rate' => 0, 'cgst_rate' => 0, 'igst_rate' => 0, 'type' => 'VAT'],
        ];

        foreach ($taxGroups as $tg) {
            TaxGroup::create(array_merge($tg, ['active' => true]));
        }

        // Units
        $units = [
            ['name' => 'Numbers', 'symbol' => 'Nos', 'decm' => 0],
            ['name' => 'Kilograms', 'symbol' => 'Kg', 'decm' => 3],
            ['name' => 'Pieces', 'symbol' => 'Pcs', 'decm' => 0],
            ['name' => 'Meters', 'symbol' => 'Mtr', 'decm' => 2],
            ['name' => 'Liters', 'symbol' => 'Ltr', 'decm' => 2],
            ['name' => 'Square Feet', 'symbol' => 'SqFt', 'decm' => 2],
            ['name' => 'Square Meters', 'symbol' => 'SqM', 'decm' => 2],
            ['name' => 'Box', 'symbol' => 'Box', 'decm' => 0],
            ['name' => 'Bags', 'symbol' => 'Bag', 'decm' => 0],
            ['name' => 'Tons', 'symbol' => 'Ton', 'decm' => 3],
            ['name' => 'Bundles', 'symbol' => 'Bdl', 'decm' => 0],
            ['name' => 'Sets', 'symbol' => 'Set', 'decm' => 0],
        ];

        foreach ($units as $u) {
            Unit::create($u);
        }

        // Bill Types
        BillType::create(['name' => 'Local Sale', 'prefix' => 'LC', 'type' => 'LC']);
        BillType::create(['name' => 'Interstate Sale', 'prefix' => 'IC', 'type' => 'IC']);
        BillType::create(['name' => 'Local Purchase', 'prefix' => 'LP', 'type' => 'LC']);
        BillType::create(['name' => 'Interstate Purchase', 'prefix' => 'IP', 'type' => 'IC']);
        BillType::create(['name' => 'Export Sale', 'prefix' => 'EX', 'type' => 'EX']);
        BillType::create(['name' => 'Import Purchase', 'prefix' => 'IM', 'type' => 'IM']);

        // Rate Types
        RateType::create(['name' => 'Retail']);
        RateType::create(['name' => 'Wholesale']);
        RateType::create(['name' => 'MRP']);
        RateType::create(['name' => 'Special']);
        RateType::create(['name' => 'Quotation']);

        // Default Places/Warehouses
        Place::create(['name' => 'Main Store', 'active' => true]);
        Place::create(['name' => 'Godown 1', 'active' => true]);

        // Currencies - Multi-currency support
        $currencies = [
            ['code' => 'USD', 'name' => 'US Dollar', 'symbol' => '$', 'exchange_rate' => 1, 'is_base' => true],
            ['code' => 'SAR', 'name' => 'Saudi Riyal', 'symbol' => 'ر.س', 'exchange_rate' => 3.75, 'is_base' => false],
            ['code' => 'AED', 'name' => 'UAE Dirham', 'symbol' => 'د.إ', 'exchange_rate' => 3.67, 'is_base' => false],
            ['code' => 'INR', 'name' => 'Indian Rupee', 'symbol' => '₹', 'exchange_rate' => 83.50, 'is_base' => false],
            ['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€', 'exchange_rate' => 0.92, 'is_base' => false],
            ['code' => 'GBP', 'name' => 'British Pound', 'symbol' => '£', 'exchange_rate' => 0.79, 'is_base' => false],
            ['code' => 'QAR', 'name' => 'Qatari Riyal', 'symbol' => 'ر.ق', 'exchange_rate' => 3.64, 'is_base' => false],
            ['code' => 'KWD', 'name' => 'Kuwaiti Dinar', 'symbol' => 'د.ك', 'exchange_rate' => 0.31, 'is_base' => false],
            ['code' => 'BHD', 'name' => 'Bahraini Dinar', 'symbol' => 'د.ب', 'exchange_rate' => 0.38, 'is_base' => false],
            ['code' => 'OMR', 'name' => 'Omani Rial', 'symbol' => 'ر.ع', 'exchange_rate' => 0.39, 'is_base' => false],
            ['code' => 'EGP', 'name' => 'Egyptian Pound', 'symbol' => 'ج.م', 'exchange_rate' => 30.90, 'is_base' => false],
            ['code' => 'PKR', 'name' => 'Pakistani Rupee', 'symbol' => 'Rs', 'exchange_rate' => 278.50, 'is_base' => false],
        ];

        foreach ($currencies as $c) {
            Currency::create(array_merge($c, ['active' => true]));
        }

        // Indian States
        $states = [
            ['01' => 'Jammu & Kashmir'], ['02' => 'Himachal Pradesh'], ['03' => 'Punjab'],
            ['04' => 'Chandigarh'], ['05' => 'Uttarakhand'], ['06' => 'Haryana'],
            ['07' => 'Delhi'], ['08' => 'Rajasthan'], ['09' => 'Uttar Pradesh'],
            ['10' => 'Bihar'], ['11' => 'Sikkim'], ['12' => 'Arunachal Pradesh'],
            ['13' => 'Nagaland'], ['14' => 'Manipur'], ['15' => 'Mizoram'],
            ['16' => 'Tripura'], ['17' => 'Meghalaya'], ['18' => 'Assam'],
            ['19' => 'West Bengal'], ['20' => 'Jharkhand'], ['21' => 'Odisha'],
            ['22' => 'Chhattisgarh'], ['23' => 'Madhya Pradesh'], ['24' => 'Gujarat'],
            ['26' => 'Dadra & Nagar Haveli'], ['27' => 'Maharashtra'], ['29' => 'Karnataka'],
            ['30' => 'Goa'], ['32' => 'Kerala'], ['33' => 'Tamil Nadu'],
            ['34' => 'Puducherry'], ['36' => 'Telangana'], ['37' => 'Andhra Pradesh'],
        ];

        foreach ($states as $s) {
            foreach ($s as $code => $name) {
                State::create(['name' => $name, 'code' => $code]);
            }
        }

        // Default Expense Categories
        $expenseCategories = [
            'Office Supplies', 'Travel & Transportation', 'Utilities', 'Rent',
            'Salary & Wages', 'Insurance', 'Repairs & Maintenance', 'Marketing',
            'Professional Fees', 'Telecommunications', 'Miscellaneous',
        ];

        foreach ($expenseCategories as $ec) {
            ExpenseCategory::create(['name' => $ec, 'active' => true]);
        }

        // Default Payroll Components
        $payrollComponents = [
            ['name' => 'Basic Salary', 'type' => 'earning', 'is_fixed' => true],
            ['name' => 'House Rent Allowance', 'type' => 'earning', 'is_fixed' => true],
            ['name' => 'Transport Allowance', 'type' => 'earning', 'is_fixed' => true],
            ['name' => 'Medical Allowance', 'type' => 'earning', 'is_fixed' => true],
            ['name' => 'Special Allowance', 'type' => 'earning', 'is_fixed' => true],
            ['name' => 'Overtime', 'type' => 'earning', 'is_fixed' => false],
            ['name' => 'Bonus', 'type' => 'earning', 'is_fixed' => false],
            ['name' => 'Provident Fund', 'type' => 'deduction', 'is_fixed' => true, 'percentage' => 12],
            ['name' => 'Income Tax', 'type' => 'deduction', 'is_fixed' => false],
            ['name' => 'Professional Tax', 'type' => 'deduction', 'is_fixed' => true],
            ['name' => 'Insurance', 'type' => 'deduction', 'is_fixed' => true],
            ['name' => 'Loan Recovery', 'type' => 'deduction', 'is_fixed' => false],
            ['name' => 'GOSI', 'type' => 'deduction', 'is_fixed' => true, 'percentage' => 9.75],
        ];

        foreach ($payrollComponents as $pc) {
            PayrollComponent::create(array_merge([
                'default_amount' => 0,
                'percentage' => 0,
                'active' => true,
            ], $pc));
        }

        // Number Series for auto-numbering
        $numberSeries = [
            ['module' => 'sales', 'prefix' => 'INV', 'next_number' => 1, 'padding' => 6],
            ['module' => 'purchases', 'prefix' => 'PUR', 'next_number' => 1, 'padding' => 6],
            ['module' => 'sales_returns', 'prefix' => 'SRN', 'next_number' => 1, 'padding' => 6],
            ['module' => 'purchase_returns', 'prefix' => 'PRN', 'next_number' => 1, 'padding' => 6],
            ['module' => 'quotations', 'prefix' => 'QTN', 'next_number' => 1, 'padding' => 6],
            ['module' => 'sales_orders', 'prefix' => 'SO', 'next_number' => 1, 'padding' => 6],
            ['module' => 'purchase_orders', 'prefix' => 'PO', 'next_number' => 1, 'padding' => 6],
            ['module' => 'collections', 'prefix' => 'RCT', 'next_number' => 1, 'padding' => 6],
            ['module' => 'payments', 'prefix' => 'PAY', 'next_number' => 1, 'padding' => 6],
            ['module' => 'expenses', 'prefix' => 'EXP', 'next_number' => 1, 'padding' => 6],
            ['module' => 'delivery_challans', 'prefix' => 'DC', 'next_number' => 1, 'padding' => 6],
            ['module' => 'transfers', 'prefix' => 'TRF', 'next_number' => 1, 'padding' => 6],
            ['module' => 'journal', 'prefix' => 'JV', 'next_number' => 1, 'padding' => 6],
            ['module' => 'payroll', 'prefix' => 'PAY', 'next_number' => 1, 'padding' => 6],
        ];

        foreach ($numberSeries as $ns) {
            NumberSeries::create(array_merge([
                'suffix' => null,
                'separator' => '-',
                'include_year' => false,
            ], $ns));
        }

        // Default Settings
        $settings = [
            ['key' => 'app_name', 'value' => 'ERP System', 'group' => 'general'],
            ['key' => 'date_format', 'value' => 'd/m/Y', 'group' => 'general'],
            ['key' => 'default_currency', 'value' => 'USD', 'group' => 'general'],
            ['key' => 'decimal_places', 'value' => '2', 'group' => 'general'],
            ['key' => 'language', 'value' => 'en', 'group' => 'locale'],
            ['key' => 'timezone', 'value' => 'UTC', 'group' => 'locale'],
            ['key' => 'tax_system', 'value' => 'GST', 'group' => 'tax'],
            ['key' => 'track_stock', 'value' => '1', 'group' => 'inventory'],
            ['key' => 'allow_negative_stock', 'value' => '0', 'group' => 'inventory'],
            ['key' => 'valuation_method', 'value' => 'average', 'group' => 'inventory'],
        ];

        foreach ($settings as $s) {
            Setting::setValue($s['key'], $s['value'], $s['group']);
        }
    }
}
