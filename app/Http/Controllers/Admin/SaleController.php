<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\CashMovement;
use App\Models\DayClosure;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->get('date') ?: now()->toDateString();

        // Satışlar
        $sales = Sale::with(['product','customer'])
            ->whereDate('sale_date', $date)
            ->orderByDesc('id')
            ->get();

        // Kasa hareketleri
        $movements = CashMovement::whereDate('movement_date', $date)
            ->orderByDesc('id')
            ->get();

        // Hesaplamalar
        $totalSales = $sales->sum('total_price');
        $totalCash = $sales->where('payment_method','cash')->sum('total_price');
        $totalCard = $sales->where('payment_method','card')->sum('total_price');
        $totalTransfer = $sales->where('payment_method','transfer')->sum('total_price');
        $totalIn = $movements->where('type', 'in')->sum('amount');
        $totalOut = $movements->where('type', 'out')->sum('amount');
        $netAmount = ($totalSales + $totalIn) - $totalOut;

        // Gün sonu var mı kontrol
        $dayClosureExists = DayClosure::where('date', $date)->exists();

        return view('admin.sales.index', [
            'date' => $date,
            'sales' => $sales,
            'movements' => $movements,
            'totalSales' => $totalSales,
            'totalCash' => $totalCash,
            'totalCard' => $totalCard,
            'totalTransfer' => $totalTransfer,
            'totalIn' => $totalIn,
            'totalOut' => $totalOut,
            'netAmount' => $netAmount,
            'dayClosureExists' => $dayClosureExists,
        ]);
    }

    public function create(): View
    {
        return view('admin.sales.create', [
            'products' => Product::orderBy('name')->get(),
            'customers' => Customer::orderBy('first_name')->orderBy('last_name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required','exists:products,id'],
            'customer_id' => ['nullable','exists:customers,id'],
            'quantity' => ['required','integer','min:1'],
            'unit_price' => ['required','numeric','min:0'],
            'payment_method' => ['required','in:cash,card,transfer'],
            'sale_date' => ['required','date'],
            'notes' => ['nullable','string'],
        ]);

        return DB::transaction(function () use ($data) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            if ($product->stock_quantity < $data['quantity']) {
                return redirect()->back()->withInput()->with('error', 'Yetersiz stok. Mevcut: '.$product->stock_quantity);
            }

            $total = $data['quantity'] * $data['unit_price'];
            $sale = Sale::create([
                'product_id' => $data['product_id'],
                'customer_id' => $data['customer_id'] ?? null,
                'quantity' => $data['quantity'],
                'unit_price' => $data['unit_price'],
                'total_price' => $total,
                'payment_method' => $data['payment_method'],
                'sale_date' => $data['sale_date'],
                'notes' => $data['notes'] ?? null,
            ]);

            // Stok düş
            $product->decrement('stock_quantity', $data['quantity']);


            return redirect()->route('admin.sales.index', ['date' => $data['sale_date']])
                ->with('success', 'Satış kaydedildi ve stok güncellendi.');
        });
    }

    public function destroy(Sale $sale): RedirectResponse
    {
        return DB::transaction(function () use ($sale) {
            // Stoku geri ekle
            $sale->product->increment('stock_quantity', $sale->quantity);
            $sale->delete();
            return redirect()->route('admin.sales.index')->with('success', 'Satış silindi ve stok geri eklendi.');
        });
    }

    public function dayClosure(Request $request): RedirectResponse
    {
        $date = $request->validate(['date' => ['required','date']])['date'];

        // Prevent duplicate closure
        if (DayClosure::whereDate('date', $date)->exists()) {
            return redirect()->back()->with('error', 'Bu tarih için gün sonu zaten alınmış.');
        }

        return DB::transaction(function () use ($date) {
            $sales = Sale::whereDate('sale_date', $date)->get();
            $totalSales = $sales->sum('total_price');
            $totalCash = $sales->where('payment_method','cash')->sum('total_price');
            $totalCard = $sales->where('payment_method','card')->sum('total_price');
            $totalTransfer = $sales->where('payment_method','transfer')->sum('total_price');

            $paymentsOut = CashMovement::whereDate('movement_date', $date)->where('type','out')->sum('amount');
            $paymentsIn = CashMovement::whereDate('movement_date', $date)->where('type','in')->sum('amount');
            $net = ($totalSales + $paymentsIn) - $paymentsOut;

            // Gün sonu kaydı oluştur
            $closure = DayClosure::create([
                'date' => $date,
                'total_sales' => $totalSales,
                'total_cash' => $totalCash,
                'total_card' => $totalCard,
                'total_transfer' => $totalTransfer,
                'total_payments' => $paymentsOut,
                'net_amount' => $net,
            ]);

            // Gün sonu kaydını kasa hareketlerine de yansıt (özet olarak)
            CashMovement::create([
                'movement_date' => $date,
                'type' => 'in',
                'amount' => $net,
                'category' => 'Gün Sonu',
                'description' => "Gün sonu özeti - Satış: ₺{$totalSales}, Giriş: ₺{$paymentsIn}, Çıkış: ₺{$paymentsOut}, Net: ₺{$net}",
            ]);

            return redirect()->route('admin.sales.index', ['date' => $date])
                ->with('success', 'Gün sonu alındı ve kasa hareketlerine kaydedildi.');
        });
    }

    /**
     * Kasa hareketi ekle (Satışlar sayfasından hızlı ekleme)
     */
    public function addCashMovement(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'movement_date' => ['required','date'],
            'type' => ['required','in:in,out'],
            'amount' => ['required','numeric','min:0'],
            'category' => ['nullable','string','max:120'],
            'description' => ['nullable','string'],
        ]);

        CashMovement::create($data);

        return redirect()->back()->with('success', 'Kasa hareketi eklendi.');
    }
}
