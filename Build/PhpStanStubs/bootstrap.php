<?php

declare(strict_types=1);

require_once __DIR__ . '/FriendlyCaptchaConfiguration.php';
require_once __DIR__ . '/FriendlyCaptchaFormValidator.php';
require_once __DIR__ . '/BeforeApplicationProcessedEvent.php';
require_once __DIR__ . '/BeforeMailSendEvent.php';
require_once __DIR__ . '/ModifySearchViewVariablesEvent.php';
if (!class_exists(\Solarium\Core\Client\Request::class)) {
    require_once __DIR__ . '/Solarium.php';
}
if (!interface_exists(\Webconsulting\WebconNewsletter\Contract\SubscriptionServiceInterface::class)) {
    require_once __DIR__ . '/WebconNewsletter.php';
}
if (!class_exists(\In2code\Powermail\Events\SendMailServiceCreateEmailBodyEvent::class)) {
    require_once __DIR__ . '/Powermail.php';
}
