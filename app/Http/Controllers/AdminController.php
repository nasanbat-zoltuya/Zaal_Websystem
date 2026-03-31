<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Hall;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // ===== STATS =====
        $totalBookings  = Booking::count();
        $totalUsers     = User::where('is_admin', false)->count();
        $totalHalls     = Hall::count();
        $monthlyRevenue = Booking::where('status', 'confirmed')
            ->whereMonth('date', now()->month)
            ->sum('total_price');

        // ===== ӨНӨӨДРИЙН ЗАХИАЛГА =====
        $todayBookings = Booking::with('user')
            ->where('date', today())
            ->orderBy('time_slot')
            ->get();

        // ===== БҮГД ЗАХИАЛГА =====
        $allBookings = Booking::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        // ===== ЦУЦЛАГДСАН =====
        $cancelledBookings = Booking::with('user')
            ->where('status', 'cancelled')
            ->orderBy('updated_at', 'desc')
            ->get();

        // ===== REPORT — сүүлийн 7 хоногийн захиалга өдрөөр =====
        $reportData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $label = now()->subDays($i)->format('m/d');
            $reportData[] = [
                'date'      => $label,
                'total'     => Booking::where('date', $date)->count(),
                'confirmed' => Booking::where('date', $date)->where('status', 'confirmed')->count(),
                'cancelled' => Booking::where('date', $date)->where('status', 'cancelled')->count(),
                'revenue'   => Booking::where('date', $date)->where('status', 'confirmed')->sum('total_price'),
            ];
        }

        // ===== ТАНХИМААР ТАЙЛАН =====
        $hallReport = [];
        foreach (['Hall A', 'Hall B', 'Hall C'] as $hall) {
            $hallReport[] = [
                'name'     => $hall,
                'total'    => Booking::where('hall', $hall)->count(),
                'revenue'  => Booking::where('hall', $hall)->where('status', 'confirmed')->sum('total_price'),
            ];
        }

        $halls = Hall::all();

        return view('admin', compact(
            'totalBookings', 'totalUsers', 'totalHalls', 'monthlyRevenue',
            'todayBookings', 'allBookings', 'cancelledBookings',
            'reportData', 'hallReport', 'halls'
        ));
    }

    public function createHall()
    {
        return view('halls.create');
    }

    public function storeHall(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
            'sport'    => 'required|string|max:100',
            'price'    => 'required|numeric|min:1',
            'status'   => 'required|in:active,inactive',
        ]);

        Hall::create($request->all());

        return redirect('/admin')->with('success', '✅ Танхим амжилттай нэмэгдлээ!');
    }

    public function confirmBooking($id)
    {
        Booking::findOrFail($id)->update(['status' => 'confirmed']);
        return back()->with('success', '✅ Захиалга баталгаажлаа.');
    }

    public function cancelBooking($id)
    {
        Booking::findOrFail($id)->update(['status' => 'cancelled']);
        return back()->with('success', 'Захиалга цуцлагдлаа.');
    }
}