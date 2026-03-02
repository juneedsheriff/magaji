<?php

namespace App\Notify;

use App\Lib\CurlRequest;
use MessageBird\Client as MessageBirdClient;
use MessageBird\Objects\Message;
use App\Notify\Textmagic\Services\TextmagicRestClient;
use Twilio\Rest\Client;
use Vonage\Client as NexmoClient;
use Vonage\Client\Credentials\Basic;
use Vonage\SMS\Message\SMS;

class SmsGateway{

    /**
     * the number where the sms will send
     *
     * @var string
     */
    public $to;

    /**
     * the name where from the sms will send
     *
     * @var string
     */
    public $from;


    /**
     * the message which will be send
     *
     * @var string
     */
    public $message;


    /**
     * the configuration of sms gateway
     *
     * @var object
     */
    public $config;

	public function clickatell()
	{
		$message = urlencode($this->message);
		$apiKey = $this->config->clickatell->api_key;
		file_get_contents("https://platform.clickatell.com/messages/http/send?apiKey=$apiKey&to=$this->to&content=$message");
	}

	public function infobip(){
		$to = preg_replace('/\D/', '', $this->to);
		$to = ltrim($to, '0');
		if (!str_starts_with($to, '91') && strlen($to) === 10) {
			$to = '91' . $to;
		}
		$params = [
			'username' => $this->config->infobip->username,
			'password' => $this->config->infobip->password,
			'from'     => $this->from,
			'to'       => $to,
			'text'     => $this->message,
		];
		$query = http_build_query($params, '', '&', PHP_QUERY_RFC3986);
		$url = 'https://api.infobip.com/sms/1/text/query?' . $query;

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$curlError = curl_error($ch);
		curl_close($ch);

		if ($curlError) {
			throw new \Exception('Infobip connection error: ' . $curlError);
		}
		if ($httpCode < 200 || $httpCode >= 300) {
			$msg = trim($response ?: 'No response body');
			if (strlen($msg) > 200) {
				$msg = substr($msg, 0, 200) . '...';
			}
			throw new \Exception("Infobip HTTP {$httpCode}: " . ($msg ?: 'Request failed'));
		}
		$data = $response ? json_decode($response, true) : null;
		if (is_array($data) && isset($data['messages'][0]['status']['groupName']) && $data['messages'][0]['status']['groupName'] === 'REJECTED') {
			$detail = $data['messages'][0]['status']['description'] ?? $data['messages'][0]['status']['name'] ?? 'Message rejected';
			throw new \Exception('Infobip rejected: ' . $detail);
		}
	}

	public function messageBird(){
		$MessageBird = new MessageBirdClient($this->config->message_bird->api_key);
	  	$Message = new Message();
	  	$Message->originator = $this->from;
	  	$Message->recipients = array($this->to);
	  	$Message->body = $this->message;
	  	$MessageBird->messages->create($Message);
	}

	public function nexmo(){
		$basic  = new Basic($this->config->nexmo->api_key, $this->config->nexmo->api_secret);
		$client = new NexmoClient($basic);
		$response = $client->sms()->send(
		    new SMS($this->to, $this->from, $this->message)
		);
		 $response->current();
	}

	public function smsBroadcast(){
		$message = urlencode($this->message);
		file_get_contents("https://api.smsbroadcast.com.au/api-adv.php?username=".$this->config->sms_broadcast->username."&password=".$this->config->sms_broadcast->password."&to=$this->to&from=$this->from&message=$message&ref=112233&maxsplit=5&delay=15");
	}

	public function twilio(){
		$account_sid = $this->config->twilio->account_sid;
		$auth_token = $this->config->twilio->auth_token;
		$twilio_number = $this->config->twilio->from;

		$client = new Client($account_sid, $auth_token);
		$client->messages->create(
		    '+'.$this->to,
		    array(
		        'from' => $twilio_number,
		        'body' => $this->message
		    )
		);
	}

	public function textMagic(){
        $client = new TextmagicRestClient($this->config->text_magic->username, $this->config->text_magic->apiv2_key);
        $client->messages->create(
            array(
                'text' => $this->message,
                'phones' => $this->to
            )
        );
	}

	public function custom(){
		$credential = $this->config->custom;
		$method = $credential->method;
		$shortCodes = [
			'{{message}}'=>$this->message,
			'{{number}}'=>$this->to,
		];
		$body = array_combine($credential->body->name,$credential->body->value);
		foreach ($body as $key => $value) {
			$bodyData = str_replace($value,isset($shortCodes[$value]) ? $shortCodes[$value] : $value ,$value);
			$body[$key] = $bodyData;
		}
		$header = array_combine($credential->headers->name,$credential->headers->value);
		if ($method == 'get') {
			$credential->url = $credential->url.'?'.http_build_query($body);
			CurlRequest::curlContent($credential->url,$header);
		}else{
			CurlRequest::curlPostContent($credential->url,$body,$header);
		}
	}
}
