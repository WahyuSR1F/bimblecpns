<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\MayarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class MayarWebhookController extends Controller
{
    public function __invoke(Request $request, MayarService $mayar): JsonResponse
    {
        $providedToken = (string) ($request->route('token') ?? $request->query('token') ?? $request->header('X-Webhook-Token') ?? '');
        $configuredToken = (string) config('services.mayar.webhook_token', config('services.mayar.secret_key', ''));

        if ($configuredToken !== '' && ! hash_equals($configuredToken, $providedToken)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $payload = $request->all();
        $event = (string) ($payload['event'] ?? $payload['eventType'] ?? '');
        $data = Arr::get($payload, 'data', []);

        if (! is_array($data)) {
            $data = [];
        }

        $transactionId = (string) ($data['transactionId'] ?? $data['id'] ?? '');

        if ($transactionId === '') {
            return response()->json(['message' => 'Missing transaction id'], 422);
        }

        $transaction = Transaction::query()
            ->where('provider_reference', $transactionId)
            ->first();

        if ($transaction === null) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        // Verify against Mayar before marking as paid.
        try {
            $remote = $mayar->getTransaction($transactionId);
        } catch (\Throwable $exception) {
            $transaction->update([
                'metadata' => array_merge($transaction->metadata ?? [], [
                    'webhook' => $payload,
                    'verification_error' => $exception->getMessage(),
                ]),
            ]);

            return response()->json(['message' => 'Verification failed'], 502);
        }

        $remoteStatus = strtolower((string) ($remote['status'] ?? $data['status'] ?? ''));

        if (in_array($remoteStatus, ['paid', 'settled', 'success'], true) || strtolower((string) ($data['status'] ?? '')) === 'success') {
            if (! $transaction->isPaid()) {
                $transaction->update([
                    'status' => 'paid',
                    'payment_channel' => $transaction->payment_channel ?: ($remote['paymentMethod'] ?? $data['paymentMethod'] ?? null),
                    'paid_at' => $transaction->paid_at ?: now(),
                    'settled_at' => now(),
                    'metadata' => array_merge($transaction->metadata ?? [], [
                        'webhook' => $payload,
                        'verified_transaction' => $remote,
                    ]),
                ]);
            } else {
                $transaction->update([
                    'metadata' => array_merge($transaction->metadata ?? [], [
                        'webhook' => $payload,
                        'verified_transaction' => $remote,
                    ]),
                ]);
            }
        } elseif (in_array($remoteStatus, ['expired'], true)) {
            $transaction->update(['status' => 'expired', 'metadata' => array_merge($transaction->metadata ?? [], ['webhook' => $payload])]);
        } elseif (in_array($remoteStatus, ['failed', 'cancelled'], true)) {
            $transaction->update(['status' => 'failed', 'metadata' => array_merge($transaction->metadata ?? [], ['webhook' => $payload])]);
        } else {
            $transaction->update(['metadata' => array_merge($transaction->metadata ?? [], ['webhook' => $payload, 'verified_transaction' => $remote])]);
        }

        return response()->json(['message' => 'OK']);
    }
}
