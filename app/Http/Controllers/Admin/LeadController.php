<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationLead;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $query = ConsultationLead::query();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $leads = $query->latest()->paginate(25);
        return view('admin.leads.index', compact('leads'));
    }

    public function update(Request $request, ConsultationLead $lead)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', ConsultationLead::STATUSES)],
        ]);
        $lead->update($data);
        return back()->with('success', 'Lead status updated.');
    }

    public function destroy(ConsultationLead $lead)
    {
        $lead->delete();
        return back()->with('success', 'Lead deleted.');
    }

    public function export(): StreamedResponse
    {
        $leads = ConsultationLead::latest()->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="consultation-leads-' . date('Y-m-d') . '.csv"',
        ];

        return response()->streamDownload(function () use ($leads) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Name', 'Phone', 'City', 'Property Type', 'Budget', 'Timeline', 'Notes', 'Source', 'Status', 'Date']);
            foreach ($leads as $lead) {
                fputcsv($out, [
                    $lead->id, $lead->full_name, $lead->phone, $lead->city,
                    $lead->property_type, $lead->budget_range, $lead->timeline,
                    $lead->notes, $lead->source_page, $lead->status,
                    $lead->created_at->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        }, 'consultation-leads.csv', $headers);
    }
}
