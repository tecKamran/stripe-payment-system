<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe;
use App\Models\Order;

class StripePaymentController extends Controller
{
    public function stripe()
    {
        return view('stripe');
    }

    public function stripePost(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'amount' => 'required|numeric|min:1',
        ]);

        // Set Stripe secret key
        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

        try {
            // Create Stripe charge
            $charge = Stripe\Charge::create([
                "amount" => $request->amount * 100, // Stripe uses cents
                "currency" => "usd",
                "source" => $request->stripeToken,
                "description" => "Laravel Stripe Payment",
            ]);

            // Save successful order in database
            Order::create([
                'name' => $request->name,
                'email' => $request->email,
                'amount' => $request->amount,
                'payment_status' => 'success',
                'transaction_id' => $charge->id,
            ]);

            return back()->with('success', 'Payment Successful!');

        } catch (\Exception $e) {
            // Save failed order
            Order::create([
                'name' => $request->name,
                'email' => $request->email,
                'amount' => $request->amount,
                'payment_status' => 'failed',
            ]);

            return back()->with('error', $e->getMessage());
        }
    }
}
