
@extends('layouts.admin')

@section('title', 'Customer Messages | JANO')

@section('content')

<section class="admin-messages">

    <div class="admin-messages-header">
        <div>
            <p>JANO ADMINISTRATION</p>
            <h1>Customer Messages</h1>
            <span>Messages received from your customers.</span>
        </div>
    </div>

    <div class="admin-messages-table-container">

        @if ($messages->isEmpty())

            <div class="admin-messages-empty">
                <h2>No messages yet</h2>
                <p>Customer messages will appear here.</p>
            </div>

        @else

            <table class="admin-messages-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($messages as $message)
                        <tr>
                            <td>{{ $message->name }}</td>
                            <td>{{ $message->email }}</td>
                            <td>{{ $message->subject }}</td>
                            <td>{{ $message->message }}</td>
                            <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @endif

    </div>

</section>

@endsection
