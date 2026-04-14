<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Order;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Simpan atau update ulasan.
     * Dikaitkan ke order agar hanya pembeli terverifikasi yang bisa review.
     */
    public function store(Request $request, Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);
        abort_if($order->status !== 'selesai', 403);

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:1000',
        ]);

        Review::updateOrCreate(
            [
                'user_id'    => auth()->id(),
                'product_id' => $request->product_id,
                'order_id'   => $order->id,
            ],
            [
                'rating'  => $request->rating,
                'comment' => $request->comment,
            ]
        );

        return back()->with('success', 'Ulasan berhasil disimpan!');
    }

    public function destroy(Review $review)
    {
        abort_if($review->user_id !== auth()->id(), 403);
        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}