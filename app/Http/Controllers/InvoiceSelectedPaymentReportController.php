<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CreditSalesHeader;
use App\Models\CreditPayment;

use App\Models\Merchant;

use Barryvdh\Snappy\Facades\SnappyPdf; // Import Snappy

class InvoiceSelectedPaymentReportController extends Controller
{
    public function index()
    {
        $merchantId = auth()->id(); // Get the logged-in merchant ID

        // Fetch data from credit_sales_header and credit_payments
        $creditSalesHeaders = CreditSalesHeader::where('merchant_id', $merchantId)->get();
        $creditPayments = CreditPayment::where('merchant_id', $merchantId)->get();

        // Prepare the data for the table
        $invoices = $creditSalesHeaders->map(function ($creditSales) use ($creditPayments) {
            $paymentAmount = $creditPayments
                ->where('credit_sales_id', $creditSales->credit_sales_id)
                ->sum('payment_amount'); // Sum up payment amounts for this credit_sales_id

            return [
                'invoice_date' => $creditSales->credit_transaction_date_time,
                'invoice_no' => $creditSales->credit_sales_id,
                'invoice_amount' => $creditSales->total_amount,
                'payment_amount' => ($creditSales->total_amount - $creditSales->outstanding_amount) + $paymentAmount,
                'date_payment' => $creditSales->updated_at,
                'term' => $creditSales->due_date_term,
            ];
        });

        return view('merchants.invoiceselectedpaymentreport.index', compact('invoices'));
    }

    

    public function generatePDF()
    {
        $merchantId = auth()->id(); // Get the logged-in merchant ID


        $merchant = Merchant::find($merchantId); // Adjust the model name if it's different

        // Fetch data from credit_sales_header and credit_payments
        $creditSalesHeaders = CreditSalesHeader::where('merchant_id', $merchantId)->get();
        $creditPayments = CreditPayment::where('merchant_id', $merchantId)->get();

        // Prepare the data for the PDF
        $invoices = $creditSalesHeaders->map(function ($creditSales) use ($creditPayments) {
            $paymentAmount = $creditPayments
                ->where('credit_sales_id', $creditSales->credit_sales_id)
                ->sum('payment_amount'); // Sum up payment amounts for this credit_sales_id

            return [
                'invoice_date' => $creditSales->credit_transaction_date_time,
                'invoice_no' => $creditSales->credit_sales_id,
                'invoice_amount' => $creditSales->total_amount,
                'payment_amount' => ($creditSales->total_amount - $creditSales->outstanding_amount) + $paymentAmount,
                'date_payment' => $creditSales->updated_at,
                'term' => $creditSales->due_date_term,
            ];
        });

        // Generate PDF

        $pdf = SnappyPdf::loadView('merchants.invoiceselectedpaymentreport.pdf', compact('invoices', 'merchant'));

        // Return the PDF for download
        return $pdf->download('Invoice_Selected_Payment_Report_' . date('Y-m-d') . '.pdf');

    }





}
