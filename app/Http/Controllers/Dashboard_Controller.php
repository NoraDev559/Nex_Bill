<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\invoices; 
use ArielMejiaDev\LarapexCharts\LarapexChart;

class Dashboard_Controller extends Controller
{
   public function index()
{
    // جلب البيانات من الموديل
    $count_all = invoices::count();
    $count_invoices1 = invoices::where('Value_Status', 1)->count();
    $count_invoices2 = invoices::where('Value_Status', 2)->count();
    $count_invoices3 = invoices::where('Value_Status', 3)->count();

    // حساب النسب المئوية
    $nspainvoices1 = $count_all > 0 ? round(($count_invoices1 / $count_all) * 100, 2) : 0;
    $nspainvoices2 = $count_all > 0 ? round(($count_invoices2 / $count_all) * 100, 2) : 0;
    $nspainvoices3 = $count_all > 0 ? round(($count_invoices3 / $count_all) * 100, 2) : 0;

    // 1. Bar Chart - تم حذف النص وتمرير المصفوفة مباشرة لحل الخطأ
    $chartjs = (new LarapexChart)->barChart()
        ->setHeight(350)
        ->setTitle('نسبة إحصائية الفواتير')
        ->addData([$nspainvoices2, $nspainvoices1, $nspainvoices3]) 
        ->setXAxis(['غير مدفوعة', 'مدفوعة', 'جزئية'])
        ->setColors(['#ec5858', '#81b214', '#ff9642']);

    // 2. Pie Chart
    $chartjs_2 = (new LarapexChart)->pieChart()
        ->setHeight(350)
        ->setTitle('توزيع حالات الفواتير')
        ->addData([$nspainvoices2, $nspainvoices1, $nspainvoices3])
        ->setLabels(['غير مدفوعة', 'مدفوعة', 'جزئية'])
        ->setColors(['#ec5858', '#81b214', '#ff9642']);

    return view('dashboard', compact('chartjs', 'chartjs_2'));
}
}