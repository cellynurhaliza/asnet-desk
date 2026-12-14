<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\IOFactory;

class CustomerController extends Controller
{
    private array $serviceTypes = [
        'Internet',
        'Local Loop',
    ];

    private array $statuses = [
        'Active',
        'Banned',
        'Disabled',
        'Inactive',
        'Limited',
        'Suspended',
    ];

    private array $accessMethods = [
        'PPPoE',
        'Static IP',
        'Q-in-Q',
        'Trunk',
    ];

    private array $connectionTypes = [
        'Modem',
        'Core to core',
    ];

    public function index(Request $request)
    {
        $customers = Customer::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('username', 'ilike', "%{$search}%")
                        ->orWhere('pic', 'ilike', "%{$search}%")
                        ->orWhere('cid', 'ilike', "%{$search}%")
                        ->orWhere('email', 'ilike', "%{$search}%")
                        ->orWhere('phone_number', 'ilike', "%{$search}%")
                        ->orWhere('ip_address', 'ilike', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('pages.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('pages.customers.create', [
            'serviceTypes' => $this->serviceTypes,
            'statuses' => $this->statuses,
            'AccessMethods' => $this->accessMethods,
            'ConnectionTypes' => $this->connectionTypes,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:customer,username',
            'pic' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:customer,email',
            'phone_number' => 'nullable|string|max:30',
            'address' => 'nullable|string',
            'service_type' => [
                'nullable',
                Rule::in($this->serviceTypes),
            ],
            'coordinates' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => [
                'required',
                Rule::in($this->statuses),
            ],
            'ip_address' => 'nullable|ip',
            'vlan' => 'nullable|string|max:100',
            'pop_location' => 'nullable|string|max:255',
            'port_pon' => 'nullable|string|max:100',
            'cid' => 'nullable|string|max:100',
            'user_location' => 'nullable|string|max:255',
            'bandwidth_value' => 'nullable|numeric|min:0',
            'bandwidth_unit' => [
                'required_with:bandwidth_value',
                Rule::in(['Kbps', 'Mbps', 'Gbps']),
            ],
            'media' => [
                'nullable',
                Rule::in(['Modem', 'Core to Core']),
            ],
            'access_method' => [
                'nullable',
                Rule::in($this->accessMethods),
            ],
            'connection_type' => [
                'nullable',
                Rule::in($this->connectionTypes),
            ],
        ]);

        $validated['password'] = Crypt::encryptString($validated['username']);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('customers', 'public');
        }

        $validated['bandwidth'] = !empty($validated['bandwidth_value'])
            ? $validated['bandwidth_value'] . ' ' . $validated['bandwidth_unit']
            : null;

        unset($validated['bandwidth_value'], $validated['bandwidth_unit']);

        Customer::create($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', __('messages.customer_created_successfully'));
    }

    public function edit(Customer $customer)
    {
        return view('pages.customers.edit', [
            'customer' => $customer,
            'serviceTypes' => $this->serviceTypes,
            'statuses' => $this->statuses,
            'AccessMethods' => $this->accessMethods,
            'ConnectionTypes' => $this->connectionTypes,
        ]);
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('customer', 'username')->ignore($customer->id),
            ],
            'pic' => 'required|string|max:255',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('customer', 'email')->ignore($customer->id),
            ],
            'phone_number' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6',
            'address' => 'nullable|string',
            'service_type' => [
                'nullable',
                Rule::in($this->serviceTypes),
            ],
            'coordinates' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => [
                'required',
                Rule::in($this->statuses),
            ],
            'ip_address' => 'nullable|ip',
            'vlan' => 'nullable|string|max:100',
            'pop_location' => 'nullable|string|max:255',
            'port_pon' => 'nullable|string|max:100',
            'cid' => 'nullable|string|max:100',
            'user_location' => 'nullable|string|max:255',

            'bandwidth_value' => 'nullable|numeric|min:0',
            'bandwidth_unit' => [
                'required_with:bandwidth_value',
                Rule::in(['Kbps', 'Mbps', 'Gbps']),
            ],

            'media' => [
                'nullable',
                Rule::in(['Modem', 'Core to Core']),
            ],

            'access_method' => [
                'nullable',
                Rule::in($this->accessMethods),
            ],
            'connection_type' => [
                'nullable',
                Rule::in($this->connectionTypes),
            ],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Crypt::encryptString(
                $validated['password']
            );
        }

        $validated['bandwidth'] = !empty($validated['bandwidth_value'])
            ? $validated['bandwidth_value'] . ' ' . $validated['bandwidth_unit']
            : null;

        unset(
            $validated['bandwidth_value'],
            $validated['bandwidth_unit']
        );

        if ($request->hasFile('photo')) {
            if ($customer->photo) {
                Storage::disk('public')->delete($customer->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store('customers', 'public');
        }

        $customer->update($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', __('messages.customer_updated_successfully'));
    }

    public function destroy(Customer $customer)
    {
        if ($customer->tickets()->exists()) {
            return redirect()
                ->back()
                ->with('error', 'This customer cannot be deleted because they have existing tickets. Please deactivate the customer instead.');
        }

        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', __('messages.customer_deleted_successfully'));
    }

    public function show(Customer $customer)
    {
        try {
            $customerPassword = Crypt::decryptString($customer->password);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            $customerPassword = null;
        }

        return view('pages.customers.show', compact(
            'customer',
            'customerPassword'
        ));
    }
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240',
        ]);

        try {
            $spreadsheet = IOFactory::load($request->file('file')->getRealPath());
        } catch (\Throwable $e) {
            return back()->withErrors([
                'file' => __('messages.the_excel_file_cannot_be_read_ensure_the_file_format_is_correct'),
            ]);
        }

        $sheet = $spreadsheet->getSheet(0);
        $highestRow = $sheet->getHighestDataRow();
        $highestColumn = $sheet->getHighestDataColumn();

        $headers = [];
        foreach ($sheet->rangeToArray("A1:{$highestColumn}1", null, true, false)[0] as $index => $header) {
            $key = mb_strtolower(trim((string) $header));
            if ($key !== '') {
                $headers[$key] = $index + 1;
            }
        }

        if (!isset($headers['customer name'], $headers['pic'])) {
            return back()->withErrors([
                'file' => __('messages.the_excel_header_must_include_a_customer_name_column_and_a_pic_column'),
            ]);
        }

        $imported = 0;
        $skipped = 0;
        $failed = 0;
        $seen = [];
        $credentials = [];

        DB::transaction(function () use (
            $sheet,
            $highestRow,
            $headers,
            &$imported,
            &$skipped,
            &$failed,
            &$seen,
            &$credentials
        ) {
            for ($row = 2; $row <= $highestRow; $row++) {
                $customerName = preg_replace(
                    '/\s+/u',
                    ' ',
                    trim((string) $sheet->getCell(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($headers['customer name']) . $row)->getFormattedValue())
                );

                $pic = preg_replace(
                    '/\s+/u',
                    ' ',
                    trim((string) $sheet->getCell(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($headers['pic']) . $row)->getFormattedValue())
                );

                if ($customerName === '' && $pic === '') {
                    continue;
                }

                if (
                    $customerName === '' ||
                    $pic === '' ||
                    mb_strlen($customerName) > 255 ||
                    mb_strlen($pic) > 255
                ) {
                    $failed++;
                    continue;
                }

                $username = $customerName;
                $normalizedUsername = mb_strtolower($username);

                if (isset($seen[$normalizedUsername])) {
                    $skipped++;
                    continue;
                }

                $seen[$normalizedUsername] = true;

                $exists = Customer::whereRaw(
                    'LOWER(username) = ?',
                    [$normalizedUsername]
                )->exists();

                if ($exists) {
                    $skipped++;
                    continue;
                }

                do {
                    $password = Str::random(12);
                } while (in_array($password, array_column($credentials, 'password'), true));

                Customer::create([
                    'username' => $username,
                    'pic' => $pic,
                    'password' => Crypt::encryptString($password),
                    'email' => null,
                    'phone_number' => null,
                    'address' => null,
                    'service_type' => null,
                    'account_type' => 'Personal',
                    'status' => 'Active',
                ]);

                $credentials[] = [
                    'customer_name' => $customerName,
                    'pic' => $pic,
                    'password' => $password,
                ];

                $imported++;
            }
        });

        if ($imported === 0) {
            return redirect()
                ->route('customers.index')
                ->with('error', __('messages.no_customers_were_successfully_imported_Skipped_skipped_failed_failed', [
                    'skipped' => $skipped,
                    'failed' => $failed,
                ]));
        }

        // Buat file kredensial terpisah. Username tidak ditampilkan karena pada aplikasi ini
        // username menggunakan nilai Customer Name.
        $resultSpreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $resultSheet = $resultSpreadsheet->getActiveSheet();
        $resultSheet->setTitle('Hasil Import');
        $resultSheet->fromArray(
            [['Customer Name', 'PIC', 'Password']],
            null,
            'A1'
        );

        foreach ($credentials as $index => $credential) {
            $resultSheet->fromArray(
                [[
                    $credential['customer_name'],
                    $credential['pic'],
                    $credential['password'],
                ]],
                null,
                'A' . ($index + 2)
            );
        }

        foreach (['A', 'B', 'C'] as $column) {
            $resultSheet->getColumnDimension($column)->setAutoSize(true);
        }

        $resultSheet->freezePane('A2');
        $resultSheet->getStyle('A1:C1')->getFont()->setBold(true);

        $summarySheet = $resultSpreadsheet->createSheet();
        $summarySheet->setTitle('Ringkasan');
        $summarySheet->fromArray([
            ['Keterangan', 'Jumlah'],
            ['Berhasil diimport', $imported],
            ['Dilewati (duplikat)', $skipped],
            ['Gagal (data tidak valid)', $failed],
        ], null, 'A1');
        $summarySheet->getColumnDimension('A')->setAutoSize(true);
        $summarySheet->getColumnDimension('B')->setAutoSize(true);
        $summarySheet->getStyle('A1:B1')->getFont()->setBold(true);

        $tempFile = tempnam(sys_get_temp_dir(), 'customer_import_');
        (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($resultSpreadsheet))->save($tempFile);

        return response()
            ->download($tempFile, 'customer_import_credentials.xlsx')
            ->deleteFileAfterSend(true);
    }

    public function downloadTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Customer');
        $sheet->fromArray([['No.', 'Customer Name', 'PIC']], null, 'A1');

        for ($number = 1; $number <= 600; $number++) {
            $sheet->setCellValue('A' . ($number + 1), $number);
        }

        foreach (['A', 'B', 'C'] as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->getStyle('A1:C1')->getFont()->setBold(true);

        $tempFile = tempnam(sys_get_temp_dir(), 'customer_template_');
        (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet))->save($tempFile);

        return response()
            ->download($tempFile, 'customer_import_template.xlsx')
            ->deleteFileAfterSend(true);
    }

    public function export()
    {
        $customers = Customer::query()->get();

        $excludedColumns = ['password', 'created_at', 'updated_at', 'remember_token'];

        if ($customers->isNotEmpty()) {
            $columns = array_keys($customers->first()->getAttributes());
        } else {
            $columns = array_merge(['id'], (new Customer())->getFillable());
        }

        $columns = array_values(array_filter(
            $columns,
            fn ($column) => !in_array($column, $excludedColumns, true)
        ));

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Customers');

        $headings = array_map(
            fn ($column) => ucwords(str_replace('_', ' ', $column)),
            $columns
        );

        $sheet->fromArray([$headings], null, 'A1');

        foreach ($customers as $index => $customer) {
            $row = [];
            foreach ($columns as $column) {
                $row[] = $customer->getAttribute($column);
            }

            $sheet->fromArray([$row], null, 'A' . ($index + 2));
        }

        foreach (range(1, max(count($columns), 1)) as $columnIndex) {
            $letter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnIndex);
            $sheet->getColumnDimension($letter)->setAutoSize(true);
        }

        if (count($columns) > 0) {
            $lastColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($columns));
            $sheet->getStyle("A1:{$lastColumn}1")->getFont()->setBold(true);
            $sheet->freezePane('A2');
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'customer_export_');
        (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet))->save($tempFile);

        return response()
            ->download($tempFile, 'customer_export.xlsx')
            ->deleteFileAfterSend(true);
    }
}