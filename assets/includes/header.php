<?php function _header($title = '') { ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title><?= $title ? $title . ' - ' : ''?>hckrs.eu</title>
    <link rel="stylesheet" href="/assets/css/style.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  </head>
  <body>
    <div class="container">
<?php } ?>