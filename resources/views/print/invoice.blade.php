<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $sale->invoice_no }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; padding: 20px; }
        .invoice-header { display: flex; justify-content: space-between; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 15px; }
        .company-info h1 { font-size: 22px; color: #1e293b; margin-bottom: 4px; }
        .company-info p { font-size: 11px; color: #666; }
        .invoice-title { text-align: right; }
        .invoice-title h2 { font-size: 28px; color: #3b82f6; text-transform: uppercase; }
        .invoice-title p { font-size: 12px; }
        .details-row { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .details-box { width: 48%; }
        .details-box h4 { font-size: 11px; text-transform: uppercase; color: #666; margin-bottom: 4px; border-bottom: 1px solid #eee; padding-bottom: 3px; }
        .details-box table { width: 100%; }
        .details-box table td { padding: 2px 0; font-size: 11px; }
        .details-box table td:first-child { font-weight: 600; width: 40%; color: #555; }
        .items-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        .items-table th { background: #1e293b; color: white; padding: 8px 6px; font-size: 10px; text-transform: uppercase; text-align: left; }
        .items-table td { padding: 6px; border-bottom: 1px solid #eee; font-size: 11px; }
        .items-table .text-right { text-align: right; }
        .items-table tfoot td { font-weight: bold; border-top: 2px solid #333; padding-top: 8px; }
        .totals-section { display: flex; justify-content: flex-end; margin-top: 10px; }
        .totals-table { width: 300px; }
        .totals-table td { padding: 4px 8px; font-size: 12px; }
        .totals-table td:last-child { text-align: right; font-family: 'Courier New', monospace; }
        .totals-table .grand-total { font-size: 14px; font-weight: bold; border-top: 2px solid #333; color: #1e293b; }
        .footer { margin-top: 30px; display: flex; justify-content: space-between; }
        .footer-box { width: 48%; }
        .signature-line { border-top: 1px solid #333; margin-top: 40px; padding-top: 5px; text-align: center; font-size: 11px; }
        .amount-words { background: #f8f9fa; padding: 8px; border-radius: 4px; font-style: italic; margin-top: 10px; font-size: 11px; }
        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
        }
        [dir="rtl"] .invoice-title { text-align: left; }
        [dir="rtl"] .items-table th, [dir="rtl"] .items-table td { text-align: right; }
        [dir="rtl"] .items-table .text-right { text-align: left; }
        [dir="rtl"] .totals-table td:last-child { text-align: left; }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 15px;">
        <button onclick="window.print()" style="padding: 8px 20px; background: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px;">
            Print Invoice
        </button>
        <button onclick="window.close()" style="padding: 8px 20px; background: #6b7280; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; margin-left: 10px;">
            Close
        </button>
    </div>

    <div class="invoice-header">
        <div class="company-info">
            <h1>{{ $company->name ?? 'Company Name' }}</h1>
            <p>{{ $company->address1 ?? '' }} {{ $company->address2 ?? '' }}</p>
            <p>{{ $company->city ?? '' }} {{ $company->state ?? '' }} {{ $company->pincode ?? '' }}</p>
            <p>Phone: {{ $company->phone ?? '' }} | Email: {{ $company->email ?? '' }}</p>
            @if($company->gstin)<p><strong>GSTIN/VAT:</strong> {{ $company->gstin }}</p>@endif
        </div>
        <div class="invoice-title">
            <h2>{{ __('messages.invoice') }}</h2>
            <p><strong>{{ $sale->invoice_no }}</strong></p>
            <p>Date: {{ $sale->date->format('d/m/Y') }}</p>
        </div>
    </div>

    <div class="details-row">
        <div class="details-box">
            <h4>Bill To</h4>
            <table>
                <tr><td>Name:</td><td>{{ $sale->client->name ?? '-' }}</td></tr>
                <tr><td>Address:</td><td>{{ $sale->client->address ?? '-' }}</td></tr>
                <tr><td>Phone:</td><td>{{ $sale->client->phone ?? '-' }}</td></tr>
                @if($sale->client->gstin)<tr><td>GSTIN/VAT:</td><td>{{ $sale->client->gstin }}</td></tr>@endif
            </table>
        </div>
        <div class="details-box">
            <h4>Invoice Details</h4>
            <table>
                <tr><td>Invoice No:</td><td>{{ $sale->invoice_no }}</td></tr>
                <tr><td>Date:</td><td>{{ $sale->date->format('d/m/Y') }}</td></tr>
                @if($sale->po_no)<tr><td>PO No:</td><td>{{ $sale->po_no }}</td></tr>@endif
                @if($sale->eway_bill)<tr><td>E-Way Bill:</td><td>{{ $sale->eway_bill }}</td></tr>@endif
                @if($sale->vehicle_no)<tr><td>Vehicle:</td><td>{{ $sale->vehicle_no }}</td></tr>@endif
                <tr><td>Payment:</td><td>{{ ucfirst($sale->payment_mode ?? 'credit') }}</td></tr>
            </table>
        </div>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Item Description</th>
                <th>HSN/SAC</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Rate</th>
                <th class="text-right">Discount</th>
                <th class="text-right">Taxable</th>
                <th class="text-right">Tax</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>
                    {{ $item->item->name ?? '-' }}
                    @if($item->color) <small>({{ $item->color->name }})</small> @endif
                    @if($item->size) <small>[{{ $item->size->name }}]</small> @endif
                </td>
                <td>{{ $item->hsn_code ?? '-' }}</td>
                <td class="text-right">{{ $item->quantity }} {{ $item->item->unit->symbol ?? '' }}</td>
                <td class="text-right">{{ number_format($item->rate, 2) }}</td>
                <td class="text-right">{{ number_format($item->discount_amount ?? 0, 2) }}</td>
                <td class="text-right">{{ number_format($item->taxable_amount, 2) }}</td>
                <td class="text-right">{{ number_format(($item->sgst_amount ?? 0) + ($item->cgst_amount ?? 0) + ($item->igst_amount ?? 0), 2) }}</td>
                <td class="text-right">{{ number_format($item->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals-section">
        <table class="totals-table">
            <tr><td>Subtotal:</td><td>{{ number_format($sale->subtotal, 2) }}</td></tr>
            @if($sale->discount_amount > 0)
            <tr><td>Discount:</td><td>-{{ number_format($sale->discount_amount, 2) }}</td></tr>
            @endif
            <tr><td>Taxable Amount:</td><td>{{ number_format($sale->taxable_amount, 2) }}</td></tr>
            @if($sale->sgst_amount > 0)
            <tr><td>SGST:</td><td>{{ number_format($sale->sgst_amount, 2) }}</td></tr>
            @endif
            @if($sale->cgst_amount > 0)
            <tr><td>CGST:</td><td>{{ number_format($sale->cgst_amount, 2) }}</td></tr>
            @endif
            @if($sale->igst_amount > 0)
            <tr><td>IGST/VAT:</td><td>{{ number_format($sale->igst_amount, 2) }}</td></tr>
            @endif
            @if($sale->tcs_amount > 0)
            <tr><td>TCS:</td><td>{{ number_format($sale->tcs_amount, 2) }}</td></tr>
            @endif
            @if($sale->round_off != 0)
            <tr><td>Round Off:</td><td>{{ number_format($sale->round_off, 2) }}</td></tr>
            @endif
            <tr class="grand-total"><td>Total Amount:</td><td>{{ number_format($sale->net_amount, 2) }}</td></tr>
        </table>
    </div>

    @if($sale->narration)
    <div class="amount-words">
        <strong>Note:</strong> {{ $sale->narration }}
    </div>
    @endif

    <div class="footer">
        <div class="footer-box">
            <p><strong>Terms & Conditions:</strong></p>
            <p style="font-size: 10px; color: #666;">1. Goods once sold will not be taken back.<br>
            2. Interest @ 18% p.a. will be charged if payment is delayed.<br>
            3. Subject to local jurisdiction.</p>
        </div>
        <div class="footer-box">
            <div class="signature-line">
                Authorized Signatory
            </div>
        </div>
    </div>
</body>
</html>
