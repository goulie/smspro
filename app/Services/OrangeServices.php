<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class OrangeServices
{
    protected Client $client;
    protected string $senderNumber;

    public function __construct()
    {
        $this->client = new Client();
        $this->senderNumber = env('SMS_SENDER_NUMBER', '+2250757456521');
    }

    /**
     * Obtenir le token d'accès OAuth
     */
    protected function getAccessToken(): ?string
    {
        try {
            $response = $this->client->post('https://api.orange.com/oauth/v3/token', [
                'headers' => [
                    'Authorization' => 'Basic ' . config('sms.basic_token'),
                    'Content-Type' => 'application/x-www-form-urlencoded',
                    'Accept' => 'application/json',
                ],
                'form_params' => [
                    'grant_type' => 'client_credentials',
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            return $data['access_token'] ?? null;
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'obtention du token : ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Envoyer un SMS
     *
     * @param string $messageBody
     * @param string $contact
     * @return array ['success' => bool, 'resourceURL' => string|null]
     */
    public function sendSMS(string $messageBody, string $contact, $contactMessage): array
    {
        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            return ['success' => false, 'resourceURL' => null];
        }

        try {
            $response = $this->client->post(
                "https://api.orange.com/smsmessaging/v1/outbound/" . urlencode(config('sms.sender_address')) . "/requests",
                [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $accessToken,
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                    ],
                    'json' => [
                        'outboundSMSMessageRequest' => [
                            'address' => 'tel:+225' . $contact,
                            'senderAddress' => config('sms.sender_address'),
                            "senderName" => config('sms.sender_name'),
                            'outboundSMSTextMessage' => [
                                'message' =>$messageBody,
                            ],
                            'requestDeliveryReceipt' => true,
                        ],
                    ],
                ]
            );

            $body = json_decode($response->getBody()->getContents(), true);
            $resourceURL = $body['outboundSMSMessageRequest']['resourceURL'] ?? null;

            $success = $response->getStatusCode() === 201;

            Log::info("SMS envoyé à +225$contact, success: " . ($success ? 'true' : 'false'));
            Log::info("Resource URL: $resourceURL");
            $contactMessage->update([
                'status' => 'sent',
                'response' => $resourceURL,
                'response_code' => $response->getStatusCode(),
                'resource_url' => $resourceURL,
                'sent_at' => now()
            ]);
            return ['success' => $success, 'resourceURL' => $resourceURL];
        } catch (\Exception $e) {

            $contactMessage->update([
                'status' => 'failed',
                'response' => $e->getMessage(),
                'response_code' => $e->getCode()
            ]);

            $user = auth()->user();
            $user->increment('sms_balance');

            Log::error("Erreur lors de l'envoi du SMS à +225$contact : " . $e->getMessage());
            return ['success' => false, 'resourceURL' => null];
        }
    }

    /**
     * Vérifier le statut de livraison d'un SMS
     *
     * @param string $resourceUrl
     * @return string|null
     */
    public function getDeliveryStatus(string $resourceUrl): ?string
    {
        $accessToken = $this->getAccessToken();
        if (!$accessToken) return null;

        try {
            $response = $this->client->get($resourceUrl, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Accept' => 'application/json',
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            return $data['outboundSMSMessageRequest']['deliveryStatus'] ?? null;
        } catch (\Exception $e) {
            Log::error("Erreur lors de la récupération du statut : " . $e->getMessage());
            return null;
        }
    }
}
