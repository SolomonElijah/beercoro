<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailController extends Controller
{
    public function index()
    {
        $users = User::role('user')->orderBy('name')->get(['id', 'name', 'email']);
        return view('admin.emails.compose', compact('users'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'recipient' => ['required', 'in:all,single'],
            'user_id'   => ['required_if:recipient,single', 'nullable', 'exists:users,id'],
            'subject'   => ['required', 'string', 'max:200'],
            'message'   => ['required', 'string', 'max:50000'],
        ]);

        $subject = $request->subject;
        $body    = $request->message;

        $users = $request->recipient === 'all'
            ? User::role('user')->whereNotNull('email')->get(['name', 'email'])
            : User::where('id', $request->user_id)->get(['name', 'email']);

        $sent   = 0;
        $failed = 0;

        foreach ($users as $user) {
            try {
                Mail::send(
                    'emails.admin-compose',
                    ['subject' => $subject, 'body' => $body, 'recipientName' => $user->name],
                    fn($mail) => $mail->to($user->email, $user->name)->subject($subject)
                );
                $sent++;
            } catch (\Exception $e) {
                $failed++;
                Log::error("Admin email failed to {$user->email}: " . $e->getMessage());
            }
        }

        $msg = "Email sent to {$sent} recipient" . ($sent !== 1 ? 's' : '');
        if ($failed > 0) {
            $msg .= " ({$failed} failed — check mail config)";
        }

        return back()->with('success', $msg);
    }
}
