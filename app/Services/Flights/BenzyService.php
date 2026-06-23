<?php

namespace App\Services\Flights;

use GuzzleHttp\Psr7\Query;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Nette\Utils\Json;
use DateTime;

class BenzyService
{
    protected string $baseUrl;
    protected string $clientId;
    protected string $ClientapiKey;

    public function __construct()
    {
        $this->baseUrl = 'https://b2bapiflights.benzyinfotech.com/';
        $this->clientId = env('BENZY_CLIENT_ID');
        $this->ClientapiKey = env('BENZY_CLIENT_API_KEY');
    }

    /* ----------------------------------------
     STANDARD ERROR RESPONSE
  ---------------------------------------- */
    protected function fail(string $message, string $type = 'service_error'): array
    {
        return [
            'success' => false,
            'type' => $type,
            'message' => $message,
        ];
    }

    /* ----------------------------------------
       SIGNATURE TOKEN
    ---------------------------------------- */
    protected function getSignature(): ?array
    {
        return Cache::remember('flights/benzy_signature', now()->addMinutes(10), function () {
            try {

                $response = Http::timeout(20)
                    ->withOptions([
                        'verify' => false, // ✅ FIXED HERE
                    ])
                    ->acceptJson()
                    ->post(env('BENZY_SIGNATURE_URL'), [
                        "MerchantID" => "300",
                        "ApiKey" => env('BENZY_API_KEY'),
                        "ClientID" => $this->clientId,
                        "Password" => env('BENZY_PASSWORD'),
                        "AgentCode" => "",
                        "BrowserKey" => env('BENZY_BROWSER_KEY'),
                    ]);

                if (!$response->successful()) {
                    Log::error('Benzy Signature Failed', [
                        'status' => $response->status(),
                        'body' => $response->body()
                    ]);
                    return null;
                }

                return $response->json();
            } catch (ConnectionException $e) {
                Log::critical('Benzy Signature Connection Error', [
                    'error' => $e->getMessage()
                ]);
                return null;
            } catch (\Throwable $e) {
                Log::critical('Benzy Signature Fatal Error', [
                    'error' => $e->getMessage()
                ]);
                return null;
            }
        });
    }

    /* ----------------------------------------
       GENERIC REQUEST HANDLER
    ---------------------------------------- */
    protected function request(string $endpoint, array $payload): array
    {
        $signature = session('token');
        if (!$signature || empty($signature)) {
            return $this->fail(
                'Flight authorization service is temporarily unavailable.',
                'auth_error'
            );
        }
        try {
            $response = Http::timeout(60)
                ->withOptions([
                    'verify' => false, // ✅ FIXED HERE
                ])
                ->acceptJson()
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $signature,
                    'ClientID' => $this->clientId,
                ])
                ->post($this->baseUrl . $endpoint, $payload);

            if (!$response->successful()) {
                Log::error("Benzy API Error: {$endpoint}", [
                    'status' => $response->status(),
                    'payload' => $payload,
                    'body' => $response->body(),
                ]);

                return $this->fail(
                    'Flight service is currently unavailable. Please try again.',
                    'api_error'
                );
            }

            return [
                'success' => true,
                'data' => $response->json(),

            ];
        } catch (ConnectionException $e) {
            // cURL error 6, DNS, timeout
            Log::critical("Benzy API Connection Error: {$endpoint}", [
                'error' => $e->getMessage()
            ]);

            return $this->fail(
                'Unable to connect to flight provider. Please try again later.',
                'connection_error'
            );
        } catch (\Throwable $e) {
            Log::critical("Benzy API Fatal Error: {$endpoint}", [
                'error' => $e->getMessage()
            ]);

            return $this->fail(
                'Unexpected system error occurred. Please try again later.',
                'system_error'
            );
        }
    }

    /* ----------------------------------------
       EXPRESS SEARCH
    ---------------------------------------- */
    public function expressSearch(array $data): array
    {

        $signature = $this->getSignature();

        if (isset($signature['Token'])) {
            // Store the token
            session(['token' => $signature['Token']]);
        }


        $payload = [
            "FareType" => $data['FareType'] ?? "ON",
            "ADT" => $data['ADT'] ?? 1,
            "CHD" => $data['CHD'] ?? 0,
            "INF" => $data['INF'] ?? 0,
            "Cabin" => $data['Cabin'] ?? "E",
            "Source" => "CF",
            "Mode" => "AS",
            "ClientID" => "FVI6V120g22Ei5ztGK0FIQ==",
            "TUI" => $signature['TUI'],
            "Trips" => [
                [
                    "From" => $data['from'],
                    "To" => $data['to'],
                    "OnwardDate" => $data['onward_date'],
                    "ReturnDate" => $data['trip_type'] === 'round' ? $data['return_date'] : "",
                    "TUI" => $signature['TUI'],
                ]
            ],

            "Parameters" => [
                "Airlines" => "",
                "GroupType" => "",
                "Refundable" => "",
                "IsDirect" => $payload['direct_flight'] ?? false ? "true" : "false",
                "IsStudentFare" => false,
                "IsNearbyAirport" => false
            ]
        ];
        return $this->request('flights/ExpressSearch', $payload);
    }
    /* ----------------------------------------
       PRICE RECHECK
    ---------------------------------------- */
    public function GetExpSearch(string $tui): array
    {
        $payload = [
            "ClientID" => "FVI6V120g22Ei5ztGK0FIQ==",
            "TUI" => $tui,
        ];
        return $this->request('flights/GetExpSearch', $payload);
    }
    // =========================SmartPricer=============================
    public function SmartPricer(array $payload): array
    {
        $signature = $this->getSignature();
        if (isset($signature['Token'])) {
            // Store the token
            session(['token' => $signature['Token']]);
        }
        return $this->request('flights/SmartPricer', $payload);
    }
    // =========================SmartPricer=============================
    public function GetSPricer($payload)
    {
     $signature = $this->getSignature();
        if (isset($signature['Token'])) {
            // Store the token
            session(['token' => $signature['Token']]);
        }
        $payload = [
            "TUI" => $payload,
            "ClientID" => "FVI6V120g22Ei5ztGK0FIQ==",
        ];
        return $this->request('flights/GetSPricer', $payload);
    }
    public function fetchessr(string  $query): array
    {
        $signature = $this->getSignature();
        if (isset($signature['Token'])) {
            // Store the token
            session(['token' => $signature['Token']]);
        }
        // Ensure $request is an array. If it's a JSON string, decode it; otherwise use it directly.
            $TUI = is_array($query) ? $query['TUI'] ?? '' : $query;

        $payload = [
            "ClientID" => "FVI6V120g22Ei5ztGK0FIQ==",
            "PaidSSR" => true,
            "Source" => "LV",
            "Trips" => [
                [
                    "Index" => "",
                    "OrderID" => 1,
                    "TUI" => $TUI
                ]
            ]
        ];
        // return $payload;
        return $this->request('/flights/ssr', $payload);














        // return $this->request('flights/ssr', [
        //     "ClientID" => $this->clientId,
        //     "PaidSSR" => true,
        //     "Source" => "LV",

        //     "Trips" => [
        //         [
        //             "TUI" => $payload['TUI'],
        //             "Amount" => 0,
        //             "OrderID" => 1,
        //             "Index" =>"",
        //         ]
        //     ]
        // ]);
    }
    /* ----------------------------------------
       BOOK FLIGHT
    ---------------------------------------- */
    public function bookFlight(array $data): array
    {
        $payload = [
            "ClientID" => $this->clientId,
            "TUI" => $data['tui'],
            "TraceId" => $data['trace_id'],

            "Passengers" => $data['passengers'],
            "Contact" => $data['contact'],

            "Payment" => [
                "Type" => "Credit"
            ]
        ];

        return $this->request('flights/BookFlight', $payload);
    }

    /* ----------------------------------------
      Flight SeatLayout
    ---------------------------------------- */
    public function SeatLayout() {}

    /* ----------------------------------------
      Flight CreateItinerary
    ---------------------------------------- */

    public function CreateItinerary(array $payload, array $passenger): array
    {

        if (Session::has('tempGetSPricer')) {
            $data = Session::get('tempGetSPricer');
        }

        // echo('<pre>');
        // print_r($passenger);
        // exit;

        // $sourceArray = [/* Your input array here */];
        $travellers = [];

        foreach ($passenger as $index => $row) {



            $title = strtolower($row['title']);

            if ($title === 'Ms' || $title === 'Mrs') {
                $gender = "F";
            } else {
                $gender = "M"; // Default fallback
            }


            // Calculate Age based on DOB
            $dob = new DateTime($row['dob']);
            $now = new DateTime();
            $age = $now->diff($dob)->y;

            $travellers[] = [
                "ID"         => $index + 1,
                "Title"      => strtoupper($row['title']),
                "FName"      => $row['first_name'],
                "LName"      => $row['last_name'],
                "Age"        => $age,
                "DOB"        => $row['dob'],
                "Gender"     => $gender, // Source doesn't provide this; default set to M 
                "PTC"        => ($age > 12) ? "ADT" : "CHLD", // Logic for Passenger Type Code
                "Nationality" => $row['nationality'],
                "PassportNo" => $row['passport'],
                "PLI"        => "N/A", // Passport Location Issue - not in source
                "PDOE"       => $row['passport_expiry'],
                "VisaType"   => "Visiting Visa"
            ];
        }

        // Final structure for your Query Builder


        $payload = [
            "TUI" => $payload['TUI'],
            "ContactInfo" => [
                "Title" => "Mr.",
                "FName" => "Mustkim",
                "LName" => "Test",
                "Mobile" => "9999999999",
                "Phone" => "6354887730",
                "Email" => "mustkim.k@technoheaven.net",
                "Address" => "Vankal",
                "CountryCode" => "IN",
                "State" => "Gujrat",
                "City" => "Chikhli",
                "PIN" => "396540",
                "GSTCompanyName" => "",
                "GSTTIN" => "",
                "GSTMobile" => "",
                "GSTEmail" => "",
                "UpdateProfile" => false,
                "IsGuest" => false
            ],
            "Travellers" => $travellers,
            "CrossSell" => [],
            "CrossSellAmount" => 0,
            "EnableFareMasking" => false,
            "SSRAmount" => 0,
            "ClientID" => "FVI6V120g22Ei5ztGK0FIQ==",
            "DeviceID" => "",
            "AppVersion" => "",
            "AgentTourCode" => "",
            "NetAmount" =>  $data['data']['NetAmount'],
            "BRulesAccepted" => ""
        ];


        // echo('<pre>');
        // print_r($payload);
        // echo('</pre>');

        return $this->request('flights/CreateItinerary', $payload);
    }


    /* ----------------------------------------
      Flight StartPay
    ---------------------------------------- */
    public function StartPay() {}


    /* ----------------------------------------
      Flight RetrieveBooking
    ---------------------------------------- */
    public function RetrieveBooking($payload)
    {
        return $this->request('Utils/RetrieveBooking', [
            "TUI" => $payload['TUI'],
            "ClientID" => $this->clientId,
            "ReferenceNumber" => $payload['TransactionID'],
            "ReferenceType" => "T",
            "ServiceType" => "FLT"
        ]);
    }
    /* ----------------------------------------
      Flight Cancellation
    ---------------------------------------- */
    public function Cancellation()
    {
        //   $payload = [
        //             "ClientID" => $this->clientId,
        //             "TUI" => $data['tui'],
        //             "TraceId" => $data['trace_id'],

        //             "Passengers" => $data['passengers'],
        //             "Contact" => $data['contact'],

        //             "Payment" => [
        //                 "Type" => "Credit"
        //             ]
        //         ];

        //         return $this->request('BookFlight', $payload);
    }
    /* ----------------------------------------
      Flight GetItineraryStatus
    ---------------------------------------- */
    public function GetItineraryStatus($payload)
    {
        return $this->request('Payment/GetItineraryStatus', [
            "TUI" => $payload['TUI'],
            "ClientID" => $this->clientId,
            "TransactionID" => $payload['TransactionID'],
        ]);
    }
}
