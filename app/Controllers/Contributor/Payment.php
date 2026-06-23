<?php

namespace App\Controllers\Contributor;

use App\Controllers\BaseController;
use App\Models\KulinerModel;
use App\Models\PaymentModel;

class Payment extends BaseController
{
    protected $kulinerModel;
    protected $paymentModel;

    public function __construct()
    {
        $this->kulinerModel = new KulinerModel();
        $this->paymentModel = new PaymentModel();
    }

    public function sponsor($kulinerId)
    {
        $userId  = session()->get('user_id');
        $kuliner = $this->kulinerModel->find($kulinerId);

        if (!$kuliner || $kuliner['contributor_id'] != $userId) {
            return redirect()->to('/contributor/kuliner')->with('error', 'Kuliner tidak ditemukan atau Anda tidak memiliki akses.');
        }

        if ($kuliner['status'] !== 'approved') {
            return redirect()->to('/contributor/kuliner')->with('error', 'Hanya kuliner yang telah disetujui Admin yang dapat dipromosikan.');
        }

        $data = [
            'title'   => 'Promosikan Kuliner',
            'kuliner' => $kuliner,
        ];

        return view('contributor/payment/sponsor', $data);
    }

    public function checkout()
    {
        $userId    = session()->get('user_id');
        $kulinerId = $this->request->getPost('kuliner_id');
        $duration  = (int) $this->request->getPost('duration');

        $kuliner = $this->kulinerModel->find($kulinerId);
        if (!$kuliner || $kuliner['contributor_id'] != $userId) {
            return redirect()->to('/contributor/kuliner')->with('error', 'Akses ditolak.');
        }

        // Define prices
        $amount = 0;
        if ($duration === 7) {
            $amount = 50000;
        } elseif ($duration === 30) {
            $amount = 100000;
        } else {
            return redirect()->back()->with('error', 'Pilihan paket tidak valid.');
        }

        $invoice = 'INV-' . date('YmdHis') . '-' . rand(100, 999);

        // Call Midtrans API to get Snap Token
        $serverKey = env('midtrans.serverKey');
        $clientKey = env('midtrans.clientKey');
        $isProduction = env('midtrans.isProduction') ?: false;

        $snapToken = '';
        $isMock = false;

        // If server key is placeholder or empty, generate a mock snap token for easier local development
        if (empty($serverKey) || $serverKey === 'ISI_SERVER_KEY_SANDBOX') {
            $snapToken = 'mock-snap-token-' . rand(100000, 999999);
            $isMock = true;
        } else {
            // Midtrans Sandbox/Production Endpoint
            $endpoint = $isProduction 
                ? 'https://app.midtrans.com/snap/v1/transactions' 
                : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

            $payload = [
                'transaction_details' => [
                    'order_id'     => $invoice,
                    'gross_amount' => $amount,
                ],
                'customer_details' => [
                    'first_name' => session()->get('username'),
                    'email'      => session()->get('email'),
                    'phone'      => session()->get('phone'),
                ],
                'item_details' => [
                    [
                        'id'       => 'promo-' . $duration,
                        'price'    => $amount,
                        'quantity' => 1,
                        'name'     => "Promosi Kuliner {$duration} Hari - " . $kuliner['name'],
                    ]
                ]
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $endpoint);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Accept: application/json',
                'Authorization: Basic ' . base64_encode($serverKey . ':')
            ]);

            $response = curl_exec($ch);
            $err = curl_error($ch);
            curl_close($ch);

            if ($err) {
                log_message('error', 'Midtrans Snap Error: ' . $err);
                // Fallback to mock token to prevent breaking the application
                $snapToken = 'mock-snap-token-' . rand(100000, 999999);
                $isMock = true;
            } else {
                $result = json_decode($response, true);
                if (isset($result['token'])) {
                    $snapToken = $result['token'];
                } else {
                    log_message('error', 'Midtrans Response Error: ' . $response);
                    // Fallback to mock token
                    $snapToken = 'mock-snap-token-' . rand(100000, 999999);
                    $isMock = true;
                }
            }
        }

        // Save payment record
        $this->paymentModel->save([
            'user_id'        => $userId,
            'kuliner_id'     => $kulinerId,
            'invoice_number' => $invoice,
            'amount'         => $amount,
            'status'         => 'pending',
            'snap_token'     => $snapToken,
        ]);

        $data = [
            'title'      => 'Checkout Pembayaran',
            'kuliner'    => $kuliner,
            'amount'     => $amount,
            'duration'   => $duration,
            'invoice'    => $invoice,
            'snapToken'  => $snapToken,
            'clientKey'  => $clientKey,
            'isMock'     => $isMock,
        ];

        return view('contributor/payment/checkout', $data);
    }
}
