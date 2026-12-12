<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Enquiry::with('tour')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $enquiries = $query->paginate(20)->withQueryString();

        $stats = [
            'total' => Enquiry::count(),
            'pending' => Enquiry::where('status', 'pending')->count(),
            'contacted' => Enquiry::where('status', 'contacted')->count(),
            'converted' => Enquiry::where('status', 'converted')->count(),
        ];

        return view('admin.enquiries.index', compact('enquiries', 'stats'));
    }

    public function show(Enquiry $enquiry)
    {
        $enquiry->load('tour');

        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function updateStatus(Request $request, Enquiry $enquiry)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,contacted,converted,closed',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        $enquiry->update($validated);

        return back()->with('success', 'Anfragestatus wurde aktualisiert.');
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('success', 'Anfrage '.$enquiry->reference.' wurde gelöscht.');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
        ])['ids'];

        $deleted = Enquiry::whereIn('id', $ids)->delete();

        return back()->with('success', $deleted.' '.($deleted === 1 ? 'Anfrage' : 'Anfragen').' gelöscht.');
    }
}
