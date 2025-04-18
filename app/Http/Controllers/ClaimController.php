<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Donasi;
use Illuminate\Http\Request;
use App\Helpers\NotificationHelper;

class ClaimController extends Controller
{
    public function index()
    {
        $claims = Claim::all();
        return view('claims.index', compact('claims'));
    }

    public function create()
    {
        $donations = Donasi::all();
        return view('claims.create', compact('donations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'donation_id' => 'required|exists:donations,id',
            'status' => 'required|string',
            'claim_time' => 'required|date',
        ]);
    
        $donation = Donasi::findOrFail($request->donation_id);
    
        if ($donation->quantity <= 0) {
            return back()->with('error', 'Makanan sudah habis!');
        }
    
        $queueNumber = Claim::where('donation_id', $donation->id)->count() + 1;
    
        $userData = $this->getUserData($request);
    
        $claim = $this->createClaim($userData, $donation, $queueNumber);
    
        $this->updateDonationQuantity($donation);
    
        $notification = NotificationHelper::formatShortNotification("Anonim", $donation->food_name, $queueNumber);
    
        session()->flash('success', $notification);
    
        \App\Models\Notification::create([
            'user_id' => 1,
            'message' => $notification,
            'is_read' => false,
            'phone' => '62' . mt_rand(8000000000, 8999999999),
            'created_at' => now()
        ]);
            
        return redirect()->route('claims.index')->with('success', $notification);
    }
    

    private function getUserData(Request $request)
    {
        return [
            'user_id' => 1,
        ];
    }

    private function createClaim($userData, $donation, $queueNumber)
    {
        return Claim::create([
            'user_id' => $userData['user_id'],
            'donation_id' => $donation->id,
            'queue_number' => $queueNumber,
            'status' => 'pending',
            'claim_time' => now(),
        ]);
    }

    private function updateDonationQuantity($donation)
    {
        $donation->decrement('quantity');
    }


    public function show(Claim $claim)
    {
        return view('claims.show', compact('claim'));
    }

    public function edit(Claim $claim)
    {
        return view('claims.edit', compact('claim'));
    }

    public function update(Request $request, Claim $claim)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'donation_id' => 'required|exists:donations,id',
            'queue_number' => 'required|integer',
            'status' => 'required|string',
            'claim_time' => 'required|date',
        ]);

        $claim->update($validated);

        return redirect()->route('claims.index')->with('success', 'Claim berhasil diperbarui.');
    }

    public function destroy(Claim $claim)
    {
        $claim->delete();

        return redirect()->route('claims.index')->with('success', 'Claim berhasil dihapus.');
    }
    
    public function donationClaims(Donasi $donation)
    {
        $dummyUserId = 1;

        if ($dummyUserId !== $donation->donor_id) {
            return redirect()->route('home')
                ->with('error', 'Anda tidak memiliki akses ke donasi ini.');
        }

        $claims = Claim::with('user')
            ->where('donation_id', $donation->id)
            ->get();
            
        return view('claims.donation_claims', compact('donation', 'claims'));
    }

    public function approve(Claim $claim)
    {
        $dummyUserId = 1;

        if ($dummyUserId !== $claim->donation->donor_id) {
            return redirect()->route('home')
                ->with('error', 'Anda tidak memiliki akses untuk menyetujui klaim ini.');
        }

        $claim->update(['status' => 'collected']);

        return back()->with('success', 'Klaim telah disetujui!');
    }

    public function reject(Claim $claim)
    {
        $dummyUserId = 1;

        if ($dummyUserId !== $claim->donation->donor_id) {
            return redirect()->route('home')
                ->with('error', 'Anda tidak memiliki akses untuk menolak klaim ini.');
        }

        $claim->update(['status' => 'cancelled']);

        return back()->with('success', 'Klaim telah ditolak.');
    }

}