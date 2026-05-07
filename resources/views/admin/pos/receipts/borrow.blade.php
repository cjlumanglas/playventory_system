<div style="font-family: monospace; max-width: 300px; margin: 0 auto; padding: 10px; font-size: 12px;">
    <div style="text-align: center; border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px;">
        <h2 style="margin:0; font-size: 16px;">🎮 PLAYVENTORY</h2>
        <p style="margin:2px 0; font-size: 10px;">Game & Console Borrowing</p>
        <p style="margin:2px 0; font-size: 10px;">{{ now()->format('M d, Y h:i A') }}</p>
    </div>
    <div style="text-align: center; margin-bottom: 10px;">
        <strong style="font-size: 14px;">BORROW RECEIPT</strong>
        <p style="margin:2px 0;">#BR-{{ str_pad($data->id, 5, '0', STR_PAD_LEFT) }}</p>
    </div>
    <div style="border-bottom: 1px dashed #000; padding-bottom: 8px; margin-bottom: 8px;">
        <table style="width: 100%;">
            <tr><td style="font-size: 10px;">Customer:</td><td><strong>{{ $data->user->name }}</strong></td></tr>
            <tr><td style="font-size: 10px;">Item:</td><td><strong>{{ $data->item->name }}</strong></td></tr>
            <tr><td style="font-size: 10px;">Serial:</td><td style="font-size: 10px;">{{ $data->item->serial_number ?? 'N/A' }}</td></tr>
        </table>
    </div>
    <div style="background: #f0f9ff; padding: 8px; border-radius: 4px; margin-bottom: 8px;">
        <table style="width: 100%;">
            <tr><td style="font-size: 10px;">Due Date:</td><td><strong>{{ $data->due_date->format('M d, Y') }}</strong></td></tr>
            <tr><td style="font-size: 10px;">Late Fee:</td><td>₱50.00/day</td></tr>
        </table>
    </div>
    <p style="text-align: center; font-size: 10px;">Processed by: {{ auth()->user()->name }}</p>
</div>