<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Support Operations | BankShield</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- If your app relies on resources/js/app.js (Echo, live updates), add @vite(['resources/css/app.css', 'resources/js/app.js']) here. --}}

    <style>
        :root {
            --navy: #08264b;
            --navy-dark: #041a35;
            --teal: #0eb5a5;
            --teal-dark: #078f85;
            --amber: #f4a62a;
            --blue: #3b82f6;
            --background: #f4f7fb;
            --surface: #ffffff;
            --text: #10243e;
            --muted: #5f6e82;
            --border: #e5ebf3;
            --shadow: 0 8px 28px rgba(16, 36, 62, .055);
            --radius: 18px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: var(--background);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        button, a {
            font: inherit;
        }

        a {
            text-decoration: none;
        }

        svg.icon {
            width: 1em;
            height: 1em;
            flex-shrink: 0;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* Keyboard focus */

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid var(--navy);
            outline-offset: 2px;
        }

        .app {
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 34px 48px;
        }

        /* Header */

        .topbar {
            min-height: 88px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 28px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-mark {
            width: 45px;
            height: 45px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: linear-gradient(145deg, var(--teal), #087d91);
            color: white;
            font-size: 24px;
            box-shadow: 0 5px 14px rgba(14, 181, 165, .2);
        }

        .brand-name {
            font-family: 'Manrope', sans-serif;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.8px;
            color: var(--navy);
        }

        .brand-subtitle {
            font-size: 12px;
            color: var(--muted);
            margin-top: 1px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .agent-profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .agent-avatar {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #d9f7f2;
            color: var(--teal-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .agent-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--text);
        }

        .agent-role {
            font-size: 12px;
            color: var(--muted);
            margin-top: 3px;
        }

        .online-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #17b890;
            margin-left: 5px;
        }

        .logout-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border: 1px solid #f1caca;
            border-radius: 10px;
            background: white;
            color: #c93c3c;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .logout-button .icon {
            font-size: 16px;
        }

        .logout-button:hover {
            background: #fff2f2;
            border-color: #e6a1a1;
        }

        /* Flash messages */

        .flash {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 14px 16px;
            margin-bottom: 20px;
            border-radius: 12px;
            border: 1px solid;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.5;
        }

        .flash .icon {
            font-size: 19px;
            margin-top: 1px;
        }

        .flash-error {
            background: #fff1f1;
            border-color: #f2c4c4;
            color: #a82f2f;
        }

        .flash-success {
            background: #e9f9f2;
            border-color: #b5e8d3;
            color: #0b6b53;
        }

        /* Hero */

        .hero {
            position: relative;
            overflow: hidden;
            min-height: 255px;
            padding: 38px 44px;
            border-radius: 20px;
            background:
                radial-gradient(circle at 90% 15%, rgba(12, 183, 172, .27), transparent 32%),
                linear-gradient(115deg, #062348 0%, #07375a 58%, #075e68 100%);
            color: white;
            display: grid;
            grid-template-columns: minmax(280px, 1.25fr) 1fr;
            align-items: center;
            gap: 36px;
            box-shadow: 0 12px 30px rgba(8, 38, 75, .13);
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 390px;
            height: 390px;
            border: 35px solid rgba(255, 255, 255, .045);
            border-radius: 50%;
            right: -135px;
            top: -185px;
            pointer-events: none;
        }

        .hero-content,
        .stats {
            position: relative;
            z-index: 1;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 13px;
            border: 1px solid rgba(53, 231, 207, .5);
            border-radius: 30px;
            color: #b5fff3;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .eyebrow-dot {
            width: 8px;
            height: 8px;
            background: #25d6ae;
            border-radius: 50%;
        }

        .hero h1 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(27px, 3vw, 38px);
            line-height: 1.2;
            letter-spacing: -1.3px;
            margin: 20px 0 12px;
            max-width: 550px;
        }

        .hero p {
            color: #d2e2f1;
            line-height: 1.7;
            font-size: 14px;
            max-width: 540px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .stat-card {
            min-width: 0;
            padding: 21px 18px;
            border: 1px solid rgba(255, 255, 255, .22);
            border-radius: 15px;
            background: rgba(255, 255, 255, .075);
            backdrop-filter: blur(8px);
        }

        .stat-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #e2edf7;
            font-size: 13px;
            font-weight: 600;
        }

        .stat-indicator {
            width: 9px;
            height: 9px;
            border-radius: 50%;
        }

        .stat-value {
            font-family: 'Manrope', sans-serif;
            font-size: 36px;
            font-weight: 800;
            margin-top: 10px;
            line-height: 1;
        }

        .pending-indicator { background: var(--amber); }
        .assigned-indicator { background: #20d6bd; }
        .active-indicator { background: #65b7ff; }

        /* Main content */

        .section-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 23px;
            margin-top: 27px;
            align-items: start;
        }

        .panel {
            min-width: 0;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .panel-header {
            padding: 23px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--border);
        }

        .panel-title-group {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .panel-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 12px;
            font-size: 21px;
        }

        .pending-icon {
            color: #a35e00;
            background: #fff3d9;
        }

        .assigned-icon {
            color: var(--teal-dark);
            background: #dcf8f3;
        }

        .panel-title {
            font-family: 'Manrope', sans-serif;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .panel-description {
            color: var(--muted);
            font-size: 12px;
            margin-top: 4px;
        }

        .count-badge {
            flex-shrink: 0;
            border-radius: 30px;
            padding: 8px 12px;
            font-size: 12px;
            font-weight: 800;
        }

        .count-pending {
            color: #8f5300;
            background: #fff2d9;
        }

        .count-assigned {
            color: #066b64;
            background: #def7f2;
        }

        .conversation-list {
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 11px;
        }

        /* Conversation cards */

        .conversation-card {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 17px 15px;
            border: 1px solid var(--border);
            border-left: 3px solid var(--amber);
            border-radius: 13px;
            transition: .2s ease;
            min-width: 0;
        }

        .conversation-card.assigned-card {
            border-left-color: var(--teal);
        }

        .conversation-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(16, 36, 62, .07);
            border-color: #d2dce9;
        }

        .customer-avatar {
            flex-shrink: 0;
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #e7efff;
            color: #315eb8;
            font-size: 17px;
            font-weight: 800;
        }

        .conversation-info {
            min-width: 0;
            flex: 1;
        }

        .conversation-subject {
            color: var(--text);
            font-size: 14px;
            font-weight: 800;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .conversation-customer {
            color: #475a72;
            font-size: 13px;
            margin-top: 5px;
        }

        .conversation-time {
            color: var(--muted);
            font-size: 12px;
            margin-top: 6px;
        }

        .status-badge {
            flex-shrink: 0;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            text-transform: capitalize;
        }

        .status-pending {
            background: #fff1d7;
            color: #8f5300;
        }

        .status-active {
            background: #dff7f0;
            color: #066b57;
        }

        .status-resolved {
            background: #e9edf3;
            color: #4f5f74;
        }

        .action-button {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 14px;
            border: 0;
            border-radius: 9px;
            color: white;
            background: linear-gradient(135deg, #0aa89a, #077a75);
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s ease;
            white-space: nowrap;
        }

        .action-button .icon {
            font-size: 14px;
        }

        .action-button:hover {
            background: linear-gradient(135deg, #07998d, #066e70);
            transform: translateY(-1px);
        }

        .open-button {
            background: var(--navy);
        }

        .open-button:hover {
            background: #10416f;
        }

        /* Empty states */

        .empty-state {
            min-height: 285px;
            padding: 35px 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .empty-icon {
            width: 67px;
            height: 67px;
            display: grid;
            place-items: center;
            border-radius: 22px;
            background: #e7f8f5;
            color: var(--teal-dark);
            font-size: 30px;
            margin-bottom: 17px;
        }

        .empty-state h3 {
            font-family: 'Manrope', sans-serif;
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
            max-width: 300px;
        }

        .footer {
            text-align: center;
            padding: 30px 10px 0;
            color: var(--muted);
            font-size: 12px;
        }

        /* Responsive */

        @media (max-width: 1050px) {
            .hero {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .stats {
                max-width: 650px;
            }

            .section-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .app {
                padding: 0 15px 30px;
            }

            .topbar {
                min-height: 75px;
                margin-bottom: 18px;
            }

            .brand-name {
                font-size: 18px;
            }

            .brand-subtitle {
                font-size: 12px;
            }

            .brand-mark {
                width: 39px;
                height: 39px;
            }

            .header-right {
                gap: 10px;
            }

            .agent-profile {
                gap: 7px;
            }

            .agent-avatar {
                width: 35px;
                height: 35px;
            }

            .agent-name {
                font-size: 12px;
                max-width: 90px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .agent-role {
                font-size: 12px;
            }

            /* Keep the icon visible, hide only the text label */
            .logout-button {
                padding: 10px;
                min-width: 40px;
                min-height: 40px;
            }

            .logout-text {
                position: absolute;
                width: 1px;
                height: 1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
            }

            .hero {
                padding: 27px 22px;
                border-radius: 15px;
            }

            .hero h1 {
                font-size: 27px;
            }

            .hero p {
                font-size: 13px;
            }

            .stats {
                gap: 8px;
            }

            .stat-card {
                padding: 14px 10px;
            }

            .stat-label {
                font-size: 12px;
                gap: 5px;
            }

            .stat-value {
                font-size: 29px;
            }

            .section-grid {
                gap: 17px;
                margin-top: 18px;
            }

            .panel-header {
                padding: 17px 14px;
            }

            .panel-title {
                font-size: 16px;
            }

            .panel-description {
                font-size: 12px;
            }

            .panel-icon {
                width: 36px;
                height: 36px;
            }

            .count-badge {
                padding: 7px 9px;
                font-size: 12px;
            }

            .conversation-list {
                padding: 10px;
            }

            .conversation-card {
                flex-wrap: wrap;
                padding: 13px 11px;
                gap: 9px;
            }

            .conversation-info {
                flex-basis: calc(100% - 55px);
            }

            .status-badge {
                margin-left: 51px;
            }

            .action-button {
                margin-left: auto;
                padding: 10px 12px;
            }

            .empty-state {
                min-height: 230px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>
@php
    $pendingTotal  = $pendingConversations->count();
    $assignedTotal = $assignedConversations->count();

    $getStatus = function ($conversation) {
        return strtolower((string) data_get(
            $conversation,
            'status.value',
            $conversation->status
        ));
    };

    $getStatusLabel = function ($conversation) use ($getStatus) {
        return ucfirst($getStatus($conversation));
    };

    $activeTotal = $assignedConversations
        ->filter(fn ($conversation) => $getStatus($conversation) === 'active')
        ->count();

    $initial = fn ($name, $fallback) => mb_strtoupper(mb_substr(trim((string) $name) ?: $fallback, 0, 1));
@endphp

<div class="app">

    {{-- Header --}}
    <header class="topbar">
        <div class="brand">
            <div class="brand-mark" aria-hidden="true">
                <svg class="icon" viewBox="0 0 24 24"><path d="M12 3l7.5 3v5.5c0 4.6-3.1 8.2-7.5 9.5-4.4-1.3-7.5-4.9-7.5-9.5V6L12 3z"/><path d="M8.8 12.2l2.3 2.3 4.2-4.6"/></svg>
            </div>

            <div>
                <div class="brand-name">BankShield</div>
                <div class="brand-subtitle">Customer Support Center</div>
            </div>
        </div>

        <div class="header-right">
            <div class="agent-profile">
                <div class="agent-avatar">
                    {{ $initial(auth()->user()->name ?? '', 'A') }}
                </div>

                <div>
                    <div class="agent-name">
                        {{ auth()->user()->name }}
                        <span class="online-dot" role="img" aria-label="Online"></span>
                    </div>
                    <div class="agent-role">Support Agent</div>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button" aria-label="Log out">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                    <span class="logout-text">Logout</span>
                </button>
            </form>
        </div>
    </header>

    <main>

        {{-- Flash messages --}}
        @if (session('error'))
            <div class="flash flash-error" role="alert">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16.5h.01"/></svg>
                <p>{{ session('error') }}</p>
            </div>
        @endif

        @if (session('success'))
            <div class="flash flash-success" role="status">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M8.5 12.5l2.5 2.5 4.5-5"/></svg>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        {{-- Hero --}}
        <section class="hero">
            <div class="hero-content">
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    Support Operations
                </div>

                @if ($pendingTotal > 0)
                    <h1>{{ $pendingTotal }} {{ $pendingTotal === 1 ? 'customer is' : 'customers are' }} waiting for you.</h1>
                @else
                    <h1>The queue is clear.</h1>
                @endif

                <p>
                    Manage customer inquiries, accept new conversations and
                    provide secure, reliable support through BankShield.
                </p>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-label">
                        <span class="stat-indicator pending-indicator"></span>
                        Pending
                    </div>
                    <div class="stat-value">{{ $pendingTotal }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">
                        <span class="stat-indicator assigned-indicator"></span>
                        Assigned
                    </div>
                    <div class="stat-value">{{ $assignedTotal }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">
                        <span class="stat-indicator active-indicator"></span>
                        Active
                    </div>
                    <div class="stat-value">{{ $activeTotal }}</div>
                </div>
            </div>
        </section>

        {{-- Conversation panels --}}
        <div class="section-grid">

            {{-- Pending queue --}}
            <section class="panel" aria-labelledby="pending-heading">
                <div class="panel-header">
                    <div class="panel-title-group">
                        <div class="panel-icon pending-icon" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        </div>

                        <div>
                            <h2 id="pending-heading" class="panel-title">Pending queue</h2>
                            <p class="panel-description">New inquiries waiting for assistance</p>
                        </div>
                    </div>

                    <span class="count-badge count-pending">
                        {{ $pendingTotal }} waiting
                    </span>
                </div>

                @if ($pendingConversations->isNotEmpty())
                    <div class="conversation-list">
                        @foreach ($pendingConversations as $conversation)
                            <article class="conversation-card">
                                <div class="customer-avatar" aria-hidden="true">
                                    {{ $initial($conversation->customer->name ?? '', 'C') }}
                                </div>

                                <div class="conversation-info">
                                    <div class="conversation-subject" title="{{ $conversation->subject }}">
                                        {{ $conversation->subject ?: 'Support inquiry' }}
                                    </div>

                                    <div class="conversation-customer">
                                        {{ $conversation->customer->name ?? 'Unknown customer' }}
                                    </div>

                                    <div class="conversation-time">
                                        {{ ($conversation->last_message_at ?? $conversation->created_at)?->diffForHumans() ?? 'No activity yet' }}
                                    </div>
                                </div>

                                <span class="status-badge status-pending">
                                    Pending
                                </span>

                                <form
                                    action="{{ route('staff.chat.accept', $conversation) }}"
                                    method="POST"
                                >
                                    @csrf

                                    <button type="submit" class="action-button">
                                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                                        Accept
                                    </button>
                                </form>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24"><path d="M4 13h4l2 3h4l2-3h4"/><path d="M5.5 5h13L21 13v5a1 1 0 01-1 1H4a1 1 0 01-1-1v-5l2.5-8z"/></svg>
                        </div>
                        <h3>All caught up!</h3>
                        <p>
                            There are no pending conversations right now.
                            New customer inquiries will appear here.
                        </p>
                    </div>
                @endif
            </section>

            {{-- Assigned conversations --}}
            <section class="panel" aria-labelledby="assigned-heading">
                <div class="panel-header">
                    <div class="panel-title-group">
                        <div class="panel-icon assigned-icon" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24"><path d="M21 12a8 8 0 01-11.6 7.1L4 20l1.1-4.6A8 8 0 1121 12z"/></svg>
                        </div>

                        <div>
                            <h2 id="assigned-heading" class="panel-title">My conversations</h2>
                            <p class="panel-description">Inquiries assigned to you</p>
                        </div>
                    </div>

                    <span class="count-badge count-assigned">
                        {{ $assignedTotal }} assigned
                    </span>
                </div>

                @if ($assignedConversations->isNotEmpty())
                    <div class="conversation-list">
                        @foreach ($assignedConversations as $conversation)
                            @php
                                $status = $getStatus($conversation);
                            @endphp

                            <article class="conversation-card assigned-card">
                                <div class="customer-avatar" aria-hidden="true">
                                    {{ $initial($conversation->customer->name ?? '', 'C') }}
                                </div>

                                <div class="conversation-info">
                                    <div class="conversation-subject" title="{{ $conversation->subject }}">
                                        {{ $conversation->subject ?: 'Support inquiry' }}
                                    </div>

                                    <div class="conversation-customer">
                                        {{ $conversation->customer->name ?? 'Unknown customer' }}
                                    </div>

                                    <div class="conversation-time">
                                        {{ ($conversation->last_message_at ?? $conversation->created_at)?->diffForHumans() ?? 'No activity yet' }}
                                    </div>
                                </div>

                                <span class="status-badge status-{{ in_array($status, ['pending', 'active', 'resolved'], true) ? $status : 'pending' }}">
                                    {{ $getStatusLabel($conversation) }}
                                </span>

                                <a
                                    href="{{ route('staff.chat.show', $conversation) }}"
                                    class="action-button open-button"
                                >
                                    Open chat
                                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg>
                                </a>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24"><path d="M21 12a8 8 0 01-11.6 7.1L4 20l1.1-4.6A8 8 0 1121 12z"/></svg>
                        </div>
                        <h3>No assigned conversations</h3>
                        <p>
                            Accept a pending inquiry to start helping customers.
                        </p>
                    </div>
                @endif
            </section>

        </div>

    </main>

    <footer class="footer">
        BankShield Support Operations · Secure customer assistance
    </footer>

</div>
</body>
</html>