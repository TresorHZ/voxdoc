<?php

namespace App\Http\Controllers;

use App\Models\PaymentRequest;
use App\Support\Plans;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    /** Le client choisit une formule payante : on crée (ou réutilise) une demande en attente. */
    public function start(Request $request, string $plan)
    {
        $catalog = Plans::all();
        abort_unless(isset($catalog[$plan]) && $catalog[$plan]['price'] > 0, 404);

        $pay = PaymentRequest::firstOrCreate(
            ['user_id' => $request->user()->id, 'plan' => $plan, 'status' => 'pending'],
            ['amount' => $catalog[$plan]['price'], 'reference' => 'VD-' . strtoupper(Str::random(6))]
        );
        return redirect()->route('payments.show', $pay);
    }

    public function show(Request $request, PaymentRequest $payment)
    {
        abort_unless($payment->user_id === $request->user()->id, 404);
        return view('voxdoc.payment', ['pay' => $payment, 'plan' => Plans::get($payment->plan)]);
    }

    /** « J'ai payé » : le client indique son numéro payeur ou l'identifiant de la transaction. */
    public function proof(Request $request, PaymentRequest $payment)
    {
        abort_unless($payment->user_id === $request->user()->id && $payment->status === 'pending', 404);
        $data = $request->validate(['proof' => ['required', 'string', 'max:120']], [
            'proof.required' => "Indiquez le numéro avec lequel vous avez payé, ou l'identifiant de la transaction.",
        ]);
        $payment->update(['proof' => $data['proof']]);
        return back()->with('ok', 'Merci. Nous vérifions votre paiement : vos minutes seront ajoutées dès sa confirmation.');
    }
}
