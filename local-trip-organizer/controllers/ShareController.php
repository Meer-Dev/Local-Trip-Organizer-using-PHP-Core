<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/pdf_generator.php';
require_once __DIR__ . '/../models/Trip.php';
require_once __DIR__ . '/../models/Itinerary.php';
require_once __DIR__ . '/../models/Expense.php';

/**
 * Share Controller
 * Handles trip sharing via PDF and email
 */
class ShareController {
    private $tripModel;
    private $itineraryModel;
    private $expenseModel;
    
    public function __construct() {
        $this->tripModel = new Trip();
        $this->itineraryModel = new Itinerary();
        $this->expenseModel = new Expense();
    }
    
    /**
     * Generate and download PDF
     */
    public function downloadPDF() {
        requireLogin();
        
        $trip_id = intval($_GET['trip_id'] ?? 0);
        
        if (!$trip_id || !$this->tripModel->isOwner($trip_id, $_SESSION['user_id'])) {
            setFlash('error', 'Trip not found or access denied');
            redirect('index.php?page=dashboard');
        }
        
        $trip = $this->tripModel->getTripById($trip_id);
        $itinerary = $this->itineraryModel->getGroupedByDays($trip_id);
        $expenses = $this->expenseModel->getTripExpenses($trip_id);
        $total_expenses = $this->expenseModel->getTotal($trip_id);
        
        TripPDFGenerator::generateTripPDF($trip, $itinerary, $expenses, $total_expenses);
    }
    
    /**
     * Share trip via email
     */
    public function shareViaEmail() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            return;
        }
        
        $trip_id = intval($_POST['trip_id'] ?? 0);
        $recipient_email = sanitize($_POST['email'] ?? '');
        $message = sanitize($_POST['message'] ?? '');
        
        if (!$trip_id || !$this->tripModel->isOwner($trip_id, $_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }
        
        if (!isValidEmail($recipient_email)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email address']);
            return;
        }
        
        $trip = $this->tripModel->getTripById($trip_id);
        
        // Prepare email
        $subject = $_SESSION['user_name'] . ' shared a trip with you: ' . $trip['title'];
        $trip_url = APP_URL . '/index.php?page=view_shared_trip&id=' . $trip_id;
        
        $email_body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #667eea; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f8f9fa; }
                .trip-info { background: white; padding: 15px; margin: 15px 0; border-left: 4px solid #667eea; }
                .button { display: inline-block; padding: 12px 24px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin: 15px 0; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Trip Invitation</h2>
                </div>
                <div class='content'>
                    <p>Hello!</p>
                    <p><strong>" . htmlspecialchars($_SESSION['user_name']) . "</strong> has shared a trip with you:</p>
                    
                    <div class='trip-info'>
                        <h3>" . htmlspecialchars($trip['title']) . "</h3>
                        <p><strong>Destination:</strong> " . htmlspecialchars($trip['city']) . "</p>
                        <p><strong>Dates:</strong> " . date('M d, Y', strtotime($trip['start_date'])) . " - " . date('M d, Y', strtotime($trip['end_date'])) . "</p>
                        <p><strong>Budget:</strong> PKR " . number_format($trip['budget'], 2) . "</p>
                    </div>
                    
                    " . ($message ? "<p><strong>Personal Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>" : "") . "
                    
                    <p style='text-align: center;'>
                        <a href='" . $trip_url . "' class='button'>View Trip Details</a>
                    </p>
                </div>
                <div class='footer'>
                    <p>This email was sent from Local Trip Organizer</p>
                    <p>Developed by Mahnoor | BC190404860 | Bc190404860@vu.edu.pk</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        // Send email using PHP mail function
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: " . SMTP_FROM_NAME . " <" . SMTP_FROM . ">" . "\r\n";
        
        if (mail($recipient_email, $subject, $email_body, $headers)) {
            echo json_encode(['success' => true, 'message' => 'Trip shared successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to send email. Please try again.']);
        }
    }
    
    /**
     * Get shareable link
     */
    public function getShareLink() {
        requireLogin();
        
        $trip_id = intval($_GET['trip_id'] ?? 0);
        
        if (!$trip_id || !$this->tripModel->isOwner($trip_id, $_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }
        
        $link = APP_URL . '/index.php?page=view_shared_trip&id=' . $trip_id;
        echo json_encode(['success' => true, 'link' => $link]);
    }
}
?>
