<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\PaymentModel;
use App\Models\KulinerModel;
use App\Models\UserModel;
use App\Libraries\WhatsappNotification;

class PaymentNotification extends BaseController
{
    protected $paymentModel;
    protected $kulinerModel;
    protected $userModel;

    public function __construct()
    {
        $this->paymentModel = new PaymentModel();
        $this->kulinerModel = new KulinerModel();
        $this->userModel    = new UserModel();
    }

    public function handle()
    {
        $json = $this->request->getJSON(true);

        if (empty($json)) {
            // Check for mock testing query (for demo/development)
            $mockInvoice = $this->request->getGet('mock_invoice');
            $mockStatus  = $this->request->getGet('status') ?: 'success';
            
            if ($mockInvoice) {
                return $this->processPaymentUpdate($mockInvoice, $mockStatus, 'Mock/Manual Update');
            }

            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Empty notification payload',
            ]);
        }

        $orderId     = $json['order_id'] ?? '';
        $statusCode  = $json['status_code'] ?? '';
        $grossAmount = $json['gross_amount'] ?? '';
        $signature   = $json['signature_key'] ?? '';
        $transaction = $json['transaction_status'] ?? '';

        // Validate signature
        $serverKey = env('midtrans.serverKey');
        $inputSource = $orderId . $statusCode . $grossAmount . $serverKey;
        $localSignature = hash('sha512', $inputSource);

        // Allow skipping signature verification if it's a mock invoice
        $isMockInvoice = (strpos($orderId, 'INV-') === 0 && empty($serverKey) || $serverKey === 'ISI_SERVER_KEY_SANDBOX');

        if (!$isMockInvoice && $localSignature !== $signature) {
            log_message('error', "Midtrans Webhook: Signature mismatch. Received: {$signature}, Expected: {$localSignature}");
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Invalid signature key',
            ]);
        }

        // Map Midtrans transaction status to payment status
        $paymentStatus = 'pending';
        if ($transaction == 'capture' || $transaction == 'settlement') {
            $paymentStatus = 'success';
        } elseif ($transaction == 'deny' || $transaction == 'expire' || $transaction == 'cancel') {
            $paymentStatus = 'failed';
        }

        return $this->processPaymentUpdate($orderId, $paymentStatus, $json['payment_type'] ?? 'Midtrans');
    }

    private function processPaymentUpdate($invoiceNumber, $status, $paymentMethod)
    {
        $payment = $this->paymentModel->where('invoice_number', $invoiceNumber)->first();

        if (!$payment) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Invoice not found',
            ]);
        }

        // Only update if current status is pending
        if ($payment['status'] === 'pending') {
            $this->paymentModel->update($payment['id'], [
                'status'         => $status,
                'payment_method' => $paymentMethod,
            ]);

            if ($status === 'success') {
                $kuliner = $this->kulinerModel->find($payment['kuliner_id']);
                $user    = $this->userModel->find($payment['user_id']);

                if ($kuliner) {
                    // Determine duration based on payment amount
                    $duration = ($payment['amount'] >= 100000) ? 30 : 7;
                    $expiryDate = date('Y-m-d H:i:s', strtotime("+{$duration} days"));

                    $this->kulinerModel->update($kuliner['id'], [
                        'is_promoted'    => 1,
                        'promoted_until' => $expiryDate,
                    ]);

                    // Send WhatsApp notification
                    if ($user && !empty($user['phone'])) {
                        $wa = new WhatsappNotification();
                        $message = sprintf(
                            "Halo *%s*,\nPembayaran iklan untuk kuliner *%s* telah kami terima.\n\n*Detail Transaksi*:\nInvoice: %s\nPaket: %d Hari\nTotal: Rp %s\nStatus: *Lunas*\n\nKuliner Anda akan dipromosikan di halaman utama sampai dengan *%s*.\n\nTerima kasih atas kerja samanya!\n- Tim JajanMranggen",
                            $user['username'],
                            $kuliner['name'],
                            $payment['invoice_number'],
                            $duration,
                            number_format($payment['amount'], 0, ',', '.'),
                            date('d M Y H:i', strtotime($expiryDate))
                        );

                        $wa->send($user['phone'], $message);
                    }
                }
            }
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => "Payment updated to {$status}",
        ]);
    }
}
