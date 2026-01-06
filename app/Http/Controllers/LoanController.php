<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Item;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    public function borrow($itemId)
    {
        DB::transaction(function () use ($itemId) {

            $item = Item::lockForUpdate()->findOrFail($itemId);

            if ($item->stock <= 0) {
                abort(400, 'Stok barang habis');
            }

            $item->decrement('stock');

            Loan::create([
                'user_id' => Auth::id(),
                'item_id' => $item->id,
                'loan_date' => now(),
                'status' => 'borrowed'
            ]);
        });

        return response()->json(['message' => 'Barang berhasil dipinjam']);
    }

        public function return($loanId)
    {
        DB::transaction(function () use ($loanId) {

            $loan = Loan::lockForUpdate()->findOrFail($loanId);

            if ($loan->status === 'returned') {
                abort(400, 'Barang sudah dikembalikan');
            }

            $loan->item->increment('stock');

            $loan->update([
                'status' => 'returned'
            ]);
        });

        return response()->json(['message' => 'Barang berhasil dikembalikan']);
    }
}


