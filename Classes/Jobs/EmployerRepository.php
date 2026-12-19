<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Jobs;

use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Extbase\DomainObject\AbstractDomainObject;

/**
 * Reads the two fields that Configuration/TCA/Overrides adds to a job. The
 * model of EXT:jobapplications does not know them.
 */
final readonly class EmployerRepository
{
    private const string TABLE = 'tx_jobapplications_domain_model_posting';

    public function __construct(private ConnectionPool $connectionPool) {}

    /**
     * @param array<mixed> $companySettings "googleJobs" of the extension's settings
     */
    public function findByPosting(AbstractDomainObject $posting, array $companySettings = []): ?Employer
    {
        $uid = $posting->_getProperty('_versionedUid');
        $row = $this->connectionPool->getConnectionForTable(self::TABLE)->select(
            ['tx_desiderio_employer', 'tx_desiderio_employer_website'],
            self::TABLE,
            ['uid' => is_int($uid) && $uid > 0 ? $uid : (int)$posting->getUid()],
        )->fetchAssociative();

        $name = is_array($row) ? self::text($row, 'tx_desiderio_employer') : '';
        if ($name !== '') {
            return new Employer($name, self::text((array)$row, 'tx_desiderio_employer_website'));
        }
        $company = self::text($companySettings, 'companyName');

        return $company === '' ? null : new Employer($company, '', self::text($companySettings, 'logo'));
    }

    /**
     * @param array<mixed> $data
     */
    private static function text(array $data, string $key): string
    {
        $value = $data[$key] ?? '';

        return is_scalar($value) ? trim((string)$value) : '';
    }
}
