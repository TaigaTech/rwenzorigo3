<?php
require_once '../includes/config.php';

class PesapalOAuth {
    private $token = NULL;
    private $params = NULL;

    // Get Pesapal access token
    public function getAccessToken() {
        $consumer_key = PESAPAL_CONSUMER_KEY;
        $consumer_secret = PESAPAL_CONSUMER_SECRET;
        $signature_method = new OAuthSignatureMethod_HMAC_SHA1();
        
        $api_endpoint = (PESAPAL_ENV == 'live') 
            ? 'https://www.pesapal.com/api/Auth/RequestToken' 
            : 'https://cybqa.pesapal.com/pesapalv3/api/Auth/RequestToken';

        $consumer = new OAuthConsumer($consumer_key, $consumer_secret);
        $oauth_request = OAuthRequest::from_consumer_and_token($consumer, NULL, "GET", $api_endpoint, NULL);
        $oauth_request->sign_request($signature_method, $consumer, NULL);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array($oauth_request->to_header()));
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code == 200) {
            $token_data = json_decode($response);
            return $token_data->token;
        }
        
        return NULL;
    }

    // Generate Pesapal order URL
    public function generateOrderURL($order_data) {
        $token = $this->getAccessToken();
        if (!$token) return NULL;

        $consumer_key = PESAPAL_CONSUMER_KEY;
        $consumer_secret = PESAPAL_CONSUMER_SECRET;
        $signature_method = new OAuthSignatureMethod_HMAC_SHA1();
        
        $api_endpoint = (PESAPAL_ENV == 'live') 
            ? 'https://www.pesapal.com/api/PostPesapalDirectOrderV4' 
            : 'https://cybqa.pesapal.com/pesapalv3/api/PostPesapalDirectOrderV4';

        $params = array(
            'id' => $order_data['order_id'],
            'currency' => 'UGX',
            'amount' => $order_data['amount'],
            'description' => $order_data['description'],
            'callback_url' => PESAPAL_CALLBACK_URL,
            'notification_id' => PESAPAL_IPN_URL,
            'billing_address' => array(
                'email_address' => $order_data['email'],
                'phone_number' => $order_data['phone'],
                'country_code' => 'UG',
                'first_name' => $order_data['first_name'],
                'last_name' => $order_data['last_name'],
                'line_1' => $order_data['address'],
                'city' => $order_data['city'],
                'state' => $order_data['state'],
                'postal_code' => $order_data['postal_code']
            )
        );

        $consumer = new OAuthConsumer($consumer_key, $consumer_secret);
        $oauth_request = OAuthRequest::from_consumer_and_token($consumer, $token, "POST", $api_endpoint, $params);
        $oauth_request->sign_request($signature_method, $consumer, $token);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ));
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code == 200) {
            $order_response = json_decode($response);
            return $order_response->redirect_url;
        }
        
        return NULL;
    }

    // Check payment status
    public function checkPaymentStatus($order_tracking_id) {
        $token = $this->getAccessToken();
        if (!$token) return NULL;

        $consumer_key = PESAPAL_CONSUMER_KEY;
        $consumer_secret = PESAPAL_CONSUMER_SECRET;
        $signature_method = new OAuthSignatureMethod_HMAC_SHA1();
        
        $api_endpoint = (PESAPAL_ENV == 'live') 
            ? "https://www.pesapal.com/api/QueryPaymentStatus" 
            : "https://cybqa.pesapal.com/pesapalv3/api/QueryPaymentStatus";

        $params = array(
            'orderTrackingId' => $order_tracking_id
        );

        $consumer = new OAuthConsumer($consumer_key, $consumer_secret);
        $oauth_request = OAuthRequest::from_consumer_and_token($consumer, $token, "GET", $api_endpoint, $params);
        $oauth_request->sign_request($signature_method, $consumer, $token);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_endpoint . '?' . http_build_query($params));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ));
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code == 200) {
            return json_decode($response, true);
        }
        
        return NULL;
    }
}

// OAuth classes required for Pesapal
class OAuthConsumer {
    public $key;
    public $secret;

    function __construct($key, $secret) {
        $this->key = $key;
        $this->secret = $secret;
    }
}

class OAuthToken {
    public $key;
    public $secret;

    function __construct($key, $secret) {
        $this->key = $key;
        $this->secret = $secret;
    }
}

class OAuthSignatureMethod_HMAC_SHA1 {
    public function get_name() {
        return "HMAC-SHA1";
    }

    public function build_signature($request, $consumer, $token) {
        $base_string = $request->get_signature_base_string();
        $request->base_string = $base_string;

        $key_parts = array($consumer->secret, ($token) ? $token->secret : "");
        $key_parts = OAuthUtil::urlencode_rfc3986($key_parts);
        $key = implode('&', $key_parts);

        return base64_encode(hash_hmac('sha1', $base_string, $key, true));
    }
}

class OAuthRequest {
    private $parameters;
    private $http_method;
    private $http_url;
    public $base_string;

    public static function from_consumer_and_token($consumer, $token, $http_method, $http_url, $parameters=NULL) {
        $parameters = ($parameters) ? $parameters : array();
        $defaults = array("oauth_version" => "1.0");
        $parameters = array_merge($defaults, $parameters);

        return new OAuthRequest($http_method, $http_url, $parameters, $consumer, $token);
    }

    public function __construct($http_method, $http_url, $parameters, $consumer, $token) {
        $this->parameters = $parameters;
        $this->http_method = $http_method;
        $this->http_url = $http_url;
        $this->consumer = $consumer;
        $this->token = $token;
    }

    public function get_signature_base_string() {
        $parts = array(
            $this->http_method,
            $this->http_url,
            $this->get_signable_parameters()
        );

        $parts = OAuthUtil::urlencode_rfc3986($parts);
        return implode('&', $parts);
    }

    public function get_signable_parameters() {
        $params = $this->parameters;
        ksort($params);
        $pairs = array();
        foreach($params as $key => $value) {
            if (is_array($value)) {
                $value = json_encode($value);
            }
            $pairs[] = OAuthUtil::urlencode_rfc3986($key) . '=' . OAuthUtil::urlencode_rfc3986($value);
        }
        return implode('&', $pairs);
    }

    public function to_header() {
        $first = true;
        $out ='Authorization: OAuth ';
        foreach($this->parameters as $k => $v){
            if(substr($k, 0, 5) != "oauth") continue;
            if(is_array($v)) continue;
            $out .= ($first) ? '' : ', ';
            $out .= OAuthUtil::urlencode_rfc3986($k) . '="' . OAuthUtil::urlencode_rfc3986($v) . '"';
            $first = false;
        }
        return $out;
    }

    public function sign_request($signature_method, $consumer, $token) {
        $this->set_parameter("oauth_consumer_key", $consumer->key);
        $this->set_parameter("oauth_timestamp", time());
        $this->set_parameter("oauth_nonce", time());
        $this->set_parameter("oauth_version", '1.0');
        $this->set_parameter("oauth_signature_method", $signature_method->get_name());
        $signature = $signature_method->build_signature($this, $consumer, $token);
        $this->set_parameter("oauth_signature", $signature);
    }

    public function set_parameter($name, $value) {
        $this->parameters[$name] = $value;
    }
}

class OAuthUtil {
    public static function urlencode_rfc3986($input) {
        if (is_array($input)) {
            return array_map(array('OAuthUtil', 'urlencode_rfc3986'), $input);
        } else if (is_scalar($input)) {
            return str_replace('+', ' ', str_replace('%7E', '~', rawurlencode($input)));
        } else {
            return '';
        }
    }
}
?>