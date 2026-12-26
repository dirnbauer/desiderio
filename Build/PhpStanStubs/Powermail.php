<?php

declare(strict_types=1);

// The part of the optional extension in2code/powermail that Desiderio's mail
// listener reads. Used by static analysis and unit tests when Powermail is not
// installed.

namespace In2code\Powermail\Domain\Model {
    class Form
    {
        public function getTitle(): string
        {
            return '';
        }
    }

    class Mail
    {
        public function getForm(): ?Form
        {
            return null;
        }
    }
}

namespace In2code\Powermail\Domain\Service\Mail {
    use In2code\Powermail\Domain\Model\Mail;

    class SendMailService
    {
        public function getMail(): Mail
        {
            return new Mail();
        }

        public function getType(): string
        {
            return 'receiver';
        }

        /**
         * @return array<string, mixed>
         */
        public function getSettings(): array
        {
            return [];
        }
    }
}

namespace In2code\Powermail\Events {
    use In2code\Powermail\Domain\Service\Mail\SendMailService;
    use Psr\Http\Message\ServerRequestInterface;
    use TYPO3\CMS\Core\View\ViewInterface;

    final class SendMailServiceCreateEmailBodyEvent
    {
        /**
         * @param array<string, mixed> $email
         */
        public function __construct(
            protected ViewInterface $standaloneView,
            protected array $email,
            protected SendMailService $sendMailService,
            private ?ServerRequestInterface $request = null,
        ) {}

        public function getStandaloneView(): ViewInterface
        {
            return $this->standaloneView;
        }

        /**
         * @return array<string, mixed>
         */
        public function getEmail(): array
        {
            return $this->email;
        }

        public function getSendMailService(): SendMailService
        {
            return $this->sendMailService;
        }

        public function getRequest(): ?ServerRequestInterface
        {
            return $this->request;
        }
    }
}
