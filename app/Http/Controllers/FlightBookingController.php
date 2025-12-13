<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class FlightBookingController extends Controller
{
    private $amadeus;

    public function __construct()
    {
        $this->amadeus = [
            'client_id' => env('AMADEUS_CLIENT_ID'),
            'client_secret' => env('AMADEUS_CLIENT_SECRET'),
            'base_url' => env('AMADEUS_BASE_URL', 'https://test.api.amadeus.com')
        ];
    }

    private function getAccessToken()
    {
        return Cache::remember('amadeus_access_token', 1700, function () {
            try {
                \Log::info('Attempting to get Amadeus token with client_id: ' . substr($this->amadeus['client_id'], 0, 10) . '...');
                
                // Use Guzzle directly to avoid header conflicts
                $client = new \GuzzleHttp\Client([
                    'verify' => false,
                    'timeout' => 30,
                ]);

                $response = $client->post($this->amadeus['base_url'] . '/v1/security/oauth2/token', [
                    'form_params' => [
                        'grant_type' => 'client_credentials',
                        'client_id' => $this->amadeus['client_id'],
                        'client_secret' => $this->amadeus['client_secret']
                    ],
                    'headers' => [
                        'Content-Type' => 'application/x-www-form-urlencoded',
                    ]
                ]);

                $statusCode = $response->getStatusCode();
                $body = $response->getBody()->getContents();
                
                \Log::info('Amadeus Token Response Status: ' . $statusCode);

                if ($statusCode === 200) {
                    $data = json_decode($body, true);
                    if (isset($data['access_token'])) {
                        \Log::info('Successfully obtained Amadeus access token');
                        return $data['access_token'];
                    }
                }

                \Log::error('Amadeus Token Error - Full response: ' . $body);
                return null;

            } catch (\GuzzleHttp\Exception\RequestException $e) {
                if ($e->hasResponse()) {
                    $response = $e->getResponse();
                    $statusCode = $response->getStatusCode();
                    $body = $response->getBody()->getContents();
                    \Log::error('Amadeus Token Request Exception: ' . $statusCode . ' - ' . $body);
                } else {
                    \Log::error('Amadeus Token Request Exception: ' . $e->getMessage());
                }
                return null;
            } catch (\Exception $e) {
                \Log::error('Amadeus Token Exception: ' . $e->getMessage());
                return null;
            }
        });
    }

    // Alternative method using base64 encoded credentials
    private function getAccessTokenAlternative()
    {
        return Cache::remember('amadeus_access_token', 1700, function () {
            try {
                \Log::info('Attempting to get Amadeus token with alternative method...');
                
                $credentials = base64_encode($this->amadeus['client_id'] . ':' . $this->amadeus['client_secret']);
                
                $response = Http::withOptions([
                    'verify' => false,
                    'timeout' => 30,
                ])->withHeaders([
                    'Content-Type' => 'application/x-www-form-urlencoded',
                    'Authorization' => 'Basic ' . $credentials,
                ])->post($this->amadeus['base_url'] . '/v1/security/oauth2/token', [
                    'grant_type' => 'client_credentials',
                ]);

                \Log::info('Amadeus Token Response Status: ' . $response->status());

                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data['access_token'])) {
                        \Log::info('Successfully obtained Amadeus access token');
                        return $data['access_token'];
                    }
                }

                \Log::error('Amadeus Token Error - Full response: ' . $response->body());
                return null;

            } catch (\Exception $e) {
                \Log::error('Amadeus Token Exception: ' . $e->getMessage());
                return null;
            }
        });
    }

    public function searchFlights(Request $request)
    {
        $request->validate([
            'origin' => 'required|string|size:3',
            'destination' => 'required|string|size:3',
            'departure_date' => 'required|date|after:today',
            'return_date' => $request->trip_type === 'round_trip' ? 'required|date|after:departure_date' : 'nullable',
            'adults' => 'required|integer|min:1|max:9',
            'children' => 'nullable|integer|min:0|max:9',
            'infants' => 'nullable|integer|min:0|max:9',
            'travel_class' => 'required|in:ECONOMY,PREMIUM_ECONOMY,BUSINESS,FIRST',
            'trip_type' => 'required|in:one_way,round_trip'
        ]);

        // Try the main method first, fallback to alternative if needed
        $accessToken = $this->getAccessToken();
        
        if (!$accessToken) {
            // Fallback to alternative method
            $accessToken = $this->getAccessTokenAlternative();
        }

        if (!$accessToken) {
            return response()->json(['error' => 'Unable to authenticate with flight service. Please check your API credentials.'], 500);
        }

        $searchData = [
            'originLocationCode' => strtoupper($request->origin),
            'destinationLocationCode' => strtoupper($request->destination),
            'departureDate' => $request->departure_date,
            'adults' => (int) $request->adults,
            'children' => (int) ($request->children ?? 0),
            'infants' => (int) ($request->infants ?? 0),
            'travelClass' => $request->travel_class,
            'nonStop' => false,
            'currencyCode' => 'USD',
            'max' => 50
        ];

        if ($request->trip_type === 'round_trip' && $request->return_date) {
            $searchData['returnDate'] = $request->return_date;
        }

        try {
            $response = Http::withOptions([
                'verify' => false,
                'timeout' => 30,
            ])->withToken($accessToken)
                ->get($this->amadeus['base_url'] . '/v2/shopping/flight-offers', $searchData);

            if ($response->successful()) {
                $flights = $response->json();
                return response()->json($this->formatFlightData($flights));
            } else {
                \Log::error('Amadeus Flight Search Error: ' . $response->body());
                return response()->json(['error' => 'No flights found for your search criteria.'], 404);
            }
        } catch (\Exception $e) {
            \Log::error('Flight search exception: ' . $e->getMessage());
            return response()->json(['error' => 'Flight search service is temporarily unavailable.'], 500);
        }
    }

    public function searchFlightDestinations(Request $request)
    {
        $request->validate([
            'origin' => 'required|string|size:3',
            'departure_date' => 'required|date|after:today',
            'trip_type' => 'required|in:one_way,round_trip',
            'return_date' => $request->trip_type === 'round_trip' ? 'required|date|after:departure_date' : 'nullable',
            'adults' => 'required|integer|min:1|max:9',
            'travel_class' => 'required|in:ECONOMY,PREMIUM_ECONOMY,BUSINESS,FIRST',
            'max_price' => 'nullable|integer|min:1',
            'non_stop' => 'nullable|boolean'
        ]);

        $accessToken = $this->getAccessToken();
        
        if (!$accessToken) {
            $accessToken = $this->getAccessTokenAlternative();
        }

        if (!$accessToken) {
            return response()->json(['error' => 'Unable to authenticate with flight service. Please check your API credentials.'], 500);
        }

        try {
            $params = [
                'origin' => strtoupper($request->origin),
                'departureDate' => $request->departure_date,
                'oneWay' => $request->trip_type === 'one_way',
                'nonStop' => $request->non_stop ?? false,
                'viewBy' => $request->trip_type === 'one_way' ? 'DATE' : 'DURATION'
            ];

            if ($request->trip_type === 'round_trip' && $request->return_date) {
                $departure = \Carbon\Carbon::parse($request->departure_date);
                $return = \Carbon\Carbon::parse($request->return_date);
                $duration = $departure->diffInDays($return);
                
                if ($duration >= 1 && $duration <= 16) {
                    $params['duration'] = $duration;
                }
            }

            if ($request->max_price) {
                $params['maxPrice'] = $request->max_price;
            }

            $response = Http::withOptions([
                'verify' => false,
                'timeout' => 30,
            ])->withToken($accessToken)
                ->get($this->amadeus['base_url'] . '/v1/shopping/flight-destinations', $params);

            if ($response->successful()) {
                $data = $response->json();
                return response()->json($this->formatFlightDestinationsResponse($data));
            } else {
                \Log::error('Amadeus Flight Destinations API Error: ' . $response->body());
                return response()->json([
                    'error' => 'No flight destinations found for your criteria',
                    'api_error' => $response->json()
                ], 400);
            }

        } catch (\Exception $e) {
            \Log::error('Flight destinations search error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to search flight destinations. Please try again.'], 500);
        }
    }

    public function getAirports(Request $request)
    {
        $accessToken = $this->getAccessToken();
        
        if (!$accessToken) {
            $accessToken = $this->getAccessTokenAlternative();
        }

        if (!$accessToken) {
            return response()->json(['error' => 'Unable to authenticate with flight service'], 500);
        }

        $response = Http::withOptions([
            'verify' => false,
            'timeout' => 30,
        ])->withToken($accessToken)
            ->get($this->amadeus['base_url'] . '/v1/reference-data/locations', [
                'subType' => 'CITY,AIRPORT',
                'keyword' => $request->keyword,
                'page[limit]' => 10,
                'page[offset]' => 0
            ]);

        if ($response->successful()) {
            return response()->json($response->json());
        }

        \Log::error('Airport search error: ' . $response->body());
        return response()->json(['data' => []]);
    }

    // ... keep the formatFlightData and formatFlightDestinationsResponse methods the same ...
    private function formatFlightData($flights)
    {
        $formattedFlights = [];

        foreach ($flights['data'] as $flight) {
            $itineraries = [];
            
            foreach ($flight['itineraries'] as $itinerary) {
                $segments = [];
                
                foreach ($itinerary['segments'] as $segment) {
                    $segments[] = [
                        'departure' => [
                            'airport' => $segment['departure']['iataCode'],
                            'time' => $segment['departure']['at']
                        ],
                        'arrival' => [
                            'airport' => $segment['arrival']['iataCode'],
                            'time' => $segment['arrival']['at']
                        ],
                        'airline' => $segment['carrierCode'],
                        'flight_number' => $segment['number'],
                        'aircraft' => $segment['aircraft']['code'] ?? 'Unknown',
                        'duration' => $segment['duration']
                    ];
                }

                $itineraries[] = [
                    'duration' => $itinerary['duration'],
                    'segments' => $segments
                ];
            }

            $formattedFlights[] = [
                'id' => $flight['id'],
                'price' => [
                    'total' => $flight['price']['total'],
                    'currency' => $flight['price']['currency']
                ],
                'itineraries' => $itineraries,
                'traveler_pricings' => $flight['travelerPricings'],
                'last_ticketing_date' => $flight['lastTicketingDate'] ?? null
            ];
        }

        return $formattedFlights;
    }

    private function formatFlightDestinationsResponse($apiData)
    {
        if (empty($apiData['data'])) {
            return ['destinations' => []];
        }

        $formattedDestinations = [];

        foreach ($apiData['data'] as $destination) {
            $formattedDestinations[] = [
                'type' => $destination['type'],
                'origin' => $destination['origin'],
                'destination' => $destination['destination'],
                'departure_date' => $destination['departureDate'],
                'return_date' => $destination['returnDate'] ?? null,
                'price' => [
                    'total' => $destination['price']['total'],
                    'currency' => $destination['price']['currency']
                ],
                'airline' => !empty($destination['airlines']) ? $destination['airlines'][0] : 'Multiple',
                'is_non_stop' => $destination['nonStop'] ?? false
            ];
        }

        // Sort by price (cheapest first)
        usort($formattedDestinations, function($a, $b) {
            return floatval($a['price']['total']) <=> floatval($b['price']['total']);
        });

        return ['destinations' => $formattedDestinations];
    }
}