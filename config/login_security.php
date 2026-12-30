<?php

return [
    // Aktifkan hanya pada deployment melalui Railway HTTP edge
    'trust_railway_edge' => env('AUTH_TRUST_RAILWAY_EDGE', false),
];