<?php
declare(strict_types = 1);

function RatingFiles (string $dirpath):array {
  foreach (scandir($dirpath) as $files) {
    $fullPath = $dirpath . DIRECTORY_SEPARATOR . $files;

    if (is_dir($fullPath)) {
      continue;
    }

    $file[] = $fullPath;
  }

  return $file;
  // $file = [];

  // foreach(scandir($dirpath) as $files){
  //   if(is_dir($files)){
  //     continue;
  //   };

  //   $file[] = $dirpath . $files;
  // }

  // return $file;
};

function Rating (string $filename, ?callable $RatingHandler = null):array {
  if(! file_exists($filename)){
    trigger_error('File "' . $filename . '" does not exist.', E_USER_ERROR);
  }

  $file = fopen($filename, 'r');

  fgetcsv($file);

  $Ratings = [];

  while(($Rating = fgetcsv($file)) !== false){
    if($RatingHandler !== null){
      $Rating = $RatingHandler($Rating);
    };

    $Ratings[] = $Rating;
  }

  return $Ratings;
};

function extractRating (array $ratingRow):array {
  // [$name, $Rating, $outofRating, $Uncompleted, $Completed] = $ratingRow;
  [$name] = $ratingRow;

  return [
    'no' => $name,
    // 'Rating' => $Rating,
    // 'outofRating' => $outofRating,
    // 'Uncompleted' => $Uncompleted,
    // 'Completed' => $Completed,
  ];
};
?>