<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    h1{
      text-align: center;
    }
    table {
      width: 90%;
      margin: auto;
      table-layout: fixed;
      /* This ensures columns respect the defined widths */
      border-collapse: collapse;
    }

    table tr th,
    table tr td {
      border: 1px solid #000;
      padding: 10px 15px;
      text-align: center;
    }
    table tr td {
      font-size: 12px;
    }

    table tr td:nth-child(1) {
      padding: 10px 0px;
    }

    /* Explicit column widths */
    .col-no {
      width: 30px;
    }

    .col-date {
      width: 150px;
    }

    .col-name {
      width: 150px;
    }

    .col-quantity {
      width: 80px;
    }

    .col-price {
      width: 100px;
    }

    .col-total {
      width: 100px;
    }
  </style>
  <title>Marksheet</title>
</head>

<body>
  <h1>Sell sheet</h1>
  <table>
    <thead>
      <tr>
        <th class="col-no">No</th>
        <th class="col-name">Date</th>
        <th class="col-name">Name</th>
        <th class="col-quantity">Quantity</th>
        <th class="col-price">Price</th>
        <th class="col-total">Total</th>
        <!-- <th>No</th>
        <th>Name</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Total</th> -->
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($Ratings)): ?>
        <?php foreach ($Ratings as $Rating): ?>
          <tr>
            <td class="col-no"><?= htmlspecialchars($Rating['no'] ?? '') ?></td>
            <td class="col-date"></td>
            <td class="col-name"></td>
            <td class="col-quantity"></td>
            <td class="col-price"></td>
            <td class="col-total"></td>
          </tr>
        <?php endforeach ?>
      <?php endif ?>
    </tbody>
  </table>
</body>

</html>