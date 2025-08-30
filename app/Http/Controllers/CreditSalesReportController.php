<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use Barryvdh\Snappy\Facades\SnappyPdf;


class CreditSalesReportController extends Controller
{
    public function showReportForm()
    {
        // Get the merchant ID
        $merchantId = auth()->id();

        // Get distinct customer names based on the logged-in merchant's ID
        $customers = DB::table('credit_sales_headers')
                        ->where('merchant_id', $merchantId) // Filter by merchant ID
                        ->distinct()
                        ->pluck('customer_name');  // Get unique customer names for the logged-in merchant

        // Pass customers to the view
        return view('merchants.reportgeneration.creditreport-form', compact('customers'));


    }

    

    public function generateReport(Request $request)
    {
        // Get the merchant ID and customer name from the form
        $merchantId = auth()->id();
        $customerName = $request->input('customer_name');  // Get the selected customer name

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $reportType = $request->input('report_type');

        $query = DB::table('credit_sales_headers')
                    ->leftJoin('credit_sales_details', 'credit_sales_headers.credit_sales_id', '=', 'credit_sales_details.credit_sales_id')
                    ->leftJoin('merchants', 'credit_sales_headers.merchant_id', '=', 'merchants.id')
                    ->where('credit_sales_headers.merchant_id', $merchantId)
                    ->whereBetween('credit_sales_headers.credit_transaction_date_time', [$startDate, $endDate]);

        // If a customer name is selected, filter the report by customer
        if ($customerName) {
            $query->where('credit_sales_headers.customer_name', $customerName);
        }

        // Handle summary and detailed report as before
        if ($reportType === 'summary') {
            $reportData = $query->select(
                'credit_sales_headers.credit_transaction_date_time',
                'credit_sales_headers.credit_sales_id',
                'credit_sales_headers.total_amount',
                'credit_sales_headers.customer_name',
                DB::raw('COUNT(credit_sales_details.product_name) as items_bought'),
                'merchants.name as merchant_name',
                'merchants.address as merchant_address',
                'merchants.phone_number as merchant_phone_number'
            )
            ->groupBy('credit_sales_headers.credit_transaction_date_time', 'credit_sales_headers.credit_sales_id', 'credit_sales_headers.total_amount')
            ->orderBy('credit_sales_headers.credit_transaction_date_time', 'asc')
            ->get();

            $view = 'sales.reports.creditsummary'; // View for summary report
        } elseif ($reportType === 'detailed') {
            $reportData = $query->select(
                'credit_sales_headers.credit_transaction_date_time',
                'credit_sales_headers.credit_sales_id',
                'credit_sales_details.total_price',
                'credit_sales_details.barcode',
                'credit_sales_details.product_name',
                'credit_sales_details.product_quantity',
                'credit_sales_headers.customer_name'
            )
            ->orderBy('credit_sales_headers.credit_transaction_date_time', 'asc')
            ->get();

            $view = 'sales.reports.creditdetailed'; // View for detailed report
        } else {
            return back()->with('error', 'Invalid report type selected.');
        }

        // Fetch daily totals and merchant details as before
        $dailyTotals = DB::table('credit_sales_headers')
                        ->selectRaw('DATE(credit_transaction_date_time) as date, SUM(total_amount) as daily_total')
                        ->where('merchant_id', $merchantId)
                        ->whereBetween('credit_transaction_date_time', [$startDate, $endDate])
                        ->groupBy(DB::raw('DATE(credit_transaction_date_time)'))
                        ->get();

        $merchant = DB::table('merchants')->where('id', $merchantId)->first();

        // Generate and download the PDF as before
        $pdf = SnappyPdf::loadView($view, [
            'reportType' => $reportType,
            'reportData' => $reportData,
            'dailyTotals' => $dailyTotals,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'merchant' => $merchant,
            'customerName' => $customerName // Add this line
        ]);

        return $pdf->download("Credit_Sales_Report_{$reportType}_{$startDate}_to_{$endDate}.pdf");
    }



}


