<?php

namespace Modules\Loan\Services;

use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class FirebaseService
{
    protected $messaging;

    public function __construct()
    {
        $factory = (new Factory)
            ->withServiceAccount(storage_path(env('FIREBASE_CREDENTIALS')));
        $this->messaging = $factory->createMessaging();
    }

    public function sendNotification($token, $title, $body, $data = [])
    {
        $notification = Notification::create($title, $body);

        $androidConfig = [
            'notification' => [
                'sound' => 'notification', // Custom sound for Android
                'channel_id' => 'custom_sound_channel_v2', // ✅ Correct syntax
            ],
        ];
        $apnsConfig = [
            'payload' => [
                'aps' => [
                    'sound' => 'notification.wav', // Custom sound for iOS
                ],
            ],
        ];
        $message = CloudMessage::withTarget('token', $token)
            ->withNotification($notification)
            ->withData($data)
            ->withAndroidConfig($androidConfig)
            ->withApnsConfig($apnsConfig);
        try {
            $this->messaging->send($message);

            return true;
        } catch (\Throwable $e) {
            Log::error('Firebase send error: '.$e->getMessage());

            return false;
        }
    }
}

// <?php namespace Modules\Loan\Services;

// use Kreait\Firebase\Factory;

// class FirebaseService
// {
//     protected $firebase;

//     public function __construct()
//     {
//         $this->firebase = (new Factory)
//             ->withServiceAccount(storage_path(env('FIREBASE_CREDENTIALS')));
//     }

//     public function messaging()
//     {
//         return $this->firebase->createMessaging();
//     }
// }
