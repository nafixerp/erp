<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>Receipt {{ $collection->receipt_no }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; padding: 20px; max-width: 800px; margin: 0 auto; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { font-size: 20px; color: #1e293b; }
        .header h2 { font-size: 18px; color: #3b82f6; margin-top: 5px; }
        .details { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .details-box { width: 48%; }
        .details-box table td { padding: 3px 0; }
        .details-box table td:first-child { font-weight: 600; width: 40%; }
        .amount-box { text-align: center; margin: 20px 0; padding: 15px; background: #f8f9fa; border: 2px solid #1e293b; border-radius: 4px; }
        .amount-box .amount { font-size: 28px; font-weight: bold; color: #1e293b; }
        .amount-box .currency { font-size: 14px; color: #666; }
        .footer { display: flex; justify-content: space-between; margin-top: 40px; }
        .signature-line { border-top: 1px solid #333; margin-top: 50px; padding-top: 5px; text-align: center; width: 200px; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 15px;">
        <button onclick="window.print()" style="padding: 8px 20px; background: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer;">Print</button>
        <button onclick="window.close()" style="padding: 8px 20px; background: #6b7280; color: white; border: none; border-radius: 4px; cursor: pointer; margin-left: 10px;">Close</button>
    </div>

    <div class="header">
        <h1>{{ $company->name ?? 'Company Name' }}</h1>
        <p>{{ $company->address1 ?? '' }} {{ $company->city ?? '' }}</p>
        <h2>RECEIPT</h2>
    </div>

    <div class="details">
        <div class="details-box">
            <table>
                <tr><td>Receipt No:</td><td>{{ $collection->receipt_no }}</td></tr>
                <tr><td>Date:</td><td>{{ $collection->date->format('d/m/Y') }}</td></tr>
                <tr><td>Payment Mode:</td><td>{{ ucfirst($collection->payment_mode) }}</td></tr>
                @if($collection->cheque_no)<tr><td>Cheque No:</td><td>{{ $collection->cheque_no }}</td></tr>@endif
            </table>
        </div>
        <div class="details-box">
            <table>
                <tr><td>Received From:</td><td><strong>{{ $collection->client->name ?? '-' }}</strong></td></tr>
                <tr><td>Address:</td><td>{{ $collection->client->address ?? '-' }}</td></tr>
            </table>
        </div>
    </div>

    <div class="amount-box">
        <div class="currency">Amount Received</div>
        <div class="amount">{{ number_format($collection->amount, 2) }}</div>
    </div>

    @if($collection->narration)
    <p><strong>Narration:</strong> {{ $collection->narration }}</p>
    @endif

    <div class="footer">
        <div class="signature-line">Receiver's Signature</div>
        <div class="signature-line">Authorized Signatory</div>
    </div>
</body>
</html>
