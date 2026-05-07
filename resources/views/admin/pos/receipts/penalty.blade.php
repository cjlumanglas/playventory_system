<div style="font-family: monospace; max-width: 300px; margin: 0 auto; padding: 10px; font-size: 12px;">
    <div style="text-align: center; border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px;">
        <h2 style="margin:0; font-size: 16px;">🎮 PLAYVENTORY</h2>
        <p style="margin:2px 0; font-size: 10px;">Game & Console Borrowing</p>
        <p style="margin:2px 0; font-size: 10px;">{{ now()->format('M d, Y h:i A') }}</p>
    </div>
    
    <div style="text-align: center; margin-bottom: 10px;">
        <strong style="font-size: 14px;">PAYMENT RECEIPT</strong>
        <p style="margin:2px 0;">#PAY-{{ str_pad($data->id, 5, '0', STR_PAD_LEFT) }}</p>
    </div>

    <div style="border-bottom: 1px dashed #000; padding-bottom: 8px; margin-bottom: 8px;">
        <table style="width: 100%;">
            <tr><td style="font-size: 10px;">Customer:</td><td><strong>{{ $data->user->name }}</strong></td></tr>
            <tr><td style="font-size: 10px;">Penalty:</td><td><strong>{{ ucfirst($data->type) }}</strong></td></tr>
            <tr><td style="font-size: 10px;">Item:</td><td>{{ $data->borrowRequest->item->name ?? 'N/A' }}</td></tr>
            <tr><td style="font-size: 10px;">Reason:</td><td style="font-size: 10px;">{{ $data->reason }}</td></tr>
        </table>
    </div>

    <div style="text-align: center; margin: 15px 0;">
        <div style="font-size: 10px;">AMOUNT PAID</div>
        <div style="font-size: 24px; font-weight: bold;">₱{{ number_format($data->amount, 2) }}</div>
    </div>

    <div style="background: #f0fdf4; padding: 8px; border-radius: 4px; margin-bottom: 8px;">
        <table style="width: 100%;">
            <tr><td style="font-size: 10px;">Method:</td><td><strong>{{ strtoupper($data->payment_method) }}</strong></td></tr>
            <tr><td style="font-size: 10px;">Reference:</td><td>{{ $data->payment_reference ?? 'N/A' }}</td></tr>
            <tr><td style="font-size: 10px;">Date Paid:</td><td>{{ $data->paid_at ? $data->paid_at->format('M d, Y h:i A') : now()->format('M d, Y h:i A') }}</td></tr>
        </table>
    </div>

    <div style="text-align: center; font-size: 10px; margin-top: 10px;">
        <p style="color: green; font-weight: bold;">✅ Account Restriction Lifted</p>
        <p style="margin-top: 8px;">Processed by: {{ auth()->user()->name }}</p>
    </div>
    
    <div style="text-align: center; border-top: 1px dashed #000; margin-top: 10px; padding-top: 10px;">
        <p style="font-size: 10px;">This serves as your official receipt.</p>
    </div>
</div>