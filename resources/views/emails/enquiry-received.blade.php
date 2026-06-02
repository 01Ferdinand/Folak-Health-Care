<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #10b981, #2563eb);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background: #f9fafb;
            padding: 30px;
            border-radius: 0 0 8px 8px;
        }
        .info-row {
            margin-bottom: 15px;
            padding: 15px;
            background: white;
            border-left: 4px solid #10b981;
            border-radius: 4px;
        }
        .label {
            font-weight: bold;
            color: #059669;
            display: block;
            margin-bottom: 5px;
        }
        .message-box {
            background: white;
            padding: 20px;
            border-radius: 4px;
            margin-top: 15px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>New Enquiry Received</h1>
            <p>Folak Healthcare</p>
        </div>
        
        <div class="content">
            <p>You have received a new enquiry through the website contact form.</p>
            
            <div class="info-row">
                <span class="label">Name:</span>
                {{ $enquiry->name }}
            </div>
            
            <div class="info-row">
                <span class="label">Email:</span>
                <a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a>
            </div>
            
            <div class="info-row">
                <span class="label">Phone:</span>
                <a href="tel:{{ $enquiry->phone }}">{{ $enquiry->phone }}</a>
            </div>
            
            <div class="info-row">
                <span class="label">Program of Interest:</span>
                {{ $enquiry->program_of_interest }}
            </div>
            
            <div class="info-row">
                <span class="label">Submission Date:</span>
                {{ $enquiry->created_at->format('F j, Y g:i A') }}
            </div>
            
            <div class="message-box">
                <span class="label">Message:</span>
                <p>{{ $enquiry->message }}</p>
            </div>
            
            <p style="margin-top: 30px;">
                <a href="{{ url('/admin/enquiries') }}" 
                   style="display: inline-block; padding: 12px 24px; background: #10b981; color: white; text-decoration: none; border-radius: 6px;">
                    View in Admin Dashboard
                </a>
            </p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} Folak Healthcare. All rights reserved.</p>
            <p>This is an automated notification from your website contact form.</p>
        </div>
    </div>
</body>
</html>
