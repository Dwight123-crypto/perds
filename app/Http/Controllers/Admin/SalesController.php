<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sales;
use Illuminate\Http\Request;
use DB;

class SalesController extends Controller
{
    public function __construct()
    {
        DB::statement("SET SQL_MODE=''"); // set the strict to false
    }
    public function __invoke()
    {
        // $salesDataByMonth = Sales::select(
        //     DB::raw('DATE_FORMAT(date_sale, "%b %Y") as month_year'),
        //     DB::raw('SUM(amount) as total_sales')
        //     )
        //     ->groupBy('month_year')
        //     ->orderBy(DB::raw('MIN(date_sale)'), 'asc')
        //     ->get();

        return view('admin.sales.index', [
            'sales' => Sales::select('amount', 'date_sale')->orderBy('date_sale', 'asc')->get()
            // 'months' => $salesDataByMonth->pluck('month_year'),
            // 'salesValues' => $salesDataByMonth->pluck('total_sales'),
        ]);
    }

}
