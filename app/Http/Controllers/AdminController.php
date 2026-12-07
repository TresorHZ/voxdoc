<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentRequest;
use App\Models\User;
use App\Services\CreditService;
use App\Support\Plans;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $since = now()->subDays(7);
        return view('voxdoc.admin.index', [
            'stats' => [
                'users' => User::count(),
                'users_week' => User::where('created_at', '>=', $since)->count(),
                'orders_week' => Order::where('created_at', '>=', $since)->count(),
                'minutes_week' => (int) Order::where('created_at', '>=', $since)->where('status', 'done')->sum('stt_minutes_charged'),
                'failed_week' => Order::where('created_at', '>=', $since)->where('status', 'failed')->count(),
                'revenue' => (int) PaymentRequest::where('status', 'paid')->sum('amount'),
            ],
            'pending' => PaymentRequest::with('user')->where('status', 'pending')->latest()->get(),
            'failed' => Order::with('user')->where('status', 'failed')->latest()->limit(15)->get(),
            'plans' => Plans::all(),
        ]);
    }

    public function users(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $users = User::query()
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('email', 'like', "%{$q}%")->orWhere('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%")))
            ->latest()->limit(50)->get();
        return view('voxdoc.admin.users', ['users' => $users, 'q' => $q, 'plans' => Plans::all()]);
    }

    public function grant(Request $request, User $user, CreditService $credits)
    {
        $data = $request->validate(['plan' => ['required', 'in:' . implode(',', array_keys(Plans::all()))]]);
        $credits->grantPlan($user, $data['plan']);
        return back()->with('ok', "Formule « {$data['plan']} » ajoutée à {$user->email}.");
    }

    public function confirmPayment(PaymentRequest $payment, CreditService $credits)
    {
        abort_unless($payment->status === 'pending', 404);
        $credits->grantPlan($payment->user, $payment->plan);
        $payment->update(['status' => 'paid', 'paid_at' => now()]);
        return back()->with('ok', "Paiement {$payment->reference} confirmé : minutes ajoutées à {$payment->user->email}.");
    }

    public function rejectPayment(PaymentRequest $payment)
    {
        abort_unless($payment->status === 'pending', 404);
        $payment->update(['status' => 'rejected']);
        return back()->with('ok', "Demande {$payment->reference} rejetée.");
    }
}
