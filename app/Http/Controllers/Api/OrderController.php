<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\TicketTier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function validateCoupon(Request $request)
    {
        $coupon = Coupon::where('code', $request->code)->first();
        if (!$coupon || !$coupon->isValid()) {
            return response()->json(['valid' => false, 'message' => 'Invalid or expired coupon.'], 400);
        }
        return response()->json(['valid' => true, 'type' => $coupon->type, 'value' => (float)$coupon->value]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required_without:line_user_id|email|nullable',
            'line_user_id' => 'required_without:customer_email|string|nullable',
            'payment_proof' => 'required|image|max:2048',
            'items' => 'required|array|min:1',
            'items.*.tier_id' => 'required|exists:ticket_tiers,id',
            'items.*.quantity' => 'required|integer|min:1',
            'coupon_code' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request, $validated) {
            $totalAmount = 0;
            $itemsToCreate = [];

            foreach ($validated['items'] as $item) {
                $tier = TicketTier::lockForUpdate()->find($item['tier_id']);
                if (!$tier || $tier->available_quantity < $item['quantity']) {
                    return response()->json(['errors' => ['items' => ["Not enough tickets for " . ($tier ? $tier->name : 'selected tier')]]], 422);
                }
                
                $price = $tier->price * $item['quantity'];
                $totalAmount += $price;
                $itemsToCreate[] = [
                    'ticket_tier_id' => $tier->id,
                    'quantity' => $item['quantity'],
                    'price' => $tier->price
                ];
                
                $tier->decrement('available_quantity', $item['quantity']);
            }

            $discountAmount = 0;
            $couponId = null;
            if (isset($validated['coupon_code'])) {
                $coupon = Coupon::where('code', $validated['coupon_code'])->first();
                if ($coupon && $coupon->isValid()) {
                    $couponId = $coupon->id;
                    if ($coupon->type === 'percentage') {
                        $discountAmount = $totalAmount * ($coupon->value / 100);
                    } else {
                        $discountAmount = min($totalAmount, $coupon->value);
                    }
                    $coupon->increment('used');
                }
            }

            $path = $request->file('payment_proof')->store('payment_proofs', 'public');

            $order = Order::create([
                'event_id' => $validated['event_id'],
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'] ?? null,
                'line_user_id' => $validated['line_user_id'] ?? null,
                'payment_proof_path' => $path,
                'payment_method' => 'bank_transfer',
                'status' => 'pending',
                'total_amount' => max(0, $totalAmount - $discountAmount),
                'discount_amount' => $discountAmount,
                'coupon_id' => $couponId,
                'user_id' => auth()->id() ?? $this->ensureUser($validated),
            ]);

            foreach ($itemsToCreate as $item) {
                $order->items()->create($item);
            }

            return response()->json([
                'message' => 'Order submitted successfully.',
                'order' => $order->load('items.tier')
            ], 201);
        });
    }

    protected function ensureUser($validated)
    {
        $user = \App\Models\User::where('email', $validated['customer_email'] ?? null)
            ->orWhere('provider_id', $validated['line_user_id'] ?? null)
            ->first();

        if (!$user) {
            $user = \App\Models\User::create([
                'name' => $validated['customer_name'],
                'email' => $validated['customer_email'] ?? ($validated['line_user_id'] . '@line-user.local'),
                'password' => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(16)),
                'provider_id' => $validated['line_user_id'] ?? null,
                'provider_name' => isset($validated['line_user_id']) ? 'line' : null,
            ]);
        }
        
        \Illuminate\Support\Facades\Auth::login($user);
        return $user->id;
    }
}
