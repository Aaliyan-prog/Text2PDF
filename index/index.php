<?php
declare(strict_types = 1);

$root = dirname(__DIR__) . DIRECTORY_SEPARATOR;

define('APP_PATH', $root . 'Marksheet' . DIRECTORY_SEPARATOR);
define('FILES_PATH', $root . 'Marksheet-detail' . DIRECTORY_SEPARATOR);
define('VIEW_PATH', $root . 'marksheet-table' . DIRECTORY_SEPARATOR);

require APP_PATH . 'marksheet-func.php';

require_once __DIR__ . '/../vendor/autoload.php';

$files = RatingFiles(FILES_PATH);

$Ratings = [];

foreach($files as $file){
  $Ratings = array_merge($Ratings, Rating($file, 'extractRating'));
};

$html = ob_start();
require VIEW_PATH . 'marksheet-table.php';
$htmlContent = ob_get_clean();

$mpdf = new \Mpdf\Mpdf([
  "mode" => "uft-8",
  "format" => "A3",
  "orientation" => "P",
  "margin_left" => 0,
  "margin_right" => 0,
  "margin_top" => 20,
  "margin_bottom" => 20,
  "margin_header" => 20,
  "margin_footer" => 20
]);

$mpdf->SetTitle("Accountant");
$mpdf->SetAuthor("Aaliyan A Shaikh");
$mpdf->SetCreator("PDF Generator");

$mpdf->WriteHTML($htmlContent);
$mpdf->Output();
exit;

// print_r($files)
?>