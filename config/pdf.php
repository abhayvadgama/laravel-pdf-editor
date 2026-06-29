<?php

return [
    'max_upload_size' => env('PDF_MAX_UPLOAD_SIZE', 10240), // KB
    'session_expiry_hours' => env('PDF_SESSION_EXPIRY_HOURS', 24),
    'storage_path' => env('PDF_STORAGE_PATH', 'pdfs'),
    'originals_path' => 'private/pdfs/originals',
    'versions_path' => 'private/pdfs/versions',
];
