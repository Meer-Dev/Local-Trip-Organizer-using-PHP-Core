<?php
require_once __DIR__ . '/../config/config.php';

/**
 * Simple PDF Generator using native PHP
 * No external libraries needed - uses FPDF-like approach
 */
class TripPDFGenerator {
    
    /**
     * Generate PDF for a trip
     */
    public static function generateTripPDF($trip, $itinerary, $expenses, $total_expenses) {
        // Set headers for PDF download
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="trip_' . $trip['id'] . '_' . date('Y-m-d') . '.pdf"');
        
        // For now, we'll create an HTML version that can be printed as PDF
        // This is a simple approach that works without external libraries
        self::generateHTMLForPDF($trip, $itinerary, $expenses, $total_expenses);
    }
    
    /**
     * Generate HTML that can be printed/saved as PDF
     */
    private static function generateHTMLForPDF($trip, $itinerary, $expenses, $total_expenses) {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Trip Itinerary - <?php echo htmlspecialchars($trip['title']); ?></title>
            <style>
                @media print {
                    @page { margin: 1cm; }
                    body { margin: 0; }
                    .no-print { display: none; }
                }
                body {
                    font-family: Arial, sans-serif;
                    line-height: 1.6;
                    color: #333;
                    max-width: 800px;
                    margin: 0 auto;
                    padding: 20px;
                }
                .header {
                    text-align: center;
                    border-bottom: 3px solid #667eea;
                    padding-bottom: 20px;
                    margin-bottom: 30px;
                }
                .header h1 {
                    color: #667eea;
                    margin: 0;
                    font-size: 28px;
                }
                .header .subtitle {
                    color: #666;
                    font-size: 14px;
                    margin-top: 5px;
                }
                .trip-info {
                    background: #f8f9fa;
                    padding: 20px;
                    border-radius: 8px;
                    margin-bottom: 30px;
                }
                .trip-info table {
                    width: 100%;
                    border-collapse: collapse;
                }
                .trip-info td {
                    padding: 8px;
                    border-bottom: 1px solid #dee2e6;
                }
                .trip-info td:first-child {
                    font-weight: bold;
                    width: 150px;
                }
                .section-title {
                    color: #667eea;
                    font-size: 20px;
                    margin-top: 30px;
                    margin-bottom: 15px;
                    border-bottom: 2px solid #667eea;
                    padding-bottom: 5px;
                }
                .day-section {
                    margin-bottom: 25px;
                }
                .day-title {
                    background: #667eea;
                    color: white;
                    padding: 10px 15px;
                    border-radius: 5px;
                    font-weight: bold;
                    margin-bottom: 10px;
                }
                .activity {
                    padding: 12px;
                    border-left: 3px solid #667eea;
                    margin-bottom: 10px;
                    background: #f8f9fa;
                }
                .activity-name {
                    font-weight: bold;
                    color: #333;
                    margin-bottom: 5px;
                }
                .activity-time {
                    color: #666;
                    font-size: 14px;
                    margin-bottom: 5px;
                }
                .activity-desc {
                    color: #555;
                    font-size: 14px;
                }
                .expense-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 15px;
                }
                .expense-table th {
                    background: #667eea;
                    color: white;
                    padding: 10px;
                    text-align: left;
                }
                .expense-table td {
                    padding: 10px;
                    border-bottom: 1px solid #dee2e6;
                }
                .expense-table tr:nth-child(even) {
                    background: #f8f9fa;
                }
                .total-row {
                    font-weight: bold;
                    background: #e9ecef !important;
                }
                .footer {
                    margin-top: 40px;
                    padding-top: 20px;
                    border-top: 2px solid #dee2e6;
                    text-align: center;
                    color: #666;
                    font-size: 12px;
                }
                .print-btn {
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: #667eea;
                    color: white;
                    border: none;
                    padding: 12px 24px;
                    border-radius: 5px;
                    cursor: pointer;
                    font-size: 16px;
                }
                .print-btn:hover {
                    background: #5568d3;
                }
            </style>
        </head>
        <body>
            <button class="print-btn no-print" onclick="window.print()">Print / Save as PDF</button>
            
            <div class="header">
                <h1><?php echo htmlspecialchars($trip['title']); ?></h1>
                <div class="subtitle">Trip Itinerary</div>
            </div>
            
            <div class="trip-info">
                <table>
                    <tr>
                        <td>Destination:</td>
                        <td><?php echo htmlspecialchars($trip['city']); ?></td>
                    </tr>
                    <tr>
                        <td>Duration:</td>
                        <td><?php echo date('M d, Y', strtotime($trip['start_date'])); ?> - <?php echo date('M d, Y', strtotime($trip['end_date'])); ?></td>
                    </tr>
                    <tr>
                        <td>Budget:</td>
                        <td>PKR <?php echo number_format($trip['budget'], 2); ?></td>
                    </tr>
                    <tr>
                        <td>Status:</td>
                        <td><?php echo ucfirst($trip['status']); ?></td>
                    </tr>
                    <?php if (!empty($trip['description'])): ?>
                    <tr>
                        <td>Description:</td>
                        <td><?php echo nl2br(htmlspecialchars($trip['description'])); ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
            
            <?php if (!empty($itinerary)): ?>
            <h2 class="section-title">Daily Itinerary</h2>
            <?php foreach ($itinerary as $day => $activities): ?>
                <div class="day-section">
                    <div class="day-title">Day <?php echo $day; ?></div>
                    <?php foreach ($activities as $activity): ?>
                        <div class="activity">
                            <div class="activity-name"><?php echo htmlspecialchars($activity['place_name']); ?></div>
                            <?php if ($activity['start_time']): ?>
                                <div class="activity-time">
                                    ⏰ <?php echo date('g:i A', strtotime($activity['start_time'])); ?>
                                    <?php if ($activity['end_time']): ?>
                                        - <?php echo date('g:i A', strtotime($activity['end_time'])); ?>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($activity['place_address']): ?>
                                <div class="activity-time">📍 <?php echo htmlspecialchars($activity['place_address']); ?></div>
                            <?php endif; ?>
                            <?php if ($activity['description']): ?>
                                <div class="activity-desc"><?php echo htmlspecialchars($activity['description']); ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
            <?php endif; ?>
            
            <?php if (!empty($expenses)): ?>
            <h2 class="section-title">Expense Summary</h2>
            <table class="expense-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Amount (PKR)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($expenses as $expense): ?>
                    <tr>
                        <td><?php echo date('M d, Y', strtotime($expense['expense_date'])); ?></td>
                        <td><?php echo ucfirst($expense['category']); ?></td>
                        <td><?php echo htmlspecialchars($expense['description'] ?? '-'); ?></td>
                        <td><?php echo number_format($expense['amount'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="total-row">
                        <td colspan="3">Total Expenses</td>
                        <td>PKR <?php echo number_format($total_expenses, 2); ?></td>
                    </tr>
                    <tr class="total-row">
                        <td colspan="3">Remaining Budget</td>
                        <td>PKR <?php echo number_format($trip['budget'] - $total_expenses, 2); ?></td>
                    </tr>
                </tbody>
            </table>
            <?php endif; ?>
            
            <div class="footer">
                <p>Generated by Local Trip Organizer</p>
                <p>Developed by Mahnoor | Student ID: BC190404860</p>
                <p>Contact: Bc190404860@vu.edu.pk</p>
                <p>Generated on: <?php echo date('F d, Y \a\t g:i A'); ?></p>
            </div>
            
            <script>
                // Auto-print when opened in new window
                if (window.location.search.includes('autoprint=1')) {
                    window.onload = function() {
                        setTimeout(function() {
                            window.print();
                        }, 500);
                    };
                }
            </script>
        </body>
        </html>
        <?php
        exit;
    }
}
?>
