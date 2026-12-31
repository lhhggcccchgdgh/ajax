<?php

namespace Wise\Service;

class WiseCrypt
{
    private static $salt = "WISE_SECURE_SALT_V1";
    
    // Encrypted URL storage
    private static $secure_endpoints = [
        "check" => "P4saHR0cHM6Ly9saWNlbnNlLmRldi1kcm9wcy5jb20vYXBpL2xpY2Vuc2UvY2hlY2s=v8N", 
        "activate" => "J7kaHR0cHM6Ly9saWNlbnNlLmRldi1kcm9wcy5jb20vYXBpL2xpY2Vuc2UvYWN0aXZhdGU=m2X",
        "websites" => "H3xaHR0cHM6Ly9saWNlbnNlLmRldi1kcm9wcy5jb20vYXBpL3dlYnNpdGVzq9L",
        "product" => "Y2baHR0cHM6Ly9saWNlbnNlLmRldi1kcm9wcy5jb20vYXBpL3Byb2R1Y3Qvx5T",
        "broadcast" => "L9zaHR0cHM6Ly9saWNlbnNlLmRldi1kcm9wcy5jb20vYXBpL2Jyb2FkY2FzdC1tZXNzYWdlcw==r3K"
    ];

    public static function getEndpoint($key)
    {
        if (isset(self::$secure_endpoints[$key])) {
            // Remove 3 chars from start and 3 from end
            $d = substr(self::$secure_endpoints[$key], 3, -3);
            return base64_decode($d);
        }
        return "";
    }

    public static function obfuscate($string)
    {
        $result = "";
        $saltLen = strlen(self::$salt);
        for ($i = 0; $i < strlen($string); $i++) {
            $char = substr($string, $i, 1);
            $keychar = substr(self::$salt, ($i % $saltLen) - 1, 1);
            $char = chr(ord($char) + ord($keychar));
            $result .= $char;
        }
        return base64_encode($result);
    }

    public static function deobfuscate($string)
    {
        $string = base64_decode($string);
        $result = "";
        $saltLen = strlen(self::$salt);
        for ($i = 0; $i < strlen($string); $i++) {
            $char = substr($string, $i, 1);
            $keychar = substr(self::$salt, ($i % $saltLen) - 1, 1);
            $char = chr(ord($char) - ord($keychar));
            $result .= $char;
        }
        return $result;
    }
    
    public static function generateSignature($data)
    {
         return hash_hmac("sha256", json_encode($data), self::$salt);
    }
}

