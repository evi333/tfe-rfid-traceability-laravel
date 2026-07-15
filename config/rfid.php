<?php

return [

    /*
    |--------------------------------------------------------------------------
    | RFID Reader Connection
    |--------------------------------------------------------------------------
    |
    | Configuration for the Siemens SIMATIC RF610R reader.
    | Values are loaded from the .env file so that IP addresses, ports and
    | timeouts are not hardcoded in the application source code.
    |
    */

    'host' => env('RFID_READER_HOST', '127.0.0.1'),

    'port' => (int) env('RFID_READER_PORT', 10001),

    'reader_type' => env('RFID_READER_TYPE', 'SIMATIC_RF610R'),

    'xml_version' => env('RFID_XML_VERSION', 'V3.1'),

    'reconnect_seconds' => (int) env('RFID_RECONNECT_SECONDS', 5),

    'duplicate_window_seconds' => (int) env('RFID_DUPLICATE_WINDOW_SECONDS', 10),

];