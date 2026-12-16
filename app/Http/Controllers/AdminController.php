<?php

namespace App\Http\Controllers;

use App\Models\SocialLink;
use App\Models\Task;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'pending_users' => User::where('status', 'pending')->count(),
            'pending_tasks' => Task::where('status', 'pending')->count(),
            'completed_tasks' => Task::where('status', 'approved')->count(),
            'total_earnings' => Task::where('status', 'approved')->sum('reward_amount'),
            'active_users' => User::where('role', 'user')->where('active_balance', '>', 0)->count(),
            'total_paid_out' => Withdrawal::where('status', 'paid')->sum('amount'),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function socialLinks()
    {
        $socialLinks = SocialLink::orderBy('sort_order')->orderBy('platform')->get();

        return view('admin.social-links', compact('socialLinks'));
    }

    public function storeSocialLink(Request $request)
    {
        $validated = $this->validateSocialLink($request);

        SocialLink::create([
            'platform' => $validated['platform'],
            'url' => $validated['url'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Social media link added.');
    }

    public function updateSocialLink(Request $request, SocialLink $socialLink)
    {
        $validated = $this->validateSocialLink($request, $socialLink->id);

        $socialLink->update([
            'platform' => $validated['platform'],
            'url' => $validated['url'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Social media link updated.');
    }

    public function destroySocialLink(SocialLink $socialLink)
    {
        $socialLink->delete();

        return back()->with('success', 'Social media link removed.');
    }

    private function validateSocialLink(Request $request, ?int $ignoreId = null): array
    {
        $platformRule = Rule::unique('social_links', 'platform');

        if ($ignoreId !== null) {
            $platformRule->ignore($ignoreId);
        }

        return $request->validate([
            'platform' => ['required', 'string', 'max:50', $platformRule],
            'url' => ['required', 'url:http,https', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    public function showTasks()
    {
        $tasks = Task::where('status', 'pending')->with('user')->latest()->paginate(10);

        return view('admin.tasks', compact('tasks'));
    }

    public function approveTask($id)
    {
        DB::transaction(function () use ($id) {
            $task = Task::whereKey($id)->lockForUpdate()->firstOrFail();
            abort_if($task->status !== 'pending', 409, 'Task has already been reviewed.');

            $reward = (float) $task->reward_amount;
            $submitter = User::whereKey($task->user_id)->lockForUpdate()->firstOrFail();

            if ($task->hold_credited) {
                $submitter->hold_balance = max(0, round((float) $submitter->hold_balance - $reward, 2));
            }

            $submitter->active_balance = round((float) $submitter->active_balance + $reward, 2);
            $submitter->save();

            $task->update([
                'status' => 'approved',
                'rejection_reason' => null,
                'hold_credited' => false,
            ]);

            if ($submitter->referred_by) {
                $commission = round($reward * 0.10, 2);

                if ($commission > 0) {
                    $submitter->referrer()->lockForUpdate()->first()?->increment('active_balance', $commission);
                }
            }
        });

        return back()->with('success', 'Task approved and rewards credited.');
    }

    public function rejectTask(Request $request, $id)
    {
        $validated = $request->validate(['rejection_reason' => ['required', 'string', 'min:5', 'max:1000']]);

        DB::transaction(function () use ($validated, $id) {
            $task = Task::whereKey($id)->lockForUpdate()->firstOrFail();
            abort_if($task->status !== 'pending', 409, 'Task has already been reviewed.');

            if ($task->hold_credited) {
                $submitter = User::whereKey($task->user_id)->lockForUpdate()->firstOrFail();
                $submitter->hold_balance = max(0, round((float) $submitter->hold_balance - (float) $task->reward_amount, 2));
                $submitter->save();
            }

            $task->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
                'hold_credited' => false,
            ]);
        });

        return back()->with('success', 'Task rejected.');
    }

    public function showWithdrawals()
    {
        $withdrawals = Withdrawal::where('status', 'pending')->with('user')->latest()->paginate(10);

        return view('admin.withdrawals', compact('withdrawals'));
    }

    public function markAsPaid($id)
    {
        $withdrawal = Withdrawal::whereKey($id)->firstOrFail();
        abort_if($withdrawal->status !== 'pending', 409, 'Withdrawal has already been reviewed.');
        $withdrawal->update(['status' => 'paid']);

        return back()->with('success', 'Withdrawal marked as paid.');
    }

    public function showUsers(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = (string) $request->query('status');

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $like = '%'.$search.'%';
                    $inner->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('username', 'like', $like)
                        ->orWhere('phone', 'like', $like)
                        ->orWhere('status', 'like', $like)
                        ->orWhere('role', 'like', $like);
                });
            })
            ->when(in_array($status, ['pending', 'approved', 'rejected'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $pendingUsers = User::where('status', 'pending')->count();

        return view('admin.users', compact('users', 'search', 'status', 'pendingUsers'));
    }

    public function createUser()
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        return view('admin.user-create');
    }

    public function storeUser(Request $request)
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => [
                'required',
                'string',
                'alpha_dash',
                'max:30',
                function ($attribute, $value, $fail) {
                    if (User::where('username', '@'.ltrim($value, '@'))->exists()) {
                        $fail('The username has already been taken.');
                    }
                },
            ],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'regex:/^\d{9,12}$/'],
            'role' => ['required', Rule::in(['user', 'admin'])],
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        do {
            $referralCode = Str::upper(Str::random(10));
        } while (User::where('referral_code', $referralCode)->exists());

        User::query()->forceCreate([
            'name' => $validated['name'],
            'username' => '@'.ltrim($validated['username'], '@'),
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'status' => $validated['status'],
            'password' => Hash::make($validated['password']),
            'active_balance' => 0,
            'referral_code' => $referralCode,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function approveUser(User $user)
    {
        $user->forceFill(['status' => 'approved'])->save();

        return back()->with('success', 'User approved.');
    }

    public function editUser(User $user)
    {
        return view('admin.user-edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'alpha_dash', 'max:30', 'unique:users,username,'.$user->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'phone' => ['nullable', 'string', 'regex:/^\d{9,12}$/'],
            'role' => ['required', Rule::in(['user', 'admin'])],
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
            'active_balance' => ['required', 'numeric', 'min:0'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $data = collect($validated)->except('password')->toArray();
        $data['username'] = '@'.ltrim($data['username'], '@');
        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->forceFill($data)->save();

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroyUser(User $user)
    {
        abort_if($user->id === auth()->id(), 409, 'You cannot delete your own account.');
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }

    public function editTask(Task $task)
    {
        return view('admin.task-edit', compact('task'));
    }

    public function updateTask(Request $request, Task $task)
    {
        $validated = $request->validate([
            'proof_url' => ['nullable', 'url:http,https', 'max:2048', 'unique:tasks,proof_url,'.$task->id],
            'proof_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($request->hasFile('proof_image')) {
            if ($task->proof_image) {
                Storage::disk('public')->delete($task->proof_image);
            }

            $validated['proof_image'] = $request->file('proof_image')->store('task-proofs', 'public');
        }

        $task->update($validated);

        return redirect()->route('admin.tasks.index')->with('success', 'Task updated.');
    }

    public function destroyTask(Task $task)
    {
        DB::transaction(function () use ($task) {
            $task = Task::whereKey($task->id)->lockForUpdate()->firstOrFail();
            $reward = (float) $task->reward_amount;

            if ($task->status === 'approved') {
                $submitter = User::whereKey($task->user_id)->lockForUpdate()->firstOrFail();
                $submitter->active_balance = max(0, round((float) $submitter->active_balance - $reward, 2));
                $submitter->save();

                if ($submitter->referred_by) {
                    $commission = round($reward * 0.10, 2);
                    $referrer = $submitter->referrer()->lockForUpdate()->first();

                    if ($referrer && $commission > 0) {
                        $referrer->active_balance = max(0, round((float) $referrer->active_balance - $commission, 2));
                        $referrer->save();
                    }
                }
            } elseif ($task->status === 'pending' && $task->hold_credited) {
                $submitter = User::whereKey($task->user_id)->lockForUpdate()->firstOrFail();
                $submitter->hold_balance = max(0, round((float) $submitter->hold_balance - $reward, 2));
                $submitter->save();
            }

            $task->delete();
        });

        return redirect()->route('admin.tasks.index')->with('success', 'Task deleted.');
    }

    public function editWithdrawal(Withdrawal $withdrawal)
    {
        return view('admin.withdrawal-edit', compact('withdrawal'));
    }

    public function updateWithdrawal(Request $request, Withdrawal $withdrawal)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:1'],
            'payment_method' => ['required', Rule::in(['Zaad', 'Edahab', 'EVC Plus'])],
            'phone_number' => ['required', 'string', 'regex:/^\d{9,12}$/'],
            'status' => ['required', Rule::in(['pending', 'paid', 'rejected'])],
        ], [
            'amount.min' => 'Withdrawals are limited to exactly $1.00 per request.',
            'amount.max' => 'Withdrawals are limited to exactly $1.00 per request.',
        ]);

        $prefixes = ['Zaad' => '063', 'Edahab' => '065', 'EVC Plus' => '061'];
        if (! str_starts_with($validated['phone_number'], $prefixes[$validated['payment_method']])) {
            throw ValidationException::withMessages([
                'phone_number' => "{$validated['payment_method']} requires a phone number starting with {$prefixes[$validated['payment_method']]}.",
            ]);
        }

        DB::transaction(function () use ($withdrawal, $validated) {
            $locked = Withdrawal::whereKey($withdrawal->id)->lockForUpdate()->firstOrFail();
            $user = $locked->user()->lockForUpdate()->first();
            $oldStatus = $locked->status;
            $newStatus = $validated['status'];

            if ($oldStatus === 'pending' && $newStatus === 'rejected') {
                $user->increment('active_balance', $locked->amount);
            } elseif ($oldStatus === 'rejected' && in_array($newStatus, ['pending', 'paid'], true)) {
                if ((float) $user->active_balance < (float) $validated['amount']) {
                    throw ValidationException::withMessages(['amount' => 'Insufficient balance to restore this withdrawal.']);
                }
                $user->decrement('active_balance', $validated['amount']);
            } elseif ($oldStatus === 'pending' && $newStatus === 'pending') {
                $difference = (float) $validated['amount'] - (float) $locked->amount;
                if ($difference > 0) {
                    if ((float) $user->active_balance < $difference) {
                        throw ValidationException::withMessages(['amount' => 'Insufficient active balance.']);
                    }
                    $user->decrement('active_balance', $difference);
                } elseif ($difference < 0) {
                    $user->increment('active_balance', abs($difference));
                }
            }

            $locked->update($validated);
        });

        return redirect()->route('admin.withdrawals.index')->with('success', 'Withdrawal updated.');
    }

    public function destroyWithdrawal(Withdrawal $withdrawal)
    {
        DB::transaction(function () use ($withdrawal) {
            $locked = Withdrawal::whereKey($withdrawal->id)->lockForUpdate()->firstOrFail();
            if ($locked->status === 'pending') {
                $locked->user()->lockForUpdate()->first()->increment('active_balance', $locked->amount);
            }
            $locked->delete();
        });

        return redirect()->route('admin.withdrawals.index')->with('success', 'Withdrawal deleted.');
    }

    public function report(Request $request)
    {
        $date = $request->query('date');

        if (! is_string($date) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || ! Carbon::hasFormat($date, 'Y-m-d')) {
            $date = null;
        }

        $taskQuery = Task::query()->when($date, fn ($query) => $query->whereDate('created_at', $date));

        $report = [
            'total_tasks_completed' => (clone $taskQuery)->where('status', 'approved')->count(),
            'total_earnings_generated' => (clone $taskQuery)->where('status', 'approved')->sum('reward_amount'),
            'pending_tasks' => (clone $taskQuery)->where('status', 'pending')->count(),
            'rejected_tasks' => (clone $taskQuery)->where('status', 'rejected')->count(),
            'total_users' => User::count(),
            'pending_users' => User::where('status', 'pending')->count(),
            'total_withdrawn' => Withdrawal::where('status', 'paid')->sum('amount'),
            'pending_withdrawals' => Withdrawal::where('status', 'pending')->sum('amount'),
            'report_date' => $date,
        ];

        $platformBreakdown = (clone $taskQuery)->where('status', 'approved')
            ->selectRaw('COALESCE(platform, \'Account tasks\') as platform_name, COUNT(*) as total_tasks, SUM(reward_amount) as total_earnings')
            ->groupBy('platform_name')
            ->orderByDesc('total_tasks')
            ->get();

        $dailyBreakdown = (clone $taskQuery)->where('status', 'approved')
            ->selectRaw('DATE(created_at) as activity_day, COUNT(*) as total_tasks, SUM(reward_amount) as total_earnings')
            ->groupBy('activity_day')
            ->orderByDesc('activity_day')
            ->take(14)
            ->get();

        $taskRecords = (clone $taskQuery)->where('status', 'approved')
            ->with('user')
            ->latest()
            ->take(25)
            ->get();

        return view('admin.report', compact('report', 'platformBreakdown', 'dailyBreakdown', 'taskRecords', 'date'));
    }
}
