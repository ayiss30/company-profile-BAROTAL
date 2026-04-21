<?php
namespace App\Http\Controllers;
// In your controller method (e.g., DashboardController)
use App\Models\Kerja;
use App\Models\Magang;
use App\Models\Prakerin;
use App\Models\Portofolio;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
public function index()
{
    $dataKerja = Kerja::count();
    $dataMagang = Magang::count();
    $dataPrakerin = Prakerin::count();
    $portofolios = Portofolio::count();
    // ... get counts for prakerin and portfolio
    $recentdataKerja = Kerja::orderBy('created_at', 'desc')->take(5)->get();
    $recentdataMagang = Magang::orderBy('created_at', 'desc')->take(5)->get();
    $recentdataPrakerin = Prakerin::orderBy('created_at', 'desc')->take(5)->get();
    $recentportofolios = Portofolio::orderBy('created_at', 'desc')->take(5)->get();
    return view('dashboard', compact('dataKerja', 'dataMagang', 'dataPrakerin', 'portofolios','recentdataKerja','recentdataMagang','recentdataPrakerin','recentportofolios'));

}
}