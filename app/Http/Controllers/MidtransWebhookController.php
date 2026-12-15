<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\MidtransPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request, MidtransPaymentService $paymentService): JsonResponse
    {
        $payload = $request->all();

        if (!$paymentService->verifyWebhookSignature($payload)) {
            return response()->json([
                'message' => 'Invalid Midtrans webhook signature.',
            ], 403);
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $payment = Payment::where('invoice_code', $orderId)->first();

        if (!$payment) {
            return response()->json([
                'message' => 'Invoice not found.',
            ], 404);
        }

        $updated = $paymentService->applyGatewayNotification($payment, $payload, 'Midtrans Webhook');

        return response()->json([
            'message' => 'Notification processed.',
            'invoice_code' => $updated->invoice_code,
            'status' => $updated->status,
        ]);
    }
}
