<?php

namespace App\Http\Controllers;

use App\Models\Payable;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ToyyibPayController extends Controller
{
    private function apiBase(): string
    {
        return config('toyyibpay.sandbox', true)
            ? 'https://dev.toyyibpay.com'
            : 'https://toyyibpay.com';
    }

    private function userSecretKey(): string
    {
        return config('toyyibpay.user_secret_key', '');
    }

    private function categoryCode(): string
    {
        return config('toyyibpay.category_code', '');
    }

    /**
     * Student: view their payables
     */
    public function studentPayables(Request $request)
    {
        $matricNo = $request->query('matric_no', 'DEMO-001');

        // Auto-revert pending payables older than 30 minutes back to unpaid
        $this->revertStalePending();

        $payables = Payable::where('matric_no', $matricNo)
            ->orderByDesc('created_at')
            ->get();

        $student = [
            'name' => 'Demo Student',
            'matricNo' => $matricNo,
            'icPassport' => 'DEMO-ID-001',
            'email' => 'student@example.test',
            'phone' => '0100000000',
            'programme' => 'Bachelor of Electronic Engineering with Honours',
        ];

        return Inertia::render('eACADEMIC/Student/Pages/Account/Payables', [
            'payables' => $payables,
            'student' => $student,
            'paymentsEnabled' => ! config('app.vercel_demo'),
        ]);
    }

    /**
     * Student: initiate payment for a payable
     */
    public function createBill(Request $request, Payable $payable)
    {
        if (! $payable->isUnpaid()) {
            return redirect()->back()->with('error', 'This payable is already being processed or has been paid.');
        }

        if (empty($this->userSecretKey()) || empty($this->categoryCode())) {
            return redirect()->back()->with('error', 'ToyyibPay is not configured. Please contact the administrator.');
        }

        $refNo = 'UNISYS-' . strtoupper(Str::random(8));
        $payable->update([
            'ref_no' => $refNo,
            'status' => 'pending',
        ]);

        $amountInCents = (int) round($payable->amount * 100);

        $payload = [
            'userSecretKey' => $this->userSecretKey(),
            'categoryCode' => $this->categoryCode(),
            'billName' => Str::limit($payable->title, 30, ''),
            'billDescription' => Str::limit($payable->description ?: $payable->title, 100, ''),
            'billAmount' => $amountInCents,
            'billPaymentChannel' => '2', // 0=FPX, 1=Credit Card, 2=Both
            'billPriceSetting' => '1',   // 1=fixed price, 0=dynamic
            'billPayorInfo' => '1',
            'billPayorName' => $payable->student_name,
            'billPayorEmail' => $request->input('email', 'student@vms.edu.my'),
            'billPayorPhone' => $request->input('phone', '0100000000'),
            'billReturnUrl' => route('payment.return'),
            'billCallbackUrl' => route('payment.callback'),
            'billExternalReferenceNo' => $refNo,
            'billTo' => $payable->student_name,
            'billEmail' => $request->input('email', 'student@vms.edu.my'),
            'billPhone' => $request->input('phone', '0100000000'),
        ];

        try {
            $response = Http::asForm()->post($this->apiBase() . '/index.php/api/createBill', $payload);

            if (! $response->ok()) {
                $payable->update(['status' => 'unpaid']);
                return redirect()->back()->with('error', 'ToyyibPay API error: HTTP ' . $response->status());
            }

            $data = $response->json();
            $billCode = is_array($data) ? ($data[0]['BillCode'] ?? null) : null;

            if (! $billCode) {
                $payable->update(['status' => 'unpaid']);
                return redirect()->back()->with('error', 'ToyyibPay did not return a bill code. Response: ' . json_encode($data));
            }

            $payable->update(['bill_code' => $billCode]);

            $paymentUrl = $this->apiBase() . '/' . $billCode;

            // Return the payment URL as JSON so the frontend can do a
            // full-page navigation (Inertia POST would intercept a 302).
            return response()->json(['payment_url' => $paymentUrl]);
        } catch (\Exception $e) {
            $payable->update(['status' => 'unpaid']);
            return redirect()->back()->with('error', 'Failed to connect to ToyyibPay: ' . $e->getMessage());
        }
    }

    /**
     * ToyyibPay return URL — user lands here after payment
     */
    public function return(Request $request)
    {
        $status = $request->query('status_id', $request->query('status', ''));
        $billCode = $request->query('billcode', '');
        $transactionId = $request->query('transaction_id', $request->query('order_id', ''));

        $payable = Payable::where('bill_code', $billCode)->first();

        // Map ToyyibPay status: 1=success, 2=pending, 3=fail
        $statusMap = [
            '1' => 'paid',
            '2' => 'pending',
            '3' => 'failed',
            'success' => 'paid',
            'pending' => 'pending',
            'fail' => 'failed',
            'failed' => 'failed',
        ];

        $newStatus = $statusMap[$status] ?? 'pending';

        if ($payable) {
            $payable->update([
                'status' => $newStatus,
                'transaction_id' => $transactionId,
                'paid_at' => $newStatus === 'paid' ? now() : null,
            ]);

            // Verify via API if pending (callback may not have fired yet)
            if ($newStatus === 'pending' && $payable->bill_code) {
                $apiStatus = $this->getBillTransactionStatus($payable->bill_code);
                if ($apiStatus === 'paid') {
                    $payable->update([
                        'status' => 'paid',
                        'paid_at' => now(),
                    ]);
                    $newStatus = 'paid';
                }
            }
        }

        $title = match($newStatus) {
            'paid' => 'Payment Successful',
            'pending' => 'Payment Pending',
            'failed' => 'Payment Failed',
            default => 'Payment Status',
        };

        $message = match($newStatus) {
            'paid' => 'Your payment has been received successfully. A receipt will be available in your financial statement.',
            'pending' => 'Your payment is being processed. Please check back shortly.',
            'failed' => 'Your payment was not successful. Please try again or contact support.',
            default => 'We could not determine the payment status. Please check your payment history.',
        };

        return Inertia::render('eACADEMIC/Student/Pages/Account/PaymentResult', [
            'status' => $newStatus,
            'title' => $title,
            'message' => $message,
            'payable' => $payable,
        ]);
    }

    /**
     * ToyyibPay callback webhook (server-to-server)
     */
    public function callback(Request $request)
    {
        $billCode = $request->input('billcode', '');
        $status = $request->input('status_id', $request->input('status', ''));
        $transactionId = $request->input('transaction_id', $request->input('order_id', ''));
        $amount = $request->input('amount', '');
        $refNo = $request->input('refno', $request->input('billExternalReferenceNo', ''));

        $payable = Payable::where('bill_code', $billCode)
            ->orWhere('ref_no', $refNo)
            ->first();

        if (! $payable) {
            return response()->json(['error' => 'Payable not found'], 404);
        }

        $statusMap = [
            '1' => 'paid',
            '2' => 'pending',
            '3' => 'failed',
            'success' => 'paid',
            'pending' => 'pending',
            'fail' => 'failed',
        ];

        $newStatus = $statusMap[$status] ?? 'pending';

        $payable->update([
            'status' => $newStatus,
            'transaction_id' => $transactionId,
            'paid_at' => $newStatus === 'paid' ? now() : null,
            'payment_details' => $request->all(),
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Query ToyyibPay API for bill transaction status
     */
    private function getBillTransactionStatus(string $billCode): ?string
    {
        try {
            $response = Http::asForm()->post($this->apiBase() . '/index.php/api/getBillTransactions', [
                'billCode' => $billCode,
                'billpaymentStatus' => '1',
            ]);

            if (! $response->ok()) {
                return null;
            }

            $data = $response->json();
            $transaction = is_array($data) ? ($data[0] ?? null) : null;

            if (! $transaction) {
                return null;
            }

            $status = $transaction['billpaymentStatus'] ?? '';
            return match ($status) {
                '1' => 'paid',
                '2' => 'pending',
                '3' => 'failed',
                default => null,
            };
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Revert pending payables older than 30 minutes back to unpaid.
     * Handles cases where student started payment but abandoned it.
     */
    private function revertStalePending(): void
    {
        Payable::where('status', 'pending')
            ->where('updated_at', '<', now()->subMinutes(30))
            ->update([
                'status' => 'unpaid',
                'bill_code' => null,
            ]);
    }

    /**
     * Download/print receipt for a paid payable
     */
    public function receipt(Payable $payable)
    {
        if (! $payable->isPaid()) {
            abort(404, 'Receipt not available for unpaid items.');
        }

        $pdf = Pdf::loadView('receipt', [
            'payable' => $payable,
            'transactionId' => $payable->transaction_id ?: 'N/A',
            'paidAt' => $payable->paid_at ? $payable->paid_at->format('d/m/Y H:i:s') : 'N/A',
            'amount' => number_format((float) $payable->amount, 2, '.', ''),
            'institution' => 'UniSys eACADEMIC',
        ]);

        $filename = 'receipt-' . ($payable->transaction_id ?: $payable->ref_no) . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * HEPA: list all payables (manage student payable items)
     */
    public function hepaIndex(Request $request)
    {
        // Auto-revert pending payables older than 30 minutes back to unpaid
        $this->revertStalePending();

        $query = Payable::query()->orderByDesc('created_at');

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('matric_no', 'like', "%{$search}%")
                  ->orWhere('student_name', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
            });
        }

        if ($category = $request->query('category')) {
            $query->where('category', $category);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $payables = $query->get();

        $stats = [
            'total' => Payable::count(),
            'unpaid' => Payable::where('status', 'unpaid')->count(),
            'pending' => Payable::where('status', 'pending')->count(),
            'paid' => Payable::where('status', 'paid')->count(),
            'totalCollected' => Payable::where('status', 'paid')->sum('amount'),
        ];

        $categories = ['Summon', 'Discipline', 'Saman', 'Tuition', 'Hostel', 'Library', 'Registration', 'Other Fees'];

        return Inertia::render('eACADEMIC/Hepa/Pages/Payables/Index', [
            'payables' => $payables,
            'stats' => $stats,
            'categories' => $categories,
            'filters' => [
                'search' => $search,
                'category' => $category,
                'status' => $status,
            ],
        ]);
    }

    /**
     * HEPA: store a new payable
     */
    public function hepaStore(Request $request)
    {
        $validated = $request->validate([
            'matric_no' => 'required|string|max:50',
            'student_name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'amount' => 'required|numeric|min:0.01|max:999999.99',
        ]);

        $validated['ref_no'] = 'UNISYS-' . strtoupper(Str::random(8));
        $validated['status'] = 'unpaid';
        $validated['created_by'] = $request->user()?->id;

        Payable::create($validated);

        return redirect()->back()->with('success', 'Payable item created successfully.');
    }

    /**
     * HEPA: lookup student name by matric number (from existing payables)
     */
    public function studentLookup(Request $request)
    {
        $matricNo = $request->query('matric_no', '');
        if (! $matricNo) {
            return response()->json(['found' => false]);
        }

        $payable = Payable::where('matric_no', $matricNo)
            ->whereNotNull('student_name')
            ->get()
            ->sortByDesc(fn ($p) => strlen($p->student_name))
            ->first();

        if (! $payable) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found' => true,
            'student_name' => $payable->student_name,
        ]);
    }

    /**
     * HEPA: delete a payable
     */
    public function hepaDestroy(Payable $payable)
    {
        $payable->delete();

        return redirect()->back()->with('success', 'Payable item deleted.');
    }
}
