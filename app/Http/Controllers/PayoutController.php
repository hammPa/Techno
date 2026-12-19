<?php

namespace App\Http\Controllers;

use App\Models\Payout;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayoutController extends Controller
{
    // MUA mengajukan penarikan saldo
    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->role !== 'mua') {
            abort(403);
        }

        $minPayout = (float) config('commission.min_payout', 50000);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:'.$minPayout],
            'bank_name' => ['required', 'string', 'max:50'],
            'account_number' => ['required', 'string', 'max:50'],
            'account_holder' => ['required', 'string', 'max:100'],
        ], [
            'amount.min' => 'Batas minimal penarikan adalah Rp '.number_format($minPayout, 0, ',', '.').'.',
        ]);

        $result = DB::transaction(function () use ($user, $validated, $minPayout) {
            // Kunci baris user agar dua pengajuan bersamaan tidak bisa melebihi saldo.
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $availableBalance = $lockedUser->available_balance;

            if ($availableBalance < $minPayout) {
                return 'Saldo aktif Anda belum mencukupi batas minimal penarikan (Rp '
                    .number_format($minPayout, 0, ',', '.').').';
            }

            if ((float) $validated['amount'] > $availableBalance) {
                return 'Nominal penarikan melebihi saldo aktif Anda (Maks: Rp '
                    . number_format($availableBalance, 0, ',', '.') . ').';
            }

            $lockedUser->payouts()->create([
                'amount' => $validated['amount'],
                'bank_name' => $validated['bank_name'],
                'account_number' => $validated['account_number'],
                'account_holder' => $validated['account_holder'],
                'status' => 'pending',
            ]);

            return null;
        });

        if ($result !== null) {
            return back()->withErrors(['amount' => $result]);
        }

        return back()->with('success', 'Permintaan penarikan saldo berhasil diajukan! Menunggu transfer dari admin.');
    }

    // Admin menyetujui penarikan & upload bukti transfer keluar
    public function approve(Request $request, Payout $payout)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'proof_image' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:3072'],
        ]);

        $alreadyProcessed = DB::transaction(function () use ($payout) {
            $locked = Payout::whereKey($payout->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'pending') {
                return true;
            }

            return false;
        });

        if ($alreadyProcessed) {
            return back()->withErrors(['error' => 'Permintaan penarikan ini sudah diproses sebelumnya.']);
        }

        $path = $request->file('proof_image')->store('payout_proofs');

        $updated = Payout::whereKey($payout->id)
            ->where('status', 'pending')
            ->update([
                'status' => 'completed',
                'proof_image' => $path,
                'updated_at' => now(),
            ]);

        if (! $updated) {
            return back()->withErrors(['error' => 'Permintaan penarikan ini sudah diproses sebelumnya.']);
        }

        return back()->with('success', 'Pencairan dana MUA berhasil dikonfirmasi!');
    }

    // Admin menolak penarikan saldo
    public function reject(Request $request, Payout $payout)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'admin_notes' => ['required', 'string', 'max:255'],
        ]);

        $updated = Payout::whereKey($payout->id)
            ->where('status', 'pending')
            ->update([
                'status' => 'rejected',
                'admin_notes' => $request->admin_notes,
                'updated_at' => now(),
            ]);

        if (! $updated) {
            return back()->withErrors(['error' => 'Permintaan penarikan ini sudah diproses sebelumnya.']);
        }

        return back()->with('success', 'Permintaan penarikan dana berhasil ditolak. Saldo dikembalikan ke akun MUA.');
    }
}
