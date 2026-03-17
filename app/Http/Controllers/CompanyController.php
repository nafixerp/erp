<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function edit()
    {
        $company = Company::first() ?? new Company();
        return view('company.edit', compact('company'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:200',
        ]);

        $company = Company::first();
        if ($company) {
            $company->update($request->only([
                'name', 'address1', 'address2', 'address3', 'city', 'state', 'pincode',
                'phone', 'mobile', 'email', 'website', 'gstin', 'pan', 'cin',
                'bankname', 'bankacno', 'bankifsc', 'bankbranch', 'taxtype', 'statecode', 'tcsperc',
            ]));
        } else {
            Company::create($request->only([
                'name', 'address1', 'address2', 'address3', 'city', 'state', 'pincode',
                'phone', 'mobile', 'email', 'website', 'gstin', 'pan', 'cin',
                'bankname', 'bankacno', 'bankifsc', 'bankbranch', 'taxtype', 'statecode', 'tcsperc',
            ]));
        }

        return redirect()->route('company.edit')->with('success', 'Company details updated.');
    }
}
