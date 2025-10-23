<?php

return [

    /*
    |--------------------------------------------------------------------------
    | GPS Tracking Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for GPS tracking and monitoring system
    |
    */

    'enabled' => env('GPS_TRACKING_ENABLED', true),
    'update_interval' => env('GPS_UPDATE_INTERVAL', 30), // seconds
    'violation_detection' => env('GPS_VIOLATION_DETECTION_ENABLED', true),
    
    /*
    |--------------------------------------------------------------------------
    | Speed Limits
    |--------------------------------------------------------------------------
    |
    | Speed limits for different road types (in km/h)
    |
    */
    
    'speed_limits' => [
        'highway' => env('GPS_SPEED_LIMIT_HIGHWAY', 80),
        'city' => env('GPS_SPEED_LIMIT_CITY', 60),
        'school_zone' => env('GPS_SPEED_LIMIT_SCHOOL', 30),
        'residential' => env('GPS_SPEED_LIMIT_RESIDENTIAL', 40),
    ],

    /*
    |--------------------------------------------------------------------------
    | Violation Detection
    |--------------------------------------------------------------------------
    |
    | Settings for automatic violation detection
    |
    */
    
    'violation_settings' => [
        'speed_threshold' => env('GPS_SPEED_THRESHOLD', 5), // km/h above limit
        'idle_time_limit' => env('GPS_IDLE_TIME_LIMIT', 300), // seconds
        'restricted_zone_check' => env('GPS_RESTRICTED_ZONE_CHECK', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Maps Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for map services
    |
    */
    
    'maps' => [
        'provider' => env('MAPS_PROVIDER', 'openstreetmap'),
        'api_key' => env('MAPS_API_KEY'),
        'default_zoom' => env('MAPS_DEFAULT_ZOOM', 13),
        'center_lat' => env('MAPS_CENTER_LAT', -6.2088),
        'center_lng' => env('MAPS_CENTER_LNG', 106.8456),
    ],

    /*
    |--------------------------------------------------------------------------
    | Tracking Settings
    |--------------------------------------------------------------------------
    |
    | General tracking settings
    |
    */
    
    'tracking' => [
        'max_history_days' => env('GPS_MAX_HISTORY_DAYS', 30),
        'cleanup_old_data' => env('GPS_CLEANUP_OLD_DATA', true),
        'real_time_interval' => env('GPS_REAL_TIME_INTERVAL', 10), // seconds
    ],

];