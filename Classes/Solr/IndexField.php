<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Solr;

use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use TYPO3\CMS\Core\Attribute\AsAllowedCallable;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Site\Entity\SiteInterface;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use Webconsulting\Desiderio\Address\AddressOptions;
use Webconsulting\Desiderio\Address\OpeningHours;
use Webconsulting\Desiderio\Utility\PageReference;

/**
 * Values for Solr documents that TypoScript alone cannot compute. Used as
 * USER objects by the set webconsulting/desiderio-solr-records.
 *
 * A list is returned as JSON, which EXT:solr turns into a multi-value field.
 */
#[Autoconfigure(public: true, shared: false)]
final class IndexField
{
    private ?ContentObjectRenderer $contentObject = null;

    public function __construct(
        private readonly AddressOptions $options,
        private readonly PageReference $pages,
        private readonly ConnectionPool $connectionPool,
    ) {}

    public function setContentObjectRenderer(ContentObjectRenderer $contentObject): void
    {
        $this->contentObject = $contentObject;
    }

    /**
     * The link of a record: `page` is the uid or the path of the detail page,
     * `additionalParams` the plugin arguments, with {field:uid}.
     *
     * @param array<array-key, mixed> $configuration
     */
    #[AsAllowedCallable]
    public function recordUrl(string $content, array $configuration): string
    {
        $site = $this->contentObject?->getRequest()->getAttribute('site');
        $page = $configuration['page'] ?? '';
        $uid = $site instanceof SiteInterface && is_string($page) ? $this->pages->uid($page, $site) : 0;
        if ($uid === 0 || $this->contentObject === null) {
            return '';
        }

        return $this->contentObject->createUrl([
            'parameter' => $uid,
            'additionalParams' => $configuration['additionalParams'] ?? '',
            'additionalParams.' => ['insertData' => 1],
        ]);
    }

    /**
     * ISO codes of the countries in `value`; a name that is no country is kept.
     *
     * @param array<array-key, mixed> $configuration
     */
    #[AsAllowedCallable]
    public function countryCodes(string $content, array $configuration): string
    {
        $locale = $this->locale();

        return $this->json(array_map(
            function (string $value) use ($locale): string {
                $code = $this->options->countryCode($value, $locale);

                return $code !== '' ? $code : $value;
            },
            $this->values($configuration),
        ));
    }

    /**
     * Names of the countries in `value`, in the language of the index. With
     * `separator` they are one text, for a field that is read as a whole.
     *
     * @param array<array-key, mixed> $configuration
     */
    #[AsAllowedCallable]
    public function countryNames(string $content, array $configuration): string
    {
        $locale = $this->locale();

        $names = array_map(
            fn(string $value): string => $this->options->countryName($value, $locale),
            $this->values($configuration),
        );
        $separator = $configuration['separator'] ?? null;

        return is_string($separator) ? implode($separator . ' ', array_unique($names)) : $this->json($names);
    }

    /**
     * The short facts a result shows with its text, in the order of the
     * cObjects: EXT:desiderio prints the field `facts_stringM` of any type.
     *
     * @param array<array-key, mixed> $configuration
     */
    #[AsAllowedCallable]
    public function facts(string $content, array $configuration): string
    {
        $kinds = $configuration['kinds.'] ?? [];

        return $this->json($this->values($configuration, is_array($kinds) ? $kinds : []));
    }

    /**
     * The labels of a list of keys: `field` holds the keys, `label` is the
     * reference the key is appended to.
     *
     * @param array<array-key, mixed> $configuration
     */
    #[AsAllowedCallable]
    public function labels(string $content, array $configuration): string
    {
        $field = $configuration['field'] ?? '';
        $label = $configuration['label'] ?? '';
        if (!is_string($field) || !is_string($label) || $this->contentObject === null) {
            return '';
        }
        $contentObject = $this->contentObject;

        return $this->json(array_map(
            static fn(string $key): string => (string)$contentObject->getData($label . $key),
            $this->split($this->field($field)),
        ));
    }

    /**
     * The words a visitor may type for a record: every `value`, with codes of
     * countries and languages replaced by their names.
     *
     * @param array<array-key, mixed> $configuration
     */
    #[AsAllowedCallable]
    public function addressKeywords(string $content, array $configuration): string
    {
        $locale = $this->locale();
        $languages = array_map(
            static fn(string $code): string => AddressOptions::languageName($code, $locale),
            $this->split($this->field('tx_desiderio_languages')),
        );

        return $this->json([
            ...array_map($this->field(...), ['name', 'company', 'position', 'address', 'zip', 'city', 'region']),
            $this->options->countryName($this->field('country'), $locale),
            ...$languages,
            ...$this->values($configuration),
        ]);
    }

    /**
     * saturday, sunday, evening: see OpeningHours::facts().
     *
     * @param array<array-key, mixed> $configuration
     */
    #[AsAllowedCallable]
    public function openingHours(string $content, array $configuration): string
    {
        return $this->json(OpeningHours::fromText($this->field('tx_desiderio_opening_hours'))->facts());
    }

    /**
     * Categories of a record as separate fields: those below the category
     * `parent`, or with `notBelow` (comma-separated) all others. Parents are
     * named by their title in the default language.
     *
     * @param array<array-key, mixed> $configuration
     */
    #[AsAllowedCallable]
    public function categories(string $content, array $configuration): string
    {
        $parent = is_string($configuration['parent'] ?? null) ? $configuration['parent'] : '';
        $others = $this->split(is_string($configuration['notBelow'] ?? null) ? $configuration['notBelow'] : '');
        $table = is_string($configuration['table'] ?? null) ? $configuration['table'] : '';
        $field = is_string($configuration['localField'] ?? null) ? $configuration['localField'] : '';
        $language = $this->contentObject?->getRequest()->getAttribute('language');

        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('sys_category');
        $expression = $queryBuilder->expr();
        $integer = \Doctrine\DBAL\ParameterType::INTEGER;
        $rows = $queryBuilder->select('category.title')
            ->addSelect('parent.title AS parent_title', 'translation.title AS translated_title')
            ->from('sys_category', 'category')
            ->join('category', 'sys_category_record_mm', 'relation', $expression->eq('relation.uid_local', $queryBuilder->quoteIdentifier('category.uid')))
            ->leftJoin('category', 'sys_category', 'parent', $expression->eq('parent.uid', $queryBuilder->quoteIdentifier('category.parent')))
            ->leftJoin('category', 'sys_category', 'translation', (string)$expression->and(
                $expression->eq('translation.l10n_parent', $queryBuilder->quoteIdentifier('category.uid')),
                $expression->eq('translation.sys_language_uid', $queryBuilder->createNamedParameter($language instanceof SiteLanguage ? $language->getLanguageId() : 0, $integer)),
            ))
            ->where(
                $expression->eq('relation.uid_foreign', $queryBuilder->createNamedParameter((int)$this->field('uid'), $integer)),
                $expression->eq('relation.tablenames', $queryBuilder->createNamedParameter($table)),
                $expression->eq('relation.fieldname', $queryBuilder->createNamedParameter($field)),
                $expression->in('category.sys_language_uid', [0, -1]),
            )
            ->orderBy('category.sorting')
            ->executeQuery()->fetchAllAssociative();

        $titles = [];
        foreach ($rows as $row) {
            $above = is_string($row['parent_title']) ? $row['parent_title'] : '';
            if ($parent !== '' ? $above !== $parent : in_array($above, $others, true)) {
                continue;
            }
            $title = is_string($row['translated_title']) && $row['translated_title'] !== '' ? $row['translated_title'] : $row['title'];
            $titles[] = is_string($title) ? $title : '';
        }

        return $this->json($titles);
    }

    /**
     * free, paid, earlyBird for an event of EXT:sf_event_mgt. Early bird is a
     * price option that is cheaper than another one and still ends in the
     * future, so the value is as current as the last indexing.
     *
     * @param array<array-key, mixed> $configuration
     */
    #[AsAllowedCallable]
    public function eventPrice(string $content, array $configuration): string
    {
        $uid = (int)$this->field('uid');
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('tx_sfeventmgt_domain_model_priceoption');
        $options = $queryBuilder->select('price', 'valid_until')
            ->from('tx_sfeventmgt_domain_model_priceoption')
            ->where(
                $queryBuilder->expr()->eq('event', $queryBuilder->createNamedParameter($uid, \Doctrine\DBAL\ParameterType::INTEGER)),
                $queryBuilder->expr()->in('sys_language_uid', [0, -1]),
            )
            ->executeQuery()->fetchAllAssociative();
        $prices = array_map(static fn(array $option): float => is_numeric($option['price']) ? (float)$option['price'] : 0.0, $options);
        $highest = max([(float)$this->field('price'), ...$prices]);
        if ($highest <= 0.0) {
            return $this->json(['free']);
        }
        $result = ['paid'];
        foreach ($options as $index => $option) {
            $until = is_numeric($option['valid_until']) ? (int)$option['valid_until'] : 0;
            if ($until > time() && $prices[$index] < $highest) {
                $result[] = 'earlyBird';
                break;
            }
        }

        return $this->json($result);
    }

    /**
     * The letter a word is filed under: Ä under A, a Chinese word under the
     * first letter of its pinyin, a number under "0-9".
     *
     * @param array<array-key, mixed> $configuration
     */
    #[AsAllowedCallable]
    public function firstLetter(string $content, array $configuration): string
    {
        $field = $configuration['field'] ?? '';

        return self::letter($this->field(is_string($field) ? $field : ''));
    }

    public static function letter(string $word): string
    {
        $latin = transliterator_transliterate('Any-Latin; Latin-ASCII; Upper', trim($word));
        if (!is_string($latin) || preg_match('/[A-Z0-9]/', $latin, $match) !== 1) {
            return '';
        }

        return ctype_digit($match[0]) ? '0-9' : $match[0];
    }

    private function field(string $name): string
    {
        $value = $this->contentObject->data[$name] ?? '';

        return is_scalar($value) ? trim((string)$value) : '';
    }

    /**
     * The cObjects 10, 20, 30 … of the configuration, each a text or a JSON list.
     *
     * @param array<array-key, mixed> $configuration
     * @param array<array-key, mixed> $kinds Optional fact kinds by cObject number
     * @return list<string>
     */
    private function values(array $configuration, array $kinds = []): array
    {
        $values = [];
        foreach ($configuration as $key => $type) {
            if (!ctype_digit((string)$key) || !is_string($type) || $this->contentObject === null) {
                continue;
            }
            $sub = $configuration[$key . '.'] ?? [];
            $value = $this->contentObject->cObjGetSingle($type, is_array($sub) ? $sub : []);
            $decoded = json_decode($value, true);
            $kind = $kinds[$key] ?? '';
            foreach (is_array($decoded) ? $decoded : [$value] as $entry) {
                if (is_string($entry) && trim($entry) !== '') {
                    $values[] = is_string($kind) && $kind !== '' ? $kind . '|' . $entry : $entry;
                }
            }
        }

        return $values;
    }

    /** @return list<string> */
    private function split(string $value): array
    {
        return array_values(array_filter(array_map(trim(...), explode(',', $value)), static fn(string $part): bool => $part !== ''));
    }

    /** @param list<string> $values */
    private function json(array $values): string
    {
        $values = array_values(array_unique(array_filter($values, static fn(string $value): bool => trim($value) !== '')));

        return $values === [] ? '' : json_encode($values, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }

    private function locale(): string
    {
        $language = $this->contentObject?->getRequest()->getAttribute('language');

        return $language instanceof SiteLanguage ? (string)$language->getLocale() : 'en';
    }
}
