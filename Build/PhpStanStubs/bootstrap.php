<?php

declare(strict_types=1);

require_once __DIR__ . '/FriendlyCaptchaConfiguration.php';
require_once __DIR__ . '/FriendlyCaptchaFormValidator.php';
require_once __DIR__ . '/BeforeApplicationProcessedEvent.php';
require_once __DIR__ . '/BeforeMailSendEvent.php';
if (!interface_exists(\Webconsulting\WebconNewsletter\Contract\SubscriptionServiceInterface::class)) {
    require_once __DIR__ . '/WebconNewsletter.php';
}
