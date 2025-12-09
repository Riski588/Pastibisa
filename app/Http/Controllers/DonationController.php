<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donation;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DonationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('donation.form');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'donor_name' => 'required',
            'donor_email' => 'required|email',
            'amount' => 'required|numeric|min:1000',
            'message' => 'nullable',
            'is_anonymous' => 'nullable',
        ]);

        $donation = Donation::create([
            'user_id' => auth()->id() ?? 1,
            'campaign_id' => 1,
            'donor_name' => $request->donor_name,
            'donor_email' => $request->donor_email,
            'amount' => $request->amount,
            'message' => $request->message,
            'is_anonymous' => $request->has('is_anonymous')
        ]);

        return redirect()->route('donasi.payment', $donation->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(Donation $donation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Donation $donation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Donation $donation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Donation $donation)
    {
        //
    }

    public function payment($id)
    {
        $donation = Donation::findOrFail($id);

        // QRIS manual → isi teks bebas (misal: NOMINAL|DONATUR|ID)
        $qrText = "DONASI-{$donation->id}|{$donation->donor_name}|{$donation->amount}";

        $qrcode = QrCode::size(250)->generate($qrText);

        return view('donation.payment', compact('donation', 'qrcode'));
    }

    public function markAsPaid($id)
    {
        $donation = Donation::findOrFail($id);
        $donation->status = 'paid';
        $donation->save();
        return redirect()->back()->with('success', 'Terimakasih! Semoga menjadi berkah dan amal yang jariah');
    }
}
