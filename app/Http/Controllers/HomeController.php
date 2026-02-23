<?php

namespace App\Http\Controllers;

use App\Models\invoice;
use IcehouseVentures\LaravelChartjs\Facades\Chartjs;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {


        $all = invoice::count();

        if ($all != 0) {
            $paid = (invoice::where('status_value', 1)->count() / $all) * 100;
            $unpaid = (invoice::where('status_value', 2)->count() / $all) * 100;
            $partial = (invoice::where('status_value', 3)->count() / $all) * 100;

            $chart = Chartjs::build()
                ->name('barChartTest')
                ->type('bar')
                ->size(['width' => 400, 'height' => 200])
                ->labels(['غير مدفوعة', 'مدفوعة', 'مدفوعة جزئياً'])
                ->datasets([
                    [
                        "label" => "نسبة الفواتير",
                        'backgroundColor' => ['#ec524b', '#4CAF50', '#ffcc00'],
                        'data' => [round($unpaid, 2), round($paid, 2), round($partial, 2)],
                    ],
                ])
                ->options([
                    "scales" => [
                        "y" => [
                            "beginAtZero" => true,
                        ],
                    ],
                ]);

            $chart2 = Chartjs::build()
                ->name('doughnut')
                ->type('doughnut')
                ->size(['width' => 400, 'height' => 200])
                ->labels(['غير مدفوعة', 'مدفوعة', 'مدفوعة جزئياً'])
                ->datasets([
                    [
                        'backgroundColor' => ['#ec524b', '#4CAF50', '#ffcc00'],
                        'hoverBackgroundColor' => ['#ec524b', '#4CAF50', '#ffcc00'],
                        'data' => [round($unpaid, 2), round($paid, 2), round($partial, 2)]
                    ]
                ])
                ->options([]);


            return view('index', compact("chart", "chart2"));
        } else {
            return view('index');

        }


    }
}
