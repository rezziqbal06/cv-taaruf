<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaarufInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminInquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $query = TaarufInquiry::query()->latest();
        if (array_key_exists($status, TaarufInquiry::statusLabels())) {
            $query->where('status', $status);
        }

        $inquiries = $query->paginate(12)->withQueryString();

        return view('admin.inquiries.index', [
            'inquiries' => $inquiries,
            'activeStatus' => $status,
            'statusLabels' => TaarufInquiry::statusLabels(),
        ]);
    }

    public function show(TaarufInquiry $inquiry): View
    {
        return view('admin.inquiries.show', [
            'inquiry' => $inquiry,
            'statusLabels' => TaarufInquiry::statusLabels(),
        ]);
    }

    public function update(Request $request, TaarufInquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,reviewed,scheduled,closed'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry->update($validated);

        return redirect()
            ->route('admin.inquiries.show', $inquiry)
            ->with('status', 'Status pengajuan berhasil diperbarui.');
    }

    public function destroy(TaarufInquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()
            ->route('admin.inquiries.index')
            ->with('status', 'Pengajuan ta\'aruf telah dihapus.');
    }
}
