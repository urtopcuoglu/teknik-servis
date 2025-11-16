<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    /**
     * Listeleme + arama/filtreleme
     */
    public function index(Request $request): View
    {
        $q = trim((string) $request->get('q'));
        $type = trim((string) $request->get('type'));
        $tag = trim((string) $request->get('tag'));

        $contacts = Contact::query()
            ->when($q !== '', function ($query) use ($q) {
                $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';
                $query->where(function ($q2) use ($like) {
                    $q2->where('name', 'like', $like)
                        ->orWhere('company', 'like', $like)
                        ->orWhere('position', 'like', $like)
                        ->orWhere('phone', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('notes', 'like', $like)
                        ->orWhere('tags', 'like', $like);
                });
            })
            ->when($type !== '', function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->when($tag !== '', function ($query) use ($tag) {
                $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $tag) . '%';
                $query->where('tags', 'like', $like);
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.contacts.index', compact('contacts', 'q', 'type', 'tag'));
    }

    /** Yeni kişi formu */
    public function create(): View
    {
        return view('admin.contacts.create');
    }

    /** Yeni kişi kaydet */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('contacts', 'email')],
            'notes' => ['nullable', 'string'],
            'type' => ['nullable', Rule::in(['tedarikci', 'musteri', 'diger'])],
            'tags' => ['nullable', 'string', 'max:255'],
        ]);

        Contact::create($data);

        return redirect()->route('admin.contacts.index')
            ->with('success', 'Kişi başarıyla eklendi.');
    }

    /** Düzenleme formu */
    public function edit(Contact $contact): View
    {
        return view('admin.contacts.edit', compact('contact'));
    }

    /** Güncelle */
    public function update(Request $request, Contact $contact): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('contacts', 'email')->ignore($contact->id)],
            'notes' => ['nullable', 'string'],
            'type' => ['nullable', Rule::in(['tedarikci', 'musteri', 'diger'])],
            'tags' => ['nullable', 'string', 'max:255'],
        ]);

        $contact->update($data);

        return redirect()->route('admin.contacts.index')
            ->with('success', 'Kişi başarıyla güncellendi.');
    }

    /** Sil */
    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return redirect()->route('admin.contacts.index')
            ->with('success', 'Kişi silindi.');
    }

    /** CSV Export */
    public function exportCsv(Request $request)
    {
        $fileName = 'rehber_' . now()->format('Y-m-d_His') . '.csv';

        $query = Contact::query();
        if ($q = trim((string) $request->get('q'))) {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';
            $query->where(function ($q2) use ($like) {
                $q2->where('name', 'like', $like)
                    ->orWhere('company', 'like', $like)
                    ->orWhere('position', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('notes', 'like', $like)
                    ->orWhere('tags', 'like', $like);
            });
        }
        if ($type = trim((string) $request->get('type'))) {
            $query->where('type', $type);
        }
        if ($tag = trim((string) $request->get('tag'))) {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $tag) . '%';
            $query->where('tags', 'like', $like);
        }

        $contacts = $query->orderBy('name')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $callback = function () use ($contacts) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for Excel
            fwrite($out, chr(239).chr(187).chr(191));
            // Header
            fputcsv($out, ['name','company','position','phone','email','type','tags','notes'], delimiter: ',');
            foreach ($contacts as $c) {
                fputcsv($out, [
                    $c->name,
                    $c->company,
                    $c->position,
                    $c->phone,
                    $c->email,
                    $c->type,
                    $c->tags,
                    $c->notes,
                ], delimiter: ',');
            }
            fclose($out);
        };

        return Response::stream($callback, 200, $headers);
    }

    /** Excel Export (XLS - HTML tablosu, Excel açabilir) */
    public function exportExcel(Request $request)
    {
        $fileName = 'rehber_' . now()->format('Y-m-d_His') . '.xls';

        $query = Contact::query();
        if ($q = trim((string) $request->get('q'))) {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';
            $query->where(function ($q2) use ($like) {
                $q2->where('name', 'like', $like)
                    ->orWhere('company', 'like', $like)
                    ->orWhere('position', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('notes', 'like', $like)
                    ->orWhere('tags', 'like', $like);
            });
        }
        if ($type = trim((string) $request->get('type'))) {
            $query->where('type', $type);
        }
        if ($tag = trim((string) $request->get('tag'))) {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $tag) . '%';
            $query->where('tags', 'like', $like);
        }

        $contacts = $query->orderBy('name')->get();

        $html = view('admin.contacts._export_table', compact('contacts'))->render();

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', "attachment; filename={$fileName}");
    }

    /** CSV Import */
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

        // Try to detect header
        $header = fgetcsv($handle, 0, ',');
        if (!$header) {
            fclose($handle);
            return back()->with('error', 'Boş veya hatalı CSV.');
        }
        $header = array_map(fn($h) => strtolower(trim((string) $h)), $header);

        $map = [
            'name' => array_search('name', $header, true),
            'company' => array_search('company', $header, true),
            'position' => array_search('position', $header, true),
            'phone' => array_search('phone', $header, true),
            'email' => array_search('email', $header, true),
            'type' => array_search('type', $header, true),
            'tags' => array_search('tags', $header, true),
            'notes' => array_search('notes', $header, true),
        ];

        $count = 0;
        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            $data = [];
            foreach ($map as $key => $idx) {
                $data[$key] = $idx !== false && isset($row[$idx]) ? trim((string) $row[$idx]) : null;
            }
            if (empty($data['name']) && empty($data['email']) && empty($data['phone'])) {
                continue; // skip empty lines
            }
            // Normalize type
            if (!in_array($data['type'], ['tedarikci','musteri','diger', null], true)) {
                $data['type'] = 'diger';
            }
            // Upsert by email if available, otherwise by name+phone
            if (!empty($data['email'])) {
                Contact::updateOrCreate(['email' => $data['email']], $data);
            } else {
                Contact::updateOrCreate([
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                ], $data);
            }
            $count++;
        }
        fclose($handle);

        return back()->with('success', "$count kayıt içe aktarıldı/güncellendi.");
    }
}
