<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // Үнийн жагсаалт (төгрөг)
    const PRICES = [
        'Hall A' => 90000,
        'Hall B' => 80000,
        'Hall C' => 100000,
    ];

    public function create()
    {
        return view('book');
    }

    public function store(Request $request)
    {
        $request->validate([
            'hall'         => 'required|in:Hall A,Hall B,Hall C',
            'date'         => 'required|date|after_or_equal:today',
            'start_time'   => 'required|integer|min:8|max:21',
            'time_slot'    => 'required|string',
            'duration'     => 'required|integer|min:1|max:5',
            'full_name'    => 'required|string|max:100',
            'email'        => 'required|email',
            'phone'        => 'required|string|max:20',
            'participants' => 'required|integer|min:1',
            'purpose'      => 'nullable|string|max:300',
        ], [
            'hall.required'         => 'Заал сонгоно уу.',
            'date.required'         => 'Огноо оруулна уу.',
            'date.after_or_equal'   => 'Өнгөрсөн огноо сонгох боломжгүй.',
            'start_time.required'   => 'Эхлэх цаг сонгоно уу.',
            'duration.required'     => 'Хугацаа сонгоно уу.',
            'full_name.required'    => 'Нэрээ оруулна уу.',
            'email.required'        => 'И-мэйл оруулна уу.',
            'phone.required'        => 'Утасны дугаар оруулна уу.',
            'participants.required' => 'Оролцогчдын тоо оруулна уу.',
        ]);

        // Хаах цагаас давсан эсэх шалгах
        $startHour = (int) $request->start_time;
        $endHour   = $startHour + (int) $request->duration;
        if ($endHour > 22) {
            return back()->withInput()->withErrors([
                'duration' => '22:00-д хаадаг тул энэ хугацааг авах боломжгүй.'
            ]);
        }

        // Давхар захиалга шалгах
        $conflict = Booking::where('hall', $request->hall)
            ->where('date', $request->date)
            ->where('time_slot', $request->time_slot)
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($conflict) {
            return back()->withInput()->withErrors([
                'time_slot' => 'Энэ цагт тухайн заал захиалагдсан байна. Өөр цаг сонгоно уу.'
            ]);
        }

        // Үнэ тооцоолох
        $pricePerHour = self::PRICES[$request->hall] ?? 90000;
        $total        = $pricePerHour * (int) $request->duration;

        Booking::create([
            'user_id'      => auth()->id(),
            'hall'         => $request->hall,
            'date'         => $request->date,
            'time_slot'    => $request->time_slot,
            'duration'     => $request->duration,
            'full_name'    => $request->full_name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'participants' => $request->participants,
            'purpose'      => $request->purpose,
            'total_price'  => $total,
            'status'       => 'pending',
        ]);

        return redirect('/my-bookings')
            ->with('success', '✅ Захиалга амжилттай хийгдлээ! Баталгаажуулалтыг хүлээнэ үү.');
    }

    public function myBookings()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->get();

        return view('my-bookings', compact('bookings'));
    }

    public function cancel($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Захиалга цуцлагдлаа.');
    }
}