<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    /**
     * Listeleme + arama/filtreleme
     */
    public function index(Request $request): View
    {
        $q = trim((string) $request->get('q'));

        $customers = Customer::query()
            ->when($q !== '', function ($query) use ($q) {
                $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';
                $query->where(function ($q2) use ($like) {
                    $q2->where('first_name', 'like', $like)
                        ->orWhere('last_name', 'like', $like)
                        ->orWhere('phone', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('address', 'like', $like)
                        ->orWhere('notes', 'like', $like);
                });
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'q'));
    }

    /**
     * Müşteri detay sayfası (satın alımlar, servis işlemleri, ödemeler)
     */
    public function show(Customer $customer): View
    {
        // İlerde sales, services gibi ilişkiler eklenecek
        // $sales = $customer->sales()->latest()->get();
        // $services = $customer->services()->latest()->get();

        return view('admin.customers.show', compact('customer'));
    }

    /**
     * Yeni müşteri formu
     */
    public function create(): View
    {
        return view('admin.customers.create');
    }

    /**
     * Yeni müşteri kaydet
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('customers', 'email')],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        Customer::create($data);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Müşteri başarıyla eklendi.');
    }

    /**
     * Düzenleme formu
     */
    public function edit(Customer $customer): View
    {
        return view('admin.customers.edit', compact('customer'));
    }

    /**
     * Güncelle
     */
    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('customers', 'email')->ignore($customer->id)],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $customer->update($data);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Müşteri başarıyla güncellendi.');
    }

    /**
     * Sil (soft delete)
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Müşteri silindi.');
    }

    /**
     * CSV Export
     */
    public function exportCsv(Request $request)
    {
        $fileName = 'musteriler_' . now()->format('Y-m-d_His') . '.csv';

        $query = Customer::query();
        if ($q = trim((string) $request->get('q'))) {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';
            $query->where(function ($q2) use ($like) {
                $q2->where('first_name', 'like', $like)
                    ->orWhere('last_name', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('address', 'like', $like)
                    ->orWhere('notes', 'like', $like);
            });
        }

        $customers = $query->orderBy('first_name')->orderBy('last_name')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $callback = function () use ($customers) {
            $out = fopen('php://output', 'w');
            fwrite($out, chr(239).chr(187).chr(191)); // UTF-8 BOM
            fputcsv($out, ['first_name','last_name','phone','email','address','notes'], ',');
            foreach ($customers as $c) {
                fputcsv($out, [
                    $c->first_name,
                    $c->last_name,
                    $c->phone,
                    $c->email,
                    $c->address,
                    $c->notes,
                ], ',');
            }
            fclose($out);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Excel Export (HTML tablo)
     */
    public function exportExcel(Request $request)
    {
        $fileName = 'musteriler_' . now()->format('Y-m-d_His') . '.xls';

        $query = Customer::query();
        if ($q = trim((string) $request->get('q'))) {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';
            $query->where(function ($q2) use ($like) {
                $q2->where('first_name', 'like', $like)
                    ->orWhere('last_name', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('address', 'like', $like)
                    ->orWhere('notes', 'like', $like);
            });
        }

        $customers = $query->orderBy('first_name')->orderBy('last_name')->get();

        $html = view('admin.customers._export_table', compact('customers'))->render();

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', "attachment; filename={$fileName}");
    }

    /**
     * CSV Import
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();

        $handle = fopen($path, 'r');
        if ($handle === false) {
            return back()->with('error', 'Dosya açılamadı.');
        }

        $header = fgetcsv($handle, 0, ',');
        if (!$header) {
            fclose($handle);
            return back()->with('error', 'Boş veya hatalı CSV.');
        }
        $header = array_map(fn($h) => strtolower(trim((string) $h)), $header);

        $map = [
            'first_name' => array_search('first_name', $header, true),
            'last_name' => array_search('last_name', $header, true),
            'phone' => array_search('phone', $header, true),
            'email' => array_search('email', $header, true),
            'address' => array_search('address', $header, true),
            'notes' => array_search('notes', $header, true),
        ];

        $count = 0;
        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            $data = [];
            foreach ($map as $key => $idx) {
                $data[$key] = $idx !== false && isset($row[$idx]) ? trim((string) $row[$idx]) : null;
            }
            if (empty($data['first_name']) && empty($data['last_name'])) {
                continue;
            }
            // Upsert by email if exists, else by phone, else insert new
            if (!empty($data['email'])) {
                Customer::updateOrCreate(['email' => $data['email']], $data);
            } elseif (!empty($data['phone'])) {
                Customer::updateOrCreate(['phone' => $data['phone']], $data);
            } else {
                Customer::create($data);
            }
            $count++;
        }
        fclose($handle);

        return back()->with('success', "$count müşteri içe aktarıldı/güncellendi.");
    }
}

