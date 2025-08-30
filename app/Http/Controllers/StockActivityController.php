<?php

namespace App\Http\Controllers;

use App\Models\StockActivity;

class StockActivityController extends Controller
{
    public function index()
    {
        // Fetch all stock activities for the logged-in merchant
        $stockActivities = StockActivity::where('merchant_id', auth()->id())->get();

        // Return the view with stock activities
        return view('merchants.stock.activities', compact('stockActivities'));
    }

    public function showStockActivities()
    {
        // Fetch stock activities along with related stock entry and product details
        $activities = StockActivity::with(['stockEntry', 'stockEntry.product'])
                                ->where('merchant_id', auth()->id()) // Ensure you are fetching activities for the logged-in merchant
                                ->get();

        return view('merchants.stock.activities', compact('activities')); // Pass activities to the view
    }

}
