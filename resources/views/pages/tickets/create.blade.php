@extends('layouts.app')

@section('title', __('messages.create_ticket') )
@section('page-title', __('messages.create_ticket'))

@section('content')

    <form action="{{ route('tickets.store') }}" method="POST" id="ticketForm">
        @csrf

        <div class="mx-auto max-w-6xl">

            <div
                class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-theme-sm dark:border-gray-800 dark:bg-gray-950">

                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-5 dark:border-gray-800">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                            {{ __('messages.create_new_ticket') }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-400">
                            {{ __('messages.enter_customer_information_and_ticket_details') }}
                        </p>
                    </div>

                    <a href="{{ route('dashboard') }}"
                        class="text-sm text-gray-400 transition hover:text-gray-700 dark:hover:text-white">
                        ✕
                    </a>
                </div>

                <div class="space-y-6 p-6">

                    <div>
                        <div class="mb-3 flex items-center justify-between">
                            <label class="text-sm font-semibold text-gray-700 dark:text-gray-200">
                                {{ __('messages.customer') }} <span class="text-error-500">*</span>
                            </label>

                            <span class="text-xs text-gray-400">
                                {{ $customers->count() }} {{ __('messages.customers') }}
                            </span>
                        </div>

                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <circle cx="11" cy="11" r="7" stroke-width="2" />
                                <path stroke-linecap="round" stroke-width="2" d="m16 16 4 4" />
                            </svg>

                            <input type="text" id="customerSearch"
                                placeholder="{{ __('messages.search_customer_name,_username,_or_phone_number') }}..." autocomplete="off"
                                class="w-full rounded-lg border border-gray-200 bg-white py-2.5 pl-10 pr-4 text-sm text-gray-700 outline-none transition placeholder:text-gray-400 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        </div>

                        <input type="hidden" name="new_customer_name" id="newCustomerName">

                        <div id="customerList"
                            class="mt-3 grid max-h-48 grid-cols-1 gap-2 overflow-y-auto sm:grid-cols-2 lg:grid-cols-3">

                            @forelse ($customers as $customer)
                                <label
                                    data-search="{{ strtolower(($customer->username ?? '') . ' ' . ($customer->pic ?? '') . ' ' . ($customer->phone_number ?? '')) }}"
                                    class="customer-item flex cursor-pointer items-center gap-3 rounded-lg border border-gray-200 px-3 py-3 transition hover:border-brand-400 hover:bg-gray-50 has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50/50 dark:border-gray-700 dark:hover:bg-gray-800 dark:has-[:checked]:border-brand-500 dark:has-[:checked]:bg-brand-500/10">

                                    <input type="radio" name="customer_id" value="{{ $customer->id }}"
                                        @checked(old('customer_id') == $customer->id) class="h-4 w-4 text-brand-500 focus:ring-brand-500">

                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-gray-800 dark:text-white">
                                            {{ $customer->pic }}
                                        </p>

                                        <p class="mt-1 truncate text-xs text-gray-400">
                                            {{ $customer->username ?? '-' }}
                                            ·
                                            {{ $customer->phone_number ?? '-' }}
                                        </p>
                                    </div>
                                </label>
                            @empty
                                <div class="col-span-full py-4 text-center text-sm text-gray-400">
                                    {{ __('messages.no_customers_available') }}
                                </div>
                            @endforelse
                        </div>

                        <div id="customerNoResult"
                            class="mt-3 hidden rounded-lg border border-dashed border-gray-300 p-4 text-center dark:border-gray-700">

                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ __('messages.customer_not_found') }}
                            </p>

                            <button type="button" id="addNewCustomerButton"
                                class="mt-3 inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600">

                                <span>+</span>
                                {{ __('messages.add_new_customer') }}
                            </button>
                        </div>

                        <div id="newCustomerPreview"
                            class="mt-3 hidden rounded-lg border border-brand-500 bg-brand-50 p-3 dark:bg-brand-500/10">

                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ __('messages.new_customer_selected') }}
                                    </p>

                                    <p id="newCustomerPreviewName"
                                        class="mt-1 text-sm font-semibold text-gray-800 dark:text-white">
                                    </p>
                                </div>

                                <button type="button" id="cancelNewCustomer"
                                    class="text-xs font-medium text-red-500 hover:text-red-600">
                                    {{ __('messages.cancel') }}
                                </button>
                            </div>
                        </div>

                        @error('customer_id')
                            <p class="mt-2 text-xs text-error-500">{{ $message }}</p>
                        @enderror

                        @error('new_customer_name')
                            <p class="mt-2 text-xs text-error-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="border-t border-gray-100 dark:border-gray-800"></div>

                    <div>
                        <h4 class="mb-4 text-sm font-semibold text-gray-800 dark:text-white">
                            {{ __('messages.ticket_information') }}
                        </h4>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ __('messages.category') }} <span class="text-error-500">*</span>
                                </label>

                                <select name="category_id" required
                                    class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none transition focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                    <option value="">-- {{ __('messages.select_category') }} --</option>

                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                            {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('category_id')
                                    <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ __('messages.ticket_status') }}
                                </label>

                                <div
                                    class="flex items-center gap-2 rounded-lg border border-gray-200 bg-gray-50 px-4 py-2.5 dark:border-gray-700 dark:bg-gray-900">
                                    <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                                    <span class="text-sm font-semibold text-blue-600 dark:text-blue-400">
                                        {{ __('messages.new') }}
                                    </span>
                                    <span class="ml-auto text-xs text-gray-400">
                                        {{ __('messages.default_status') }}
                                    </span>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5 border-t border-gray-100 pt-5 md:grid-cols-2 dark:border-gray-800">

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('messages.customer_complaint') }}
                            </label>

                            <textarea id="complaintDetails" name="complaint_details" rows="3" placeholder="{{ __('messages.enter_customer_complaint') }}..."
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 dark:border-gray-700 dark:bg-gray-800 dark:text-white"></textarea>

                            <div id="complaintChips" class="mb-3 flex flex-wrap gap-2">
                                <button type="button" data-value="LOS"
                                    class="choice-chip rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-600 transition hover:border-brand-400 dark:border-gray-700 dark:text-gray-300 dark:peer-checked:bg-brand-500/10 dark:peer-checked:text-brand-400">LOS</button>
                                <button type="button" data-value="{{ __('messages.disconnected') }}"
                                    class="choice-chip rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-600 transition hover:border-brand-400 dark:border-gray-700 dark:text-gray-300">{{ __('messages.disconnected') }}</button>
                                <button type="button" data-value="{{ __('messages.slow_connection') }}"
                                    class="choice-chip rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-600 transition hover:border-brand-400 dark:border-gray-700 dark:text-gray-300">{{ __('messages.slow_connection') }}</button>
                            </div>

                            <div id="complaintInputs"></div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('messages.response_/_action') }}
                            </label>

                            <textarea id="actionDetails" name="action_details" rows="3" placeholder="{{ __('messages.slow_connection') }}..."
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 dark:border-gray-700 dark:bg-gray-800 dark:text-white"></textarea>

                            <div id="actionChips">
                                <button type="button" data-value="{{ __('messages.ok') }}"
                                    class="choice-chip rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-600 transition hover:border-brand-400 dark:border-gray-700 dark:text-gray-300">{{ __('messages.ok') }}</button>
                                <button type="button" data-value="{{ __('messages.connection_restored') }}"
                                    class="choice-chip rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-600 transition hover:border-brand-400 dark:border-gray-700 dark:text-gray-300">{{ __('messages.connection_restored') }}</button>
                            </div>

                            <div id="actionInputs"></div>
                        </div>

                    </div>

                    <div class="border-t border-gray-100 dark:border-gray-800"></div>

                    <div>
                        <h4 class="mb-4 text-sm font-semibold text-gray-800 dark:text-white">
                            {{ __('messages.additional_settings') }}
                        </h4>

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ __('messages.ticket_priority') }}
                                </label>

                                <div class="grid grid-cols-2 gap-3">
                                    @foreach ($priorities as $priority => $style)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="priority" value="{{ $priority }}"
                                                class="peer sr-only" @checked(old('priority', 'Medium') === $priority) required>

                                            <div
                                                class="rounded-xl border border-gray-200 bg-white p-4 transition
                                        hover:border-gray-300
                                        peer-checked:border-brand-500 peer-checked:bg-brand-50
                                        dark:border-gray-800 dark:bg-gray-950 dark:peer-checked:border-brand-500 dark:peer-checked:bg-brand-500/10">

                                                <div class="flex items-center gap-2">
                                                    <span class="h-2.5 w-2.5 rounded-full {{ $style['dot'] }}"></span>

                                                    <span class="text-sm font-semibold text-gray-800 dark:text-white">
                                                        {{ $priority }}
                                                    </span>
                                                </div>

                                                <p class="mt-2 text-xs text-gray-400">
                                                    {{ $style['description'] }}
                                                </p>

                                                <div
                                                    class="mt-3 hidden items-center gap-1 text-xs font-medium text-brand-600 peer-checked:flex dark:text-brand-400">
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    {{ __('messages.selected') }}
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>

                                <input type="hidden" name="priority" id="priorityHidden" value="High" disabled>
                            </div>

                            <div>
                                <div class="mb-3 flex items-center justify-between">
                                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                        {{ __('messages.assigned_technicians') }}
                                    </label>

                                    <span class="text-xs text-gray-400">
                                        {{ $technicians->count() }} {{ __('messages.available') }}
                                    </span>
                                </div>

                                <div
                                    class="max-h-64 space-y-2 overflow-y-auto rounded-lg border border-gray-200 p-3 dark:border-gray-700">

                                    @forelse ($technicians as $technician)
                                        <label
                                            class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-100 px-3 py-3 transition hover:border-brand-400 hover:bg-gray-50 has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50/50 dark:border-gray-700 dark:hover:bg-gray-800 dark:has-[:checked]:border-brand-500 dark:has-[:checked]:bg-brand-500/10">

                                            <input type="checkbox" name="technician_ids[]" value="{{ $technician->id }}"
                                                @checked(in_array($technician->id, old('technician_ids', [])))
                                                class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500">

                                            <div class="min-w-0 flex-1">
                                                <p class="text-sm font-medium text-gray-800 dark:text-white">
                                                    {{ $technician->technician_name }}
                                                </p>
                                            </div>

                                            <span class="text-xs text-gray-400">
                                                {{ __('messages.select') }}
                                            </span>
                                        </label>
                                    @empty
                                        <p class="py-5 text-center text-sm text-gray-400">
                                            {{ __('messages.no_technicians_available') }}
                                        </p>
                                    @endforelse

                                </div>

                                <p class="mt-2 text-xs text-gray-400">
                                    {{ __('messages.you_can_select_multiple_technicians') }}
                                </p>

                                @error('technician_ids')
                                    <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
                                @enderror

                                @error('technician_ids.*')
                                    <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="min-w-0 flex-1">
                                <label class="flex cursor-pointer items-center gap-2">
                                    <input type="checkbox" id="manualTime" name="manual_time" value="1"
                                        @checked(old('manual_time'))
                                        class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500">

                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                        {{ __('messages.set_report_time_manually') }}
                                    </span>
                                </label>

                                <div id="reportTimeWrapper" class="{{ old('manual_time') ? '' : 'hidden' }} mt-3">

                                    <label class="mb-2 block text-sm text-gray-500 dark:text-gray-400">
                                        {{ __('messages.report_date_&_time_(wib)') }}
                                    </label>

                                    <input type="datetime-local" name="reported_at" value="{{ old('reported_at') }}"
                                        class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                </div>
                            </div>

                            <div class="min-w-0 flex-1">
                                <label class="flex cursor-pointer items-center gap-2">
                                    <input type="hidden" name="is_issue_start_now" value="0">

                                    <input type="checkbox" id="issueStartNow" name="is_issue_start_now" value="1"
                                        @checked(old('is_issue_start_now', '1') == '1')
                                        class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500">

                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                        {{ __('messages.issue_started_when_ticket_was_created') }}
                                    </span>
                                </label>

                                <div id="incidentStartWrapper"
                                    class="{{ old('is_issue_start_now', '1') == '1' ? 'hidden' : '' }} mt-3">

                                    <label class="mb-2 block text-sm text-gray-500 dark:text-gray-400">
                                        {{ __('messages.issue_start_date_&_time_(wib)') }}
                                    </label>

                                    <input type="datetime-local" id="incidentStartedAt" name="incident_started_at"
                                        value="{{ old('incident_started_at') }}" max="{{ now()->format('Y-m-d\TH:i') }}"
                                        class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                                    @error('incident_started_at')
                                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div
                    class="flex flex-col-reverse gap-2 border-t border-gray-200 bg-gray-50 px-6 py-4 sm:flex-row sm:justify-end dark:border-gray-800 dark:bg-gray-900/50">

                    <a href="{{ route('tickets.index') }}"
                        class="rounded-lg border border-gray-200 bg-white px-5 py-2.5 text-center text-sm font-medium text-gray-600 transition hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        {{ __('messages.cancel') }}
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600">
                        ✓ {{ __('messages.save_ticket') }}
                    </button>
                </div>

            </div>
        </div>
    </form>


    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const search = document.getElementById('customerSearch');
            const customers = document.querySelectorAll('.customer-item');
            const noResult = document.getElementById('customerNoResult');

            search?.addEventListener('input', function() {
                let count = 0;
                const keyword = this.value.toLowerCase().trim();

                customers.forEach(customer => {
                    const match = customer.dataset.search.includes(keyword);
                    customer.classList.toggle('hidden', !match);
                    if (match) count++;
                });

                noResult?.classList.toggle('hidden', count > 0);
            });

            const selected = {
                complaints: [],
                actions: []
            };

            const containers = {
                complaints: document.getElementById('complaintInputs'),
                actions: document.getElementById('actionInputs')
            };

            document.querySelectorAll('.choice-chip').forEach(button => {
                button.addEventListener('click', function() {
                    const group = this.dataset.group;
                    const value = this.dataset.value;
                    const values = selected[group];
                    const index = values.indexOf(value);

                    if (index === -1) {
                        values.push(value);
                        this.classList.add('border-brand-500', 'bg-brand-50', 'text-brand-600',
                            'dark:bg-brand-500/10');
                    } else {
                        values.splice(index, 1);
                        this.classList.remove('border-brand-500', 'bg-brand-50', 'text-brand-600',
                            'dark:bg-brand-500/10');
                    }

                    containers[group].innerHTML = '';

                    values.forEach(item => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = group + '[]';
                        input.value = item;
                        containers[group].appendChild(input);
                    });
                });
            });

            const manualTime = document.getElementById('manualTime');
            const reportTime = document.getElementById('reportTimeWrapper');

            manualTime?.addEventListener('change', function() {
                reportTime.classList.toggle('hidden', !this.checked);
            });

        });

        function setupChipInput(containerId, inputId, fieldName) {
            const container = document.getElementById(containerId);
            const input = document.getElementById(inputId);

            if (!container || !input) return;

            container.querySelectorAll('[data-value]').forEach(button => {
                button.addEventListener('click', function() {
                    const value = this.dataset.value;
                    const values = input.value
                        .split(',')
                        .map(item => item.trim())
                        .filter(Boolean);

                    const index = values.indexOf(value);

                    if (index !== -1) {
                        values.splice(index, 1);
                        this.classList.remove('bg-brand-500', 'text-white');
                    } else {
                        values.push(value);
                        this.classList.add('bg-brand-500', 'text-white');
                    }

                    input.value = values.join(', ');
                });
            });
        }

        setupChipInput(
            'complaintChips',
            'complaintDetails',
            'complaints'
        );

        setupChipInput(
            'actionChips',
            'actionDetails',
            'actions'
        );


        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('customerSearch');
            const customerItems = document.querySelectorAll('.customer-item');
            const noResult = document.getElementById('customerNoResult');

            const addButton = document.getElementById('addNewCustomerButton');
            const newCustomerInput = document.getElementById('newCustomerName');
            const preview = document.getElementById('newCustomerPreview');
            const previewName = document.getElementById('newCustomerPreviewName');
            const cancelButton = document.getElementById('cancelNewCustomer');

            function filterCustomers() {
                const keyword = searchInput.value.trim().toLowerCase();
                let found = 0;

                customerItems.forEach(item => {
                    const searchText = item.dataset.search || '';
                    const match = searchText.includes(keyword);

                    item.classList.toggle('hidden', !match);

                    if (match) found++;
                });

                noResult.classList.toggle(
                    'hidden',
                    keyword === '' || found > 0
                );
            }

            searchInput.addEventListener('input', function() {
                newCustomerInput.value = '';
                preview.classList.add('hidden');

                filterCustomers();
            });

            addButton.addEventListener('click', function() {
                const customerName = searchInput.value.trim();

                if (!customerName) return;

                document.querySelectorAll(
                    'input[name="customer_id"]'
                ).forEach(radio => {
                    radio.checked = false;
                });

                newCustomerInput.value = customerName;

                previewName.textContent = customerName;
                preview.classList.remove('hidden');
                noResult.classList.add('hidden');
            });

            cancelButton.addEventListener('click', function() {
                newCustomerInput.value = '';
                preview.classList.add('hidden');
                searchInput.focus();
                filterCustomers();
            });

            filterCustomers();
        });

        document.querySelectorAll('.priority-option').forEach(option => {
            option.querySelector('input').addEventListener('change', function() {
                document.querySelectorAll('.priority-option').forEach(item => {
                    item.classList.remove(
                        'border-red-500', 'bg-red-50', 'text-red-600', 'ring-1', 'ring-red-500',
                        'border-orange-500', 'bg-orange-50', 'text-orange-600',
                        'ring-orange-500',
                        'border-yellow-500', 'bg-yellow-50', 'text-yellow-600',
                        'ring-yellow-500',
                        'border-green-500', 'bg-green-50', 'text-green-600', 'ring-green-500'
                    );
                });

                const selectedStyles = {
                    Urgent: ['border-red-500', 'bg-red-50', 'text-red-600', 'ring-1', 'ring-red-500'],
                    High: ['border-orange-500', 'bg-orange-50', 'text-orange-600', 'ring-1',
                        'ring-orange-500'
                    ],
                    Medium: ['border-yellow-500', 'bg-yellow-50', 'text-yellow-600', 'ring-1',
                        'ring-yellow-500'
                    ],
                    Low: ['border-green-500', 'bg-green-50', 'text-green-600', 'ring-1',
                        'ring-green-500'
                    ]
                };

                option.classList.add(...selectedStyles[this.value]);
            });
        });


        const issueStartNow = document.getElementById('issueStartNow');
        const incidentStartWrapper = document.getElementById('incidentStartWrapper');
        const incidentStartedAt = document.getElementById('incidentStartedAt');

        const priorityRadios = document.querySelectorAll('.priority-radio');
        const priorityHidden = document.getElementById('priorityHidden');

        function toggleIncidentStart() {
            if (issueStartNow.checked) {
                incidentStartWrapper.classList.add('hidden');
                incidentStartedAt.removeAttribute('required');

                priorityRadios.forEach(radio => {
                    radio.disabled = false;
                });

                priorityHidden.disabled = true;

            } else {
                incidentStartWrapper.classList.remove('hidden');
                incidentStartedAt.setAttribute('required', 'required');

                priorityRadios.forEach(radio => {
                    radio.checked = radio.value === 'High';
                    radio.disabled = true;
                });

                priorityHidden.value = 'High';
                priorityHidden.disabled = false;
            }
        }

        issueStartNow.addEventListener('change', toggleIncidentStart);

        toggleIncidentStart();
    </script>

@endsection
