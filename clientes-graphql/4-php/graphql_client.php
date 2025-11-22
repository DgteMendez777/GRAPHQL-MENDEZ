<?php
// Small reusable GraphQL client for PHP
function graphql_request($query, $variables = [], $token = null) {
    $apiUrl = 'http://127.0.0.1:8000/graphql';
    $payload = ['query' => $query, 'variables' => $variables];

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    $headers = ['Content-Type: application/json'];
    if ($token) $headers[] = "Authorization: Bearer $token";
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $response = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    if ($err) throw new Exception('cURL error: ' . $err);
    $json = json_decode($response, true);
    if (isset($json['errors'])) {
        $msg = is_array($json['errors']) ? $json['errors'][0]['message'] ?? json_encode($json['errors']) : json_encode($json['errors']);
        throw new Exception($msg);
    }
    return $json['data'] ?? null;
}

function login_request($email, $password) {
    $query = 'query Login($email: String!, $password: String!) { login(email: $email, password: $password) }';
    $data = graphql_request($query, ['email' => $email, 'password' => $password]);
    return $data['login'] ?? null;
}

function get_personas_request($token) {
    $query = 'query { personas { id nombres apellidos ci direccion telefono email } }';
    $data = graphql_request($query, [], $token);
    return $data['personas'] ?? [];
}
