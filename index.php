<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("description", "Купить сантехнику дешево в интернет-магазине SANTEHAQUA.");
$APPLICATION->SetPageProperty("keywords", "сантехника, заказать, купить, лучшая цена");
$APPLICATION->SetPageProperty("title", "SANTEHAQUA за сантехникой - к нам!");
$APPLICATION->SetPageProperty("viewed_show", "Y");
$APPLICATION->SetTitle("SANTEHAQUA");
\Santekhaqua\CatalogCanonical::root('/');
?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>