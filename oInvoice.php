<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice | SUN FOODS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        .invoice-header {
            background-color: #0d6efd;
        }

        .total-row td {
            border-top: 2px solid #0d6efd !important;
            font-weight: bold;
            color: #0d6efd;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="card shadow-sm border-0">

            <?php include "header.php";

            include "connection.php";

            //if logged user
            if (isset($_SESSION["u"])) {
                $umail = $_SESSION["u"]["email"];

                //Order id section
                $oid = $_GET["id"];

            ?>
                <!-- Header -->
                <div class="invoice-header text-white p-4">
                    <div class="row align-items-center">
                        <div class="col">
                            <img src="Branding/SunFood-Re-BrandingF.png" height="100" alt="SUN FOODS Logo">
                            <p class="mb-0 small">Maradana, Colombo 10, Sri Lanka</p>
                            <p class="mb-0 small">+94 112 555 448 </p>
                            <p class="mb-0 small">sdsunfoods@gmail.com</p>
                        </div>
                        <div class="col-auto text-end">
                            <h1 class="display-6 fw-bold opacity-75 mb-0">INVOICE</h1>
                        </div>
                    </div>
                </div>

                <!-- Invoice Meta -->
                <div class="card-body px-4 pt-4 pb-0">
                    <div class="row mb-4">

                        <?php
                        $addressRs = Database::search("SELECT * FROM  `user_address` WHERE `user_email`='" . $umail . "'");
                        $address_data = $addressRs->fetch_assoc();
                        ?>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Billed To</p>
                            <h6 class="fw-bold mb-0"><?php echo $_SESSION["u"]["fname"] . " " . $_SESSION["u"]["lname"]; ?></h6>
                            <p class="mb-0 small text-muted"><?php echo $address_data["line_1"] . " " . $address_data["line_2"]; ?></p>
                            <p class="mb-0 small text-muted"><?php echo $umail; ?></p>
                        </div>

                        <?php
                        $invoiceRs = Database::search("SELECT * FROM `invoice` WHERE `order_id`='" . $oid . "'");
                        $invoiceData = $invoiceRs->fetch_assoc();


                        ?>

                        <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                            <p class="mb-1 small"><span class="text-muted">Invoice No:</span> <strong><?php echo $invoiceData["invoice_id"]; ?></strong></p>
                            <p class="mb-0 small"><span class="text-muted">Order ID:</span> <?php echo $oid; ?></p>
                            <p class="mb-1 small"><span class="text-muted">Date:</span><?php echo $invoiceData["date"]; ?></p>

                        </div>
                    </div>

                    <!-- Items Table -->
                    <table class="table table-bordered align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>Item</th>
                                <th class="text-center" style="width:80px;">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <?php
                                $productRs = Database::search("SELECT * FROM `products` WHERE `id`='" . $invoiceData["products_id"] . "'");
                                $productData = $productRs->fetch_assoc();

                                ?>
                                <td><?php echo $productData["title"]; ?></td>
                                <td class="text-center"><?php echo $invoiceData["qty"]; ?></td>
                                <td class="text-end">Rs.<?php echo $productData["retail_price"]; ?></td>
                                <td class="text-end">Rs.<?php echo $invoiceData["total"]; ?></td>
                            </tr>

                        </tbody>
                        <tfoot>

                            <?php
                            $cityRs = Database::search("SELECT * FROM `city` WHERE `city_id`='" . $address_data["city_city_id"] . "'");

                            $cityData = $cityRs->fetch_assoc();

                            $deliverFeeRs = Database::search(
                                "SELECT `fee_amount` FROM `delivery_fees` WHERE `district_district_id`='" . $cityData["district_district_id"] . "'"
                            );

                            $deliverFeeData = $deliverFeeRs->fetch_assoc();

                            $delivery = 0;
                            if ($deliverFeeRs->num_rows > 0) {
                                $delivery = $deliverFeeData["fee_amount"];
                            }

                            $subtotal = $invoiceData["total"];
                            $grandTotal = $subtotal + $delivery;
                            ?>



                            <tr>
                                <td colspan="3" class="text-end text-muted">Subtotal</td>
                                <td class="text-end">Rs. <?php echo number_format($subtotal, 2); ?></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end text-muted">Delivery Fee</td>
                                <td class="text-end">Rs.<?php echo number_format($delivery, 2); ?></td>
                            </tr>
                            <tr class="total-row">
                                <td colspan="3" class="text-end">Grand Total</td>
                                <td class="text-end">Rs. <?php echo number_format($grandTotal, 2); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Footer -->
                <div class="card-footer bg-white px-4 py-3 d-flex align-items-center gap-2">
                    <button class="btn btn-primary " onclick="savePdf();"><i class="bi bi-file-pdf"></i> &nbsp; &nbsp;Save As PDF</button>
                    <button class="btn btn-primary  no-print" onclick="window.print()"> <i class="bi bi-printer"></i>&nbsp; &nbsp;Print Invoice</button>
                </div>

        </div>
        <!-- <?php
            } else {
                echo "<div class='alert alert-danger text-center'>Please log in to view your invoice.</div>";
            }


                ?> -->
        <?php include "footer.php"; ?>

    </div>
    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>