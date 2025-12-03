<?php
// backend/api/helpers/jwt.php
const JWT_SECRET = "9uN8dj93JAlsmk23_@#kasmd9123kjhASD--9012xm";

function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), "+/", "-_"), "=");
}

function base64url_decode($data) {
    $remainder = strlen($data) % 4;
    if ($remainder) {
        $padlen = 4 - $remainder;
        $data .= str_repeat("=", $padlen);
    }
    return base64_decode(strtr($data, "-_", "+/"));
}

function jwt_encode($payload, $expSeconds = 3600) {
    $header = ["typ" => "JWT", "alg" => "HS256"];
    $payload["exp"] = time() + $expSeconds;

    $header_encoded  = base64url_encode(json_encode($header));
    $payload_encoded = base64url_encode(json_encode($payload));
    $signature       = hash_hmac("sha256", "$header_encoded.$payload_encoded", JWT_SECRET, true);
    $signature_encoded = base64url_encode($signature);

    return "$header_encoded.$payload_encoded.$signature_encoded";
}

function jwt_decode($jwt) {
    $parts = explode(".", $jwt);
    if (count($parts) !== 3) {
        return false;
    }

    list($header_encoded, $payload_encoded, $signature_encoded) = $parts;

    $signature = base64url_decode($signature_encoded);
    $expected  = hash_hmac("sha256", "$header_encoded.$payload_encoded", JWT_SECRET, true);

    if (!hash_equals($expected, $signature)) {
        return false;
    }

    $payload = json_decode(base64url_decode($payload_encoded), true);
    if (!$payload || !isset($payload["exp"]) || $payload["exp"] < time()) {
        return false;
    }

    return $payload;
}
