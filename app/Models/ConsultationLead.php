<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultationLead extends Model
{
    protected $fillable = [
        'full_name', 'phone', 'city', 'property_type', 'budget_range',
        'timeline', 'notes', 'source_page', 'context_label',
        'whatsapp_redirect_url', 'status', 'ip_address', 'user_agent',
    ];

    public const STATUSES = ['new', 'contacted', 'converted', 'closed'];
}
