<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LeadNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Lead $lead;

    /**
     * Create a new message instance.
     */
    public function __construct(Lead $lead)
    {
        $this->lead = $lead;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('New Consultation Lead Received - ' . $this->lead->full_name)
                    ->html($this->renderHtmlContent());
    }

    protected function renderHtmlContent(): string
    {
        $formattedDate = $this->lead->preferred_date ? \Carbon\Carbon::parse($this->lead->preferred_date)->format('D, M j, Y') : 'Not Specified';
        $formattedTime = $this->lead->preferred_time ? \Carbon\Carbon::parse($this->lead->preferred_time)->format('g:i A') : 'Not Specified';
        $createdTime = \Carbon\Carbon::parse($this->lead->created_at)->format('D, M j, Y \a\t g:i A');

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Lead Notification</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #1e293b; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid #e2e8f0; }
        .header { background-color: #0f4c81; color: #ffffff; padding: 24px 30px; text-align: center; }
        .header h1 { margin: 0; font-size: 22px; font-weight: 600; letter-spacing: 0.5px; }
        .header p { margin: 6px 0 0 0; font-size: 14px; opacity: 0.9; }
        .content { padding: 30px; }
        .table-info { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-info th, .table-info td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #edf2f7; font-size: 14px; }
        .table-info th { background-color: #f8fafc; color: #475569; font-weight: 600; width: 35%; }
        .table-info td { color: #0f172a; }
        .message-box { background-color: #f8fafc; border-left: 4px solid #0f4c81; padding: 15px; margin-top: 20px; border-radius: 0 4px 4px 0; font-size: 14px; line-height: 1.6; color: #334155; }
        .footer { background-color: #f8fafc; padding: 16px 30px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #e2e8f0; }
        .highlight { font-weight: 600; color: #0f4c81; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Studio Dentale</h1>
            <p>New Patient Consultation Enquiry</p>
        </div>
        <div class="content">
            <p style="font-size: 15px; margin-top: 0;">A new appointment consultation request has been submitted through the website:</p>
            <table class="table-info">
                <tr>
                    <th>Patient Name</th>
                    <td class="highlight">{$this->lead->full_name}</td>
                </tr>
                <tr>
                    <th>Email Address</th>
                    <td><a href="mailto:{$this->lead->email}" style="color: #0f4c81;">{$this->lead->email}</a></td>
                </tr>
                <tr>
                    <th>Phone Number</th>
                    <td><a href="tel:{$this->lead->phone}" style="color: #0f4c81;">{$this->lead->phone}</a></td>
                </tr>
                <tr>
                    <th>Service Required</th>
                    <td>{$this->lead->service}</td>
                </tr>
                <tr>
                    <th>Mode of Service</th>
                    <td>{$this->lead->mode}</td>
                </tr>
                <tr>
                    <th>Preferred Date</th>
                    <td><strong>{$formattedDate}</strong></td>
                </tr>
                <tr>
                    <th>Preferred Time</th>
                    <td><strong>{$formattedTime}</strong></td>
                </tr>
                <tr>
                    <th>Source Page</th>
                    <td>{$this->lead->source_page}</td>
                </tr>
                <tr>
                    <th>Submitted On</th>
                    <td>{$createdTime}</td>
                </tr>
            </table>

            <div class="message-box">
                <strong>Patient Message / Additional Details:</strong><br>
                <p style="margin: 8px 0 0 0; white-space: pre-line;">{$this->lead->message}</p>
            </div>
        </div>
        <div class="footer">
            &copy; Studio Dentale. Automated Lead Notification System.
        </div>
    </div>
</body>
</html>
HTML;
    }
}
