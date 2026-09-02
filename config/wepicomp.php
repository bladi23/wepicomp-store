<?php

return [
    'local_email_verification' => env(
        'LOCAL_EMAIL_VERIFICATION_ENABLED',
        env('APP_ENV', 'production') === 'local',
    ),
];
