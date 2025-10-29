<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('wa_api')) {
    function wa_api($no, $pesan)
    {
        $ci = get_instance();
        $wa = $ci->db->get_where('wa_gateway', ['id' => '1'])->row();
    
        $url = trim($wa->url);
        $api_key = trim($wa->api_key);
    
        $data = array(
            "recipient_type" => "individual",
            "to" => $no,
            "type" => "text",
            "text" => array(
                "body" => $pesan
            )
        );
    
        $payload = json_encode($data);
    
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $api_key,
                'Content-Type: application/json'
            ),
        ));
    
        $response = curl_exec($curl);
        
        // if ($response === false) {
        //     $error = curl_error($curl);
        //     $errorCode = curl_errno($curl);
        //     echo 'Curl error: ' . $error . ' (Code: ' . $errorCode . ')';
        // } else {
        //     echo '<pre>';
        //     var_dump($response);
        //     echo '</pre>';
        // }
        
        // $info = curl_getinfo($curl);
        // echo '<pre>';
        // var_dump($info);
        // echo '</pre>';
    
        curl_close($curl);
    
        // Remove this line in production
        // var_dump($response);
        // die;
    }
}