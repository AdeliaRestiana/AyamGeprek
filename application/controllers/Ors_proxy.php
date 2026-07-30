<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ors_proxy extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->config('ors');
    }

    private function _call_ors_api($endpoint, $params = []) {
        $api_key = $this->config->item('ors_api_key');
        
        $url = 'https://api.openrouteservice.org' . $endpoint;
        
        // Append api key to params if GET
        $query_string = http_build_query($params);
        if(!empty($query_string)) {
            $url .= '?' . $query_string;
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        // Add headers for ORS
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: ' . $api_key,
            'Content-Type: application/json; charset=utf-8'
        ]);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'code' => $http_code,
            'response' => json_decode($response, true)
        ];
    }

    /**
     * Reverse Geocoding: Get address from lat/lng
     */
    public function reverse_geocode() {
        $lat = $this->input->get('lat');
        $lon = $this->input->get('lon');

        if(empty($lat) || empty($lon)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing coordinates']);
            return;
        }

        $res = $this->_call_ors_api('/geocode/reverse', [
            'point.lat' => $lat,
            'point.lon' => $lon,
            'size' => 1
        ]);

        $address = '';
        if($res['code'] == 200 && isset($res['response']['features'][0])) {
            $address = $res['response']['features'][0]['properties']['label'];
        }

        echo json_encode([
            'status' => 'success',
            'address' => $address,
            'raw' => $res['response']
        ]);
    }

    /**
     * Get route and distance from shop to destination
     */
    public function directions() {
        $dest_lat = $this->input->get('dest_lat');
        $dest_lon = $this->input->get('dest_lon');

        if(empty($dest_lat) || empty($dest_lon)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing destination coordinates']);
            return;
        }

        $toko = $this->db->get_where('pengaturan_toko', ['id' => 1])->row();
        $shop_lat = ($toko && !empty($toko->latitude)) ? $toko->latitude : $this->config->item('shop_lat');
        $shop_lon = ($toko && !empty($toko->longitude)) ? $toko->longitude : $this->config->item('shop_lng');

        // Note: ORS coordinates for routing are in [longitude, latitude] format
        $url = '/v2/directions/driving-car';
        $url .= '?start=' . $shop_lon . ',' . $shop_lat;
        $url .= '&end=' . $dest_lon . ',' . $dest_lat;

        $res = $this->_call_ors_api($url);

        if($res['code'] == 200 && isset($res['response']['features'][0])) {
            $feature = $res['response']['features'][0];
            $distance_m = $feature['properties']['segments'][0]['distance'];
            $duration_s = $feature['properties']['segments'][0]['duration'];
            
            $distance_km = round($distance_m / 1000, 2);
            $duration_min = ceil($duration_s / 60);

            echo json_encode([
                'status' => 'success',
                'distance_km' => $distance_km,
                'duration_min' => $duration_min,
                'geometry' => $feature['geometry'],
                'shop_lat' => $shop_lat,
                'shop_lon' => $shop_lon
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to calculate route',
                'raw' => $res['response']
            ]);
        }
    }
}
