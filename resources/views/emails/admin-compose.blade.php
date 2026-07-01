@extends('emails.layout')
@section('subject', $subject ?? 'Message from '.setting('site_name','BW Beers'))
@section('body')

<h2 style="margin:0 0 6px;font-size:22px;font-weight:800;color:#1a1a2e">Hi {{ $recipientName }},</h2>

<div style="font-size:15px;color:#374151;line-height:1.75;margin-bottom:24px">
    {!! $body !!}
</div>

<p style="margin:24px 0 0;font-size:13px;color:#9ca3af;border-top:1px solid #f3f4f6;padding-top:18px;line-height:1.6">
    This message was sent to you by the {{ setting('site_name','BW Beers') }} admin team.
    If you have any questions, please contact our support.
</p>
@endsection
