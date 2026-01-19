<?php

if (!function_exists('push_notifications')) {
    function push_notifications($data)
    {
        $user = $data['user'] ?? null;
        $token = optional($user)->device_token ?? $data['device_token'];
        $type = optional($user)->device_type ?? $data['device_type'];
        $message = $data['message'];
        if ($type == 2) {
            return sendPushNotificationToAndroid($token, $message, $data);
        } else {
            return sendPushNotificationToiOS($token, $message, $data);
        }
    }

    function sendPushNotificationToAndroid($token, $message, $data)
    {
        $url = 'https://fcm.googleapis.com/fcm/send';
        $fields = [
            'to' => $token,
            // 'notification' => ['title' => "GeTattoo", 'body' => $message],
            'data' => ['title' => "GeTattoo", 'body' => $data],
        ];
        $headers = [
            'Authorization: key=AAAAi6PsFcQ:APA91bHwzA3ZqSEcwWw9IOySYkmiK51U3A9F0wS5mi86w7tkA73oqIGlSod0gCzb8tJqqJZCcldD8W1WR_hUnPCAEYKcmPD5ZFk-fw1OHtsY15ZqihcQ2eJHyu12MjPeraQ9Lo3IgFZw',
            'Content-Type: application/json'
        ];
        return sendNotification($url, $fields, $headers);
    }

    function sendPushNotificationToiOS($token, $message, $data)
    {
        $dataJson = json_encode($data);
        $keyfile = base_path('AuthKey_2PNTKZ4V8T.p8');
        $keyid = '2PNTKZ4V8T';
        $teamid = '7KU34ZBRT8';
        $bundleid = 'com.live.GeTattoo';
        $url = 'https://api.development.push.apple.com';
        $message = '{"aps":{"alert":"' . $message . '","sound":"default"},"payload":' . $dataJson . '}';
        $key = openssl_pkey_get_private('file://' . $keyfile);
        $header = ['alg' => 'ES256', 'kid' => $keyid];
        $claims = ['iss' => $teamid, 'iat' => time()];
        $header_encoded = rtrim(strtr(base64_encode(json_encode($header)), '+/', '-_'), '=');
        $claims_encoded = rtrim(strtr(base64_encode(json_encode($claims)), '+/', '-_'), '=');
        $signature = '';
        openssl_sign($header_encoded . '.' . $claims_encoded, $signature, $key, 'sha256');
        $jwt = $header_encoded . '.' . $claims_encoded . '.' . base64_encode($signature);
        $http2ch = curl_init();
        curl_setopt_array($http2ch, [
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_2_0,
            CURLOPT_URL => "$url/3/device/$token",
            CURLOPT_PORT => 443,
            CURLOPT_HTTPHEADER => [
                "apns-topic: {$bundleid}",
                "authorization: bearer $jwt"
            ],
            CURLOPT_POST => TRUE,
            CURLOPT_POSTFIELDS => $message,
            CURLOPT_RETURNTRANSFER => TRUE,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HEADER => 1
        ]);
        $result = curl_exec($http2ch);
        if ($result === FALSE) {
            throw new Exception('Failed to send push notification to iOS device.');
        }
        $status = curl_getinfo($http2ch, CURLINFO_HTTP_CODE);
        return $status;
    }

    function sendNotification($url, $fields, $headers)
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_POSTFIELDS => json_encode($fields)
        ]);
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    }
    if (!function_exists('time_ago')) {
        function time_ago($timestamp)
        {
            $current_time = time();
            $time_diff = $current_time - strtotime($timestamp);
    
            if ($time_diff < 60) {
                return '1 minute ago';
            } elseif ($time_diff < 3600) {
                $minutes = floor($time_diff / 60);
                return $minutes . ' minutes ago';
            } elseif ($time_diff < 86400) {
                $hours = floor($time_diff / 3600);
                return $hours . ' hours ago';
            } else {
                $days = floor($time_diff / 86400);
                return $days . ' days ago';
            }
        }
    }
}
