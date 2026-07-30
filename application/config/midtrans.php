<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Midtrans API Configuration
|--------------------------------------------------------------------------
|
| IMPORTANT: Change these keys with your own Midtrans Server and Client keys
| You can get them from Midtrans Dashboard: Settings -> Access Keys
|
*/

// Set your Merchant Server Key
$config['midtrans_server_key'] = 'YOUR_SERVER_KEY_HERE'; // Ganti dengan key Anda (Jangan upload key asli ke GitHub)

// Set your Merchant Client Key
$config['midtrans_client_key'] = 'Mid-client-h0kpysbuGKP6Xxcq'; // Using dummy sandbox key for now

// Set to true for Production environment, false for Sandbox
$config['midtrans_is_production'] = false;

// Set sanitization on (default)
$config['midtrans_is_sanitized'] = true;

// Set 3DS transaction for credit card to true
$config['midtrans_is_3ds'] = true;
