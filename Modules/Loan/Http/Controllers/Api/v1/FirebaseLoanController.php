<?php

namespace Modules\Loan\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Kreait\Firebase\Messaging\ApnsConfig;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Modules\Loan\Services\FirebaseService;

class FirebaseLoanController extends Controller
{
    public function sendLoanNotification(Request $request, FirebaseService $firebase)
    {
        $token = $request->input('device_token');

        if (! $token) {
            return response()->json(['error' => 'Device token is required'], 400);
        }

        $apnsConfig = ApnsConfig::fromArray([
            'payload' => [
                'aps' => [
                    'sound' => 'notification', // Use default or your custom sound file
                    'badge' => 1,
                ],
            ],
        ]);

        $message = CloudMessage::withTarget('token', $token)
            ->withNotification(Notification::create('Loan Update', 'Your loan has been approved.'))
            ->withData([
                'loan_id' => '123456',
                'status' => 'approved',
            ])
            ->withApnsConfig($apnsConfig);

        $firebase->messaging()->send($message);

        return response()->json(['status' => 'Notification sent']);
    }
}
