<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Reserve;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function uploadProof(Request $request, $id)
    {
        $request->validate([
            'method' => 'required|in:qris,transfer',
            'proof_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'method.required' => 'Metode pembayaran wajib dipilih.',
            'method.in' => 'Metode pembayaran tidak valid.',
            'proof_image.required' => 'Bukti pembayaran wajib diupload.',
            'proof_image.image' => 'File harus berupa gambar.',
            'proof_image.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, atau WEBP.',
            'proof_image.max' => 'Ukuran bukti pembayaran maksimal 2MB.',
        ]);

        $reserve = Reserve::with('payment')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        if ($reserve->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Booking ini sudah tidak bisa dibayar.');
        }

        DB::beginTransaction();

        try {
            $payment = $reserve->payment;

            if (!$payment) {
                $payment = Payment::create([
                    'reserve_id'     => $reserve->id,
                    'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . str_pad($reserve->id, 5, '0', STR_PAD_LEFT),
                    'method'         => $request->method,
                    'amount'         => $reserve->total_harga,
                    'status'         => 'waiting',
                    'expired_at'     => $reserve->created_at->copy()->addMinutes(30),
                ]);
            }

            if ($payment->expired_at && Carbon::now()->greaterThan($payment->expired_at)) {
                $payment->update([
                    'status' => 'expired',
                ]);

                $reserve->update([
                    'status' => 'canceled',
                ]);

                DB::commit();

                return redirect()->route('user.history')
                    ->with('error', 'Waktu pembayaran sudah habis. Booking otomatis dibatalkan.');
            }

            $path = $request->file('proof_image')->store('payment-proofs', 'public');

            $payment->update([
                'method'      => $request->method,
                'proof_image' => $path,
                'status'      => 'uploaded',
                'amount'      => $reserve->total_harga,
                'admin_note'  => null,
            ]);

            DB::commit();

            return redirect()->back()
                ->with('success', 'Bukti pembayaran berhasil diupload. Silakan tunggu konfirmasi admin.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Gagal upload bukti pembayaran: ' . $e->getMessage());
        }
    }
}