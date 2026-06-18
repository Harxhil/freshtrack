<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ItemController extends Controller
{
    /**
     * Store new food item
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'expiry_date' => 'required|date',
            'quantity' => 'required|integer|min:1'
        ]);

        $expiry = Carbon::parse($request->expiry_date);
        $today  = Carbon::today();

        if ($expiry->isSameDay($today)) {
            $status = 'expired';
        } elseif ($expiry->isBetween($today->copy()->addDay(), $today->copy()->addDays(7))) {
            $status = 'soon';
        } else {
            $status = 'safe';
        }

        Item::create([
            'user_id'     => auth()->id(),
            'name'        => $request->name,
            'expiry_date' => $expiry,
            'quantity'    => $request->quantity,
            'status'      => $status
        ]);

        return back();
    }

    /**
     * Delete item manually
     */
    public function destroy(Item $item)
    {
        if ($item->user_id !== auth()->id()) {
            abort(403);
        }

        $item->delete();
        return back();
    }
}
