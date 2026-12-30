<?php
declare(strict_types=1);

namespace Santekhaqua;

use Bitrix\Main\Context;
use Bitrix\Main\Web\Uri;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    http_response_code(403);
    exit;
}

/** Основные адреса публичных страниц. Карточки обслуживает сам Битрикс. */
final class CatalogCanonical
{
    private const ORIGIN = 'https://santekhaqua.ru';

    // Решение №106 относится только к этим подборкам, даже если в Аспро появятся новые.
    private const LANDINGS = [
        '/catalog/kotly/filter/brand-is-baxi/apply/',
        '/catalog/filtry/filter/brand-is-aquaphor-or-bwt/apply/',
        '/catalog/radiatory/dizaynerskie/filter/price-base-to-29956.38/apply/',
        '/catalog/santekhnika/filter/color_ref2-is-matovoe-zoloto/apply/',
    ];

    private function __construct(
        private readonly Uri $address,
        private readonly int $page
    ) {}

    public static function root(string $path): void
    {
        $uri = self::requestUri();
        if ($uri && $uri->getPath() === $path && self::parameters($uri) === []) {
            self::publish(new Uri(self::ORIGIN . $path));
        }
    }

    /** Вызывается только в шаблоне раздела после определения подборки и условий отбора. */
    public static function section(bool $isLanding, array $filter): ?self
    {
        $uri = self::requestUri();
        if (!$uri) {
            return null;
        }

        $path = $uri->getPath();
        if (str_ends_with($path, '/filter/clear/apply/')) {
            // Ссылку сброса оставляем рабочей. Чистый адрес допустим лишь после снятия условий.
            if (array_diff_key($filter, array_flip(['IBLOCK_ID', 'SECTION_ID', 'SECTION_CODE']))) {
                return null;
            }
            $path = substr($path, 0, -strlen('filter/clear/apply/'));
        }
        if (str_contains($path, '/filter/')) {
            if (!$isLanding || !in_array($path, self::LANDINGS, true)) {
                return null;
            }
        } elseif (!preg_match('~^/catalog/(?:[a-z0-9_-]+/)+$~iD', $path)) {
            return null;
        }

        $params = self::parameters($uri);
        if ($params === null) {
            return null;
        }

        $page = (int)($params['PAGEN_1'] ?? 1);
        $query = [];
        if ($page > 1) {
            $query['PAGEN_1'] = $page;
        }
        // Используем только явно заданную сортировку, без значений из сеанса.
        if (isset($params['sort'])) {
            $sort = strtoupper($params['sort']);
            $order = strtolower($params['order'] ?? '');
            if (!in_array($sort, ['POPULARITY', 'SHOWS'], true) && !($sort === 'SORT' && $order === 'asc')) {
                $query['sort'] = $sort;
                if ($order !== '') {
                    $query['order'] = $order;
                }
            }
        }

        return new self((new Uri(self::ORIGIN . $path))->addParams($query), $page);
    }

    public function apply(int $pageCount = 1, int $currentPage = 1): void
    {
        if ($this->page === $currentPage && $this->page <= $pageCount) {
            self::publish($this->address);
        }
    }

    private static function requestUri(): ?Uri
    {
        $request = Context::getCurrent()->getRequest();
        if (!in_array($request->getRequestMethod(), ['GET', 'HEAD'], true) || $request->isAjaxRequest()) {
            return null;
        }
        $uri = new Uri($request->getRequestUri());
        return $uri->isPathTraversal() ? null : $uri;
    }

    /** Не преобразуем неоднозначные адреса. Обычный разбор PHP скрывает повтор номера. */
    private static function parameters(Uri $uri): ?array
    {
        $params = [];
        foreach (explode('&', $uri->getQuery()) as $pair) {
            if ($pair === '') {
                continue;
            }
            [$key, $value] = array_map('urldecode', array_pad(explode('=', $pair, 2), 2, ''));
            if (preg_match('/^(?:utm_[a-z0-9_]+|yclid|gclid|_openstat)$/iD', $key)) {
                continue;
            }
            $valid = match ($key) {
                'PAGEN_1' => preg_match('/^[1-9][0-9]*$/D', $value),
                'sort' => in_array(strtoupper($value), ['SORT', 'NAME', 'PRICE', 'CATALOG_PRICE_1', 'POPULARITY', 'SHOWS'], true),
                'order' => in_array(strtolower($value), ['asc', 'desc'], true),
                'display' => in_array($value, ['block', 'list', 'table'], true),
                'linerow' => in_array($value, ['3', '4'], true),
                default => false,
            };
            if (!$valid || isset($params[$key])) {
                return null;
            }
            $params[$key] = $value;
        }
        return isset($params['order']) && !isset($params['sort']) ? null : $params;
    }

    private static function publish(Uri $address): void
    {
        global $APPLICATION;
        $status = http_response_code();
        if (defined('ERROR_404') || ($status !== false && $status !== 200)) {
            return;
        }
        // ShowHead → GetLink выводит свойство как готовое значение HTML-атрибута.
        $APPLICATION->SetPageProperty('canonical', htmlspecialcharsbx($address->getUri()));
    }
}
