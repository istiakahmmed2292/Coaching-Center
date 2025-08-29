<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Money Receipt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .receipt-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 30px;
            background-color: white;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
        }
        .receipt-header {
            border-bottom: 2px solid #109A71;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .school-logo {
            max-height: 80px;
            margin-right: 20px;
        }
        .receipt-title {
            color: #109A71;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .receipt-no {
            background-color: #f8f9fa;
            padding: 10px 15px;
            border-radius: 5px;
            font-weight: bold;
        }
        .table th {
            background-color: #109A71;
            color: white;
        }
        .total-row {
            font-weight: bold;
            background-color: #f8f9fa;
        }
        .signature-area {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px dashed #6c757d;
        }
        .print-only {
            display: none;
        }
        @media print {
            body {
                background-color: white;
            }
            .receipt-header {
                border-bottom: 2px solid #000;
            }
            .table th {
                background-color: #ddd !important;
                color: #000 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none;
            }
            .print-only {
                display: block;
            }
            .receipt-container {
                box-shadow: none;
                padding: 0;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container receipt-container">
        <!-- Header Section -->
        <div class="receipt-header">
            <div class="d-flex align-items-center mb-3">
                <img src="https://via.placeholder.com/80x80?text=School+Logo" alt="School Logo" class="school-logo">
                <div>
                    <h2 class="receipt-title mb-0">Greenwood High School</h2>
                    <p class="mb-0">123 Academic Road, Dhaka-1207, Bangladesh</p>
                    <p class="mb-0">Phone: +880 2 9876543 | Email: info@greenwood.edu</p>
                </div>
            </div>
            
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0 text-uppercase">Money Receipt</h4>
                <div class="receipt-no">
                    Receipt No: <span id="receiptNo">GHS-2023-00125</span> | Date: <span id="receiptDate">15-Nov-2023</span>
                </div>
            </div>
        </div>
        
        <!-- Student Information -->
        <div class="row mb-4">
            <div class="col-md-6">
                <table class="table table-bordered table-sm">
                    <tr>
                        <th width="40%">Student ID</th>
                        <td>GHS-2023-0456</td>
                    </tr>
                    <tr>
                        <th>Student Name</th>
                        <td>Md. Rahim Khan</td>
                    </tr>
                    <tr>
                        <th>Class</th>
                        <td>Class 8, Section B</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-bordered table-sm">
                    <tr>
                        <th width="40%">Guardian Name</th>
                        <td>Md. Karim Khan</td>
                    </tr>
                    <tr>
                        <th>Contact No</th>
                        <td>01712-345678</td>
                    </tr>
                    <tr>
                        <th>Academic Year</th>
                        <td>2023</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Payment Information -->
        <div class="mb-4">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th width="10%">SL</th>
                        <th>Description</th>
                        <th width="25%">Amount (Tk)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Monthly Tuition Fee (November 2023)</td>
                        <td class="text-end">2,500.00</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Examination Fee (Terminal)</td>
                        <td class="text-end">800.00</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Sports Fee</td>
                        <td class="text-end">300.00</td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Library Fee</td>
                        <td class="text-end">200.00</td>
                    </tr>
                    <tr class="total-row">
                        <td colspan="2" class="text-end">Subtotal</td>
                        <td class="text-end">3,800.00</td>
                    </tr>
                    <tr>
                        <td colspan="2" class="text-end">Discount (10%)</td>
                        <td class="text-end">-380.00</td>
                    </tr>
                    <tr class="total-row">
                        <td colspan="2" class="text-end">Total Paid</td>
                        <td class="text-end">3,420.00</td>
                    </tr>
                </tbody>
            </table>
            
            <div class="p-2 bg-light">
                <strong>In Words:</strong> Three Thousand Four Hundred Twenty Taka Only.
            </div>
        </div>
        
        <!-- Footer Section -->
        <div class="row signature-area">
            <div class="col-md-6">
                <div class="mb-3">
                    <strong>Remarks:</strong> Monthly payment for November 2023
                </div>
                <div class="mb-3">
                    <strong>Payment Mode:</strong> Cash
                </div>
            </div>
            <div class="col-md-6 text-center">
                <div class="mb-1" style="border-bottom: 1px solid #6c757d; width: 70%; margin: 0 auto 15px;"></div>
                <strong>Authorized Signature</strong><br>
                <small>(Accounts Department)</small>
            </div>
        </div>
        
        <!-- Print Message (only visible when printing) -->
        <div class="print-only text-center mt-4">
            <p>This is a computer generated receipt. No signature required.</p>
        </div>
    </div>
    
    <!-- Print Button -->
    <div class="container no-print mt-3">
        <div class="d-flex justify-content-center">
            <button onclick="window.print()" class="btn btn-success">Print Receipt</button>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // You can add JavaScript to generate dynamic data if needed
        document.addEventListener('DOMContentLoaded', function() {
            // Set current date
            const today = new Date();
            const options = { day: '2-digit', month: 'short', year: 'numeric' };
            document.getElementById('receiptDate').textContent = today.toLocaleDateString('en-US', options);
            
            // In a real application, you would fetch receipt number from backend
            // document.getElementById('receiptNo').textContent = 'GHS-2023-' + Math.floor(1000 + Math.random() * 9000);
        });
    </script>
</body>
</html>