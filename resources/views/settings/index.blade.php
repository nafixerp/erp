@extends('layouts.app')
@section('title', __('messages.settings'))
@section('page-title', __('messages.settings'))

@section('content')
<div class="card">
    <div class="card-body">
        <ul class="nav nav-tabs mb-3" role="tablist">
            <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#general">General</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tax">Tax</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#accounts">Accounts</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#inventory">Inventory</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#locale">Locale / Language</a></li>
        </ul>

        <div class="tab-content">
            {{-- General --}}
            <div class="tab-pane fade show active" id="general">
                <form method="POST" action="{{ route('settings.update') }}">
                    @csrf
                    <input type="hidden" name="group" value="general">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Application Name</label>
                            <input type="text" name="settings[app_name]" class="form-control form-control-sm" value="{{ $settings['app_name'] ?? 'ERP System' }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date Format</label>
                            <select name="settings[date_format]" class="form-select form-select-sm">
                                <option value="d/m/Y" {{ ($settings['date_format'] ?? '') === 'd/m/Y' ? 'selected' : '' }}>DD/MM/YYYY</option>
                                <option value="m/d/Y" {{ ($settings['date_format'] ?? '') === 'm/d/Y' ? 'selected' : '' }}>MM/DD/YYYY</option>
                                <option value="Y-m-d" {{ ($settings['date_format'] ?? '') === 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD</option>
                                <option value="d-m-Y" {{ ($settings['date_format'] ?? '') === 'd-m-Y' ? 'selected' : '' }}>DD-MM-YYYY</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Default Currency</label>
                            <select name="settings[default_currency]" class="form-select form-select-sm">
                                @foreach(\App\Models\Currency::where('active', true)->get() as $cur)
                                <option value="{{ $cur->code }}" {{ ($settings['default_currency'] ?? '') === $cur->code ? 'selected' : '' }}>{{ $cur->code }} - {{ $cur->name }} ({{ $cur->symbol }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Number Format</label>
                            <select name="settings[number_format]" class="form-select form-select-sm">
                                <option value="1,234.56" {{ ($settings['number_format'] ?? '1,234.56') === '1,234.56' ? 'selected' : '' }}>1,234.56</option>
                                <option value="1.234,56" {{ ($settings['number_format'] ?? '') === '1.234,56' ? 'selected' : '' }}>1.234,56</option>
                                <option value="1 234.56" {{ ($settings['number_format'] ?? '') === '1 234.56' ? 'selected' : '' }}>1 234.56</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Financial Year Start</label>
                            <select name="settings[financial_year_start]" class="form-select form-select-sm">
                                @foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $i => $month)
                                <option value="{{ $i + 1 }}" {{ ($settings['financial_year_start'] ?? '4') == ($i + 1) ? 'selected' : '' }}>{{ $month }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm mt-3">Save General Settings</button>
                </form>
            </div>

            {{-- Tax --}}
            <div class="tab-pane fade" id="tax">
                <form method="POST" action="{{ route('settings.update') }}">
                    @csrf
                    <input type="hidden" name="group" value="tax">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Tax System</label>
                            <select name="settings[tax_system]" class="form-select form-select-sm">
                                <option value="GST" {{ ($settings['tax_system'] ?? '') === 'GST' ? 'selected' : '' }}>GST (India)</option>
                                <option value="VAT" {{ ($settings['tax_system'] ?? '') === 'VAT' ? 'selected' : '' }}>VAT (Saudi Arabia, UAE, etc.)</option>
                                <option value="None" {{ ($settings['tax_system'] ?? '') === 'None' ? 'selected' : '' }}>No Tax</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tax Registration No (GSTIN/VAT)</label>
                            <input type="text" name="settings[tax_registration_no]" class="form-control form-control-sm" value="{{ $settings['tax_registration_no'] ?? '' }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Default Tax Rate (%)</label>
                            <input type="number" name="settings[default_tax_rate]" class="form-control form-control-sm" step="0.01" value="{{ $settings['default_tax_rate'] ?? '0' }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">TCS Rate (%)</label>
                            <input type="number" name="settings[tcs_rate]" class="form-control form-control-sm" step="0.01" value="{{ $settings['tcs_rate'] ?? '0' }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm mt-3">Save Tax Settings</button>
                </form>
            </div>

            {{-- Accounts --}}
            <div class="tab-pane fade" id="accounts">
                <form method="POST" action="{{ route('settings.update') }}">
                    @csrf
                    <input type="hidden" name="group" value="accounts">
                    <div class="row g-3">
                        @php $allAccounts = \App\Models\Account::where('active', true)->orderBy('name')->get(); @endphp
                        @foreach(['sales' => 'Sales Account', 'purchases' => 'Purchase Account', 'cash' => 'Cash Account', 'bank' => 'Bank Account', 'sgst_output' => 'SGST/VAT Output', 'cgst_output' => 'CGST Output', 'igst_output' => 'IGST Output', 'sgst_input' => 'SGST/VAT Input', 'cgst_input' => 'CGST Input', 'igst_input' => 'IGST Input', 'round_off' => 'Round Off', 'discount_allowed' => 'Discount Allowed', 'discount_received' => 'Discount Received'] as $key => $label)
                        <div class="col-md-4">
                            <label class="form-label">{{ $label }}</label>
                            <select name="settings[{{ $key }}_account_id]" class="form-select form-select-sm select2">
                                <option value="">Auto Detect</option>
                                @foreach($allAccounts as $acc)
                                <option value="{{ $acc->id }}" {{ ($settings[$key.'_account_id'] ?? '') == $acc->id ? 'selected' : '' }}>{{ $acc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endforeach
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm mt-3">Save Account Settings</button>
                </form>
            </div>

            {{-- Inventory --}}
            <div class="tab-pane fade" id="inventory">
                <form method="POST" action="{{ route('settings.update') }}">
                    @csrf
                    <input type="hidden" name="group" value="inventory">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Track Stock</label>
                            <select name="settings[track_stock]" class="form-select form-select-sm">
                                <option value="1" {{ ($settings['track_stock'] ?? '1') === '1' ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ ($settings['track_stock'] ?? '') === '0' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Allow Negative Stock</label>
                            <select name="settings[allow_negative_stock]" class="form-select form-select-sm">
                                <option value="0" {{ ($settings['allow_negative_stock'] ?? '0') === '0' ? 'selected' : '' }}>No</option>
                                <option value="1" {{ ($settings['allow_negative_stock'] ?? '') === '1' ? 'selected' : '' }}>Yes</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Valuation Method</label>
                            <select name="settings[valuation_method]" class="form-select form-select-sm">
                                <option value="average" {{ ($settings['valuation_method'] ?? 'average') === 'average' ? 'selected' : '' }}>Weighted Average</option>
                                <option value="fifo" {{ ($settings['valuation_method'] ?? '') === 'fifo' ? 'selected' : '' }}>FIFO</option>
                                <option value="lifo" {{ ($settings['valuation_method'] ?? '') === 'lifo' ? 'selected' : '' }}>LIFO</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Default Warehouse</label>
                            <select name="settings[default_place_id]" class="form-select form-select-sm">
                                @foreach(\App\Models\Place::where('active', true)->get() as $place)
                                <option value="{{ $place->id }}" {{ ($settings['default_place_id'] ?? '') == $place->id ? 'selected' : '' }}>{{ $place->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm mt-3">Save Inventory Settings</button>
                </form>
            </div>

            {{-- Locale --}}
            <div class="tab-pane fade" id="locale">
                <form method="POST" action="{{ route('settings.update') }}">
                    @csrf
                    <input type="hidden" name="group" value="locale">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">{{ __('messages.language') }}</label>
                            <select name="settings[language]" class="form-select form-select-sm">
                                <option value="en" {{ ($settings['language'] ?? 'en') === 'en' ? 'selected' : '' }}>{{ __('messages.english') }}</option>
                                <option value="ar" {{ ($settings['language'] ?? '') === 'ar' ? 'selected' : '' }}>{{ __('messages.arabic') }}</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Timezone</label>
                            <select name="settings[timezone]" class="form-select form-select-sm">
                                <option value="UTC" {{ ($settings['timezone'] ?? 'UTC') === 'UTC' ? 'selected' : '' }}>UTC</option>
                                <option value="Asia/Kolkata" {{ ($settings['timezone'] ?? '') === 'Asia/Kolkata' ? 'selected' : '' }}>Asia/Kolkata (IST)</option>
                                <option value="Asia/Riyadh" {{ ($settings['timezone'] ?? '') === 'Asia/Riyadh' ? 'selected' : '' }}>Asia/Riyadh (AST)</option>
                                <option value="Asia/Dubai" {{ ($settings['timezone'] ?? '') === 'Asia/Dubai' ? 'selected' : '' }}>Asia/Dubai (GST)</option>
                                <option value="America/New_York" {{ ($settings['timezone'] ?? '') === 'America/New_York' ? 'selected' : '' }}>America/New_York (EST)</option>
                                <option value="Europe/London" {{ ($settings['timezone'] ?? '') === 'Europe/London' ? 'selected' : '' }}>Europe/London (GMT)</option>
                                <option value="Asia/Qatar" {{ ($settings['timezone'] ?? '') === 'Asia/Qatar' ? 'selected' : '' }}>Asia/Qatar</option>
                                <option value="Asia/Kuwait" {{ ($settings['timezone'] ?? '') === 'Asia/Kuwait' ? 'selected' : '' }}>Asia/Kuwait</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Decimal Places</label>
                            <select name="settings[decimal_places]" class="form-select form-select-sm">
                                <option value="2" {{ ($settings['decimal_places'] ?? '2') === '2' ? 'selected' : '' }}>2</option>
                                <option value="3" {{ ($settings['decimal_places'] ?? '') === '3' ? 'selected' : '' }}>3</option>
                                <option value="4" {{ ($settings['decimal_places'] ?? '') === '4' ? 'selected' : '' }}>4</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm mt-3">Save Locale Settings</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
