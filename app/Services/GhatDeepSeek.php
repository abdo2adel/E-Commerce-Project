<?php

namespace App\Services;

use GuzzleHttp\Client;

class GhatDeepSeek
{
    Protected $client;
    Protected $apiKey;

    public function __construct(){
        $this->client= new Client();
        $this->apiKey='sk-9df0c03c504b4e9fb61de6ff3b6c25bf';
    }

    public function sendMessege($massage){
        $response = $this->client->post('https://api.deepseek.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'model' => 'deepseek-chat', // أو أي نموذج تريده
                'messages' => [
                    ['role' => 'user', 'content' => $message]
                ]
            ]
        ]);

        return json_decode($response->getBody(), true);
    }
        

}
