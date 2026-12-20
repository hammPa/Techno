<?php

namespace App\Http\Controllers;

use App\Models\MuaProfile;
use App\Models\Payment;
use App\Models\Payout;
use App\Services\SensitiveFileStorage;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SensitiveFileController extends Controller
{
    public function __construct(private SensitiveFileStorage $files) {}

    /**
     * Bukti transfer pembayaran: admin atau klien pemesan.
     *
     * Kebijakan Privasi menjanjikan data bukti transfer hanya diakses admin
     * yang berwenang; klien tetap boleh melihat unggahannya sendiri.
     */
    public function paymentProof(Payment $payment): StreamedResponse|RedirectResponse
    {
        $user = auth()->user();
        $booking = $payment->booking;

        abort_unless(
            $user && $booking && (
                $user->role === 'admin'
                || $booking->client_id === $user->id
            ),
            403,
            'Anda tidak memiliki akses ke bukti pembayaran ini.'
        );

        return $this->serve($payment->proof_image);
    }

    /**
     * Bukti transfer payout: admin atau MUA pemilik pengajuan.
     */
    public function payoutProof(Payout $payout): StreamedResponse|RedirectResponse
    {
        $user = auth()->user();

        abort_unless(
            $user && ($user->role === 'admin' || $payout->user_id === $user->id),
            403,
            'Anda tidak memiliki akses ke bukti pencairan ini.'
        );

        return $this->serve($payout->proof_image);
    }

    /**
     * Foto KTP: admin atau pemilik profil MUA.
     */
    public function idCard(MuaProfile $muaProfile): StreamedResponse|RedirectResponse
    {
        $user = auth()->user();

        abort_unless(
            $user && ($user->role === 'admin' || $muaProfile->user_id === $user->id),
            403,
            'Anda tidak memiliki akses ke dokumen identitas ini.'
        );

        return $this->serve($muaProfile->id_card_url);
    }

    private function serve(?string $path): StreamedResponse|RedirectResponse
    {
        abort_if(blank($path), 404);

        if ($this->files->exists($path)) {
            return $this->files->response($path);
        }

        // Fallback untuk berkas lama yang sebelumnya tersimpan di disk publik.
        $legacyUrl = $this->files->legacyUrl($path);

        abort_if($legacyUrl === null, 404);

        return redirect()->away($legacyUrl);
    }
}
