<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credit Note Receipt</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; margin: 0; padding: 0; height: 100%; display: flex; flex-direction: column; justify-content: flex-start; }
        .container { width: 80%; margin: 0 auto; text-align: center; }

        h2 { margin-bottom: 5px; }

        .details { text-align: left; margin-top: 20px; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid black; padding: 8px; text-align: left; }

        .footer { margin-top: 20px; font-size: 12px; }

        /* Company details positioning */
        .company-details {
            display: flex;
            justify-content: center; /* Center horizontally */
            align-items: center;     /* Center vertically */
            margin-top: 50px;        /* Space from the top */
            margin-bottom: 20px;     /* Space between company and the content */
            flex-direction: column;  /* Make the content stack vertically */
        }

        .company-details .left {
            text-align: left;
        }

        .company-details h1 {
            font-size: 36px;
            color: #2c3e50;
            margin: 0;
            font-weight: bold;
            text-align: center;
            flex: 1;
        }

        .company-details p {
            font-size: 16px;
            color: #34495e;
            margin: 5px 0;
            text-align: center;
        }

        .company-details .logo {
            max-width: 60px; /* Fixed size for the logo */
            height: auto;
            margin-bottom: 15px; /* Add space between logo and the rest of the details */
        }
    </style>
</head>
<body>
    <!-- Logo moved to the top -->
    <div class="company-details">
        <div>
            <img src="{{ asset('storage/' . $merchant->merchant_logo) }}" alt="Merchant Logo" class="logo">
        </div>
        <div>
            <p><strong>{{ $merchant->name }}</strong></p>
            <p><strong>{{ $merchant->phone_number }}</strong> </p>
            <p><strong>{{ $merchant->address }}</strong></p>
        </div>
    </div>

    <div class="container">
        <h3 style="text-align: right;">Credit Note</h3>
        <hr style="border: 1px solid black;">
        <p style="text-align: right;"><strong>Date:</strong> {{ \Carbon\Carbon::parse($creditNote->transaction_date)->format('d M Y') }}</p>
        <hr style="border: 1px solid black;">
        <p style="text-align: left;"><strong>M/s:</strong> {{ $creditNote->customer_name }}</p>

        <p style="text-align:left;"><strong>Transaction ID:</strong> {{ $creditNote->transaction_id }}</p>
        <hr style="border: 1px solid black;">
        

        <div class="details">

            <h2>
                Credit Note Details
            </h2>
            <hr style="border: 1px solid black;">

            <table style="width: 100%; border: none; border-collapse: collapse;">
                <tr>
                    <th style="border: none; padding: 8px; text-align: left;">Description</th>
                    <th style="border: none; padding: 8px; text-align: left;">Amount (RM)</th>
                </tr>
                <tr>
                    <td style="border: none; padding: 8px; text-align: left;">{{ $creditNote->remarks }}</td>
                    <td style="border: none; padding: 8px; text-align: left;">{{ number_format($creditNote->amount, 2) }}</td>
                </tr>
            </table>

            <hr style="border: 1px solid black;">
        </div>

        <div class="footer" style="display: flex; justify-content: space-between; margin-top: 100px; font-size: 12px; padding-top: 20px;">
            <div style="text-align: left;">
                <hr style="border: 1px solid black; width: 150px; margin: 0;">    
                <p>Received By</p>
                
            </div>
            <div style="text-align: right;">
                <hr style="border: 1px solid black; width: 150px; margin: 0;">
                <p>Verified By</p>

            </div>
        </div>

    </div>
</body>
</html>
