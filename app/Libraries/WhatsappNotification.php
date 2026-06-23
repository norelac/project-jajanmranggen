<?php

namespace App\Libraries;

class WhatsappNotification
{
    protected $token;

    public function __construct()
    {
        // Load token from .env or Config
        $this->token = env('fonnte.token') ?: '';
    }

    public function send($phone, $message)
    {
        if (empty($this->token) || empty($phone)) {
            // Log for simulation when token is not set
            log_message('info', "WA Notification (Simulated) to {$phone}: {$message}");
            return [
                'status' => true,
                'message' => 'Notification simulated (No Fonnte API token set)',
            ];
        }

        // Clean phone number (remove +, spaces, replace leading 0 with 62)
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (strpos($phone, '0') === 0) {
            $phone = '62' . substr($phone, 1);
        }

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'target' => $phone,
                'message' => $message,
            ),
            CURLOPT_HTTPHEADER => array(
                'Authorization: ' . $this->token
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            log_message('error', "Fonnte WA Error: " . $err);
            return [
                'status' => false,
                'message' => $err,
            ];
        }

        log_message('info', "Fonnte WA Success Response: " . $response);
        return [
            'status' => true,
            'message' => 'Notification sent successfully',
            'response' => json_decode($response, true)
        ];
    }
}
