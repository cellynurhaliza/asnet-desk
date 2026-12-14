@extends('layouts.app')

@section('title', __('messages.ticket_detail'))
@section('page-title', __('messages.ticket_detail'))

@section('content')
    @php
        $statusColors = [
            'New' => 'bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400',
            'In Progress' => 'bg-yellow-50 text-yellow-600 dark:bg-yellow-500/10 dark:text-yellow-400',
            'Technician En Route' => 'bg-purple-50 text-purple-600 dark:bg-purple-500/10 dark:text-purple-400',
            'In Repair' => 'bg-orange-50 text-orange-600 dark:bg-orange-500/10 dark:text-orange-400',
            'Awaiting Customer' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400',
            'Completed' => 'bg-green-50 text-green-600 dark:bg-green-500/10 dark:text-green-400',
            'Cancelled' => 'bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400',
        ];

        $priorityColors = [
            'Urgent' => 'bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400',
            'High' => 'bg-orange-50 text-orange-600 dark:bg-orange-500/10 dark:text-orange-400',
            'Medium' => 'bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400',
            'Low' => 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300',
        ];

        $status = $ticket->ticket_status;
        $priority = $ticket->priority ?? 'Medium';

        $statusClass = $statusColors[$status] ?? 'bg-gray-100 text-gray-600';
        $priorityClass = $priorityColors[$priority] ?? $priorityColors['Medium'];
    @endphp

    <div class="space-y-5">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-white">
                        {{ $ticket->name }}
                    </h3>

                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $statusClass }}">
                        {{ __('messages.' . \Illuminate\Support\Str::slug($status, '_')) }}
                    </span>
                </div>

                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('messages.ticket') }} #{{ $ticket->ticket_code }}
                </p>
            </div>

            <a href="{{ route('customer.tickets.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800">

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                {{ __('messages.back_to_my_tickets') }}
            </a>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">

            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h4 class="font-semibold text-gray-800 dark:text-white">
                        {{ __('messages.ticket_overview') }}
                    </h4>

                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {{ __('messages.current_information_about_your_support_request') }}
                    </p>
                </div>

                <div
                    class="hidden h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/10 sm:flex">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2Z" />
                    </svg>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        {{ __('messages.ticket_id') }}
                    </p>
                    <p class="mt-2 text-sm font-semibold text-gray-800 dark:text-white">
                        {{-- #{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }} --}}
                        #{{ $ticket->ticket_code }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        {{ __('messages.category') }}
                    </p>
                    <p class="mt-2 text-sm font-semibold text-gray-800 dark:text-white">
                        {{ $ticket->category?->category_name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        {{ __('messages.reporting_time') }}
                    </p>
                    <p class="mt-2 text-sm font-semibold text-gray-800 dark:text-white">
                        {{ $ticket->reporting_time?->locale(app()->getLocale())->translatedFormat('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        {{ __('messages.issue_started') }}
                    </p>
                    <p class="mt-2 text-sm font-semibold text-gray-800 dark:text-white">
                        {{ $ticket->incident_started_at?->locale(app()->getLocale())->translatedFormat('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        {{ __('messages.ticket_priority') }}
                    </p>
                    <div class="mt-2">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $priorityClass }}">
                            {{ __('messages.' . strtolower($priority)) }}
                        </span>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        {{ __('messages.ticket_status') }}
                    </p>
                    <div class="mt-2">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $statusClass }}">
                            {{ __('messages.' . \Illuminate\Support\Str::slug($status, '_')) }}
                        </span>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        {{ __('messages.assigned_technicians') }}
                    </p>

                    <div class="mt-2 flex flex-wrap gap-2">
                        @forelse ($ticket->technicians as $technician)
                            <span
                                class="inline-flex items-center gap-1.5 rounded-lg bg-gray-100 px-2.5 py-1.5 text-xs font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m12-13a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm2 5h4m-2-2v4" />
                                </svg>

                                {{ $technician->technician_name }}
                            </span>
                        @empty
                            <span class="text-sm text-gray-400">
                                {{ __('messages.not_assigned_yet') }}
                            </span>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">

            <div class="mb-4 flex items-center gap-3">
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 10h8M8 14h5m-9 7h16a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z" />
                    </svg>
                </div>

                <div>
                    <h4 class="font-semibold text-gray-800 dark:text-white">
                        {{ __('messages.complaint_details') }}
                    </h4>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        {{ __('messages.description_of_the_reported_issue') }}
                    </p>
                </div>
            </div>

            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-800/50">
                <p class="whitespace-pre-line text-sm leading-7 text-gray-600 dark:text-gray-300">
                    {{ $ticket->complaint ?: '-' }}</p>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">

            <div class="mb-4 flex items-center gap-3">
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-50 text-green-600 dark:bg-green-500/10 dark:text-green-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6" />
                    </svg>
                </div>

                <div>
                    <h4 class="font-semibold text-gray-800 dark:text-white">
                        {{ __('messages.response_/_action') }}
                    </h4>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        {{ __('messages.updates_and_resolution_from_the_support_team') }}
                    </p>
                </div>
            </div>


            @if (
                $ticket->customer_confirmation_required &&
                    $ticket->ticket_status === 'Awaiting Customer' &&
                    $ticket->customer_confirmation_status === 'Pending')
                <div
                    class="overflow-hidden rounded-xl border border-amber-200 bg-white dark:border-amber-500/30 dark:bg-white/[0.03]">

                    <div
                        class="border-b border-amber-200 bg-amber-50 px-6 py-5 dark:border-amber-500/30 dark:bg-amber-500/10">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                            {{ __('messages.ticket_resolution_confirmation') }}
                        </h3>

                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                            {{ __('messages.our_team_has_completed_the_handling_process') }}
                            {{ __('messages.please_confirm_whether_your_issue_has_been_resolved') }}
                        </p>
                    </div>

                    <div class="space-y-4 p-6">

                        <p class="font-medium text-gray-800 dark:text-white">
                            {{ __('messages.has_your_issue_been_resolved') }}?
                        </p>

                        <form action="{{ route('customer.tickets.resolution', $ticket->id) }}" method="POST"
                            id="resolutionForm">
                            @csrf

                            <div class="space-y-3">

                                <label
                                    class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-200 p-4 hover:border-green-500 dark:border-gray-700">
                                    <input type="radio" name="answer" value="yes" required
                                        onchange="toggleResolutionNote()" class="h-4 w-4 text-green-600">

                                    <div>
                                        <p class="font-medium text-green-600">
                                            {{ __('messages.yes,_my_issue_is_resolved') }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ __('messages.the_issue_has_been_completely_resolved') }}
                                        </p>
                                    </div>
                                </label>

                                <label
                                    class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-200 p-4 hover:border-red-500 dark:border-gray-700">
                                    <input type="radio" name="answer" value="no" required
                                        onchange="toggleResolutionNote()" class="h-4 w-4 text-red-600">

                                    <div>
                                        <p class="font-medium text-red-600">
                                            {{ __('messages.no,_the_issue_still_persists') }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ __('messages.the_issue_has_not_been_completely_resolved') }}
                                        </p>
                                    </div>
                                </label>

                            </div>

                            <div id="resolutionNoteContainer" class="mt-5 hidden">

                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ __('messages.please_describe_the_remaining_issue') }}
                                    <span class="text-red-500">*</span>
                                </label>

                                <textarea name="customer_resolution_note" id="customer_resolution_note" rows="4" maxlength="5000"
                                    placeholder="{{ __('messages.explain_which_part_of_the_issue_has_not_been_resolved') }}..."
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">{{ old('customer_resolution_note') }}</textarea>

                                @error('customer_resolution_note')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror

                            </div>

                            @error('answer')
                                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                            @enderror

                            <div class="mt-5 flex justify-end">
                                <button type="submit"
                                    class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                                    {{ __('messages.submit_confirmation') }}
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            @endif

            @if ($ticket->customer_confirmation_status === 'Not Resolved' && $ticket->customer_resolution_note)
                <div class="rounded-xl border border-red-200 bg-red-50 p-5 dark:border-red-500/30 dark:bg-red-500/10">
                    <h3 class="font-semibold text-red-700 dark:text-red-400">
                        {{ __('messages.your_issue_is_still_unresolved') }}
                    </h3>

                    <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                        {{ $ticket->customer_resolution_note }}
                    </p>

                    <p class="mt-3 text-xs text-gray-500">
                        {{ __('messages.your_feedback_has_been_submitted_to_the_administrator') }}
                    </p>
                </div>
            @endif

            <script>
                function toggleResolutionNote() {
                    const selected = document.querySelector(
                        'input[name="answer"]:checked'
                    );

                    const container = document.getElementById(
                        'resolutionNoteContainer'
                    );

                    const textarea = document.getElementById(
                        'customer_resolution_note'
                    );

                    const isNo = selected && selected.value === 'no';

                    container.classList.toggle('hidden', !isNo);
                    textarea.required = !!isNo;

                    if (!isNo) {
                        textarea.value = '';
                    }
                }

                document.addEventListener('DOMContentLoaded', function() {
                    toggleResolutionNote();
                });
            </script>


            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-800/50">
                @if ($ticket->action)
                    <p class="whitespace-pre-line text-sm leading-7 text-gray-600 dark:text-gray-300">
                        {{ $ticket->action }}</p>
                @else
                    <p class="text-sm italic text-gray-400">
                        {{ __('messages.no_response_or_action_has_been_recorded_yet') }}
                    </p>
                @endif
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">

            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h4 class="font-semibold text-gray-800 dark:text-white">
                        {{ __('messages.activity_history') }}
                    </h4>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {{ __('messages.track_the_progress_and_updates_of_your_ticket') }}
                    </p>
                </div>

                <span
                    class="rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                    {{ $ticket->activities->where('activity_type', '!=', 'Note Added')->count() }} {{ __('messages.activities') }}
                </span>
            </div>

            <div class="mt-5">
                @forelse ($ticket->activities->where('activity_type', '!=', 'Note Added')->sortBy('id') as $activity)
                    <div class="relative flex gap-4 pb-6 last:pb-0">

                        <div class="relative flex w-7 shrink-0 justify-center">
                            <span
                                class="relative z-10 mt-1 h-3 w-3 rounded-full ring-4
                        {{ $activity->hasPhotos()
                            ? 'bg-blue-500 ring-green-50 dark:ring-green-500/10'
                            : 'bg-blue-500 ring-blue-50 dark:ring-blue-500/10' }}">
                            </span>

                            @unless ($loop->last)
                                <span class="absolute top-4 h-full w-px bg-gray-200 dark:bg-gray-700"></span>
                            @endunless
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                <span class="text-sm font-semibold text-gray-800 dark:text-white">
                                    {{ $activity->performed_by ?? __('messages.administrator') }}
                                </span>

                                <span class="text-xs text-gray-400">·</span>

                                <span class="text-sm font-medium text-gray-600 dark:text-gray-300">
                                    {{ $activity->activity_type }}
                                </span>
                            </div>

                            <p
                                class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-gray-600 dark:text-gray-300">
                                {{ $activity->description }}
                            </p>

                            @if ($activity->hasPhotos())
                                <div class="mt-3 flex flex-wrap gap-3">
                                    @foreach ($activity->photos as $photo)
                                        <button type="button" onclick="openTicketPhoto(@js(asset('storage/' . $photo->photo_path)))"
                                            class="group overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
                                            <img src="{{ asset('storage/' . $photo->photo_path) }}" alt="{{ __('messages.ticket_photo') }}"
                                                class="h-24 w-24 object-cover transition duration-200 group-hover:scale-105">
                                        </button>
                                    @endforeach
                                </div>
                            @endif

                            <p class="mt-2 text-xs text-gray-400">
                                {{ $activity->created_at?->locale(app()->getLocale())->translatedFormat('d M Y, H:i') }}
                            </p>
                        </div>

                    </div>
                @empty
                    <div
                        class="rounded-xl border border-dashed border-gray-200 px-4 py-8 text-center dark:border-gray-700">
                        <p class="text-sm text-gray-400">
                            {{ __('messages.no_activity_history_available') }}
                        </p>
                    </div>
                @endforelse
            </div>

        </div>

        <div id="ticketPhotoModal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/80 p-4"
            onclick="closeTicketPhoto()">

            <div class="relative max-h-[90vh] max-w-5xl" onclick="event.stopPropagation()">
                <button type="button" onclick="closeTicketPhoto()"
                    class="absolute -right-3 -top-3 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-white text-gray-700 shadow-lg transition hover:bg-gray-200">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <img id="ticketPhotoPreview" src="" alt="{{ __('messages.ticket_photo_preview') }}"
                    class="max-h-[85vh] max-w-full rounded-xl object-contain shadow-2xl">
            </div>
        </div>

        <script>
            function openTicketPhoto(imageUrl) {
                const modal = document.getElementById('ticketPhotoModal');
                const image = document.getElementById('ticketPhotoPreview');

                image.src = imageUrl;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }

            function closeTicketPhoto() {
                const modal = document.getElementById('ticketPhotoModal');
                const image = document.getElementById('ticketPhotoPreview');

                modal.classList.add('hidden');
                modal.classList.remove('flex');
                image.src = '';
                document.body.style.overflow = '';
            }

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeTicketPhoto();
                }
            });
        </script>


    </div>
@endsection
