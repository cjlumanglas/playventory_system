<?php

namespace App\Http\Controllers\Borrower;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BorrowRequest;
use App\Models\Penalty;

class ExportController extends Controller
{
    public function history()
    {
        $user = auth()->user();
        $borrows = BorrowRequest::with('item.category')
            ->where('user_id', $user->id)
            ->latest()
            ->get();
        $penalties = Penalty::where('user_id', $user->id)->latest()->get();
        $filename = 'borrow-history-' . str_replace(' ', '-', $user->name) . '-' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ];
        
        $callback = function() use ($borrows, $penalties, $user) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // BOM for Excel UTF-8
            
            fputcsv($file, ['PLAYVENTORY - BORROW HISTORY']);
            fputcsv($file, ['Name:', $user->name]);
            fputcsv($file, ['Email:', $user->email]);
            fputcsv($file, ['Exported:', now()->format('F d, Y h:i A')]);
            fputcsv($file, ['']);
            fputcsv($file, ['BORROW REQUESTS']);
            fputcsv($file, ['ID', 'Item', 'Type', 'Platform', 'Status', 'Requested', 'Due Date', 'Returned', 'Condition']);
            
            foreach ($borrows as $b) {
                fputcsv($file, [
                    $b->id,
                    $b->item->name ?? 'N/A',
                    ucfirst($b->item->type ?? 'N/A'),
                    $b->item->platform ?? 'N/A',
                    ucfirst($b->status),
                    $b->created_at ? $b->created_at->format('M d, Y') : 'N/A',
                    $b->due_date ? $b->due_date->format('M d, Y') : 'N/A',
                    $b->returned_at ? $b->returned_at->format('M d, Y') : 'N/A',
                    $b->condition_after ?? $b->condition_before ?? 'N/A',
                ]);
            }
            
            fputcsv($file, ['']);
            fputcsv($file, ['PENALTIES']);
            fputcsv($file, ['ID', 'Type', 'Amount', 'Reason', 'Status', 'Issued', 'Paid']);
            
            foreach ($penalties as $p) {
                fputcsv($file, [
                    $p->id,
                    ucfirst($p->type),
                    number_format($p->amount, 2),
                    $p->reason,
                    ucfirst($p->status),
                    $p->created_at ? $p->created_at->format('M d, Y') : 'N/A',
                    $p->paid_at ? $p->paid_at->format('M d, Y') : 'N/A',
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    public function pdf()
    {
        $user = auth()->user();
        $borrows = BorrowRequest::with('item.category')
            ->where('user_id', $user->id)
            ->latest()
            ->get();
        $penalties = Penalty::where('user_id', $user->id)->latest()->get();
        
        return view('borrower.exports.history-pdf', compact('user', 'borrows', 'penalties'));
    }
}