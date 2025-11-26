<?php
var_dump(function_exists('openssl_pkey_new'));

$key = openssl_pkey_new([
    "private_key_type" => OPENSSL_KEYTYPE_EC,
    "curve_name" => "prime256v1"
]);

var_dump($key, openssl_error_string());
