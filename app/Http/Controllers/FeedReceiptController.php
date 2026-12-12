<?php

namespace App\Http\Controllers;

use App\Models\Feed;
use App\Models\FeedReceipt;
use App\Models\Supplier;
use Illuminate\Http\Request;

class FeedReceiptController extends Controller
{
    public function index(Request $request)
    {
        $q = FeedReceipt::with('feed', 'supplier')->orderByDesc('receipt_date')->orderByDesc('id');
        if ($request->filled('feed_id')) {
            $q->where('feed_id', $request->feed_id);
        }
        return view('receipts.index', ['receipts' => $q->paginate(20)->withQueryString(), 'feeds' => Feed::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('receipts.form', ['feeds' => Feed::orderBy('name')->get(), 'suppliers' => Supplier::orderBy('name')->get()]);
    }

    /** Залишок корму та сума накладної оновлюються тригерами feed_receipt_BI / feed_receipt_AI. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'feed_id' => 'required|exists:feed,id',
            'supplier_id' => 'required|exists:supplier,id',
            'receipt_date' => 'required|date|before_or_equal:today',
            'qty' => 'required|numeric|min:0.01|max:99999999',
            'price' => 'required|numeric|min:0|max:999999',
        ]);
        return $this->attempt(fn () => FeedReceipt::create($data), 'Надходження корму зареєстровано', '/receipts');
    }

    public function destroy(FeedReceipt $receipt)
    {
        return $this->attempt(fn () => $receipt->delete(), 'Надходження видалено', '/receipts');
    }
}
