@extends('layouts.app')
@section('title', 'Contact Baskethollow')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (269) 555-0183, WhatsApp, or send a note — South Haven, MI crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (269) 555-0183</p>
                <p><strong>Email:</strong> hello@baskethollowupick.example</p>
                <p><strong>Address:</strong> 5500 Blue Star Highway, South Haven, MI 49090</p>
                <p><strong>Hours:</strong> In-season daily 8am–6pm · Variety hotline updated each morning</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
