<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Log;

class FirebaseHelper
{
    /**
     * Get Firebase configuration from JSON file
     *
     * @return array
     * @throws \Exception
     */
    public static function getConfig(): array
    {
        $jsonPath = config('firebase.credentials');

        if (!file_exists($jsonPath)) {
            throw new \Exception("Firebase credentials file not found at: {$jsonPath}");
        }

        $jsonContent = file_get_contents($jsonPath);
        $config = json_decode($jsonContent, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception("Invalid JSON in firebase credentials: " . json_last_error_msg());
        }

        // Validate required fields
        $requiredFields = ['api_key', 'auth_domain', 'project_id', 'app_id'];
        foreach ($requiredFields as $field) {
            if (!isset($config[$field]) || empty($config[$field])) {
                throw new \Exception("Missing required field in firebase.json: {$field}");
            }
        }

        return $config;
    }

    /**
     * Get Firebase configuration as JavaScript object
     * Converts snake_case to camelCase for JavaScript
     *
     * @return string
     */
    public static function getJsConfig(): string
    {
        try {
            $config = self::getConfig();

            return json_encode([
                'apiKey' => $config['api_key'] ?? '',
                'authDomain' => $config['auth_domain'] ?? '',
                'projectId' => $config['project_id'] ?? '',
                'storageBucket' => $config['storage_bucket'] ?? '',
                'messagingSenderId' => $config['messaging_sender_id'] ?? '',
                'appId' => $config['app_id'] ?? '',
                'measurementId' => $config['measurement_id'] ?? null,
            ], JSON_UNESCAPED_SLASHES);
        } catch (\Exception $e) {
            Log::error('Firebase configuration error: ' . $e->getMessage());

            return json_encode([
                'apiKey' => '',
                'authDomain' => '',
                'projectId' => '',
                'storageBucket' => '',
                'messagingSenderId' => '',
                'appId' => '',
            ], JSON_UNESCAPED_SLASHES);
        }
    }

    /**
     * Check if Firebase is properly configured
     *
     * @return bool
     */
    public static function isConfigured(): bool
    {
        try {
            $config = self::getConfig();
            return !empty($config['api_key']) &&
                !empty($config['project_id']) &&
                !empty($config['app_id']);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get specific configuration value
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get(string $key, $default = null)
    {
        try {
            $config = self::getConfig();
            return $config[$key] ?? $default;
        } catch (\Exception $e) {
            return $default;
        }
    }

    /**
     * Get the credentials file path
     *
     * @return string
     */
    public static function getCredentialsPath(): string
    {
        return config('firebase.credentials');
    }
}
