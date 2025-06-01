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
use Barryvdh\DomPDF\Facade\Pdf;

class ClaimController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $claims = $user->role === "user"
            ? Claim::where('user_id', $user->id)->get()
            : Claim::all();

        return view('claims.index', compact('claims'));
    }

    public function create()
    {
        $donations = Donasi::with('category')->where('status', 'available')->get();

        $claimedDonationIds = [];

        if (Auth::check()) {
            $claimedDonationIds = Claim::where('user_id', Auth::id())
                ->pluck('donation_id')
                ->map(fn($id) => (int) $id)
                ->toArray();
        }

        return view('claims.create', compact('donations', 'claimedDonationIds'));
    }

    public function store(Request $request)
    {
        try {
            $this->validateClaimRequest($request);

            $donation = Donasi::findOrFail($request->donation_id);
            $user = Auth::user();

            if (!$user) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }

            if ($donation->quantity <= 0) {
                return back()->with('error', 'Makanan sudah habis!');
            }

            $existingClaim = Claim::where('user_id', $user->id)
                ->where('donation_id', $donation->id)
                ->first();

            if ($existingClaim) {
                return back()->with('error', 'Anda sudah pernah klaim donasi ini.');
            }

            $queueNumber = Claim::where('donation_id', $donation->id)->count() + 1;

            $claim = $this->createClaim($user, $donation, $queueNumber);
            $this->updateDonationStock($donation);
            $this->sendNotifications($user, $donation, $queueNumber);

            return redirect()->route('claims.index')->with('success', 'Klaim berhasil dibuat.');
        } catch (\Exception $e) {
            Log::error("Error saat memproses klaim: " . $e->getMessage());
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
        $user = Auth::user();

        if ($user->id !== $donation->donor_id) {
            return redirect()->route('landingpage.index')->with('error', 'Anda tidak memiliki akses ke donasi ini.');
        }

        $claims = Claim::with('user')
            ->where('donation_id', $donation->id)
            ->get();

        return view('claims.donation_claims', compact('donation', 'claims'));
    }

    public function approve(Claim $claim)
    {
        if (Auth::id() !== $claim->donation->donor_id) {
            return redirect()->route('landingpage.index')->with('error', 'Anda tidak memiliki akses untuk menyetujui klaim ini.');
        }

        $claim->update(['status' => 'collected']);

        return back()->with('success', 'Klaim telah disetujui!');
    }

    public function reject(Claim $claim)
    {
        if (Auth::id() !== $claim->donation->donor_id) {
            return redirect()->route('landingpage.index')->with('error', 'Anda tidak memiliki akses untuk menolak klaim ini.');
        }

        $claim->update(['status' => 'cancelled']);

        return back()->with('success', 'Klaim telah ditolak.');
    }
    
    public function guestClaimForm(Donasi $donation)
    {
        if ($donation->quantity <= 0) {
            return redirect()->route('home')->with('error', 'Makanan sudah habis.');
        }

        $queueNumber = Claim::where('donation_id', $donation->id)->count() + 1;

        return view('claims.guest_claim_form', compact('donation', 'queueNumber'));
    }

    public function guestClaimStore(Request $request, Donasi $donation)
    {
        if ($donation->quantity <= 0) {
            return back()->with('error', 'Makanan sudah habis!');
        }

        if ($this->hasGuestAlreadyClaimed($request, $donation)) {
            return back()->with('error', 'Anda sudah pernah klaim donasi ini sebagai tamu.');
        }

        $queueNumber = $this->getNextQueueNumber($donation);
        $guestName = $this->generateGuestName($queueNumber);
        $claimTime = now('Asia/Jakarta');

        $this->createGuestClaim($donation, $queueNumber, $guestName, $claimTime);
        $this->updateDonationStock($donation);
        $this->storeGuestClaimSession($request, $donation, $guestName);

        $pdf = $this->generateGuestReceipt($donation, $guestName, $claimTime, $queueNumber);
        return $pdf->download("Struk_Klaim_$guestName.pdf");
    }
  
    // ===== PRIVATE METHODS ===== //

    private function validateClaimRequest(Request $request)
    {
        $request->validate([
            'donation_id' => 'required|exists:donations,id',
            'status' => 'required|string',
            'claim_time' => 'required|date',
        ]);
    }

    private function createClaim($user, $donation, $queueNumber)
    {
        return Claim::create([
            'user_id' => $user->id,
            'donation_id' => $donation->id,
            'queue_number' => $queueNumber,
            'status' => 'pending',
            'claim_time' => now(),
        ]);
    }

    private function updateDonationStock(Donasi $donation)
    {
        $donation->decrement('quantity');

        if ($donation->quantity <= 0) {
            $donation->update(['status' => 'completed']);
        }
    }

    private function sendNotifications($user, $donation, $queueNumber)
    {
        $phone = $user->phone;
        $message = NotificationHelper::formatShortNotification($user->name, $donation->food_name, $queueNumber);

        Notification::create([
            'user_id' => $user->id,
            'message' => $message,
            'is_read' => false,
            'phone' => $phone,
            'created_at' => now()
        ]);

        try {
            $waMessage = ClaimMessageHelper::generateClaimMessage($user->name, $donation, $queueNumber);
            $result = FonnteHelper::sendMessage($phone, $waMessage);

            if ($result) {
                Log::info("WhatsApp berhasil dikirim ke $phone untuk klaim #$queueNumber");
            } else {
                Log::warning("Gagal mengirim WhatsApp ke $phone untuk klaim #$queueNumber");
            }
        } catch (\Exception $e) {
            Log::error("Error kirim WhatsApp: " . $e->getMessage());
        }
    }
    
    private function hasGuestAlreadyClaimed(Request $request, Donasi $donation): bool
    {
        $sessionKey = 'claimed_donation_' . $donation->id;
        $ipClaimedKey = 'ip_claimed_donasi_' . $donation->id;
        $ipAddress = $request->ip();
        $ipClaimList = cache()->get($ipClaimedKey, []);

        return $request->session()->has($sessionKey) || in_array($ipAddress, $ipClaimList);
    }

    private function getNextQueueNumber(Donasi $donation): int
    {
        return Claim::where('donation_id', $donation->id)->count() + 1;
    }

    private function generateGuestName(int $queueNumber): string
    {
        return 'Guest' . now()->format('Ymd') . '_' . $queueNumber;
    }

    private function createGuestClaim(Donasi $donation, int $queueNumber, string $guestName, $claimTime): void
    {
        Claim::create([
            'user_id' => null,
            'donation_id' => $donation->id,
            'queue_number' => $queueNumber,
            'status' => 'pending',
            'claim_time' => $claimTime,
            'claimer_name' => $guestName,
        ]);
    }

    private function storeGuestClaimSession(Request $request, Donasi $donation, string $guestName): void
    {
        $sessionKey = 'claimed_donation_' . $donation->id;
        $ipClaimedKey = 'ip_claimed_donasi_' . $donation->id;
        $ipAddress = $request->ip();

        $request->session()->put($sessionKey, true);

        $ipClaimList = cache()->get($ipClaimedKey, []);
        $ipClaimList[] = $ipAddress;

        cache()->put($ipClaimedKey, $ipClaimList, now()->addHours(24));
    }

    private function generateGuestReceipt(Donasi $donation, string $guestName, $claimTime, int $queueNumber)
    {
        $pdfData = [
            'donation' => $donation,
            'guestName' => $guestName,
            'claimTime' => $claimTime,
            'queueNumber' => $queueNumber,
        ];

        return Pdf::loadView('claims.guest_claim_receipt', $pdfData);
    }
}