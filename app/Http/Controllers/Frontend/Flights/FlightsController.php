<?php

namespace App\Http\Controllers\frontend\Flights;

use App\Http\Controllers\Controller;
use App\Models\airports;
use App\Services\Flights\BenzyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\FlightsBooking;

class FlightsController extends Controller
{
    protected BenzyService $BenzyService;
    public function __construct(BenzyService $BenzyService)
    {
        $this->BenzyService = $BenzyService;
    }
    public function index()
    {
        return view('web.flights.home');
    }
    public function search(Request $request)
    {
        $queryParams = $request->all();
        $onward_date = null;


        $return_date = "";
        if ($queryParams['trip_type'] === 'oneway') {
            $onward_date = $queryParams['trip_date']; // single date
        } else {
            [$onward_date, $return_date] = array_map(
                'trim',
                explode('to', $queryParams['trip_date'])
            );
        }
        $payload = [
            'FareType' => $queryParams['trip_type'] === 'round' ? 'RT' : 'ON',

            'airportsfrom' => $queryParams['from'] ?? 'DEL',
            'airportsto' => $queryParams['to'] ?? 'BOM',


            'from' => $queryParams['from_code'] ?? 'DEL',
            'to' => $queryParams['to_code'] ?? 'BOM',
            'onward_date' => $onward_date,
            'return_date' => $queryParams['trip_type'] === 'round' ? $return_date : "",
            'ADT' => $queryParams['passengers']['ADT'] ?? 1,
            'CHD' => $queryParams['passengers']['CHD'] ?? 0,
            'INF' => $queryParams['passengers']['INF'] ?? 0,
            'Cabin' => $queryParams['travel_class'] ?? 'E',
            'trip_type' => $queryParams['trip_type'],
            'direct_flight' => $queryParams['direct_flight'] ?? false
        ];
        $request->session()->put('queryParams', $queryParams);
        $response = $this->BenzyService->expressSearch($payload);
        // print_r(json_encode($response));
        // $response = json_decode($results, true);
        if (isset($response['success']) && $response['success'] == 1) {
            $tui = $response['data']['TUI'];
            // Now call second API only if first is successful
            $GetExpSearchResponse = $this->BenzyService->GetExpSearch($tui);
            //  print_r(json_encode($GetExpSearchResponse));
            if ($GetExpSearchResponse['success']) {

                $flights = $GetExpSearchResponse;
                // $recheck = $this->BenzyService->priceRecheck($tui);
                return view('web.flights.results', [
                    'flights' => $flights,
                    'searchParams' => $payload,
                ]);
            } else {
                return view('web.flights.results', [
                    'flights' => "false",
                    'searchParams' => $payload,
                ]);
            }
            // print_r($GetExpSearchResponse);

        } else {

            return view('web.flights.results', [
                'flights' => "false",
            ]);
        }
    }
    public function booking(request $request)
    {

        $query = session('queryParams');
        if ($query['trip_type'] == "round") {
            $request_response = $request->all();
            $TUI = $request_response['TUI'] ?? null;
            $TUI = json_decode($TUI, true); // true = array

            $flight = [
                $request_response['response'] ?? [],
                $request_response['inbound'] ?? []
            ];

            return view('web.flights.customer', [
                'response' => $flight,
                'TUI' => $TUI,
            ]);
        } elseif ($query['trip_type'] == "oneway") {
            $request_response = $request->all();
            $TUI = $request_response['TUI'] ?? null;
            $TUI = json_decode($TUI, true); // true = array

            $flight = [
                $request_response['response'] ?? [],

            ];



            return view('web.flights.customer', [
                'response' => $flight,
                'TUI' => $TUI,
            ]);
        }
    }
    public function store(Request $request)
    {
        $response = json_decode($request->input('response', []));
        $TUI = json_decode($request->input('TUI', []));
        $keys = json_decode($request->input('keys'));
        // If the user is NOT logged in → redirect to login
        if (!Auth::check()) {
            return redirect()->guest(route('login'))
                ->with('error', 'Please login first');
        }
        $user = Auth::user();
        // echo $user->user_id; // ✅ prints 20230311051923100
        $userData = [
            'first_name' => $user->name,
            'email' => $user->email,
            'phone' => $user->mobile,
            'nationality' => $user->nationality,
            'country_code' => $user->country_code,
            'user_id' => $user->id,
        ];
        $titles = $request->input('title', []);
        $firstnames = $request->input('firstname', []);
        $lastnames = $request->input('lastname', []);
        $nationalities = $request->input('nationality', []);
        $dob_days = $request->input('dob_day', []);
        $dob_months = $request->input('dob_month', []);
        $dob_years = $request->input('dob_year', []);
        $passports = $request->input('passport', []);
        $issue_days = $request->input('passport_issuance_day', []);
        $issue_months = $request->input('passport_issuance_month', []);
        $issue_years = $request->input('passport_issuance_year', []);
        $exp_days = $request->input('passport_day_expiry', []);
        $exp_months = $request->input('passport_month_expiry', []);
        $exp_years = $request->input('passport_year_expiry', []);
        $emails = $request->input('email', []);
        $phone = $request->input('phone', []);
        $bookingId = mt_rand(10000000000000, 99999999999999);
        $passengerArray = [];


        foreach ($firstnames as $i => $firstname) {
            $passengerArray[] = [
                'title' => $titles[$i],
                'first_name' => $firstnames[$i],
                'last_name' => $lastnames[$i],
                'nationality' => $nationalities[$i],
                'dob' => isset($dob_years[$i], $dob_months[$i], $dob_days[$i])
                    ? ($dob_years[$i] . '-' . $dob_months[$i] . '-' . $dob_days[$i])
                    : null,
                'passport' => $passports[$i],
                'passport_issue' => isset($issue_years[$i], $issue_months[$i], $issue_days[$i])
                    ? ($issue_years[$i] . '-' . $issue_months[$i] . '-' . $issue_days[$i])
                    : null,
                'passport_expiry' => isset($exp_years[$i], $exp_months[$i], $exp_days[$i])
                    ? ($exp_years[$i] . '-' . $exp_months[$i] . '-' . $exp_days[$i])
                    : null,
                'email' => $emails ?? null,
                'phone' => $phone ?? null,
            ];
        }
        $flightsData = [];

        foreach ($response as $tripKey => $trip) {
            $itiniryInfo = json_decode($trip);
            $flightsData[] = [
                "id" => $keys,
                "route_id" => 1,
                "TUI" => $TUI,
                "Index" => $itiniryInfo->Index,
                "departure_airport" => $itiniryInfo->From ?? '',
                "arrival_airport"   => $itiniryInfo->To ?? '',
                "departure_date" => $itiniryInfo->DepartureTime ?? "",
                "return_date"    => $itiniryInfo->ArrivalTime ?? "",
                "departure_time" =>  $itiniryInfo->DepartureTime ?? "",
                "Duration"       => $itiniryInfo->Duration ?? "",
                "arrival_time"   => $itiniryInfo->ArrivalTime ?? "",
                "airline_id" => 12,
                "code"       => $itiniryInfo->Provider ?? "AN",
                "number"     => $itiniryInfo->FlightNo ?? "315",
                "baggaes"      => "30",
                "handBaggage"  => "1",
                "seats"        => 7,
                "NetFare"  => $itiniryInfo->NetFare ?? 00.00,
                "adult_price" => $itiniryInfo->NetFare ?? 00.00,
                "child_price"  => $itiniryInfo->NetFare ?? 00.00,
                "infant_price" => $itiniryInfo->NetFare ?? 00.00,
                "currency" => "INR",
                "status"   => "YES",
                "PNR"      => "",
                "Connections" => $itiniryInfo->Connections ?? [],
                "departure_airport_name" => $itiniryInfo->FromName ?? "London Heathrow Airport",
                "arrival_airport_name"   => $itiniryInfo->ToName ?? "John F Kennedy International Airport",
                "departure_city" => "",
                "arrival_city"   => "",
                "airline_name" => "",
                "airline_code" => $itiniryInfo->Provider ?? "AN",
            ];
        }
        // echo('<pre>');
        //     print_r($flightsData);
        // exit;
        FlightsBooking::create([
            'booking_ref_no' => $bookingId,
            'module_type' => 'flight-booking',
            'booking_date' => Carbon::now(),
            'price_original' => $flightsData[0]['NetFare'] + (isset($flightsData[1]) ? $flightsData[1]['NetFare'] : 0),
            'currency_original' => 'INR' ?? 'INR',
            'supplier' => 'Akber' ?? 'flights',

            // 'flight_type' => 'hi' ?? null,
            // 'booking_status' => 'pending',
            // 'pnr' => 'pending',
            // 'booking_additional_notes' => $notes ?? null,
            // 'price_markup' => $markup ?? 0,
            // 'agent_markup_price' => $agentMarkupPrice ?? 0,
            // 'agent_net_profit' => $agentNetProfit ?? 0,
            // 'agent_markup_percent' => $markupPercent ?? 0,
            // 'checkin' => $checkin ?? null,
            //'checkout' => $checkout ?? null,
            //'booking_nights' => $nights ?? null,
            //'adults' => $adults ?? 1,
            //'childs' => $children ?? 0,
            //'infants' => $infants ?? 0,
            //'currency_markup' => 'INR' ?? 'INR',
            //'payment_date' => Carbon::now(),
            //'cancellation_request' => 0,
            //'cancellation_status' => 0,
            //JSON fields (auto-casted)

            'booking_data' => $flightsData ?? [],
            //'booking_data' => $flight ?? [],
            'routes' => $route ?? [],
            'guest' => $passengerArray ?? [],
            'user_data' => $userData ?? [],
            'payment_status' => 'unpaid',
            //'transaction_id' => $transactionId ?? null,
            'user_id' => $user->id ?? null,
            //'nationality' => $nationalities ?? null,
            //'payment_gateway' => null,
        ]);
        return redirect()->route('flights.flights.tickets', ['id' => $bookingId]);
    }
    public function tickets($id)
    {
        // Example: Fetch booking details using $id
        $booking = DB::table('flights_bookings')
            ->where('booking_ref_no', $id)
            ->first();
        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found!');
        }
        // Return a view and pass booking data
        return view('web.flights.partials.pdf_tickets', compact(var_name: 'booking'));
    }
    public function autocomplete(Request $request)
    {
        $q = trim($request->get('q'));
        if (strlen($q) < 2) {
            return response()->json([]);
        }
        $airports = Airports::query()
            ->where(function ($query) use ($q) {
                $query->where('city', 'LIKE', "%{$q}%")
                    ->orWhere('name', 'LIKE', "%{$q}%")
                    ->orWhere('iata', 'LIKE', "%{$q}%");
            })
            ->orderBy('city')
            ->limit(10)
            ->get([
                'city',
                'name',
                'iata'
            ]);
        return response()->json($airports);
    }
    public function addons(Request $request)
    {
        $query = $request->all();
        $trips = [];
        // 1. Build the Trips array by looping through the query data
        foreach ($query['res'] as $index => $item) {
            $row = json_decode($item, true);
            $trips[] = [
                "Amount"  => $row['NetFare'] ?? 0, // Use the item from the loop
                "Index"   => $row['Index'],
                "OrderID" => $index + 1,
                "TUI"     => $query['tui'] ?? ''
            ];
        }
        $payload = [
            "Trips"    => $trips,
            "ClientID" => "FVI6V120g22Ei5ztGK0FIQ==",
            "Mode"     => "SS",
            "Options"  => "A",
            "Source"   => "SF",
            "TripType" => count($trips) > 1 ? "RT" : "ON",
        ];
        $response = $this->BenzyService->SmartPricer($payload);
if (isset($response['success']) && $response['success'] == 1) {

// Session::put('s_SmartPricer_response', $response);
session(['s_SmartPricer_response' => $response]);
    $payload= $response['data']['TUI'] ?? [];
    $response = $this->BenzyService->GetSPricer($payload);
if (isset($response['success']) && $response['success'] == 1) {
    // Process the response as needed
    // For example, you can return the addons data to the frontend

// Session::put('s_pricer_response', $response);
session(['s_pricer_response' => $response]);
$payload=$response['data']['TUI'] ?? [];
     $response = $this->BenzyService->fetchessr($payload); 

    return response()->json([
            'success' => true,
            'response' => $response['data'] ?? [],
           
        ]);
} 

}

       
        // $response = $this->BenzyService->fetchessr($query);
        // Get baggage data using $tui
       
    }
}
