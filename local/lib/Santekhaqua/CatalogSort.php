<?php
declare(strict_types=1);

namespace Santekhaqua;

use Aspro\Max\CacheableUrl;
use Bitrix\Main\Application;
use Bitrix\Main\Type\IRequestFilter;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    http_response_code(403);
    exit;
}

/** Убирает прежнюю сортировку до построения меню, фильтра и списка товаров Аспро. */
final class CatalogSort implements IRequestFilter
{
    public function apply(): void
    {
        $app = Application::getInstance();
        $request = $app->getContext()->getRequest();
        $session = $app->getSession();

        // Как и CatalogSort Аспро, учитываем обычные переходы и подгрузку.
        $sort = $request->get('sort');
        $obsoleteRequest = self::isPopularity($sort);

        // get() возвращает ссылку. Не создаём пустой ключ, иначе Аспро выбирает SHOWS.
        $obsoleteSession = false;
        if ($session->has('sort_main')) {
            $saved = $session->get('sort_main');
            $obsoleteSession = $saved === null || $saved === '' || self::isPopularity($saved);
        }

        // Пустой флаг мешает включить релевантность при переходе из раздела в поиск.
        if ($session->has('rank_sort') && $session->get('rank_sort') === null) {
            $session->remove('rank_sort');
        }
        if (!$obsoleteRequest && !$obsoleteSession) {
            return;
        }

        $session->remove('sort_main');
        $session->remove('order_main');
        if ($session->has('rank_sort') && $session->get('rank_sort') === 'N') {
            $session->remove('rank_sort');
        }

        // Новый выбор цены или названия важнее старого значения в сеансе.
        if ($obsoleteRequest || (!$sort && $request->get('order'))) {
            $request->addFilter($this);
            // Для пагинации Аспро отдельно разбирает исходный адрес.
            CacheableUrl::removeParams(['sort', 'order']);
        }
    }

    private static function isPopularity(mixed $value): bool
    {
        return is_string($value) && in_array(strtoupper(trim($value)), ['POPULARITY', 'SHOWS'], true);
    }

    public function filter(array $values): array
    {
        // HttpRequest передаёт сначала общий массив, затем параметры по источникам.
        if (!is_array($values['get'] ?? null) || !is_array($values['post'] ?? null)) {
            return [];
        }

        unset($values['get']['sort'], $values['get']['order'], $values['post']['sort'], $values['post']['order']);
        return ['get' => $values['get'], 'post' => $values['post']];
    }
}
