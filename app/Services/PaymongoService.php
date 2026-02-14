<?php
namespace App\Services;

use App\Models\Booking;
use Carbon\Carbon;
use PayMaya\PayMayaClient;
use Paymongo\PaymongoClient;
use GuzzleHttp\Client;

class PaymongoService
{
    private $client;
    private $paymongo;

    public function __construct()
    {
        $this->client = new Client();
        // $this->paymongo = new PaymongoClient(env('PAYMONGO_SECRET_KEY'));
        $this->paymongo = env('PAYMONGO_SECRET_KEY');
    }

    /**
     * Create a Payment Intent
     */
    public function retrieveCheckoutSession($checkout_id)
    {
        try {
            $response = $this->client->request('GET', "https://api.paymongo.com/v1/checkout_sessions/{$checkout_id}", [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode($this->paymongo),
                ],
            ]);

            $responseBody = json_decode($response->getBody(), true);
            return response()->json($responseBody, 200);
        } catch (\Exception $e) {
            return null;
        }
    }
    public function createPaymentIntent($booking, $service, $user)
    {
        $body = [
            "data" => [
                "attributes" => [
                    "billing" => [
                        "name" => $user->name,
                        "email" => $user->email,
                        "phone" => '',
                    ],
                    "send_email_receipt" => true,
                    "show_description" => true,
                    "show_line_items" => true,
                    "description" => 'Payment for ' . $service->name,
                    "payment_method_types" => ["gcash", "grab_pay", "paymaya", "card", "brankas_landbank", "brankas_bdo", "brankas_metrobank"],
                    "reference_number" => 'PRDS-BRBSHP-' . rand(10000, 99999),
                    "line_items" => [
                        [
                            "currency" => "PHP",
                            "amount" => intval($service->fee) * 100,
                            "description" => $booking->note ?? 'N/A',
                            "name" => $service->name,
                            "quantity" => 1
                        ],
                        [
                            "currency" => "PHP",
                            "amount" => 100 * 100,
                            "description" => 'Reservation Fee upon booking',
                            "name" => 'Booking Fee',
                            "quantity" => 1
                        ]
                    ],
                    "success_url" => route('customer.payment_intents.index', ['booking' => $booking->id]),
                    "cancel_url" => route('customer.payment_intents.cancel', ['booking' => $booking->id]),
                ]
            ]
        ];

        try {
            $response = $this->client->request('POST', 'https://api.paymongo.com/v1/checkout_sessions', [
                'body' => json_encode($body),
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode($this->paymongo),
                ],
            ]);
            $responseBody = json_decode($response->getBody(), true);
            return response()->json($responseBody, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Attach Payment Method
     */
    public function attachPaymentMethod($checkoutId, $intentId)
    {
        try {
            $response = $this->client->request('GET', "https://api.paymongo.com/v1/payment_intents/{$intentId}", [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode($this->paymongo),
                ],
            ]);

            $responseBody = json_decode($response->getBody(), true);
            return response()->json($responseBody, 200);
        } catch (\Exception $e) {
            return null;
        }

        // try {
        //     $response = $this->client->request('GET', "https://api.paymongo.com/v1/checkout_sessions/{$checkoutId}", [
        //         'headers' => [
        //             'Content-Type' => 'application/json',
        //             'Accept' => 'application/json',
        //             'Authorization' => 'Basic ' . base64_encode($this->paymongo),
        //         ],
        //     ]);

        //     $responseBody = json_decode($response->getBody(), true);
        //     return response()->json($responseBody, 200);
        // } catch (\Exception $e) {
        //     return null;
        // }
    }

    public function expirePaymentIntent($bookingID)
    {
        try {
            $checkout_id = Booking::find($bookingID)->checkout_id;
            $response = $this->client->request('POST', "https://api.paymongo.com/v1/checkout_sessions/{$checkout_id}/expire", [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode($this->paymongo),
                ],
            ]);

            $responseBody = json_decode($response->getBody(), true);
            return response()->json($responseBody, 200);
        } catch (\Exception $e) {
            return null;
        }
    }
}