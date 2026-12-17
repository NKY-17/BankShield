<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Live Support | BankShield</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #08264b;
            --teal: #0eb5a5;
            --teal-dark: #078f85;
            --amber: #f4a62a;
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
            min-height: 100vh;
            background: var(--background);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        button, input, textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        a, button {
            -webkit-tap-highlight-color: transparent;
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

        a:focus-visible,
        button:focus-visible,
        textarea:focus-visible,
        input:focus-visible {
            outline: 3px solid var(--navy);
            outline-offset: 2px;
        }

        .visually-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
        }

        .app {
            max-width: 1360px;
            margin: 0 auto;
            padding: 0 24px 20px;
        }

        /* Header */

        .topbar {
            min-height: 76px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            border-bottom: 1px solid var(--border);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: linear-gradient(145deg, var(--teal), #087d91);
            color: white;
            font-size: 23px;
            box-shadow: 0 5px 14px rgba(14, 181, 165, .2);
        }

        .brand-name {
            font-family: 'Manrope', sans-serif;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -.7px;
            color: var(--navy);
        }

        .brand-subtitle {
            font-size: 12px;
            color: var(--muted);
            margin-top: 1px;
        }

        .agent-profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .agent-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #d9f7f2;
            color: var(--teal-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .agent-name {
            font-size: 14px;
            font-weight: 700;
        }

        .agent-role {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 3px;
            color: var(--muted);
            font-size: 12px;
        }

        .online-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #17b890;
        }

        /* Workspace */

        .workspace {
            display: grid;
            grid-template-columns: 290px minmax(0, 1fr) 300px;
            gap: 16px;
            height: calc(100vh - 112px);
            min-height: 560px;
        }

        .panel {
            min-width: 0;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        /* Conversation list */

        .conversation-panel {
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        .sidebar-header {
            padding: 18px 16px 14px;
            border-bottom: 1px solid var(--border);
        }

        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 11px;
            border-radius: 10px;
            background: var(--navy);
            color: white;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .back-link:hover {
            background: #10416f;
        }

        .conversation-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 20px;
        }

        .conversation-heading h2 {
            font-family: 'Manrope', sans-serif;
            font-size: 17px;
            font-weight: 800;
        }

        .open-count {
            padding: 5px 10px;
            border-radius: 20px;
            background: #def7f2;
            color: #066b64;
            font-size: 12px;
            font-weight: 800;
        }

        .search-box {
            width: 100%;
            margin-top: 14px;
            padding: 11px 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #f8fafc;
            color: var(--text);
            font-size: 13px;
            transition: .2s;
        }

        .search-box:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(14, 181, 165, .12);
        }

        .filters {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            margin-top: 12px;
        }

        .filter-button {
            padding: 8px 6px;
            border: 0;
            border-radius: 9px;
            background: #f0f3f8;
            color: #475a72;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .filter-button:hover {
            background: #e2edf0;
        }

        .filter-button[aria-pressed="true"] {
            background: linear-gradient(135deg, #0aa89a, #077a75);
            color: white;
        }

        .conversation-list {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 8px;
        }

        .conversation-item {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 13px 10px;
            border-bottom: 1px solid #edf1f6;
            border-left: 3px solid transparent;
            border-radius: 9px;
            transition: .2s;
        }

        .conversation-item:hover {
            background: #f6fafb;
        }

        .conversation-item[aria-current="page"] {
            background: #e1f8f4;
            border-left-color: var(--teal);
        }

        .conversation-item[hidden] {
            display: none;
        }

        .customer-avatar {
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #e7efff;
            color: #315eb8;
            font-size: 14px;
            font-weight: 800;
        }

        .conversation-item-info {
            min-width: 0;
            flex: 1;
        }

        .conversation-item-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
        }

        .conversation-customer {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 13px;
            font-weight: 800;
        }

        .conversation-age {
            flex-shrink: 0;
            color: var(--muted);
            font-size: 12px;
        }

        .conversation-subject {
            margin-top: 4px;
            color: #475a72;
            font-size: 12px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 8px;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 800;
        }

        .status-badge::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-active {
            background: #dff7f0;
            color: #066b57;
        }

        .status-pending {
            background: #fff1d7;
            color: #8f5300;
        }

        .status-resolved {
            background: #e9edf3;
            color: #4f5f74;
        }

        .sidebar-empty {
            padding: 34px 12px;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
        }

        /* Chat */

        .chat-panel {
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        .chat-header {
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid var(--border);
        }

        .chat-customer {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .chat-avatar {
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #c9f5ec;
            color: #066b64;
            font-size: 15px;
            font-weight: 800;
        }

        .chat-customer h1 {
            font-family: 'Manrope', sans-serif;
            font-size: 18px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .chat-customer p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 3px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .chat-header-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .list-toggle {
            display: none;
            align-items: center;
            gap: 7px;
            padding: 9px 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
            color: var(--navy);
            font-size: 13px;
            font-weight: 700;
        }

        .messages {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 24px 22px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            background: #fbfcfe;
        }

        .date-divider {
            display: flex;
            justify-content: center;
        }

        .date-divider span {
            padding: 6px 12px;
            border-radius: 20px;
            background: #eef3f8;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
        }

        .message-row {
            display: flex;
            align-items: flex-end;
            gap: 9px;
        }

        .message-row.staff {
            justify-content: flex-end;
        }

        .message-avatar {
            flex-shrink: 0;
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #c8f4ea;
            color: #066b64;
            font-size: 12px;
            font-weight: 800;
        }

        .message-row.customer .message-avatar {
            background: #e7efff;
            color: #315eb8;
        }

        .message-content {
            max-width: min(78%, 600px);
            min-width: 0;
        }

        .message-meta {
            padding: 0 5px;
            margin-bottom: 5px;
            color: var(--muted);
            font-size: 12px;
        }

        .message-row.staff .message-meta {
            text-align: right;
        }

        .message-bubble {
            padding: 12px 15px;
            border-radius: 15px;
            font-size: 14px;
            line-height: 1.6;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .message-row.customer .message-bubble {
            background: #edf1f7;
            color: #182c45;
            border-bottom-left-radius: 4px;
        }

        .message-row.staff .message-bubble {
            background: linear-gradient(135deg, #078e8a, #076d75);
            color: white;
            border-bottom-right-radius: 4px;
        }

        .empty-messages {
            margin: auto;
            padding: 30px;
            color: var(--muted);
            font-size: 14px;
            text-align: center;
        }

        .composer {
            padding: 14px 18px 12px;
            border-top: 1px solid var(--border);
            background: white;
        }

        .composer-row {
            display: flex;
            align-items: flex-end;
            gap: 10px;
        }

        .message-input {
            min-width: 0;
            flex: 1;
            max-height: 140px;
            padding: 12px 14px;
            border: 1px solid #dce4ee;
            border-radius: 12px;
            background: #fbfcfe;
            color: var(--text);
            font-size: 14px;
            line-height: 1.5;
            resize: none;
            transition: .2s;
        }

        .message-input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(14, 181, 165, .12);
        }

        .send-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-width: 96px;
            padding: 12px 16px;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, #0aa89a, #077a75);
            color: white;
            font-size: 14px;
            font-weight: 800;
            transition: .2s;
        }

        .send-button:hover:not(:disabled) {
            background: #07786f;
        }

        .send-button:disabled {
            opacity: .6;
            cursor: wait;
        }

        .composer-hint {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 10px;
            color: var(--muted);
            font-size: 12px;
        }

        .secure-note {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .resolved-notice {
            padding: 20px;
            border-top: 1px solid var(--border);
            background: #f8fafc;
            text-align: center;
        }

        .resolved-notice strong {
            display: block;
            color: #3f5068;
            font-size: 14px;
        }

        .resolved-notice p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 5px;
        }

        /* Details */

        .details-panel {
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding: 16px;
            overflow-y: auto;
            min-height: 0;
        }

        .details-card {
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 15px;
        }

        .details-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 13px;
            border-bottom: 1px solid var(--border);
            font-family: 'Manrope', sans-serif;
            font-size: 15px;
            font-weight: 800;
        }

        .details-heading-icon {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: #e0f8f3;
            color: var(--teal-dark);
            font-size: 16px;
        }

        .customer-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 0;
        }

        .profile-avatar {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #c9f5ec;
            color: #066b64;
            font-weight: 800;
        }

        .profile-name {
            font-size: 14px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .profile-role {
            color: var(--muted);
            font-size: 12px;
            margin-top: 3px;
        }

        .detail-line {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            padding: 11px 0;
            border-top: 1px solid #edf1f6;
            font-size: 13px;
        }

        .detail-label {
            color: var(--muted);
            flex-shrink: 0;
        }

        .detail-value {
            text-align: right;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .resolve-button,
        .resolved-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            margin-top: auto;
            padding: 13px 12px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 800;
        }

        .resolve-button {
            border: 0;
            background: linear-gradient(135deg, #0aa89a, #077a75);
            color: white;
            transition: .2s;
        }

        .resolve-button:hover:not(:disabled) {
            background: #07786f;
        }

        .resolve-button:disabled {
            opacity: .6;
            cursor: wait;
        }

        .resolved-label {
            background: #e9edf3;
            color: #4f5f74;
        }

        /* Resolve dialog */

        .confirm-dialog {
            width: min(420px, calc(100vw - 32px));
            margin: auto;
            padding: 24px;
            border: 0;
            border-radius: 18px;
            background: white;
            color: var(--text);
            box-shadow: 0 20px 60px rgba(8, 38, 75, .3);
        }

        .confirm-dialog::backdrop {
            background: rgba(8, 38, 75, .5);
        }

        .confirm-dialog h2 {
            font-family: 'Manrope', sans-serif;
            font-size: 19px;
            font-weight: 800;
        }

        .confirm-dialog p {
            margin-top: 10px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .dialog-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 22px;
        }

        .dialog-cancel,
        .dialog-confirm {
            padding: 11px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
        }

        .dialog-cancel {
            border: 1px solid var(--border);
            background: white;
            color: var(--text);
        }

        .dialog-confirm {
            border: 0;
            background: linear-gradient(135deg, #0aa89a, #077a75);
            color: white;
        }

        /* Toast */

        .notification {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 30;
            max-width: min(380px, calc(100vw - 32px));
            padding: 13px 17px;
            border-radius: 11px;
            background: #102c49;
            color: white;
            font-size: 14px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .18);
            opacity: 0;
            transform: translateY(10px);
            pointer-events: none;
            transition: .2s;
        }

        .notification.show {
            opacity: 1;
            transform: translateY(0);
        }

        .notification.error {
            background: #a32f3f;
        }

        /* Responsive */

        @media (max-width: 1100px) {
            .workspace {
                grid-template-columns: 270px minmax(0, 1fr);
                grid-template-rows: minmax(560px, calc(100vh - 112px)) auto;
                height: auto;
            }

            .details-panel {
                grid-column: 1 / -1;
                display: grid;
                grid-template-columns: 1fr 1fr;
                align-items: start;
                overflow: visible;
            }

            .resolve-button,
            .resolved-label {
                grid-column: 1 / -1;
                margin-top: 0;
            }
        }

        @media (max-width: 760px) {
            .app {
                padding: 0 12px 16px;
            }

            .topbar {
                min-height: 66px;
            }

            .brand-subtitle,
            .agent-role {
                display: none;
            }

            .workspace {
                display: flex;
                flex-direction: column;
                gap: 12px;
                height: auto;
                min-height: 0;
            }

            .conversation-panel {
                display: none;
                max-height: 60vh;
            }

            .conversation-panel.open {
                display: flex;
            }

            .chat-panel {
                height: calc(100vh - 100px);
                min-height: 520px;
            }

            @supports (height: 100dvh) {
                .chat-panel {
                    height: calc(100dvh - 100px);
                }
            }

            .list-toggle {
                display: inline-flex;
            }

            .chat-header {
                padding: 13px;
            }

            .chat-customer h1 {
                font-size: 16px;
            }

            .messages {
                padding: 17px 13px;
            }

            .message-content {
                max-width: 86%;
            }

            .composer {
                padding: 12px 10px;
            }

            .send-button {
                min-width: 56px;
                padding: 12px;
            }

            .send-label,
            .composer-hint .hint-keys {
                display: none;
            }

            .details-panel {
                display: flex;
                overflow: visible;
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
    $status = $conversation->status->value;
    $isResolved = $status === 'resolved';

    $initial = fn ($name, $fallback = '?') => mb_strtoupper(mb_substr(trim((string) $name) ?: $fallback, 0, 1));

    $customerName = $conversation->customer->name ?? 'Unknown Customer';
    $customerEmail = $conversation->customer->email ?? 'Not available';
    $agentName = auth()->user()->name ?? 'Support Agent';
    $agentInitial = $initial($agentName, 'A');

    $initials = collect(preg_split('/\s+/u', trim($customerName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');

    $countByStatus = fn (string $value) => $assignedConversations
        ->filter(fn ($item) => $item->status->value === $value)
        ->count();

    $assignedTotal = $assignedConversations->count();
    $activeTotal = $countByStatus('active');
    $pendingTotal = $countByStatus('pending');
    $resolvedTotal = $countByStatus('resolved');

    $lastMessageId = (int) ($conversation->messages->max('id') ?? 0);
@endphp

<div class="app">

    <header class="topbar">
        <a href="{{ route('staff.chat.index') }}" class="brand" aria-label="BankShield dashboard">
            <div class="brand-mark" aria-hidden="true">
                <svg class="icon" viewBox="0 0 24 24"><path d="M12 3l7.5 3v5.5c0 4.6-3.1 8.2-7.5 9.5-4.4-1.3-7.5-4.9-7.5-9.5V6L12 3z"/><path d="M8.8 12.2l2.3 2.3 4.2-4.6"/></svg>
            </div>
            <div>
                <div class="brand-name">BankShield</div>
                <div class="brand-subtitle">Customer Support Center</div>
            </div>
        </a>

        <div class="agent-profile">
            <div class="agent-avatar">{{ $agentInitial }}</div>
            <div>
                <div class="agent-name">{{ $agentName }}</div>
                <div class="agent-role">
                    <span class="online-dot" aria-hidden="true"></span>
                    Online
                </div>
            </div>
        </div>
    </header>

    <main class="workspace">

        {{-- LEFT: conversation navigation --}}
        <aside class="panel conversation-panel" id="conversationPanel" aria-label="Your conversations">

            <div class="sidebar-header">
                <a href="{{ route('staff.chat.index') }}" class="back-link">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"/><path d="M11 6l-6 6 6 6"/></svg>
                    Back to dashboard
                </a>

                <div class="conversation-heading">
                    <h2>Conversations</h2>
                    <span class="open-count">{{ $assignedTotal }} shown</span>
                </div>

                <label class="visually-hidden" for="conversationSearch">Search conversations</label>
                <input
                    type="search"
                    id="conversationSearch"
                    class="search-box"
                    placeholder="Search conversations"
                >

                <div class="filters" role="group" aria-label="Filter conversations">
                    <button type="button" class="filter-button" data-filter="all" aria-pressed="true">
                        All ({{ $assignedTotal }})
                    </button>
                    <button type="button" class="filter-button" data-filter="pending" aria-pressed="false">
                        Pending ({{ $pendingTotal }})
                    </button>
                    <button type="button" class="filter-button" data-filter="active" aria-pressed="false">
                        Active ({{ $activeTotal }})
                    </button>
                    <button type="button" class="filter-button" data-filter="resolved" aria-pressed="false">
                        Resolved ({{ $resolvedTotal }})
                    </button>
                </div>
            </div>

            <div class="conversation-list" id="conversationList">

                @forelse ($assignedConversations as $item)
                    @php
                        $itemStatus = $item->status->value;
                        $itemCustomer = $item->customer->name ?? 'Unknown Customer';
                        $itemTime = $item->last_message_at ?? $item->updated_at;
                    @endphp

                    <a
                        href="{{ route('staff.chat.show', $item) }}"
                        class="conversation-item"
                        @if ((int) $item->id === (int) $conversation->id) aria-current="page" @endif
                        data-status="{{ $itemStatus }}"
                        data-search="{{ mb_strtolower($itemCustomer . ' ' . ($item->subject ?? '')) }}"
                    >
                        <div class="customer-avatar" aria-hidden="true">
                            {{ $initial($itemCustomer, 'C') }}
                        </div>

                        <div class="conversation-item-info">
                            <div class="conversation-item-top">
                                <span class="conversation-customer">{{ $itemCustomer }}</span>
                                <span class="conversation-age">
                                    {{ $itemTime?->diffForHumans(null, true, true) }}
                                </span>
                            </div>

                            <div class="conversation-subject">
                                {{ $item->subject ?: 'Support inquiry' }}
                            </div>

                            <span class="status-badge status-{{ $itemStatus }}">
                                {{ ucfirst($itemStatus) }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="sidebar-empty">
                        No assigned conversations yet.
                    </div>
                @endforelse

                <div class="sidebar-empty" id="noSearchResults" hidden>
                    No matching conversations found.
                </div>
            </div>
        </aside>

        {{-- CENTER: chat --}}
        <section class="panel chat-panel" aria-label="Conversation with {{ $customerName }}">

            <header class="chat-header">
                <div class="chat-customer">
                    <div class="chat-avatar" aria-hidden="true">{{ $initials ?: 'C' }}</div>

                    <div>
                        <h1>{{ $customerName }}</h1>
                        <p>{{ $conversation->subject ?: 'Support conversation' }}</p>
                    </div>
                </div>

                <div class="chat-header-right">
                    <button
                        type="button"
                        class="list-toggle"
                        id="listToggle"
                        aria-expanded="false"
                        aria-controls="conversationPanel"
                    >
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a8 8 0 01-11.6 7.1L4 20l1.1-4.6A8 8 0 1121 12z"/></svg>
                        Conversations
                    </button>

                    <span id="conversationStatus" class="status-badge status-{{ $status }}" style="margin-top:0">
                        {{ ucfirst($status) }}
                    </span>
                </div>
            </header>

            <div
                class="messages"
                id="messages"
                role="log"
                aria-live="polite"
                aria-label="Conversation messages"
            >
                <div class="date-divider">
                    <span>Conversation history</span>
                </div>

                @forelse ($conversation->messages as $message)
                    @php
                        $isStaffMessage = (int) $message->sender_id === (int) auth()->id();
                        $senderName = $message->sender->name ?? 'Unknown User';
                    @endphp

                    <div
                        id="message-{{ $message->id }}"
                        class="message-row {{ $isStaffMessage ? 'staff' : 'customer' }}"
                    >
                        @unless ($isStaffMessage)
                            <div class="message-avatar" aria-hidden="true">{{ $initial($senderName) }}</div>
                        @endunless

                        <div class="message-content">
                            <div class="message-meta">
                                {{ $senderName }} ·
                                <time data-time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('h:i A') }}</time>
                            </div>

                            <div class="message-bubble">{{ $message->body }}</div>
                        </div>

                        @if ($isStaffMessage)
                            <div class="message-avatar" aria-hidden="true">{{ $agentInitial }}</div>
                        @endif
                    </div>
                @empty
                    <div class="empty-messages" id="emptyMessages">
                        No messages in this conversation yet.
                    </div>
                @endforelse
            </div>

            @if (! $isResolved)
                <form id="messageForm" class="composer">
                    <div class="composer-row">
                        <label class="visually-hidden" for="messageInput">Your message</label>
                        <textarea
                            id="messageInput"
                            class="message-input"
                            rows="1"
                            maxlength="5000"
                            required
                            placeholder="Type your message to the customer"
                        ></textarea>

                        <button type="submit" id="sendButton" class="send-button">
                            <span class="send-label">Send</span>
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                        </button>
                    </div>

                    <div class="composer-hint">
                        <span class="secure-note">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/></svg>
                            Secure conversation, protected by BankShield
                        </span>
                        <span class="hint-keys">Enter to send, Shift+Enter for a new line</span>
                    </div>
                </form>
            @else
                <div class="resolved-notice">
                    <strong>This conversation has been resolved.</strong>
                    <p>No further messages can be sent.</p>
                </div>
            @endif

        </section>

        {{-- RIGHT: details --}}
        <aside class="panel details-panel" aria-label="Conversation details">

            <section class="details-card">
                <h2 class="details-heading">
                    <span class="details-heading-icon" aria-hidden="true">
                        <svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0116 0"/></svg>
                    </span>
                    Customer details
                </h2>

                <div class="customer-profile">
                    <div class="profile-avatar" aria-hidden="true">{{ $initials ?: 'C' }}</div>

                    <div>
                        <div class="profile-name">{{ $customerName }}</div>
                        <div class="profile-role">BankShield customer</div>
                    </div>
                </div>

                <div class="detail-line">
                    <span class="detail-label">Email</span>
                    <span class="detail-value">{{ $customerEmail }}</span>
                </div>

                <div class="detail-line">
                    <span class="detail-label">Customer ID</span>
                    <span class="detail-value">#{{ $conversation->customer_id }}</span>
                </div>
            </section>

            <section class="details-card">
                <h2 class="details-heading">
                    <span class="details-heading-icon" aria-hidden="true">
                        <svg class="icon" viewBox="0 0 24 24"><path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5"/></svg>
                    </span>
                    Conversation details
                </h2>

                <div class="detail-line">
                    <span class="detail-label">Subject</span>
                    <span class="detail-value">{{ $conversation->subject ?: 'Support inquiry' }}</span>
                </div>

                <div class="detail-line">
                    <span class="detail-label">Status</span>
                    <span class="detail-value">{{ ucfirst($status) }}</span>
                </div>

                <div class="detail-line">
                    <span class="detail-label">Assigned to</span>
                    <span class="detail-value">{{ $conversation->agent->name ?? $agentName }}</span>
                </div>

                <div class="detail-line">
                    <span class="detail-label">Started</span>
                    <span class="detail-value">{{ $conversation->created_at->format('M d, Y h:i A') }}</span>
                </div>

                <div class="detail-line">
                    <span class="detail-label">Last activity</span>
                    <span class="detail-value">
                        {{ ($conversation->last_message_at ?? $conversation->updated_at)?->diffForHumans() }}
                    </span>
                </div>
            </section>

            @if (! $isResolved)
                <button type="button" id="resolveButton" class="resolve-button">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                    Resolve conversation
                </button>
            @else
                <div class="resolved-label">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                    Conversation resolved
                </div>
            @endif

        </aside>

    </main>

</div>

{{-- Resolve confirmation --}}
<dialog id="resolveDialog" class="confirm-dialog" aria-labelledby="resolveTitle">
    <h2 id="resolveTitle">Resolve this conversation?</h2>
    <p>
        The customer will no longer be able to receive replies in this conversation.
        You can still review it in your history.
    </p>
    <div class="dialog-actions">
        <button type="button" class="dialog-cancel" id="resolveCancel">Cancel</button>
        <button type="button" class="dialog-confirm" id="resolveConfirm">Resolve conversation</button>
    </div>
</dialog>

<div id="notification" class="notification" role="status" aria-live="polite"></div>

<script>
    // Conversation data
    const conversationId = @json($conversation->id);
    const conversationIsResolved = @json($isResolved);
    const currentStaffId = @json((int) auth()->id());
    const agentInitial = @json($agentInitial);
    let lastMessageId = @json($lastMessageId);

    // URLs are derived from the named route, so a changed prefix will not break chat.
    // Assumes: GET/POST {show}/messages and POST {show}/resolve
    const baseUrl = @json(route('staff.chat.show', $conversation)).replace(/\/$/, '');
    const messagesUrl = baseUrl + '/messages';
    const resolveUrl = baseUrl + '/resolve';

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // DOM
    const messagesBox = document.getElementById('messages');
    const messageForm = document.getElementById('messageForm');
    const messageInput = document.getElementById('messageInput');
    const sendButton = document.getElementById('sendButton');
    const resolveButton = document.getElementById('resolveButton');
    const notification = document.getElementById('notification');

    let notificationTimer = null;

    // API helper
    async function api(url, method = 'GET', body = null) {
        const options = {
            method,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        };

        if (body !== null) {
            options.body = JSON.stringify(body);
        }

        const response = await fetch(url, options);
        const data = await response.json().catch(() => null);

        if (!response.ok) {
            const error = new Error(data?.message || 'Request failed (' + response.status + ').');
            error.status = response.status;
            throw error;
        }

        if (data === null) {
            throw new Error('The server returned an invalid response.');
        }

        return data;
    }

    // Toast
    function showNotification(message, isError = false, sticky = false) {
        notification.textContent = message;
        notification.classList.toggle('error', isError);
        notification.classList.add('show');

        clearTimeout(notificationTimer);

        if (!sticky) {
            notificationTimer = setTimeout(() => {
                notification.classList.remove('show');
            }, 3500);
        }
    }

    function hideNotification() {
        clearTimeout(notificationTimer);
        notification.classList.remove('show');
    }

    // Times are always shown in the agent's own timezone
    function formatTime(value) {
        const date = new Date(value);

        if (Number.isNaN(date.getTime())) {
            return '';
        }

        return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    function formatServerTimes() {
        document.querySelectorAll('time[data-time]').forEach(el => {
            const text = formatTime(el.getAttribute('datetime'));
            if (text) el.textContent = text;
        });
    }

    function isNearBottom() {
        return messagesBox.scrollHeight - messagesBox.scrollTop - messagesBox.clientHeight < 80;
    }

    function scrollToBottom() {
        messagesBox.scrollTop = messagesBox.scrollHeight;
    }

    function firstLetter(name) {
        const first = Array.from((name || '').trim())[0];
        return first ? first.toUpperCase() : '?';
    }

    // Render one message (safe: textContent only, de-duplicated by id)
    function renderMessage(message) {
        if (!message || !message.id) {
            return;
        }

        lastMessageId = Math.max(lastMessageId, Number(message.id));

        if (document.getElementById('message-' + message.id)) {
            return;
        }

        const isStaffMessage = Number(message.sender_id) === Number(currentStaffId);
        const senderName = message.sender?.name || 'Unknown User';
        const shouldScroll = isStaffMessage || isNearBottom();

        const row = document.createElement('div');
        row.id = 'message-' + message.id;
        row.className = 'message-row ' + (isStaffMessage ? 'staff' : 'customer');

        function makeAvatar(letter) {
            const avatar = document.createElement('div');
            avatar.className = 'message-avatar';
            avatar.setAttribute('aria-hidden', 'true');
            avatar.textContent = letter;
            return avatar;
        }

        if (!isStaffMessage) {
            row.appendChild(makeAvatar(firstLetter(senderName)));
        }

        const content = document.createElement('div');
        content.className = 'message-content';

        const meta = document.createElement('div');
        meta.className = 'message-meta';
        meta.appendChild(document.createTextNode(senderName + ' · '));

        const time = document.createElement('time');
        time.setAttribute('datetime', message.created_at || '');
        time.textContent = formatTime(message.created_at);
        meta.appendChild(time);

        const bubble = document.createElement('div');
        bubble.className = 'message-bubble';
        bubble.textContent = message.body || '';

        content.appendChild(meta);
        content.appendChild(bubble);
        row.appendChild(content);

        if (isStaffMessage) {
            row.appendChild(makeAvatar(agentInitial));
        }

        const emptyMessage = document.getElementById('emptyMessages');
        if (emptyMessage) emptyMessage.remove();

        messagesBox.appendChild(row);

        if (shouldScroll) {
            scrollToBottom();
        }
    }

    // Polling: only new messages, slower when hidden, backs off on errors
    let pollTimer = null;
    let failures = 0;
    let pollingStopped = false;

    function nextDelay() {
        if (failures > 0) return Math.min(3000 * Math.pow(2, failures), 30000);
        return document.hidden ? 15000 : 3000;
    }

    function stopPolling(message) {
        pollingStopped = true;
        clearTimeout(pollTimer);
        showNotification(message, true, true);

        if (messageInput) messageInput.disabled = true;
        if (sendButton) sendButton.disabled = true;
    }

    async function poll() {
        if (pollingStopped) return;

        try {
            const newMessages = await api(messagesUrl + '?after=' + encodeURIComponent(lastMessageId));

            if (!Array.isArray(newMessages)) {
                throw new Error('Invalid message data received.');
            }

            if (failures > 0) {
                failures = 0;
                showNotification('Connection restored.');
            }

            newMessages.forEach(renderMessage);

        } catch (error) {
            if (error.status === 401 || error.status === 419) {
                stopPolling('Your session has expired. Please log in again.');
                return;
            }

            if (error.status === 403 || error.status === 404) {
                stopPolling('You no longer have access to this conversation.');
                return;
            }

            failures++;

            if (failures === 1) {
                showNotification('Connection lost. Retrying...', true, true);
            }
        }

        pollTimer = setTimeout(poll, nextDelay());
    }

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden && !pollingStopped && !conversationIsResolved) {
            clearTimeout(pollTimer);
            poll();
        }
    });

    // Composer
    function autoGrow() {
        messageInput.style.height = 'auto';
        messageInput.style.height = Math.min(messageInput.scrollHeight, 140) + 'px';
    }

    if (messageForm) {
        let sending = false;

        messageInput.addEventListener('input', autoGrow);

        messageInput.addEventListener('keydown', event => {
            if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
                event.preventDefault();
                messageForm.requestSubmit();
            }
        });

        messageForm.addEventListener('submit', async event => {
            event.preventDefault();

            const body = messageInput.value.trim();

            if (!body || sending) {
                return;
            }

            sending = true;
            sendButton.disabled = true;

            try {
                const message = await api(messagesUrl, 'POST', { body });

                renderMessage(message);
                messageInput.value = '';
                autoGrow();

            } catch (error) {
                showNotification(error.message, true);

            } finally {
                sending = false;
                sendButton.disabled = false;
                messageInput.focus();
            }
        });
    }

    // Resolve conversation
    const resolveDialog = document.getElementById('resolveDialog');

    if (resolveButton) {
        resolveButton.addEventListener('click', () => resolveDialog.showModal());

        document.getElementById('resolveCancel').addEventListener('click', () => resolveDialog.close());

        document.getElementById('resolveConfirm').addEventListener('click', async () => {
            const confirmButton = document.getElementById('resolveConfirm');
            confirmButton.disabled = true;
            confirmButton.textContent = 'Resolving...';

            try {
                await api(resolveUrl, 'POST');

                pollingStopped = true;
                clearTimeout(pollTimer);

                // Show the success message after the page reloads
                sessionStorage.setItem('chatToast', 'Conversation resolved successfully.');
                window.location.reload();

            } catch (error) {
                resolveDialog.close();
                confirmButton.disabled = false;
                confirmButton.textContent = 'Resolve conversation';
                showNotification(error.message, true);
            }
        });
    }

    // Conversation search, filters and mobile drawer
    const searchInput = document.getElementById('conversationSearch');
    const conversationItems = Array.from(document.querySelectorAll('.conversation-item'));
    const filterButtons = document.querySelectorAll('.filter-button');
    const noSearchResults = document.getElementById('noSearchResults');
    const conversationPanel = document.getElementById('conversationPanel');
    const listToggle = document.getElementById('listToggle');

    let activeFilter = 'all';

    function filterConversations() {
        const query = (searchInput?.value || '').trim().toLowerCase();
        let visibleCount = 0;

        conversationItems.forEach(item => {
            const matchesFilter = activeFilter === 'all' || item.dataset.status === activeFilter;
            const matchesSearch = (item.dataset.search || '').includes(query);
            const visible = matchesFilter && matchesSearch;

            item.hidden = !visible;

            if (visible) visibleCount++;
        });

        if (noSearchResults) {
            noSearchResults.hidden = conversationItems.length === 0 || visibleCount !== 0;
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterConversations);
    }

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            activeFilter = button.dataset.filter;

            filterButtons.forEach(item => {
                item.setAttribute('aria-pressed', item === button ? 'true' : 'false');
            });

            filterConversations();
        });
    });

    if (listToggle) {
        listToggle.addEventListener('click', () => {
            const open = conversationPanel.classList.toggle('open');
            listToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    // Start
    formatServerTimes();
    scrollToBottom();

    const savedToast = sessionStorage.getItem('chatToast');
    if (savedToast) {
        sessionStorage.removeItem('chatToast');
        showNotification(savedToast);
    }

    if (!conversationIsResolved) {
        pollTimer = setTimeout(poll, 3000);
    }
</script>

</body>
</html>
