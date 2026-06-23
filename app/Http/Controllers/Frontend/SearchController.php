<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Module;
use App\Models\ModuleApiSetting;
use App\Models\Inquiry;
use GuzzleHttp\Client;
use GuzzleHttp\Promise;

use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use function PHPUnit\Framework\isEmpty;
use function PHPUnit\Framework\isTrue;

class SearchController extends Controller
{
   

    public function search(Request $request)
    {
        $params = $request->all();
        // 🔹 Call API
       

    }

    public function booking()
    {
        return view('flight_booking');
    }

    public function availableSeats()
    {
        // $params = $request->all();
        // 🔹 Call API
        // $response = $this->amadeusApi->available_seats($params);
       
        // print_r($response);

        //  return response()->json($response);
return view('available_seat');
    }   



    // function to get active module based on name 
    private function getActiveModule(string $name)
    {
        $module = Module::where('name', $name)->where('status', 'active')->first();
        return $module;
    }

    // function to get active module api  based on module 
    private function getActiveModuleApi($module)
    {
        $api = ModuleApiSetting::where('api_type', $module->name)->where('status', 'active')->first();
        return $api;
    }

    // function to get matched api name with privided api and array of names 
 

    //////// private function to curl call for amadeus seach ////////////

    /**
     * Summary of amadeus
     * @param array $params
     * @return mixed
     */
  

    //////// private function to curl call for bdfare search ////////////

    /**
     * Summary of amadeus
     * @param array $params
     * @return mixed
     */



    //////// private function to curl call for duffel seach ////////////

    /**
     * Summary of duffel
     * @param array $searchParams
     * @return mixed
     */


    // function to get api credentials based on provided api from db 
 

    // private function to get token from amadeus api for api call
   
    private function insertInquiry($query)
    {
        // Insert the data into the 'inquiries' table
        Inquiry::create($query);
        // Return true to indicate successful insertion
        return true;
    }

    // getting pax array for Bdfare api 
    private function generatePaxArray($adultCount, $childCount, $infantCount)
    {
        $paxArray = [];

        // Add adult passengers
        for ($i = 1; $i <= $adultCount; $i++) {
            $paxArray[] = [
                'paxID' => 'PAX' . $i,
                'ptc' => 'ADT',
            ];
        }

        // Add child passengers
        for ($i = 1; $i <= $childCount; $i++) {
            $paxArray[] = [
                'paxID' => 'PAX' . ($i + $adultCount),
                'ptc' => 'CHD',
            ];
        }

        // Add infant passengers
        for ($i = 1; $i <= $infantCount; $i++) {
            $paxArray[] = [
                'paxID' => 'PAX' . ($i + $adultCount + $childCount),
                'ptc' => 'INF',
            ];
        }

        return $paxArray;
    }





}
