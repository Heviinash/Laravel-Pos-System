<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use Barryvdh\Snappy\Facades\SnappyPdf;

class SalesReportController extends Controller
{   

    public function showReportForm()
    {
        // You can pass any data you want to be available in the view here.
        return view('merchants.reportgeneration.report-form');
    }
    

    public function generateReport(Request $request)
{
    // Remember use this line to get the merchant id from the session
    $merchantId = auth()->id();

    $startDate = $request->input('start_date');
    $endDate = $request->input('end_date');
    $reportType = $request->input('report_type');

    if ($reportType === 'summary') 
    {
        $reportData = DB::table('sales_header')
            ->leftJoin('sales_detail', 'sales_header.sales_id', '=', 'sales_detail.sales_id')
            ->leftJoin('merchants', 'sales_header.merchant_id', '=', 'merchants.id') // 
            ->select(
                'sales_header.transaction_date_time',
                'sales_header.sales_id',
                'sales_header.grand_total',
                DB::raw('COUNT(sales_detail.product_name) as items_bought'),
                'merchants.name as merchant_name',  // Use 'name' from merchants table
                'merchants.address as merchant_address', // Use 'address' from merchants table
                'merchants.phone_number as merchant_phone_number' // Use 'address' from merchants table
            )
            ->where('sales_header.merchant_id', $merchantId)
            ->whereBetween('sales_header.transaction_date_time', [$startDate, $endDate])
            ->groupBy('sales_header.transaction_date_time', 'sales_header.sales_id', 'sales_header.grand_total')
            ->orderBy('sales_header.transaction_date_time', 'asc')
            ->get();

        $dailyTotals = DB::table('sales_header')
            ->selectRaw('DATE(transaction_date_time) as date, SUM(grand_total) as daily_total')
            ->where('merchant_id', $merchantId)
            ->whereBetween('transaction_date_time', [$startDate, $endDate])
            ->groupBy(DB::raw('DATE(transaction_date_time)'))
            ->get();

        // Fetch merchant details for the PDF
        $merchant = DB::table('merchants')->where('id', $merchantId)->first();

        $view = 'sales.reports.summary'; // View for summary report
    }
    elseif ($reportType === 'detailed') 
    {
        $reportData = DB::table('sales_header')
            ->join('sales_detail', 'sales_header.sales_id', '=', 'sales_detail.sales_id')
            ->select(
                'sales_header.transaction_date_time',
                'sales_header.sales_id',
                'sales_detail.total_price',
                'sales_detail.barcode',
                'sales_detail.product_name',
                'sales_detail.product_quantity',
                'sales_header.grand_total' // Add this if grand_total exists in sales_header
            )
            ->where('sales_header.merchant_id', $merchantId)
            ->whereBetween('sales_header.transaction_date_time', [$startDate, $endDate])
            ->orderBy('sales_header.transaction_date_time', 'asc')
            ->get();

        $dailyTotals = DB::table('sales_header')
            ->selectRaw('DATE(transaction_date_time) as date, SUM(grand_total) as daily_total')
            ->where('merchant_id', $merchantId)
            ->whereBetween('transaction_date_time', [$startDate, $endDate])
            ->groupBy(DB::raw('DATE(transaction_date_time)'))
            ->get();

        // Fetch merchant details for the PDF
        $merchant = DB::table('merchants')->where('id', $merchantId)->first();

        $view = 'sales.reports.detailed'; // View for detailed report
    }
    else 
    {
        return back()->with('error', 'Invalid report type selected.');
    }

    // Generate PDF
    $pdf = SnappyPdf::loadView($view, [
        'reportType' => $reportType,
        'reportData' => $reportData,
        'dailyTotals' => $dailyTotals,
        'startDate' => $startDate,
        'endDate' => $endDate,
        'merchant' => $merchant // Pass the entire merchant data
    ]);

    return $pdf->download("Sales_Report_{$reportType}_{$startDate}_to_{$endDate}.pdf");
}


}
