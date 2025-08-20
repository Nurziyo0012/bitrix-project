<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
Use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $transactions = Transaction::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('dashboard', compact('user', 'transactions'));
    }

   public function updatePoints(Request $request)
{
    $request->validate([
        'amount' => 'required|integer|min:1',
        'type' => 'required|in:add,subtract',
    ]);

    $user = Auth::user(); // Bu endi to‘g‘ri ishlayapti

    $amount = $request->amount;
    $type = $request->type;

    if ($type === 'subtract' && $user->balance < $amount) {
        return back()->withErrors(['amount' => 'Yetarli balans mavjud emas']);
    }

    // Balansni yangilash
    $user->balance += ($type === 'add') ? $amount : -$amount;
    $user->save(); // Bu endi xatolik bermasligi kerak

    // Tranzaksiyani saqlash
    Transaction::create([
        'user_id' => $user->id,
        'type' => $type,
        'amount' => ($type === 'add') ? $amount : -$amount,
    ]);

    return redirect()->route('dashboard')->with('success', 'Ball muvaffaqiyatli yangilandi');
}
}
