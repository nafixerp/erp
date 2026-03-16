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
            ['name' => 'TCS Payable', 'group' => 'Duties & Taxes'],
            ['name' => 'Round Off', 'group' => 'Indirect Expenses'],
            ['name' => 'Discount Allowed', 'group' => 'Indirect Expenses'],
            ['name' => 'Discount Received', 'group' => 'Indirect Income'],
            ['name' => 'Freight Charges', 'group' => 'Direct Expenses'],
            ['name' => 'Salary & Wages', 'group' => 'Indirect Expenses'],
            ['name' => 'Rent', 'group' => 'Indirect Expenses'],
            ['name' => 'Electricity', 'group' => 'Indirect Expenses'],
            ['name' => 'Telephone', 'group' => 'Indirect Expenses'],
            ['name' => 'Opening Stock', 'group' => 'Stock-in-Hand'],
            ['name' => 'Closing Stock', 'group' => 'Stock-in-Hand'],
        ];

        foreach ($defaultAccounts as $acc) {
            $group = AccountGroup::where('name', $acc['group'])->first();
            if ($group) {
                Account::create(['name' => $acc['name'], 'group_id' => $group->id]);
            }
        }

        // Tax Groups (GST)
        $taxGroups = [
            ['name' => 'GST 5%', 'sgst_rate' => 2.5, 'cgst_rate' => 2.5, 'igst_rate' => 5],
            ['name' => 'GST 12%', 'sgst_rate' => 6, 'cgst_rate' => 6, 'igst_rate' => 12],
            ['name' => 'GST 18%', 'sgst_rate' => 9, 'cgst_rate' => 9, 'igst_rate' => 18],
            ['name' => 'GST 28%', 'sgst_rate' => 14, 'cgst_rate' => 14, 'igst_rate' => 28],
            ['name' => 'GST Exempt', 'sgst_rate' => 0, 'cgst_rate' => 0, 'igst_rate' => 0],
        ];

        foreach ($taxGroups as $tg) {
            TaxGroup::create(array_merge($tg, ['type' => 'GST', 'active' => true]));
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

        // Rate Types
        RateType::create(['name' => 'Retail']);
        RateType::create(['name' => 'Wholesale']);
        RateType::create(['name' => 'MRP']);
        RateType::create(['name' => 'Special']);
        RateType::create(['name' => 'Quotation']);

        // Default Place
        Place::create(['name' => 'Main Store', 'active' => true]);
        Place::create(['name' => 'Godown 1', 'active' => true]);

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
    }
}
