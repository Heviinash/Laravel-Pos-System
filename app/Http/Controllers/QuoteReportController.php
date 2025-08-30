<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuoteHeader;
use App\Models\QuoteDetail;
use App\Models\Customer; // Add the Customer model
use Barryvdh\Snappy\Facades\SnappyPdf;

class QuoteReportController extends Controller
{
    // Show the Report Filter Form
    public function index()
    {
        $merchantId = auth()->id();

        // Fetch customers available in both QuoteHeader and Customer tables
        $customers = Customer::where('merchant_id', $merchantId)
            ->whereIn('customer_code', function ($query) use ($merchantId) {
                $query->select('quote_cust_code')
                    ->from('quote_headers')
                    ->where('merchant_id', $merchantId);
            })
            ->get(['customer_name', 'customer_code']); // Select only the necessary fields

        return view('merchants.quotereport.index', compact('customers'));
    }

    // Generate the PDF Report
    public function generateReport(Request $request)
    {
        // Validate user inputs
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'quote_status' => 'required|in:all,open,close',
            'report_type' => 'required|in:summary,detailed',
            'customer_code' => 'nullable|string', // Allow customer code to be nullable
        ]);

        // Fetch data based on filters
        $merchantId = auth()->id();
        $query = QuoteHeader::where('merchant_id', $merchantId)
            ->whereBetween('quote_date', [$request->start_date, $request->end_date]);

        if ($request->quote_status !== 'all') {
            $query->where('quote_status', $request->quote_status == 'open' ? 'A' : 'C');
        }

        if (!empty($request->customer_code)) {
            $query->where('quote_cust_code', $request->customer_code);
        }

        $quotes = $query->get();

        // Prepare data for summary or detailed report
        $data = [];
        if ($request->report_type === 'summary') {
            $data = $quotes->map(function ($quote) {
                return [
                    'quote_cust_name' => $quote->quote_cust_name,
                    'quote_id' => $quote->quote_id,
                    'quote_date' => $quote->quote_date,
                    'quote_grand_total' => $quote->quote_grand_total,
                    'item_count' => QuoteDetail::where('quote_id', $quote->quote_id)->count(),
                ];
            });
        } elseif ($request->report_type === 'detailed') {
            $data = $quotes->map(function ($quote) {
                $details = QuoteDetail::where('quote_id', $quote->quote_id)->get();
                return [
                    'quote_cust_name' => $quote->quote_cust_name,
                    'quote_id' => $quote->quote_id,
                    'quote_date' => $quote->quote_date,
                    'quote_grand_total' => $quote->quote_grand_total,
                    'products' => $details->map(function ($detail) {
                        return [
                            'product_name' => $detail->product_name,
                            'product_quantity' => $detail->product_quantity,
                            'product_code' => $detail->product_code,
                        ];
                    }),
                ];
            });
        }

        // Generate the PDF
        $view = $request->report_type === 'summary' 
            ? 'sales.reports.quote_summary' 
            : 'sales.reports.quote_detailed';

        $pdf = SnappyPdf::loadView($view, ['data' => $data, 'request' => $request]);

        // Download the PDF
        return $pdf->download('quote_report_' . now()->format('Ymd_His') . '.pdf');
    }
}
