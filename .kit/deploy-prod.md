# Выкладка на прод — santekhaqua.ru

## Общие правила

- Выкладка по SSH через `ssh-deploy.js` после просмотра изменений и отдельного согласия пользователя. Перед выкладкой проверять PHP 8.2 и список файлов с последней заливки.
- Служебные пути исключены из обычной выкладки согласно параметру «Не выкладывать» в `AGENTS.md`.
- Документы передаются отдельно через `ssh-deploy.js --docs`. Сначала `.kit/.htaccess`, затем документация без скриптов, снимков и служебных файлов. Правила агентов и их папки не выкладываются. Не хранить в документации секреты и закрытые материалы, доступные в обход .htaccess.
- Переход на 5.1.0 выполнен без записи на сервер. До первой выкладки документов из `.kit/` проверить план и отдельно согласовать отправку. После неё проверить внешнюю доступность. Старые серверные копии в `.claude/` не удалять без согласия.
- Удалённые в Git файлы сайта проверять в списке удалений перед отправкой. Прочие удаления указаны в разделе «Удалить с сервера».

## Залито на прод

| Шаг | Дата | Файлы | Коммит | Проверка |
|---|---|---|---|---|
| 1.2 | 2026-10-21 | залито 8: bitrix/templates/aspro_max/components/bitrix/news.list/front_review/template.php (откат к исходному), include/contacts-site-address.php, include/contacts-site-email.php, include/contacts-site-map.php, include/contacts-site-phone-one.php, include/contacts-site-phone.php, include/footer/site-email.php, include/top_page/site-address.php (ssh-deploy.js, md5 сверен) | | curl главной и /contacts/, микроразметка Organization, браузер 1366/800/375 px |
| 1.3 | 2026-10-21 | залито 9: bitrix/templates/aspro_max/components/aspro/social.info.max/.default/images/max-color.svg, …/images/max-gray.svg, …/images/max-white.svg, …/lang/en/template.php, …/lang/ru/template.php, …/result_modifier.php, …/style.css, …/template.php, local/php_interface/init.php (ssh-deploy.js, md5 сверен) | | curl главной и /contacts/ (ссылки t.me, wa.me, max.ru), браузер /contacts/, поле SOCIAL_MAX в \CMax::$arParametrsList на сервере |
| 1.4 | 2026-10-21 | залито 1: local/php_interface/init.php (ssh-deploy.js, md5 сверен) | | стиль SOCIAL_MAX в head страницы /bitrix/admin/aspro.max_options.php, на /bitrix/admin/index.php его нет; сайт 200 |
| 1.5 | 2026-10-21 | залито 2: bitrix/templates/aspro_max/css/custom.css, bitrix/templates/aspro_max/page_blocks/header/header_1.php (ssh-deploy.js, md5 сверен; заменили прошлую заливку того же шага) | | curl главной и /contacts/, собранный CSS шаблона, браузер /contacts/ на 1440 |
| 1.9 | 2026-10-21 | залито 3: include/licenses_detail.php, include/offer_detail.php, robots.txt (ssh-deploy.js, md5 сверен) | | curl оферты, политики и robots.txt — старых домена и адреса нет, Host новый |
| 1.10 | 2026-10-21 | залито 2: catalog/index_help_text.php, help/delivery/index.php (ssh-deploy.js, md5 сверен); службы доставки — скриптом remote-php.js | | /help/delivery/, подсказка в карточке, калькулятор доставки в карточке (Москва) |
| 1.12 | 2026-10-21 | залито 4: bitrix/templates/aspro_max/css/custom.css, bitrix/templates/aspro_max/page_blocks/header/header_1.php, local/php_interface/init.php, include/top_page/header-address.php (ssh-deploy.js, md5 сверен) | | curl главной, /contacts/, карточки; браузер главная 1440/1280/1024, /contacts/ тёмная 1440, форма «Заказать звонок» |
| 1.13 | 2026-10-21 | залито 2: bitrix/templates/aspro_max/css/custom.css, bitrix/templates/aspro_max/page_blocks/header/header_1.php (ssh-deploy.js, md5 сверен; повторная заливка custom.css после проверки) | | главная 1440/1024 (значки, кнопка, наведение), /contacts/ тёмная тема |
| 1.14 | 2026-10-21 | залито 2: bitrix/templates/aspro_max/css/custom.css, bitrix/templates/aspro_max/page_blocks/header_mobile_1.php (ssh-deploy.js, md5 сверен; повторная заливка custom.css после проверки) | | главная и /contacts/ 375 светлая и тёмная, 768; бургер-меню (избранное, сравнение) |
| 1.15 | 2026-10-21 | залито 1: bitrix/templates/aspro_max/css/custom.css (ssh-deploy.js, md5 сверен) | | главная 1160/992/1440 — края строки шапки совпадают с полосой меню |
| 2.0а | 2026-11-02 | точка отсчёта заливки — совпадают с сервером по md5 8: bitrix/templates/aspro_max_mail/.styles.php, bitrix/templates/aspro_max_mail/description.php, bitrix/templates/aspro_max_mail/footer.php, bitrix/templates/aspro_max_mail/header.php, bitrix/templates/aspro_max_mail/lang/en/description.php, bitrix/templates/aspro_max_mail/lang/ru/description.php, bitrix/templates/aspro_max_mail/styles.css, bitrix/templates/aspro_max_mail/template_styles.css (ssh-deploy.js --md5, не заливались) | | md5 с сервером совпали (ssh-deploy.js --md5) |
| 3.3 | 2026-12-28 | залито 1: yandex_8e57e2fdfd9746ef.html (ssh-deploy.js, md5 сверен) | | Оба размера экрана, HTTP 200 и точное совпадение содержимого. Яндекс подтвердил роль владельца HTTPS 28.12.2026. Сохранить файл для повторных проверок прав. |
| 4.4 | 2026-12-28 | залито 1: .htaccess (ssh-deploy.js, md5 сверен) | | 28.12 около 16:50 мск. SHA-256 совпал с локальной версией. 65 ответов, 11 прямых дублей с одним 301, пять страниц и проверочные файлы на 1440 и 390, контрольные 404 и штатный 302 на пустую корзину. Подробности в отчёте 4.4. |
| 5.3 | 2026-12-30 | залито 3: local/lib/Santekhaqua/CatalogSort.php, local/php_interface/init.php, catalog/index.php (ssh-deploy.js, md5 сверен) | | 30.12.2026 в 10:42 МСК первая версия не прошла повторный просмотр. В 10:55 МСК опубликовано исправление. Сверены три файла, 300 пар, 14 подгрузок, пять публичных страниц на двух ширинах. Прямой доступ к классу даёт 403. Удалений нет. |
| 5.5 | 2026-12-30 | залито 4: local/lib/Santekhaqua/CatalogPagination.php, bitrix/templates/aspro_max/components/bitrix/system.pagenavigation/main/template.php, bitrix/templates/aspro_max/components/bitrix/catalog/main/page_blocks/list_elements_1.php, .htaccess (ssh-deploy.js, md5 сверен) | | 30.12.2026 в 11:51 МСК. В 13 разделах и подборках проверены действующие номера, первая страница, 216 ответов 404, повтор в новом сеансе, 14 подгрузок, ссылки и сброс фильтра на обеих ширинах. Все 52 прежние пары и 29 совмещённых переходов ведут к ожидаемым адресам. |
| 5.5 | 2026-12-30 | залито 1: 404.php (ssh-deploy.js, md5 сверен) | | 30.12.2026 в 12:06 МСК. Заголовок, описание и метаданные предпросмотра проверены на двух ширинах. Из 32 открытий 18 вернули 404 с правильными метаданными, на 14 действующих страницах не появились метаданные ошибки. |
| 5.5 | 2026-12-30 | залито 4: local/lib/Santekhaqua/CatalogFirstPageRedirect.php, local/lib/Santekhaqua/CatalogPagination.php, local/php_interface/init.php, .htaccess (ssh-deploy.js, md5 сверен) | | 30.12.2026 в 12:21 МСК включено автоматическое определение разделов. В 12:24 МСК повторно отправлен только CatalogFirstPageRedirect.php для совмещения перехода при сбросе фильтра. Проверены 46 разделов, четыре подборки, девять карточек, сброс Wilo и Honeywell, 52 пары этапа 4 и пять контрольных страниц на двух ширинах. Все семь файлов сайта шага совпадают с сервером. |
| 5.6 | 2026-12-30 | залито 5: local/lib/Santekhaqua/CatalogCanonical.php, bitrix/templates/aspro_max/components/bitrix/system.pagenavigation/main/template.php, bitrix/templates/aspro_max/components/bitrix/catalog/main/page_blocks/list_elements_1.php, bitrix/templates/aspro_max/components/bitrix/catalog/main/sections.php, index.php (ssh-deploy.js, md5 сверен) | | 30.12.2026 в 13:33 МСК. Проверены 26 основных страниц IDX-03, 10 адресов пагинации IDX-04, 23 карточки и 17 страниц подборок. Сопоставлены исходный HTML, результат в Chrome на 1440 и 390 и контрольные записи кеша. Все 83 цели открылись с 200 без перехода. Удалений нет. |

## Удалить с сервера

Удалять через Remote Host в PhpStorm или через `/kit:server` (SSH, иначе файл-канал `kit-exec.php`; шаблон `delete-list.php`: с согласия пользователя, строгий список, сначала сухой прогон).

| Путь | Почему | Удалён |
|---|---|---|

## Чек-лист переключения

1. (заполняется по ходу работы)
