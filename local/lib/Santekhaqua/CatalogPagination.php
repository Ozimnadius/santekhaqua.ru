<?php
declare(strict_types=1);

namespace Santekhaqua;

use Bitrix\Iblock\Component\Tools;
use Bitrix\Main\Context;
use Bitrix\Main\Web\Uri;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    http_response_code(403);
    exit;
}

final class CatalogPagination
{
    /** Вызывается после основного списка и при повторной отдаче из кеша. */
    public static function check(int $pageCount): void
    {
        $request = Context::getCurrent()->getRequest();
        $page = $request->getQuery('PAGEN_1');
        if (!is_string($page) || !preg_match('/^[1-9][0-9]*$/D', $page)
            || !in_array($request->getRequestMethod(), ['GET', 'HEAD'], true)
            || $request->isAjaxRequest() || $request->getHeader('X-Requested-With') || $request->getHeader('Authorization')
            || defined('ERROR_404')) {
            return;
        }

        $uri = new Uri($request->getRequestUri());
        if (!str_starts_with($uri->getPath(), '/catalog/')) {
            return;
        }

        $withoutPage = self::withoutPageNumber($uri);
        if ($withoutPage === null) {
            return;
        }

        if ($page === '1') {
            \LocalRedirect('https://santekhaqua.ru' . $withoutPage->getPathQuery(), false, '301 Moved Permanently');
        } elseif ((int)$page > $pageCount) {
            Tools::process404('', true, true, true);
        }
    }

    /** Для обычной пагинации и совмещённого перехода действуют одни и те же ограничения. */
    public static function withoutPageNumber(Uri $uri): ?Uri
    {
        // deleteParams() сворачивает повторяющиеся метки. Сохраняем исходные пары и их кодировку.
        $params = explode('&', $uri->getQuery());
        $index = null;
        foreach ($params as $key => $pair) {
            $name = urldecode(explode('=', $pair, 2)[0]);
            if ($name === 'PAGEN_1') {
                if ($index !== null) {
                    return null;
                }
                $index = $key;
            } elseif (!preg_match('/^(?:display|linerow|sort|order|utm_[a-z0-9_]+|yclid|gclid|_openstat|from|year|name|x)$/iD', $name)) {
                // Поиск, служебные действия и другие списки обрабатываются своими компонентами.
                return null;
            }
        }
        if ($index === null) {
            return null;
        }

        unset($params[$index]);
        return $uri->withQuery(implode('&', $params));
    }
}
