<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| OpenRouteService Configuration
|--------------------------------------------------------------------------
|
| Configuration for OpenRouteService tracking integration.
| Replace the api_key with your actual OpenRouteService API key.
|
*/

$config['ors_api_key'] = 'eyJvcmciOiI1YjNjZTM1OTc4NTExMTAwMDFjZjYyNDgiLCJpZCI6IjJmM2Q1MDBiNDBlNzRiZTJhNzg3NGIzYTUzZmZlNGM0IiwiaCI6Im11cm11cjY0In0=';

// Default Shop Coordinates (Ayam Geprek Maseko)
// Jl. Raya Serang No.Km.18 No.02, Bojong, Kec. Cikupa, Kabupaten Tangerang, Banten 15710
$config['shop_name'] = 'Ayam Geprek Maseko';
$config['shop_address'] = 'Jl. Raya Serang No.Km.18 No.02, Bojong, Kec. Cikupa, Kabupaten Tangerang, Banten 15710';
$config['shop_lat'] = '-6.23429';
$config['shop_lng'] = '106.52187';

// Maximum delivery distance in kilometers
$config['max_delivery_km'] = 25;
