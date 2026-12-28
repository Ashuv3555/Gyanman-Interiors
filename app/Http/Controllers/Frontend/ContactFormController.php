<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ConsultationLead;
use App\Services\WhatsAppService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContactFormController extends Controller
{
    public function __construct(private WhatsAppService $whatsapp) {}

    /**
     * Validate the consultation form, optionally log the lead,
     * and return the WhatsApp redirect URL.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^[0-9\s+\-()]{10,20}$/'],
            'city' => ['required', 'string', 'max:80'],
            'property_type' => ['required', 'string', 'max:80'],
            'budget_range' => ['required', 'string', 'max:80'],
            'timeline' => ['required', 'string', 'max:80'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'full_name.required' => 'Full name is required',
            'phone.required' => 'Phone number is required',
            'phone.regex' => 'Please enter a valid phone number',
            'city.required' => 'City is required',
            'property_type.required' => 'Property type is required',
            'budget_range.required' => 'Budget is required',
            'timeline.required' => 'Timeline is required',
        ]);

        $message = $this->whatsapp->consultationMessage($validated);
        $redirectUrl = 'https://wa.me/' . preg_replace('/\D+/', '', \App\Models\SiteSetting::get('whatsapp', 'number', '919670309308')) . '?text=' . urlencode($message);

        // Log the lead for audit (toggleable via settings)
        $logLeads = (bool) \App\Models\SiteSetting::get('whatsapp', 'log_leads', true);
        $leadSaved = false;
        if ($logLeads) {
            try {
                ConsultationLead::create([
                    'full_name' => $validated['full_name'],
                    'phone' => $validated['phone'],
                    'city' => $validated['city'],
                    'property_type' => $validated['property_type'],
                    'budget_range' => $validated['budget_range'],
                    'timeline' => $validated['timeline'],
                    'notes' => $validated['notes'] ?? null,
                    'source_page' => $request->input('source_page', 'contact'),
                    'context_label' => 'Consultation Form',
                    'whatsapp_redirect_url' => $redirectUrl,
                    'status' => 'new',
                    'ip_address' => $request->ip(),
                    'user_agent' => substr((string) $request->userAgent(), 0, 500),
                ]);
                $leadSaved = true;
            } catch (\Throwable $e) {
                Log::warning('Lead logging failed: ' . $e->getMessage());
                // Do not block WhatsApp redirect if lead logging fails
            }
        }

        return response()->json([
            'success' => true,
            'lead_saved' => $leadSaved,
            'redirect_url' => $redirectUrl,
        ]);
    }
}
