<!-- <!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>{{ $event->title }} Ticket</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    
    body {
      font-family: 'Inter', sans-serif;
      margin: 0;
      padding: 0;
      background: #f4f5f7;
      color: #333;
      height: auto;
    }
    
    .container {
      max-width: 100%;
      margin: 30px auto;
      height: 700px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      overflow: hidden;
    }
    
    .ticket-container {
      display: flex;
       width: 100%;
      flex-direction: row;
    }
    
    .left-section {
      width: 30%;
      background: linear-gradient(135deg, #4338ca, #3b82f6);
      color: #fff;
      padding: 25px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }
    
    .logo {
      margin-bottom: 20px;
    }
    
    .logo img {
      max-height: 50px;
    }
    
    .event-title {
      text-align: center;
      margin: 10px 0;
      font-size: 24px;
      font-weight: 700;
      color: #333;
    }
    
    .event-date {
      text-align: center;
      margin: 5px 0;
      font-size: 14px;
      opacity: 0.9;
      color: #333;
    }
    
    .qr-code {
      margin-top: 20px;
      text-align: center;
    }
    
    .qr-code img {
      border: 2px solid #ccc;
      padding: 8px;
      border-radius: 8px;
      background: white;
      width: 150px;
      height: 150px;
    }
    
    .right-section {
      width: 500px;
      padding: 25px;
    }
    
    .info-container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }
    
    .details {
      flex: 1;
      min-width: 200px;
    }
    
    .details h3 {
      display: flex;
      align-items: center;
      font-size: 16px;
      color: #4338ca;
      margin-bottom: 12px;
      padding-bottom: 5px;
      border-bottom: 1px solid #e5e7eb;
    }
    
    .details h3 svg {
      margin-right: 8px;
    }
    
    .details p {
      margin: 6px 0;
      font-size: 14px;
      color: #4b5563;
    }
    
    .details p strong {
      display: inline-block;
      width: 90px;
      color: #1f2937;
    }
    
    .check-in-code {
      background: #f0f5ff;
      border: 1px dashed #3b82f6;
      border-radius: 8px;
      padding: 12px;
      margin: 20px 0;
      text-align: center;
      font-size: 18px;
      font-weight: 600;
      letter-spacing: 1px;
      color: #3b82f6;
    }
    
    .footer {
      text-align: center;
      font-size: 12px;
      color: #6b7280;
      padding: 12px;
      background: #f9fafb;
      border-top: 1px solid #e5e7eb;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="ticket-container">
      <div class="left-section"> -->
        <!-- <div class="logo">
          <img src="{{ public_path('images/logo.png') }}" alt="Logo">
        </div> -->
        
       <!--  <h2 class="event-title">{{ $event->title }}</h2>
        <p class="event-date">{{ date('F j, Y', strtotime($event->start_date)) }}</p>
        
        <div class="qr-code">
          @php
          $qrCodePath = public_path($qrCodeUrl);
          $qrCodeData = base64_encode(file_get_contents($qrCodePath));
          @endphp
          <img src="data:image/svg+xml;base64,{{ $qrCodeData }}" alt="QR Code">
        </div>
      </div> -->
      
     <!--  <div class="right-section">
        <div class="info-container">
          <div class="details">
            <h3>
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              Event Information
            </h3>
            <p><strong>Venue:</strong> {{ $event->venue }}</p>
            <p><strong>Start:</strong> {{ date('F j, Y g:i A', strtotime($event->start_date)) }}</p>
            <p><strong>End:</strong> {{ date('F j, Y g:i A', strtotime($event->end_date)) }}</p>
          </div>
          
          <div class="details">
            <h3>
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
              Ticket Information
            </h3>
            <p><strong>Ticket Type:</strong> {{ $ticket->name }}</p>
            <p><strong>Attendee:</strong> {{ $user->name }}</p>
          </div>
        </div>
        
        <div class="check-in-code">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 8px;"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
          Check-in Code: {{ $attendee->check_in_code }}
        </div>
        
        <p style="text-align: center; font-size: 14px; color: #4b5563;">Please present this ticket with QR code at the event entrance for quick check-in</p>
      </div>
    </div>
    
    <div class="footer">
      <p>This ticket was generated on {{ date('F j, Y') }} • © {{ date('Y') }} Coders Clutch. All rights reserved.</p>
    </div>
  </div>
</body>
</html> -->

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>{{ $event->title }} Ticket</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    html{
/*        height: 200px;*/
    }
    body {
      font-family: 'Inter', sans-serif;
      margin: 0;
      padding: 0;
      background: #f4f5f7;
      color: #333;
/*      width: 80%;*/
      max-height: 200px;
      box-sizing: border-box;

    }
    
    .container {
      max-width: 80%;
      margin: 50px auto;
      height: auto;
      background: #fff;
      border: 1px dashed #000;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
/*      overflow: hidden;*/
    }
    
    .ticket-container {
/*      display: flex;*/
/*       width: 100%;*/
/*      flex-direction: row;*/
    }
    
    .left-section {
/*      width: 40%;*/
      background: linear-gradient(135deg, #4338ca, #3b82f6);
      color: #fff;
      padding: 25px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }
    
    .logo {
      margin-bottom: 20px;
    }
    
    .logo img {
      max-height: 50px;
    }
    
    .event-title {
      text-align: center;
      margin: 10px 0;
      font-size: 24px;
      font-weight: 700;
      color: #3b82f6;
    }
    
    .event-date {
      text-align: center;
      margin: 5px 0;
      font-size: 14px;
      opacity: 0.9;
      color: #333;
    }
    
    .qr-code {
      margin-top: 20px;
      text-align: center;
    }
    
    .qr-code img {
/*      border: 2px solid #ccc;*/
      padding: 8px;
      border-radius: 8px;
/*      background: white;*/
      width: 200px;
      height: 200px;
      background: #f0f5ff;
      border: 1px dashed #3b82f6;
    }
    
    .right-section {
/*      width: 60%;*/
      padding: 25px;
    }
    
    .info-container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }
    
    .details {
      flex: 1;
      min-width: 200px;
    }
    
    .details h3 {
      display: flex;
      align-items: center;
      font-size: 16px;
      color: #4338ca;
      margin-bottom: 12px;
      padding-bottom: 5px;
      border-bottom: 1px solid #e5e7eb;
    }
    
    .details h3 svg {
      margin-right: 8px;
    }
    
    .details p {
      margin: 6px 0;
      font-size: 14px;
      color: #4b5563;
    }
    
    .details p strong {
      display: inline-block;
      width: 90px;
      color: #1f2937;
    }
    
    .check-in-code {
      background: #f0f5ff;
      border: 1px dashed #3b82f6;
      border-radius: 8px;
      padding: 12px;
      margin: 20px 0;
      text-align: center;
      font-size: 18px;
      font-weight: 600;
      letter-spacing: 1px;
      color: #3b82f6;
    }
    
    .footer {
      text-align: center;
      font-size: 12px;
      color: #6b7280;
      padding: 12px;
      background: #f9fafb;
      border-top: 1px solid #e5e7eb;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="ticket-container">
      <div class="left-section" style="text-align: center;">
        <!-- <div class="logo">
          <img src="{{ public_path('images/logo.png') }}" alt="Logo">
        </div> -->
        
        <h2 class="event-title">{{ $event->title }}</h2>
        <p class="event-date">From {{ date('F j, Y', strtotime($event->start_date)) }} To {{ date('F j, Y', strtotime($event->end_date)) }}</p>
        
        <div class="qr-code">
          @php
          $qrCodePath = public_path($qrCodeUrl);
          $qrCodeData = base64_encode(file_get_contents($qrCodePath));
          @endphp
          <img src="data:image/svg+xml;base64,{{ $qrCodeData }}" alt="QR Code">
        </div>
      </div>
      
      <div class="right-section">
        <div class="info-container">
          <div class="details">
            <h3>
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              Event Information
            </h3>
            <p><strong>Venue:</strong> {{ $event->venue }}</p>
            <p><strong>Start:</strong> {{ date('F j, Y g:i A', strtotime($event->start_date)) }}</p>
            <p><strong>End:</strong> {{ date('F j, Y g:i A', strtotime($event->end_date)) }}</p>
          </div>
          
          <div class="details">
            <h3>
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
              Ticket Information
            </h3>
            <p><strong>Ticket Type:</strong> {{ $ticket->name }}</p>
            <p><strong>Attendee:</strong> {{ $user->name }}</p>
          </div>
        </div>
        
        <div class="check-in-code">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 8px;"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
          Check-in Code: {{ $attendee->check_in_code }}
        </div>
        
        <p style="text-align: center; font-size: 14px; color: #4b5563;">Please present this ticket with QR code at the event entrance for quick check-in</p>
      </div>
    </div>
    
    <div class="footer">
      <p>This ticket was generated on {{ date('F j, Y') }} &copy; {{ date('Y') }} Coders Clutch. All rights reserved.</p>
    </div>
  </div>
</body>
</html>

