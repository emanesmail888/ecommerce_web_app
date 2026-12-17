@extends('admin.layouts.master')
@section('title', __('Contact messages'))

@section('content')
    <h1 class="mb-4">{{ __('Contact messages') }}</h1>
    <div class="panel">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead><tr><th>{{ __('Date') }}</th><th>{{ __('Name') }}</th><th>{{ __('Email') }}</th><th>{{ __('Message') }}</th></tr></thead>
                <tbody>
                    @forelse ($contacts as $contact)
                        <tr>
                            <td class="small text-nowrap">{{ $contact->created_at?->translatedFormat('d M Y H:i') }}</td>
                            <td>{{ $contact->name }} {{ $contact->surname }}</td>
                            <td><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td>
                            <td class="small" style="white-space:pre-line">{{ $contact->message }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-5">{{ __('No messages yet') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $contacts->links() }}</div>
@endsection
