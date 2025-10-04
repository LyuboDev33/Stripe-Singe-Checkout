<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StripePayments extends Controller
{


    public function success(Request $request)
    {

        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

        $sessionId = $request->get('session_id');

        if ($sessionId === null) {
            return redirect()->route('fail');
        }

        $session = $stripe->checkout->sessions->retrieve($sessionId, []);

        if ($session->payment_status !== 'paid') {
            return redirect()->route('fail');
        }

        $metadata = $session->metadata; 

        $lineItems = $stripe->checkout->sessions->allLineItems($sessionId, []);
        $lineItemsData = $lineItems->data;


        return view('success');
    }


    public function buy()
    {

        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

        $session = $stripe->checkout->sessions->create([
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => ['name' => 'T-shirt'],
                        'unit_amount' => 2000,
                    ],
                    'quantity' => 1,
                ],
                [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => ['name' => 'Hoodie'],
                        'unit_amount' => 2500,
                    ],
                    'quantity' => 2,
                ],
            ],
            'metadata' => [
                'courier' => 'FedEx',
                'order_id' => '12345',
                'customer_note' => 'Leave at the front door'
            ],
            'mode' => 'payment',
            'success_url' => env('APP_URL') .  '/success?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => env('APP_URL') .  '/fail',
        ]);

        return redirect($session->url, 303);
    }


    public function fail()
    {
        return view('fail');
    }
}
