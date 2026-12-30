<?php
declare(strict_types=1);

namespace Santekhaqua;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Context;
use Bitrix\Main\Loader;
use Bitrix\Main\Web\Uri;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    http_response_code(403);
    exit;
}

/** Совмещает исправление адреса и удаление первого номера до вывода каталога. */
final class CatalogFirstPageRedirect
{
    public static function onBeforeProlog(): void
    {
        $request = Context::getCurrent()->getRequest();
        $server = $request->getServer();
        $path = $server->get('REDIRECT_SA_CATALOG_FIRST') ?? $server->get('SA_CATALOG_FIRST');
        if (!is_string($path) || !str_starts_with($path, '/catalog/')) {
            return;
        }

        // У фильтра с дробной ценой точка в пути мешает общему правилу добавления слеша.
        if (str_ends_with($path, '/apply')) {
            $path .= '/';
        }
        $target = (new Uri($request->getRequestUri()))->withPath($path);
        if ($request->getQuery('PAGEN_1') === '1'
            && in_array($request->getRequestMethod(), ['GET', 'HEAD'], true)
            && !$request->isAjaxRequest() && !$request->getHeader('Authorization')) {
            $clean = CatalogPagination::withoutPageNumber($target);
            if ($clean !== null && self::isListing($path)) {
                $target = $clean;
            }
        }

        // Для карточек и неизвестных путей меняется только адрес, как на этапе 4.
        \LocalRedirect('https://santekhaqua.ru' . $target->getPathQuery(), false, '301 Moved Permanently');
    }

    private static function isListing(string $path): bool
    {
        if (!Loader::includeModule('iblock') || !str_ends_with($path, '/')) {
            return false;
        }
        $relative = substr($path, strlen('/catalog/'), -1);
        [$section, $filter] = array_pad(explode('/filter/', $relative, 2), 2, null);
        if ($section === '' || ($filter !== null && !str_ends_with($filter, '/apply'))) {
            return false;
        }

        $catalog = (int)Option::get('aspro.max', 'CATALOG_IBLOCK_ID', '', SITE_ID);
        $catalog = $catalog ?: self::iblockId('aspro_max_catalog');
        // Тот же разбор полного пути, что у комплексного компонента каталога.
        $id = $catalog > 0 ? (int)\CIBlockFindTools::GetSectionIDByCodePath($catalog, $section) : 0;
        if (!$id || !\CIBlockSection::GetList([], [
            'IBLOCK_ID' => $catalog,
            'ID' => $id,
            'GLOBAL_ACTIVE' => 'Y',
            'CHECK_PERMISSIONS' => 'Y',
            'MIN_PERMISSION' => 'R',
        ], false, ['ID'])->Fetch()) {
            return false;
        }
        // Сброс ведёт к основному списку. Сохраняем сам путь /filter/clear/apply/.
        if ($filter === null || $filter === 'clear/apply') {
            return true;
        }

        // Учитываем права и свойство FILTER_URL, как в шаблоне раздела Аспро.
        $landings = self::iblockId('aspro_max_catalog_info');
        return $landings > 0 && (bool)\CIBlockElement::GetList([], [
            'IBLOCK_ID' => $landings,
            'ACTIVE' => 'Y',
            'ACTIVE_DATE' => 'Y',
            'CHECK_PERMISSIONS' => 'Y',
            'MIN_PERMISSION' => 'R',
            '=PROPERTY_FILTER_URL' => $path,
        ], false, ['nTopCount' => 1], ['ID'])->Fetch();
    }

    private static function iblockId(string $code): int
    {
        // В отличие от прямой выборки ORM, штатный API учитывает сайт и права чтения.
        $row = \CIBlock::GetList([], [
            'TYPE' => 'aspro_max_catalog',
            'CODE' => $code,
            'SITE_ID' => SITE_ID,
            'ACTIVE' => 'Y',
            'MIN_PERMISSION' => 'R',
        ])->Fetch();
        return (int)($row['ID'] ?? 0);
    }
}
