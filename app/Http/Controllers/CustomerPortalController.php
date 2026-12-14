<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use App\Models\TicketActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use App\Models\User;
use App\Notifications\CustomerReportedUnresolved;
use Illuminate\Support\Facades\Notification;

class CustomerPortalController extends Controller
{
    public function dashboard()
    {
        $customerId = Auth::guard('customer')->id();

        $activeStatuses = [
            'New',
            'In Progress',
            'Technician En Route',
            'In Repair',
            'Awaiting Customer',
        ];

        $statistics = [
            [
                'title' => __('messages.total_tickets'),
                'value' => Ticket::where('customer_id', $customerId)->count(),
            ],
            [
                'title' => __('messages.new_tickets'),
                'value' => Ticket::where('customer_id', $customerId)
                    ->where('ticket_status', 'New')
                    ->count(),
            ],
            [
                'title' => __('messages.active_tickets'),
                'value' => Ticket::where('customer_id', $customerId)
                    ->whereIn('ticket_status', $activeStatuses)
                    ->count(),
            ],
            [
                'title' => __('messages.completed_tickets'),
                'value' => Ticket::where('customer_id', $customerId)
                    ->where('ticket_status', 'Completed')
                    ->count(),
            ],
        ];

        $customer = auth('customer')->user();

        $recentTickets = Ticket::with(['category', 'technicians'])
            ->where('customer_id', $customer->id)
            ->where('ticket_status', '!=', 'Completed')
            ->latest()
            ->paginate(5);

        return view('pages.customers.dashboard', compact(
            'statistics',
            'recentTickets'
        ));
    }

    public function tickets(Request $request)
    {
        $customerId = Auth::guard('customer')->id();

        $statuses = [
            'New',
            'In Progress',
            'Technician En Route',
            'In Repair',
            'Awaiting Customer',
            'Completed',
            'Cancelled',
        ];

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in($statuses)],
            'priority' => ['nullable', Rule::in(['Urgent', 'High', 'Medium', 'Low'])],
        ]);

        $query = Ticket::with([
            'category',
            'technicians',
        ])->where('customer_id', $customerId);

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                    ->orWhere('complaint', 'ilike', "%{$search}%");
            });
        }

        if (!empty($validated['status'])) {
            $query->where('ticket_status', $validated['status']);
        }

        if (!empty($validated['priority'])) {
            $query->where('priority', $validated['priority']);
        }

        $tickets = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pages.customers.tickets.index', compact(
            'tickets',
            'statuses'
        ));
    }

    public function createTicket()
    {
        $categories = Category::where('active_category', true)
            ->orderBy('performance_order')
            ->get();

        return view('pages.customers.tickets.create', compact('categories'));
    }

    public function storeTicket(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => [
                'required',
                'exists:category,id',
            ],
            'priority' => [
                'required',
                Rule::in(['Urgent', 'High', 'Medium', 'Low']),
            ],
            'complaint' => ['required', 'string'],
            'incident_started_at' => [
                'nullable',
                'date',
                'before_or_equal:now',
            ],
        ], [
            'name.required' => __('messages.ticket_name_is_required'),
            'category_id.required' => __('messages.please_select_a_category'),
            'category_id.exists' => __('messages.selected_category_is_invalid'),
            'priority.required' => __('messages.please_select_ticket_priority'),
            'priority.in' => __('messages.selected_ticket_priority_is_invalid'),
            'complaint.required' => __('messages.complaint_details_are_required'),
            'incident_started_at.before_or_equal' => __('messages.issue_started_cannot_be_in_the_future'),
        ]);

        $customer = Auth::guard('customer')->user();

        DB::transaction(function () use ($validated, $customer) {

            $reportingTime = now();

            $incidentStartedAt = !empty($validated['incident_started_at'])
                ? \Illuminate\Support\Carbon::parse($validated['incident_started_at'])
                : $reportingTime;

            $isIssueStartedEarlier = $incidentStartedAt->format('Y-m-d H:i')
                !== $reportingTime->format('Y-m-d H:i');

            $priority = $isIssueStartedEarlier
                ? 'High'
                : $validated['priority'];

            $ticket = Ticket::create([
                'customer_id' => $customer->id,
                'kategori_id' => $validated['category_id'],
                'technician_id' => null,
                'name' => $validated['name'],
                'complaint' => $validated['complaint'],
                'action' => null,
                'reporting_time' => $reportingTime,
                'ticket_status' => 'New',
                'priority' => $priority,

                'customer_confirmation_required' => true,
                'customer_confirmation_status' => null,
                'customer_resolution_note' => null,
                'customer_confirmed_at' => null,
                'incident_started_at' => $incidentStartedAt,
            ]);

            TicketActivity::create([
                'ticket_id' => $ticket->id,
                'activity_type' => 'Created',
                'description' => __('messages.ticket_created_by_customer'),
                'performed_by' => null,
            ]);
        });

        return redirect()
            ->route('customer.tickets.index')
            ->with('success', __('messages.your_ticket_has_beenccreated_successfully'));
    }

    public function showTicket($ticket)
    {
        $ticket = Ticket::with([
            'customer',
            'category',
            'technician',
            'technicians',
            'activities.photos',
        ])
            ->where('customer_id', Auth::guard('customer')->id())
            ->findOrFail($ticket);

        return view('pages.customers.tickets.show', compact('ticket'));
    }

    public function profile()
    {
        $customer = Auth::guard('customer')->user();

        try {
            $customerPassword = Crypt::decryptString($customer->password);
        } catch (DecryptException $e) {
            $customerPassword = null;
        }

        return view('pages.customers.profile', compact(
            'customer',
            'customerPassword'
        ));
    }
    public function updateProfile(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        $validated = $request->validate([
            'pic' => ['nullable', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('customer', 'email')->ignore($customer->id),
            ],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
        ]);

        DB::table('customer')
            ->where('id', $customer->id)
            ->update([
                'pic' => $validated['pic'] ?? null,
                'email' => $validated['email'],
                'phone_number' => $validated['phone_number'] ?? null,
                'address' => $validated['address'] ?? null,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('customer.profile')
            ->with('success', __('messages.profile_updated_successfully'));
    }

    public function updatePassword(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $encryptedPassword = Crypt::encryptString(
            $validated['password']
        );

        DB::table('customer')
            ->where('id', $customer->id)
            ->update([
                'password' => $encryptedPassword,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('customer.profile')
            ->with('success', __('messages.password_updated_successfully'));
    }


    public function submitResolutionFeedback(Request $request, $ticketId)
    {
        $validated = $request->validate([
            'answer' => ['required', 'in:yes,no'],
            'customer_resolution_note' => [
                'required_if:answer,no',
                'nullable',
                'string',
                'max:5000',
            ],
        ], [
            'answer.required' => __('messages.please_select_an_answer'),
            'customer_resolution_note.required_if' => __('messages.please_explain_what_issue_remains_unresolved'),
        ]);

        $customer = Auth::guard('customer')->user();

        DB::transaction(function () use (
            $ticketId,
            $customer,
            $validated
        ) {
            $ticket = Ticket::where('id', $ticketId)
                ->where('customer_id', $customer->id)
                ->where('customer_confirmation_required', true)
                ->where('ticket_status', 'Awaiting Customer')
                ->where('customer_confirmation_status', 'Pending')
                ->lockForUpdate()
                ->firstOrFail();

            if ($validated['answer'] === 'yes') {
                $ticket->update([
                    'ticket_status' => 'Completed',
                    'customer_confirmation_status' => 'Confirmed',
                    'customer_resolution_note' => null,
                    'customer_confirmed_at' => now(),
                    'customer_confirmation_due_at' => null,
                ]);

                TicketActivity::create([
                    'ticket_id' => $ticket->id,
                    'activity_type' => 'Customer Confirmed Resolution',
                    'description' => __('messages.customer_confirmed_that_the_issue_has_been_resolved'),
                    'performed_by' => $customer->username,
                ]);
            } else {
                $note = $validated['customer_resolution_note'];

                $ticket->update([
                    'ticket_status' => 'Awaiting Customer',
                    'customer_confirmation_status' => 'Not Resolved',
                    'customer_resolution_note' => $note,
                    'customer_confirmed_at' => now(),
                    'customer_confirmation_due_at' => null,
                ]);

                TicketActivity::create([
                    'ticket_id' => $ticket->id,
                    'activity_type' => 'Customer Reported Unresolved',
                    'description' => __('messages.customer_reported_that_the_issue_is_not_resolved') .
                        "\n\n" . __('messages.customer_note') . ":\n{$note}",
                    'performed_by' => $customer->username,
                ]);

                $admins = User::where('role', 'admin')->get();

                Notification::send(
                    $admins,
                    new CustomerReportedUnresolved(
                        $ticket->id,
                        $ticket->name,
                        $customer->username,
                        $note
                    )
                );
            }
        });

        return redirect()
            ->route('customer.tickets.show', $ticketId)
            ->with(
                'success',
                $validated['answer'] === 'yes'
                    ? __('messages.thank_you!_your_ticket_has_been_confirmed_as_completed')
                    : __('messages.your_feedback_has_been_submitted_the_administrator_will_review_your_issue')
            );
    }
}
