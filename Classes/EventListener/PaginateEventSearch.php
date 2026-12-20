<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\EventListener;

use DERHANSEN\SfEventMgt\Event\ModifySearchViewVariablesEvent;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Pagination\SlidingWindowPagination;
use TYPO3\CMS\Extbase\Mvc\RequestInterface;
use TYPO3\CMS\Extbase\Pagination\QueryResultPaginator;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;

/**
 * EXT:sf_event_mgt pages its list but not its search. The search form is sent
 * as POST, so the page links carry what the visitor searched for.
 */
final class PaginateEventSearch
{
    private const int VISIBLE_PAGES = 5;

    #[AsEventListener('desiderio/paginate-event-search', event: ModifySearchViewVariablesEvent::class)]
    public function __invoke(ModifySearchViewVariablesEvent $event): void
    {
        $variables = $event->getVariables();
        $settings = is_array($variables['settings'] ?? null) ? $variables['settings'] : [];
        $search = is_array($settings['search'] ?? null) ? $settings['search'] : [];
        $perPage = is_numeric($search['itemsPerPage'] ?? null) ? (int)$search['itemsPerPage'] : 0;
        $events = $variables['events'] ?? null;
        $request = $event->getRequest();
        if ($perPage < 1 || !$events instanceof QueryResultInterface || !$request instanceof RequestInterface) {
            return;
        }

        $page = $request->hasArgument('currentPage') ? $request->getArgument('currentPage') : 1;
        $paginator = new QueryResultPaginator($events, max(1, is_numeric($page) ? (int)$page : 1), $perPage);
        $variables['pagination'] = [
            'paginator' => $paginator,
            'pagination' => new SlidingWindowPagination($paginator, self::VISIBLE_PAGES),
            'linkArguments' => self::linkArguments($request->hasArgument('searchDemand') ? $request->getArgument('searchDemand') : null),
        ];
        $event->setVariables($variables);
    }

    /**
     * The filled fields of the search form, as the visitor sent them.
     *
     * @return array{searchDemand?: non-empty-array<string, string>}
     */
    public static function linkArguments(mixed $searchDemand): array
    {
        $fields = [];
        foreach (['search', 'startDate', 'endDate'] as $name) {
            $value = is_array($searchDemand) ? ($searchDemand[$name] ?? '') : '';
            if (is_string($value) && trim($value) !== '') {
                $fields[$name] = trim($value);
            }
        }

        return $fields === [] ? [] : ['searchDemand' => $fields];
    }
}
