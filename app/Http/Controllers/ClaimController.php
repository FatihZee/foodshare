<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Donasi;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Helpers\FonnteHelper;
use App\Helpers\ClaimMessageHelper;
use App\Helpers\NotificationHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ClaimController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role == "user") {
            $claims = Claim::where('user_id', $user->id)->get();
        } else {
            $claims = Claim::all();
        }
        
        return view('claims.index', compact('claims'));
    }

    public function create()
    {
        $donations = Donasi::all();
        return view('claims.create', compact('donations'));
    }

    public function store(Request $request)
    {
        try {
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

            /** @var \App\Models\User $user */
            $user = Auth::user();
            $phoneNumber = $user->phone;

            $claim = Claim::create([
                'user_id' => $user->id,
                'donation_id' => $donation->id,
                'queue_number' => $queueNumber,
                'status' => 'pending',
                'claim_time' => now(),
            ]);

            $donation->decrement('quantity');
            
            if ($donation->quantity <= 0) {
                $donation->update(['status' => 'completed']);
            }

            $notification = NotificationHelper::formatShortNotification($user->name, $donation->food_name, $queueNumber);

            Notification::create([
                'user_id' => $user->id,
                'message' => $notification,
                'is_read' => false,
                'phone' => $phoneNumber,
                'created_at' => now()
            ]);

            try {
                $whatsappMessage = ClaimMessageHelper::generateClaimMessage($user->name, $donation, $queueNumber);
                $sendResult = FonnteHelper::sendMessage($phoneNumber, $whatsappMessage);

                if ($sendResult) {
                    Log::info("WhatsApp berhasil dikirim ke $phoneNumber untuk klaim #$queueNumber");
                } else {
                    Log::warning("Gagal mengirim WhatsApp ke $phoneNumber untuk klaim #$queueNumber");
                }
            } catch (\Exception $e) {
                Log::error("Error saat mengirim WhatsApp: " . $e->getMessage());
            }

            session()->flash('success', $notification);
            return redirect()->route('claims.index')->with('success', $notification);

        } catch (\Exception $e) {
            Log::error("Error pada proses claim: " . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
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
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'donation_id' => 'required|exists:donations,id',
            'queue_number' => 'required|integer',
            'status' => 'required|string',
            'claim_time' => 'required|date',
        ]);

        $claim->update($request->all());

        return redirect()->route('claims.index')->with('success', 'Claim berhasil diperbarui.');
    }

    public function destroy(Claim $claim)
    {
        $claim->delete();

        return redirect()->route('claims.index')->with('success', 'Claim berhasil dihapus.');
    }

    public function donationClaims(Donasi $donation)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->id !== $donation->donor_id) {
            return redirect()->route('home')->with('error', 'Anda tidak memiliki akses ke donasi ini.');
        }

        $claims = Claim::with('user')
            ->where('donation_id', $donation->id)
            ->get();

        return view('claims.donation_claims', compact('donation', 'claims'));
    }

    public function approve(Claim $claim)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->id !== $claim->donation->donor_id) {
            return redirect()->route('home')->with('error', 'Anda tidak memiliki akses untuk menyetujui klaim ini.');
        }

        $claim->update(['status' => 'collected']);

        return back()->with('success', 'Klaim telah disetujui!');
    }

    public function reject(Claim $claim)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->id !== $claim->donation->donor_id) {
            return redirect()->route('home')->with('error', 'Anda tidak memiliki akses untuk menolak klaim ini.');
        }

        $claim->update(['status' => 'cancelled']);

        return back()->with('success', 'Klaim telah ditolak.');
    }
}