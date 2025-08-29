<?php 
include 'header-link-report.php';

// Get the fee collection ID from the URL
$fc_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Fetch the fee collection data
$sql = "SELECT fc.*, 
               s.stu_code, s.stu_name, s.father_name, s.mother_name, s.mobile_no, 
               c.class_name, 
               y.year_name, 
               m.month_name,
               p.mtd_id,
               p.mtd_name,
               i.org_name, i.org_address, i.org_mobile, i.org_email, i.org_inv_name, 
               i.org_sign, i.org_logo, i.org_remarks
        FROM fees_collect fc
        LEFT JOIN student_list s ON s.stu_id = fc.stu_id
        LEFT JOIN class_section c ON c.class_id = fc.class
        LEFT JOIN year_list y ON y.year_id = fc.year
        LEFT JOIN month_list m ON m.mnth_id = fc.month
        LEFT JOIN payment_method p ON p.mtd_id = fc.paym_method
        LEFT JOIN invoice_info i ON 1=1
        WHERE fc.fc_id = ?";

$stmt = $con->prepare($sql);
$stmt->bind_param("i", $fc_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

// If no record found, show error
if (!$row) {
    die("No record found for this receipt.");
}

// Format the date
$entry_date = date('d-M-Y', strtotime($row['fees_entry_date']));

// Number to words function
function numberToWords($number) {
    $ones = array(
        0 => 'Zero',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen'
    );
    
    $tens = array(
        2 => 'Twenty',
        3 => 'Thirty',
        4 => 'Forty',
        5 => 'Fifty',
        6 => 'Sixty',
        7 => 'Seventy',
        8 => 'Eighty',
        9 => 'Ninety'
    );
    
    if ($number < 20) {
        return $ones[$number];
    }
    
    if ($number < 100) {
        return $tens[($number / 10)] . (($number % 10 != 0) ? " " . $ones[$number % 10] : "");
    }
    
    if ($number < 1000) {
        return $ones[($number / 100)] . " Hundred" . (($number % 100 != 0) ? " " . numberToWords($number % 100) : "");
    }
    
    if ($number < 100000) {
        return numberToWords($number / 1000) . " Thousand" . (($number % 1000 != 0) ? " " . numberToWords($number % 1000) : "");
    }
    
    if ($number < 10000000) {
        return numberToWords($number / 100000) . " Lakh" . (($number % 100000 != 0) ? " " . numberToWords($number % 100000) : "");
    }
    
    return numberToWords($number / 10000000) . " Crore" . (($number % 10000000 != 0) ? " " . numberToWords($number % 10000000) : "");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($row['org_name']); ?> - Money Receipt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @page {
            size: A5 portrait;
            margin: 10mm;
        }
        @media print {
            body {
                width: 148mm;
                height: 210mm;
                padding: 0;
                margin: 0;
                font-size: 12px;
                background: white;
            }
            .container {
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .table {
                font-size: 11px;
                margin-bottom: 5px !important;
            }
            .table th, .table td {
                padding: 4px !important;
            }
            h2 {
                font-size: 18px !important;
                margin-bottom: 5px !important;
            }
            p {
                margin-bottom: 3px !important;
                font-size: 11px !important;
            }
            .receipt-header {
                padding: 5px 0 !important;
                margin-bottom: 8px !important;
            }
            .logo-img {
                max-height: 50px !important;
            }
            .info-section {
                margin-bottom: 8px !important;
            }
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-2 mb-2" style="max-width: 148mm;">
        <div class="card">
            <div class="card-body p-2">
                <!-- Compact Header Section -->
                <div class="row receipt-header border-bottom border-2 border-success pb-2">
                    <div class="col-12">
                        <div class="d-flex align-items-center mb-2">
                            <?php if(!empty($row['org_logo'])): ?>
                                <img style="border-radius:10px;" src="../uploads/<?php echo htmlspecialchars($row['org_logo']); ?>" alt="School Logo" height="90px" width="90px" class="logo-img me-2">
                            <?php endif; ?>
                            <div class="flex-grow-1">
                                <h2 class="text-success mb-0 fw-bold"><?php echo htmlspecialchars($row['org_name']); ?></h2>
                                <p class="mb-0"><?php echo htmlspecialchars($row['org_address']); ?></p>
                                <p class="mb-0">Phone: <?php echo htmlspecialchars($row['org_mobile']); ?> | Email: <?php echo htmlspecialchars($row['org_email']); ?></p>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center bg-light p-1 rounded">
                            <span class="text-success fw-bold">MONEY RECEIPT</span>
                            <div class="text-end">
                                <span class="fw-bold"><?php echo htmlspecialchars($row['org_inv_name']); ?>-<?php echo htmlspecialchars($row['fc_id']); ?></span> | 
                                <span><?php echo $entry_date; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Compact Student Information -->
                <div class="row info-section g-1 d-flex d-print-flex">
                    <div class="col-md-6 col-print-6 pe-1">
                        <table class="table table-bordered table-sm mb-1">
                            <tr>
                                <th class="bg-success text-white" width="40%">Student ID</th>
                                <td><?php echo htmlspecialchars($row['stu_code']); ?></td>
                            </tr>
                            <tr>
                                <th class="bg-success text-white"> Name</th>
                                <td><?php echo htmlspecialchars($row['stu_name']); ?></td>
                            </tr>
                            <tr>
                                <th class="bg-success text-white">Class</th>
                                <td><?php echo htmlspecialchars($row['class_name']); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6 col-print-6 ps-1">
                        <table class="table table-bordered table-sm mb-1">
                            <tr>
                                <th class="bg-success text-white" width="40%">Guardian</th>
                                <td><?php echo htmlspecialchars($row['father_name']); ?></td>
                            </tr>
                            <tr>
                                <th class="bg-success text-white">Contact No</th>
                                <td><?php echo htmlspecialchars($row['mobile_no']); ?></td>
                            </tr>
                            <tr>
                                <th class="bg-success text-white">Year</th>
                                <td><?php echo htmlspecialchars($row['year_name']); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <!-- Payment Information -->
                <div class="mb-2">
                    <table class="table table-bordered">
                        <thead>
                            <tr class="bg-success text-white">
                                <th width="10%">SL</th>
                                <th>Description</th>
                                <th width="25%">Amount (Tk)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Monthly Fee (<?php echo htmlspecialchars($row['month_name']); ?>)</td>
                                <td class="text-end"><?php echo number_format($row['init_fees'], 2); ?></td>
                            </tr>
                            
                            <tr class="fw-bold">
                                <td colspan="2" class="text-end">Subtotal</td>
                                <td class="text-end"><?php echo number_format($row['init_fees'], 2); ?></td>
                            </tr>
                            <?php if($row['fee_discount'] > 0): ?>
                            <tr>
                                <td colspan="2" class="text-end">Discount</td>
                                <td class="text-end">-<?php echo number_format($row['fee_discount'], 2); ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr class="fw-bold bg-light">
                                <td colspan="2" class="text-end">Total Paid</td>
                                <td class="text-end"><?php echo number_format($row['total_collc_fees'], 2); ?></td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <div class="p-1 bg-light rounded">
                        <strong>In Words:</strong> <?php echo numberToWords($row['total_collc_fees']); ?> Taka Only.
                    </div>
                </div>
                
                <!-- Compact Footer Section -->
                <div class="row mt-2 pt-2 border-top g-1">
                    <div class="col-md-6 col-print-6 pe-1">
                        <div class="mb-1">
                            <strong>Payment Mode:</strong> <?php echo htmlspecialchars($row['mtd_name']); ?>
                        </div>
                        <div class="mb-1">
                            <strong>Remarks:</strong> <?php echo htmlspecialchars($row['org_remarks']); ?>
                        </div>
                    </div>
                    <div class="col-md-6 col-print-6 ps-1 text-center">
                        <?php if(!empty($row['org_sign'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($row['org_sign']); ?>" alt="Signature" class="img-fluid mb-1" style="height: 40px;">
                        <?php else: ?>
                            <div class="mb-1" style="border-bottom: 1px solid #6c757d; width: 70%; margin: 0 auto;"></div>
                        <?php endif; ?>
                        <strong><?php echo htmlspecialchars($row['org_inv_name']); ?></strong><br>
                        <small>(Accounts)</small>
                    </div>
                </div>
                
                <!-- Print Message -->
                <div class="d-none d-print-block text-center mt-2" style="font-size: 10px;">
                    <p>This is a computer generated receipt. No signature required.</p>
                </div>
            </div>
        </div>
        
        <!-- Print Button -->
        <div class="d-print-none mt-3 text-center">
            <button onclick="window.print()" class="btn btn-success me-2">Print Receipt</button>
            <a href="collect-fees-list" class="btn btn-primary">Back to List</a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set page size before printing
        function beforePrint() {
            document.body.style.width = '148mm';
            document.body.style.height = '210mm';
            document.body.style.padding = '0';
            document.body.style.margin = '0';
        }
        
        function afterPrint() {
            document.body.style.width = '';
            document.body.style.height = '';
        }
        
        window.onbeforeprint = beforePrint;
        window.onafterprint = afterPrint;
    </script>
</body>
</html>