@extends('layouts.admin')

@section('title', 'FAQs')

@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">FAQs</h2>
            <p class="panel-subtitle">Questions shown in the accordion on the Process page.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.faqs.store') }}" class="mb-2">
        @csrf
        <div class="form-field">
            <label>Question</label>
            <input type="text" name="question" value="{{ old('question') }}" required>
        </div>
        <div class="form-field mt-1">
            <label>Answer</label>
            <textarea name="answer" rows="2" required>{{ old('answer') }}</textarea>
        </div>
        <div class="form-field mt-1" style="max-width:300px">
            <label>Category (optional)</label>
            <input type="text" name="category" value="{{ old('category') }}" placeholder="e.g. Pricing">
        </div>
        <button type="submit" class="btn-admin btn-primary-admin mt-1">Add FAQ</button>
    </form>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>#</th><th>Question</th><th>Answer</th><th>Active</th><th style="text-align:right">Actions</th></tr>
            </thead>
            <tbody>
                @forelse($faqs as $index => $faq)
                    @php $formId = 'faq-edit-' . $faq->id; @endphp
                    <tr>
                        <td>
                            <form id="{{ $formId }}" method="POST" action="{{ route('admin.faqs.update', $faq) }}" style="display:none">
                                @csrf @method('PUT')
                            </form>
                            {{ $index + 1 }}
                        </td>
                        <td><input type="text" name="question" value="{{ $faq->question }}" form="{{ $formId }}" style="width:100%;padding:0.4rem 0.6rem;border:1px solid var(--admin-border);border-radius:6px"></td>
                        <td><textarea name="answer" rows="2" form="{{ $formId }}" style="width:100%;padding:0.4rem 0.6rem;border:1px solid var(--admin-border);border-radius:6px">{{ $faq->answer }}</textarea></td>
                        <td><input type="hidden" name="category" value="{{ $faq->category }}" form="{{ $formId }}"><input type="checkbox" name="is_active" value="1" form="{{ $formId }}" {{ $faq->is_active ? 'checked' : '' }}></td>
                        <td style="text-align:right;white-space:nowrap">
                            <button type="submit" form="{{ $formId }}" class="btn-admin btn-ghost-admin btn-sm-admin">Save</button>
                            <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="inline-form" data-confirm="Delete this FAQ?">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-admin btn-danger-admin btn-sm-admin">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted" style="text-align:center;padding:2rem">No FAQs.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
