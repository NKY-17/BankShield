<!DOCTYPE html>
<html>
<head>
    <title>Notifications - BankShield</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #1e293b;
        }

        .notification {
            padding: 18px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fff;
        }

        .unread {
            background: #eff6ff;
            border-left: 5px solid #2563eb;
        }

        .notification h3 {
            margin-top: 0;
        }

        .notification p {
            color: #555;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 9px 14px;
            border-radius: 5px;
            cursor: pointer;
        }

        .success {
            color: green;
            margin-bottom: 15px;
        }

        .empty {
            color: #666;
            padding: 20px 0;
        }
    </style>
</head>

<body>
    <div class="container">

        @include('layouts.staff-navbar')

        <h2>Notifications</h2>

        <p>
            Unread Notifications: <strong>{{ $unreadCount }}</strong>
        </p>

        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @if($unreadCount > 0)
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit">Mark All as Read</button>
            </form>
        @endif

        <hr>

        @forelse($notifications as $notification)

            <div class="notification {{ !$notification->is_read ? 'unread' : '' }}">

                <h3>{{ $notification->title }}</h3>

                <p>{{ $notification->message }}</p>

                <small>
                    {{ $notification->created_at->format('d M Y, h:i A') }}
                </small>

                @if(!$notification->is_read)
                    <br><br>

                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit">Mark as Read</button>
                    </form>
                @else
                    <p><small>Read</small></p>
                @endif

            </div>

        @empty
            <p class="empty">You have no notifications yet.</p>
        @endforelse

    </div>
</body>
</html>
