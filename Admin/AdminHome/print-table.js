document.addEventListener('DOMContentLoaded', function() {
    // Add click event to all print buttons
    document.querySelectorAll('.print-table').forEach(button => {
        button.addEventListener('click', function() {
            printTable(this);
        });
    });
    
    async function fetchOrganizationInfo() {
        try {
            const response = await fetch('get_organization_info.php');
            if (!response.ok) throw new Error('Network response was not ok');
            return await response.json();
        } catch (error) {
            console.error('Error fetching organization info:', error);
            return {
                name: 'Organization Name',
                address: 'Organization Address',
                mobile: 'Mobile Number',
                email: 'Email Address'
            };
        }
    }
    
    async function printTable(button) {
        const card = button.closest('.card');
        const originalTable = card ? card.querySelector('table') : document.querySelector('table');
        
        if (!originalTable) {
            alert('No table found to print');
            return;
        }
        
        // Get report title and date range
        const cardHeader = card.querySelector('.card-header');
        const reportTitle = cardHeader ? cardHeader.querySelector('h5')?.textContent || 'Report' : 'Report';
        const reportDateRange = cardHeader ? cardHeader.querySelector('span')?.textContent || '' : '';
        
        // Get organization info
        const orgInfo = await fetchOrganizationInfo();
        
        // Clone the original table and remove Bootstrap classes
        const tableClone = originalTable.cloneNode(true);
        
        // Remove all Bootstrap table classes that affect appearance
        tableClone.classList.remove('table', 'table-bordered', 'table-striped', 'text-center');
        
        // Remove any inline styles that might interfere
        tableClone.removeAttribute('style');
        
        // Process all rows and cells to ensure clean styling
        const rows = tableClone.querySelectorAll('tr');
        rows.forEach(row => {
            row.classList.remove('thead-light', 'font-weight-bold');
            row.removeAttribute('style');
            
            const cells = row.querySelectorAll('th, td');
            cells.forEach(cell => {
                cell.classList.remove('text-center', 'text-right');
                cell.removeAttribute('style');
            });
        });
        
        // Create a new window for printing
        const printWindow = window.open('', '_blank');
        printWindow.document.open();
        
        // Build the print content with clean styling
        printWindow.document.write(`
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>${reportTitle}</title>
                <style>
                    @page {
                        size: auto;
                        margin: 10mm;
                    }
                    body {
                        font-family: Arial, sans-serif;
                        margin: 0;
                        padding: 20px;
                        color: #000;
                    }
                    .print-header {
                        text-align: center;
                        margin-bottom: 20px;
                    }
                    .org-name {
                        font-size: 24px;
                        font-weight: bold;
                        margin-bottom: 5px;
                    }
                    .org-details {
                        font-size: 14px;
                        margin-bottom: 5px;
                    }
                    .report-title {
                        font-size: 18px;
                        font-weight: bold;
                        margin: 15px 0 5px 0;
                    }
                    .report-date {
                        font-size: 14px;
                        margin-bottom: 15px;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                        margin-top: 10px;
                    }
                    th, td {
                        border: 2px solid #000 !important;
                        padding: 8px;
                        text-align: center;
                        background-color: transparent !important;
                    }
                    th {
                        font-weight: bold;
                        background-color: #fff !important;
                    }
                    .text-right {
                        text-align: right;
                    }
                    .text-center {
                        text-align: center;
                    }
                    .font-weight-bold {
                        font-weight: bold;
                    }
                    @media print {
                        body * {
                            visibility: hidden;
                        }
                        .print-section, .print-section * {
                            visibility: visible;
                        }
                        .print-section {
                            position: absolute;
                            left: 0;
                            top: 0;
                            width: 100%;
                        }
                        table {
                            page-break-inside: avoid;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="print-section">
                    <div class="print-header">
                        <div class="org-name">${orgInfo.name}</div>
                        <div class="org-details">${orgInfo.address}</div>
                        <div class="org-details">Mobile: ${orgInfo.mobile} | Email: ${orgInfo.email}</div>
                    </div>
                    
                    <div class="report-title">${reportTitle}</div>
                    <div class="report-date">${reportDateRange}</div>
                    
                    ${tableClone.outerHTML}
                </div>
                
                <script>
                    window.onload = function() {
                        setTimeout(function() {
                            window.print();
                            window.close();
                        }, 200);
                    };
                </\script>
            </body>
            </html>
        `);
        
        printWindow.document.close();
    }
});