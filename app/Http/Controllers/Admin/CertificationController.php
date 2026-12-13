<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificationController extends Controller
{
    public function index()
    {
        $certifications = Certification::orderBy('sort_order')->latest()->get();
        return view('admin.certifications.index', compact('certifications'));
    }

    public function create()
    {
        return view('admin.certifications.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'               => 'required|string|max:255',
            'certificate_number' => 'nullable|string|max:255',
            'issuer'             => 'nullable|string|max:255',
            'issue_date'         => 'nullable|date',
            'expiry_date'        => 'nullable|date|after_or_equal:issue_date',
            'description'        => 'nullable|string',
            'is_visible'         => 'boolean',
            'status'             => 'required|in:active,expired,pending',
            'sort_order'         => 'nullable|integer|min:0',
            'logo'               => 'nullable|image|mimes:jpeg,jpg,png,webp,svg|max:1024',
            'document'           => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $data['is_visible'] = $request->boolean('is_visible', true);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('certifications', 'public');
        }
        if ($request->hasFile('document')) {
            $data['document_path'] = $request->file('document')->store('certifications/docs', 'public');
        }

        Certification::create($data);

        return redirect()->route('admin.certifications.index')
            ->with('success', 'Sertifikasi berhasil ditambahkan.');
    }

    public function edit(Certification $certification)
    {
        return view('admin.certifications.edit', compact('certification'));
    }

    public function update(Request $request, Certification $certification)
    {
        $data = $request->validate([
            'name'               => 'required|string|max:255',
            'certificate_number' => 'nullable|string|max:255',
            'issuer'             => 'nullable|string|max:255',
            'issue_date'         => 'nullable|date',
            'expiry_date'        => 'nullable|date|after_or_equal:issue_date',
            'description'        => 'nullable|string',
            'is_visible'         => 'boolean',
            'status'             => 'required|in:active,expired,pending',
            'sort_order'         => 'nullable|integer|min:0',
            'logo'               => 'nullable|image|mimes:jpeg,jpg,png,webp,svg|max:1024',
            'document'           => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $data['is_visible'] = $request->boolean('is_visible', true);

        if ($request->hasFile('logo')) {
            if ($certification->logo_path) {
                Storage::disk('public')->delete($certification->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('certifications', 'public');
        }
        if ($request->hasFile('document')) {
            if ($certification->document_path) {
                Storage::disk('public')->delete($certification->document_path);
            }
            $data['document_path'] = $request->file('document')->store('certifications/docs', 'public');
        }

        $certification->update($data);

        return redirect()->route('admin.certifications.index')
            ->with('success', 'Sertifikasi berhasil diperbarui.');
    }

    public function destroy(Certification $certification)
    {
        if ($certification->logo_path) {
            Storage::disk('public')->delete($certification->logo_path);
        }
        if ($certification->document_path) {
            Storage::disk('public')->delete($certification->document_path);
        }
        $certification->delete();

        return redirect()->route('admin.certifications.index')
            ->with('success', 'Sertifikasi berhasil dihapus.');
    }
}
