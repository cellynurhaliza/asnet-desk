@csrf

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('messages.customer_name') }} <span class="text-error-500">*</span>
        </label>

        <input type="text" name="username" value="{{ old('username', $customer->username ?? '') }}" required
            placeholder="{{ __('messages.enter_customer_name') }}"
            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

        @error('username')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            PIC <span class="text-error-500">*</span>
        </label>

        <input type="text" name="pic" value="{{ old('pic', $customer->pic ?? '') }}" required
            placeholder="{{ __('messages.enter_pic_name') }}"
            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

        @error('pic')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            Email
        </label>
        <input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}"
            placeholder="{{ __('messages.example@email.com') }}"
            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

        @error('email')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror

    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('messages.phone_number') }}
        </label>
        <input type="text" name="phone_number" value="{{ old('phone_number', $customer->phone_number ?? '') }}"
            placeholder="{{ __('messages.enter_phone_number') }}"
            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

        @error('phone_number')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror

    </div>

    <div>
        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('messages.password') }}
        </label>

        <div class="relative">
            <input type="text" value="{{ old('username', $customer->username ?? '') }}" readonly
                placeholder="{{ __('messages.the_password_automatically_follows_the_name') }}"
                class="w-full rounded-lg border border-gray-200 bg-gray-100 px-4 py-2.5 text-sm text-gray-500 outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">

            <span class="absolute inset-y-0 right-0 flex items-center px-4 text-xs text-gray-400">
                Auto
            </span>
        </div>

        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
            {{ __('messages.the_initial_password_is_automatically_set_to_the_customers_name') }}
        </p>
    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('messages.service_type') }}
        </label>
        <select name="service_type"
            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

            <option value="">-- {{ __('messages.select_service_type') }} --</option>

            @foreach ($serviceTypes as $type)
                <option value="{{ $type }}" @selected(old('service_type', $customer->service_type ?? '') === $type)>
                    {{ $type }}
                </option>
            @endforeach

        </select>

        @error('service_type')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror

    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('messages.status') }} <span class="text-error-500">*</span>
        </label>
        <select name="status" required
            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(old('status', $customer->status ?? 'Active') === $status)>
                    {{ $status }}
                </option>
            @endforeach

        </select>

        @error('status')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror

    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('messages.ip_address') }}
        </label>
        <input type="text" name="ip_address" value="{{ old('ip_address', $customer->ip_address ?? '') }}"
            placeholder="{{ __('messages.example') }}: 192.168.1.1"
            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

        @error('ip_address')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            VLAN
        </label>
        <input type="text" name="vlan" value="{{ old('vlan', $customer->vlan ?? '') }}" placeholder="{{ __('messages.enter_vlan') }}"
            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

        @error('vlan')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('messages.pop_location') }}
        </label>
        <input type="text" name="pop_location" value="{{ old('pop_location', $customer->pop_location ?? '') }}"
            placeholder="{{ __('messages.enter_pop_location') }}"
            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

        @error('pop_location')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            Port PON
        </label>
        <input type="text" name="port_pon" value="{{ old('port_pon', $customer->port_pon ?? '') }}"
            placeholder="{{ __('messages.enter_port_pon') }}"
            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

        @error('port_pon')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('messages.user_location') }}
        </label>
        <input type="text" name="user_location" value="{{ old('user_location', $customer->user_location ?? '') }}"
            placeholder="{{ __('messages.enter_user_location') }}"
            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

        @error('user_location')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('messages.bandwidth') }}
        </label>

        <div class="flex gap-2">
            <input type="number" name="bandwidth_value"
                value="{{ old('bandwidth_value', isset($customer->bandwidth) ? preg_replace('/\s*(Kbps|Mbps|Gbps)$/i', '', $customer->bandwidth) : '') }}"
                min="0" step="any" placeholder="{{ __('messages.enter_bandwidth') }}"
                class="min-w-0 flex-1 rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

            <select name="bandwidth_unit"
                class="w-28 rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                @foreach (['Kbps', 'Mbps', 'Gbps'] as $unit)
                    <option value="{{ $unit }}" @selected(old('bandwidth_unit', isset($customer->bandwidth) ? (preg_match('/(Kbps|Mbps|Gbps)$/i', $customer->bandwidth, $matches) ? $matches[1] : 'Mbps') : 'Mbps') === $unit)>
                        {{ $unit }}
                    </option>
                @endforeach
            </select>
        </div>

        @error('bandwidth_value')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror

        @error('bandwidth_unit')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('messages.access_method') }}
        </label>
        <select name="access_method"
            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

            <option value="">-- {{ __('messages.select_access_method') }} --</option>

            @foreach ($AccessMethods as $AccessMethod)
                <option value="{{ $AccessMethod }}" @selected(old('access_method', $customer->access_method ?? '') === $AccessMethod)>
                    {{ $AccessMethod }}
                </option>
            @endforeach
        </select>

        @error('access_method')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('messages.connection_type') }}
        </label>
        <select name="connection_type"
            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

            <option value="">-- {{ __('messages.select_connection_type') }} --</option>

            @foreach ($ConnectionTypes as $ConnectionType)
                <option value="{{ $ConnectionType }}" @selected(old('connection_type', $customer->connection_type ?? '') === $ConnectionType)>
                    {{ $ConnectionType }}
                </option>
            @endforeach
        </select>

        @error('connection_type')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('messages.coordinates') }}
        </label>
        <input type="text" name="coordinates" value="{{ old('coordinates', $customer->coordinates ?? '') }}"
            placeholder="{{ __('messages.example') }}: -6.5971,106.8060"
            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

        @error('coordinates')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror

    </div>
    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('messages.address') }}
        </label>
        <textarea name="address" rows="3" placeholder="{{ __('messages.enter_customer_address') }}"
            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">{{ old('address', $customer->address ?? '') }}</textarea>

        @error('address')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror

    </div>
    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('messages.customer_photo') }}
        </label>

        @if (!empty($customer?->photo))
            <img src="{{ asset('storage/' . $customer->photo) }}" class="mb-3 h-20 w-20 rounded-lg object-cover"
                alt="{{ __('messages.customer_photo') }}">
        @endif

        <input type="file" name="photo" accept="image/*"
            class="block w-full rounded-lg border border-gray-200 bg-white text-sm text-gray-600 file:mr-4 file:border-0 file:bg-gray-100 file:px-4 file:py-2.5 file:text-sm file:font-medium dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:file:bg-gray-800">
        <p class="mt-1 text-xs text-gray-400">
            {{ __('messages.jpg,_jpeg,_png_or_webp_maximum_2_mb') }}
        </p>

        @error('photo')
            <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
        @enderror

    </div>
</div>
<div class="mt-6 flex justify-end gap-2 border-t border-gray-100 pt-5 dark:border-gray-800">
    <a href="{{ route('customers.index') }}"
        class="rounded-lg border border-gray-200 bg-white px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
        {{ __('messages.cancel') }}
    </a>
    <button type="submit" onclick="return validateBeforeConfirm(event)"
        class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600">
        {{ isset($customer) ? __('messages.update_customer') : __('messages.save_customer') }}
    </button>
</div>
