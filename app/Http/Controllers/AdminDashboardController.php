<?php


namespace App\Http\Controllers;

use App\Models\AppRating;
use App\Models\Article;
use App\Models\Claim;
use App\Models\Donasi;
use App\Models\KategoriDonasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; 


class AdminDashboardController extends Controller
{
    public function index()
    {
        $dataDonasi = Donasi::count();

        $dataDonasi = Donasi::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        $dataPengguna = User::select('role', DB::raw('COUNT(*) as total'))
            ->where('role', '!=', 'admin') // kecualikan admin
            ->groupBy('role')
            ->get();

        $dataReview = AppRating::count();
        $dataKategori = KategoriDonasi::count();
        $dataArtikel = Article::count();
        $dataClaim = Claim::count();

        return view('admin.dashboard', compact('dataDonasi', 'dataPengguna', 'dataReview', 'dataKategori', 'dataArtikel', 'dataClaim'));
    }

    public function listUser()
    {
        $users = User::all();
        return view('userList.user', compact('users'));
    }

    public function filter(Request $request)
    {
        $role = $request->query('role');

        $users = User::where('role', $role)->get();

        // Kembalikan view partial atau JSON
        return response()->json([
            'html' => view('partials.user_table_rows', compact('users'))->render()
        ]);
    }

     // Jangan lupa ini di atas controller




public function generatePdf()
{
    $data = [
        'dataReview' => AppRating::count(),
        'dataKategori' => KategoriDonasi::count(),
        'dataArtikel' => Article::count(),
        'dataClaim' => Claim::count(),
        'dataDonasi' => Donasi::select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->get(),
        'dataPengguna' => User::select('role', DB::raw('COUNT(*) as total'))->groupBy('role')->get(),
    ];

    $pdf = Pdf::loadView('admin.dashboard-pdf', $data);

    // Debug: coba simpan dulu PDF ke file lokal untuk cek error
    // $pdf->save(storage_path('app/public/laporan_dashboard.pdf'));

    return $pdf->download('laporan_dashboard.pdf');
}


}
