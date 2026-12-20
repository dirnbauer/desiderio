<?php

declare(strict_types=1);

// The part of the optional extension webcon_newsletter that Desiderio calls. One file, because the
// classes only make sense together. Used by static analysis and by the unit tests without the extension.

namespace Webconsulting\WebconNewsletter\Domain\Enum {
    enum SignupSource: string
    {
        case Powermail = 'powermail';
        case Form = 'form';
    }

    enum StatusPage: string
    {
        case Pending = 'pending';
        case Error = 'error';
    }

    enum SubscriptionOutcome: string
    {
        case Accepted = 'accepted';
        case InvalidInput = 'invalid_input';
    }
}

namespace Webconsulting\WebconNewsletter\Domain {
    enum ErrorCode: string
    {
        case AddressRefused = 'NL-1002';

        public function visitorLabel(): string
        {
            return 'webcon_newsletter.signup:error.' . $this->value . '.visitor';
        }
    }
}

namespace Webconsulting\WebconNewsletter\Domain\Dto {
    use TYPO3\CMS\Core\Site\Entity\Site;
    use Webconsulting\WebconNewsletter\Domain\Enum\SignupSource;
    use Webconsulting\WebconNewsletter\Domain\Enum\StatusPage;
    use Webconsulting\WebconNewsletter\Domain\Enum\SubscriptionOutcome;
    use Webconsulting\WebconNewsletter\Domain\ErrorCode;

    final readonly class SubscriptionRequest
    {
        /**
         * @param list<int> $listIds
         * @param array<string, string|int|float|bool> $attributes
         */
        public function __construct(
            public Site $site,
            #[\SensitiveParameter]
            public string $email,
            public SignupSource $source,
            public string $sourceReference,
            public int $pageUid,
            public int $languageId,
            public string $consentText,
            public array $listIds = [],
            public array $attributes = [],
            public string $clientAddress = '',
        ) {}
    }

    final readonly class SubscriptionResult
    {
        public function __construct(
            public SubscriptionOutcome $outcome,
            public ?StatusPage $statusPage,
            public ?ErrorCode $errorCode = null,
            public int $consentUid = 0,
        ) {}
    }
}

namespace Webconsulting\WebconNewsletter\Contract {
    use Webconsulting\WebconNewsletter\Domain\Dto\SubscriptionRequest;
    use Webconsulting\WebconNewsletter\Domain\Dto\SubscriptionResult;

    interface SubscriptionServiceInterface
    {
        public function request(SubscriptionRequest $request): SubscriptionResult;
    }
}

namespace Webconsulting\WebconNewsletter\Signup\Page {
    use Psr\Http\Message\UriInterface;
    use TYPO3\CMS\Core\Http\Uri;
    use TYPO3\CMS\Core\Site\Entity\Site;
    use Webconsulting\WebconNewsletter\Domain\Enum\StatusPage;

    readonly class StatusPageResolver
    {
        public function uri(Site $site, int $languageId, StatusPage $statusPage): UriInterface
        {
            return new Uri('/' . $statusPage->value);
        }
    }
}
