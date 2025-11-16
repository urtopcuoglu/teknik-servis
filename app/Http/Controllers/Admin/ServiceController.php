<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRecord;
use App\Models\ServiceUpdate;
use App\Models\Customer;
use App\Models\User;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->get('status');
        $search = $request->get('search');

        $query = ServiceRecord::with(['customer', 'receivedBy'])
            ->orderByDesc('received_date')
            ->orderByDesc('id');

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $search) . '%';
            $query->where(function ($q) use ($like) {
                $q->where('record_number', 'like', $like)
                    ->orWhere('brand', 'like', $like)
                    ->orWhere('model', 'like', $like)
                    ->orWhereHas('customer', function ($q2) use ($like) {
                        $q2->where('first_name', 'like', $like)
                            ->orWhere('last_name', 'like', $like);
                    });
            });
        }

        $records = $query->paginate(20)->withQueryString();

        // İstatistikler
        $stats = [
            'yeni' => ServiceRecord::where('status', 'yeni')->count(),
            'parca_bekleniyor' => ServiceRecord::where('status', 'parca_bekleniyor')->count(),
            'atolyede' => ServiceRecord::where('status', 'atolyede')->count(),
            'hazir' => ServiceRecord::where('status', 'hazir')->count(),
        ];

        return view('admin.service.index', [
            'records' => $records,
            'status' => $status,
            'search' => $search,
            'stats' => $stats,
        ]);
    }

    public function create(): View
    {
        return view('admin.service.create', [
            'customers' => Customer::orderBy('first_name')->orderBy('last_name')->get(),
            'staff' => Staff::with('user')->orderBy('first_name')->orderBy('last_name')->get(),
            'users' => \App\Models\User::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'problem_description' => ['required', 'string'],
            'staff_id' => ['required', 'exists:staff,id'],
            'received_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $staff = Staff::with('user')->find($data['staff_id']);
        if (!$staff || !$staff->user_id) {
            return back()->withInput()->with('error', 'Seçilen personelin bağlı bir kullanıcı hesabı yok. Önce personeli bir kullanıcı ile eşleştirin.');
        }

        $record = ServiceRecord::create([
            'customer_id' => $data['customer_id'],
            'brand' => $data['brand'],
            'model' => $data['model'],
            'problem_description' => $data['problem_description'],
            'received_by' => $staff->user_id,
            'handled_by' => $staff->user_id,
            'received_date' => $data['received_date'],
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('admin.service.show', $record)
            ->with('success', 'Servis kaydı oluşturuldu. Kayıt No: ' . $record->record_number);
    }

    public function show(ServiceRecord $service): View
    {
        $service->load(['customer', 'receivedBy', 'updates.updatedBy']);

        return view('admin.service.show', [
            'record' => $service,
        ]);
    }

    public function edit(ServiceRecord $service): View
    {
        $selectedStaffId = Staff::where('user_id', $service->received_by)->value('id');
        return view('admin.service.edit', [
            'record' => $service,
            'customers' => Customer::orderBy('first_name')->orderBy('last_name')->get(),
            'staff' => Staff::with('user')->orderBy('first_name')->orderBy('last_name')->get(),
            'users' => \App\Models\User::orderBy('name')->get(),
            'selectedStaffId' => $selectedStaffId,
        ]);
    }

    public function update(Request $request, ServiceRecord $service): RedirectResponse
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'problem_description' => ['required', 'string'],
            'staff_id' => ['required', 'exists:staff,id'],
            'received_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'cost' => ['nullable', 'numeric', 'min:0'],
        ]);

        $staff = Staff::with('user')->find($data['staff_id']);
        if (!$staff || !$staff->user_id) {
            return back()->withInput()->with('error', 'Seçilen personelin bağlı bir kullanıcı hesabı yok. Önce personeli bir kullanıcı ile eşleştirin.');
        }

        $service->update([
            'customer_id' => $data['customer_id'],
            'brand' => $data['brand'],
            'model' => $data['model'],
            'problem_description' => $data['problem_description'],
            'received_by' => $staff->user_id,
            'handled_by' => $staff->user_id,
            'received_date' => $data['received_date'],
            'notes' => $data['notes'] ?? null,
            'cost' => $data['cost'] ?? null,
        ]);

        return redirect()->route('admin.service.show', $service)
            ->with('success', 'Servis kaydı güncellendi.');
    }

    public function updateStatus(Request $request, ServiceRecord $service): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:yeni,parca_bekleniyor,atolyede,hazir,teslim_edildi,iptal'],
            'note' => ['nullable', 'string'],
        ]);

        return DB::transaction(function () use ($service, $data) {
            $oldStatus = $service->status;

            // Durum güncelle
            $service->update(['status' => $data['status']]);

            // Teslim edildi ise completed_date ekle
            if ($data['status'] === 'teslim_edildi' && !$service->completed_date) {
                $service->update(['completed_date' => now()]);
            }

            // Güncelleme kaydı oluştur
            ServiceUpdate::create([
                'service_record_id' => $service->id,
                'old_status' => $oldStatus,
                'new_status' => $data['status'],
                'note' => $data['note'] ?? null,
                'updated_by' => auth()->id(),
            ]);

            return redirect()->route('admin.service.show', $service)
                ->with('success', 'Durum güncellendi: ' . $service->status_label);
        });
    }

    public function destroy(ServiceRecord $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('admin.service.index')
            ->with('success', 'Servis kaydı silindi.');
    }
}

