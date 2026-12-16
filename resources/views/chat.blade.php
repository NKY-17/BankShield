<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Live Support | BankShield</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #0f1c38;
            --navy-soft: #1a2b50;
            --blue: #2f5bea;
            --blue-dark: #2146c4;
            --blue-tint: #eef3ff;
            --blue-line: #d5e0ff;
            --background: #f2f5fb;
            --surface: #ffffff;
            --surface-alt: #f7f9fd;
            --text: #15213a;
            --text-soft: #3d4a63;
            --muted: #5f6c84;
            --border: #e3e9f3;
            --green: #0b7a56;
            --green-tint: #e6f6ef;
            --amber: #a85a05;
            --red: #b42332;
            --radius: 14px;
            --shadow: 0 8px 28px rgba(15, 28, 56, .06);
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
            font-size: 14px;
            line-height: 1.5;
        }

        button, input, textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        button:focus-visible,
        input:focus-visible,
        textarea:focus-visible {
            outline: 3px solid rgba(47, 91, 234, .25);
            outline-offset: 2px;
        }

        .app {
            width: min(1440px, 100%);
            height: 100vh;
            height: 100dvh;
            margin: auto;
            padding: 20px 24px 24px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        /* HEADER */

        .topbar {
            flex-shrink: 0;
            min-height: 68px;
            padding: 0 22px;
            background: var(--navy);
            border-radius: var(--radius);
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            box-shadow: 0 6px 20px rgba(15, 28, 56, .12);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: var(--blue);
        }

        .brand-icon svg {
            width: 23px;
            height: 23px;
        }

        .brand-name {
            font-family: 'Manrope', sans-serif;
            font-size: 19px;
            font-weight: 800;
        }

        .brand-subtitle {
            color: #b4c3de;
            font-size: 11px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .secure-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #cddaf0;
            font-size: 12px;
        }

        .secure-dot {
            width: 8px;
            height: 8px;
            background: #34d399;
            border-radius: 50%;
        }

        .logout-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 8px;
            background: transparent;
            color: white;
            font-size: 12px;
            font-weight: 600;
        }

        .logout-button:hover {
            background: rgba(255,255,255,.12);
        }

        /* PAGE HEADING */

        .page-heading {
            flex-shrink: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 0 4px;
        }

        .page-heading h1 {
            font-family: 'Manrope', sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .page-heading p {
            margin-top: 3px;
            color: var(--muted);
            font-size: 13px;
        }

        .support-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            border-radius: 30px;
            background: var(--green-tint);
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
        }

        .support-badge::before {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: currentColor;
        }

        /* MAIN LAYOUT */

        .chat-layout {
            flex: 1;
            min-height: 0;
            display: grid;
            grid-template-columns: 350px minmax(0, 1fr);
            overflow: hidden;
            background: white;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        /* SIDEBAR */

        .sidebar {
            min-width: 0;
            min-height: 0;
            display: flex;
            flex-direction: column;
            background: white;
            border-right: 1px solid var(--border);
        }

        .sidebar-header {
            padding: 22px 21px 16px;
        }

        .sidebar-title-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .sidebar-title {
            font-family: 'Manrope', sans-serif;
            font-size: 18px;
            font-weight: 800;
        }

        .conversation-count {
            min-width: 28px;
            padding: 3px 9px;
            border-radius: 20px;
            background: var(--blue-tint);
            color: var(--blue-dark);
            text-align: center;
            font-size: 12px;
            font-weight: 700;
        }

        .sidebar-description {
            margin-top: 4px;
            color: var(--muted);
            font-size: 12px;
        }

        .new-chat-button {
            width: 100%;
            margin-top: 16px;
            padding: 12px;
            border: 0;
            border-radius: 9px;
            background: var(--blue);
            color: white;
            font-size: 13px;
            font-weight: 700;
            transition: background .15s;
        }

        .new-chat-button:hover,
        .send-button:hover,
        .create-button:hover {
            background: var(--blue-dark);
        }

        .new-chat-form {
            display: none;
            padding: 0 21px 17px;
        }

        .new-chat-form.visible {
            display: block;
        }

        .new-chat-form input,
        .new-chat-form textarea {
            width: 100%;
            margin-top: 10px;
            padding: 11px 12px;
            border: 1px solid #cfd8e8;
            border-radius: 8px;
            background: white;
            color: var(--text);
            font-size: 13px;
        }

        .new-chat-form textarea {
            resize: vertical;
        }

        .new-chat-form input:focus,
        .new-chat-form textarea:focus {
            border-color: var(--blue);
            outline: none;
            box-shadow: 0 0 0 3px rgba(47, 91, 234, .12);
        }

        .create-button {
            width: 100%;
            margin-top: 10px;
            padding: 11px;
            border: 0;
            border-radius: 8px;
            background: var(--navy);
            color: white;
            font-size: 12px;
            font-weight: 700;
        }

        .create-button:hover {
            background: var(--navy-soft);
        }

        .create-button:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .conversation-section-label {
            padding: 12px 21px 9px;
            border-top: 1px solid var(--border);
            color: var(--text-soft);
            font-size: 12px;
            font-weight: 700;
        }

        .conversation-list {
            flex: 1;
            min-height: 0;
            padding: 0 11px 15px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            overflow-y: auto;
        }

        .conversation-card {
            width: 100%;
            flex-shrink: 0;
            padding: 13px;
            border: 1px solid transparent;
            border-radius: 10px;
            background: transparent;
            text-align: left;
            transition: background .15s;
        }

        .conversation-card:hover {
            background: var(--surface-alt);
        }

        .conversation-card.active {
            border-color: var(--blue-line);
            background: var(--blue-tint);
            box-shadow: inset 3px 0 var(--blue);
        }

        .conversation-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .conversation-subject {
            overflow: hidden;
            color: var(--text);
            font-size: 12px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .conversation-time {
            flex-shrink: 0;
            color: var(--muted);
            font-size: 10px;
        }

        .conversation-card-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 7px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .status.pending { color: var(--amber); }
        .status.active { color: var(--green); }
        .status.resolved { color: var(--muted); }

        .conversation-arrow {
            color: #8793a8;
            font-size: 18px;
        }

        /* CHAT PANEL */

        .chat-panel {
            min-width: 0;
            min-height: 0;
            display: flex;
            flex-direction: column;
            background: var(--surface-alt);
        }

        .chat-header {
            min-height: 76px;
            flex-shrink: 0;
            padding: 14px 23px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            background: white;
            border-bottom: 1px solid var(--border);
        }

        .chat-header-left {
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .support-avatar {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: var(--blue-tint);
            color: var(--blue);
        }

        .support-avatar svg {
            width: 23px;
            height: 23px;
        }

        .chat-heading {
            overflow-wrap: anywhere;
            font-family: 'Manrope', sans-serif;
            font-size: 15px;
            font-weight: 800;
        }

        .chat-subheading {
            margin-top: 2px;
            color: var(--muted);
            font-size: 11px;
            text-transform: capitalize;
        }

        .resolve-button {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 13px;
            border: 1px solid #a9dcc7;
            border-radius: 8px;
            background: white;
            color: var(--green);
            font-size: 12px;
            font-weight: 700;
        }

        .resolve-button:hover {
            background: var(--green-tint);
        }

        .resolve-button[hidden] {
            display: none;
        }

        /* MESSAGES */

        .messages {
            flex: 1;
            min-height: 0;
            padding: 25px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            overflow-y: auto;
        }

        .empty-state {
            max-width: 350px;
            margin: auto;
            padding: 30px 15px;
            text-align: center;
        }

        .empty-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 18px;
            display: grid;
            place-items: center;
            border-radius: 20px;
            background: var(--blue-tint);
            color: var(--blue);
            font-size: 27px;
        }

        .empty-state h3 {
            font-family: 'Manrope', sans-serif;
            font-size: 17px;
            font-weight: 800;
        }

        .empty-state p {
            margin-top: 8px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .message-row {
            display: flex;
            align-items: flex-end;
            gap: 10px;
        }

        .message-row.mine {
            justify-content: flex-end;
        }

        .message-avatar {
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: var(--navy);
            color: white;
            font-size: 10px;
            font-weight: 800;
        }

        .message-content {
            max-width: min(72%, 600px);
        }

        .message-meta {
            margin: 0 0 5px 2px;
            color: var(--muted);
            font-size: 11px;
        }

        .message-row.mine .message-meta {
            margin-right: 2px;
            text-align: right;
        }

        .message-bubble {
            padding: 11px 15px;
            border: 1px solid var(--border);
            border-radius: 15px 15px 15px 4px;
            background: white;
            color: var(--text-soft);
            font-size: 13px;
            line-height: 1.6;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        .message-row.mine .message-bubble {
            border-color: var(--blue);
            border-radius: 15px 15px 4px 15px;
            background: var(--blue);
            color: white;
        }

        /* COMPOSER */

        .composer {
            flex-shrink: 0;
            padding: 16px 22px 18px;
            border-top: 1px solid var(--border);
            background: white;
        }

        .composer-inner {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 6px 6px 15px;
            border: 1px solid #cfd8e8;
            border-radius: 11px;
            background: var(--surface-alt);
        }

        .composer-inner:focus-within {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(47, 91, 234, .12);
            background: white;
        }

        .composer-input {
            flex: 1;
            min-width: 0;
            padding: 10px 0;
            border: 0;
            outline: none;
            background: transparent;
            color: var(--text);
            font-size: 14px;
        }

        .composer-input:focus-visible {
            outline: none;
        }

        .send-button {
            padding: 10px 19px;
            border: 0;
            border-radius: 8px;
            background: var(--blue);
            color: white;
            font-size: 12px;
            font-weight: 700;
        }

        .send-button:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .composer-note {
            margin-top: 9px;
            color: var(--muted);
            font-size: 10px;
            text-align: center;
        }

        .notification {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 100;
            max-width: calc(100% - 40px);
            padding: 13px 18px;
            border-radius: 9px;
            background: var(--navy);
            color: white;
            box-shadow: 0 10px 30px rgba(15, 28, 56, .2);
            font-size: 13px;
            opacity: 0;
            transform: translateY(10px);
            pointer-events: none;
            transition: .2s;
        }

        .notification.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .notification.error {
            background: var(--red);
        }

        [hidden] {
            display: none !important;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .app {
                padding: 14px;
            }

            .chat-layout {
                grid-template-columns: 290px minmax(0, 1fr);
            }

            .messages {
                padding: 18px;
            }
        }

        @media (max-width: 650px) {
            .app {
                height: auto;
                min-height: 100vh;
                padding: 10px;
                gap: 12px;
            }

            .topbar {
                min-height: 62px;
                padding: 0 13px;
            }

            .brand-icon {
                width: 35px;
                height: 35px;
            }

            .brand-name {
                font-size: 16px;
            }

            .secure-label,
            .support-badge {
                display: none;
            }

            .page-heading h1 {
                font-size: 21px;
            }

            .chat-layout {
                display: flex;
                flex-direction: column;
                flex: none;
            }

            .sidebar {
                max-height: 340px;
                border-right: 0;
                border-bottom: 1px solid var(--border);
            }

            .sidebar-header {
                padding: 15px;
            }

            .new-chat-form {
                padding: 0 15px 15px;
            }

            .conversation-section-label {
                padding: 10px 15px;
            }

            .chat-panel {
                min-height: 560px;
            }

            .chat-header {
                padding: 12px;
            }

            .messages {
                min-height: 340px;
                padding: 14px 10px;
            }

            .message-content {
                max-width: 84%;
            }

            .composer {
                padding: 12px;
            }

            .composer-input,
            .new-chat-form input,
            .new-chat-form textarea {
                font-size: 16px;
            }

            .logout-button {
                padding: 8px 10px;
            }
        }
    </style>
</head>

<body>

<div class="app">

    <!-- TOP NAVIGATION -->
    <header class="topbar">

        <div class="brand">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3 4.5 6v5.5c0 4.6 3.1 8.1 7.5 9.5 4.4-1.4 7.5-4.9 7.5-9.5V6L12 3z"/>
                    <path d="m9 12 2.2 2.2L15.2 10"/>
                </svg>
            </div>

            <div>
                <div class="brand-name">BankShield</div>
                <div class="brand-subtitle">Secure Banking Support</div>
            </div>
        </div>

        <div class="topbar-right">

            <div class="secure-label">
                <span class="secure-dot"></span>
                Secure connection
            </div>

            <form method="POST" action="{{ route('customer.logout') }}">
                @csrf
                <button type="submit" class="logout-button">
                    Sign out
                </button>
            </form>

        </div>

    </header>

    <!-- PAGE HEADING -->
    <div class="page-heading">
        <div>
            <h1>Customer Support</h1>
            <p>We're here to help you with your banking needs.</p>
        </div>

        <div class="support-badge">
            Support team online
        </div>
    </div>

    <!-- MAIN CHAT -->
    <main class="chat-layout">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="sidebar-header">

                <div class="sidebar-title-row">
                    <h2 class="sidebar-title">Conversations</h2>
                    <span class="conversation-count" id="conversationCount">0</span>
                </div>

                <p class="sidebar-description">
                    View and manage your support requests.
                </p>

                <button type="button" class="new-chat-button" id="newChatButton">
                    + Start a new conversation
                </button>

            </div>

            <!-- NEW CONVERSATION FORM -->
            <form class="new-chat-form" id="newChatForm">

                <input
                    type="text"
                    id="subject"
                    maxlength="255"
                    placeholder="What do you need help with?"
                    aria-label="Subject"
                    required
                >

                <textarea
                    id="initialMessage"
                    maxlength="5000"
                    rows="3"
                    placeholder="Describe your issue..."
                    aria-label="Describe your issue"
                    required
                ></textarea>

                <button type="submit" class="create-button" id="createButton">
                    Create support request
                </button>

            </form>

            <div class="conversation-section-label">
                Your support requests
            </div>

            <div class="conversation-list" id="conversationList">
                <p style="padding:15px;color:#5f6c84;font-size:13px;">
                    Loading conversations...
                </p>
            </div>

        </aside>

        <!-- CHAT PANEL -->
        <section class="chat-panel">

            <div class="chat-header">

                <div class="chat-header-left">

                    <div class="support-avatar">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 13v-1a8 8 0 0 1 16 0v1"/>
                            <path d="M4 13h2.5a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-4z"/>
                            <path d="M20 13h-2.5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1H19a1 1 0 0 0 1-1v-4z"/>
                            <path d="M18.5 18c0 1.4-1.6 2.5-3.5 2.5h-1.5"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="chat-heading" id="chatSubject">
                            Welcome to BankShield Support
                        </h2>

                        <p class="chat-subheading" id="chatStatus">
                            Select a conversation to begin.
                        </p>
                    </div>

                </div>

                <button
                    type="button"
                    class="resolve-button"
                    id="resolveButton"
                    hidden
                >
                    Resolve
                </button>

            </div>

            <!-- MESSAGE DISPLAY -->
            <div class="messages" id="messages" aria-live="polite">

                <div class="empty-state">
                    <div class="empty-icon">✉</div>
                    <h3>Your support space</h3>
                    <p>
                        Choose an existing conversation or start a new
                        request. Our support team is ready to assist you.
                    </p>
                </div>

            </div>

            <!-- MESSAGE COMPOSER -->
            <form class="composer" id="messageForm" hidden>

                <div class="composer-inner">

                    <input
                        type="text"
                        id="messageInput"
                        class="composer-input"
                        maxlength="5000"
                        placeholder="Write your message..."
                        aria-label="Message"
                        required
                    >

                    <button
                        type="submit"
                        id="sendButton"
                        class="send-button"
                    >
                        Send
                    </button>

                </div>

                <p class="composer-note">
                    Please don't share your password, PIN or OTP.
                </p>

            </form>

        </section>

    </main>

</div>

<div class="notification" id="notification" role="status"></div>

<script>
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    const currentUserId = {{ (int) auth()->id() }};

    const conversationList = document.getElementById('conversationList');
    const conversationCount = document.getElementById('conversationCount');
    const messagesBox = document.getElementById('messages');
    const messageForm = document.getElementById('messageForm');
    const messageInput = document.getElementById('messageInput');
    const notification = document.getElementById('notification');

    let activeConversationId = null;
    let activeConversationStatus = null;
    let pollingTimer = null;
    let notificationTimer = null;
    let isLoadingMessages = false;

    // API REQUEST HELPER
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

        if (response.status === 401) {
            window.location.href = '/customer/login';
            throw new Error('Please sign in again.');
        }

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Something went wrong.');
        }

        return data;
    }

    // NOTIFICATIONS
    function showNotification(message, success = true) {
        notification.textContent = message;
        notification.classList.toggle('error', !success);
        notification.classList.add('visible');

        clearTimeout(notificationTimer);

        notificationTimer = setTimeout(() => {
            notification.classList.remove('visible');
        }, 3500);
    }

    // STATUS NORMALIZATION
    function getStatus(status) {
        if (typeof status === 'object' && status !== null) {
            return status.value ?? status.name ?? 'pending';
        }

        return String(status ?? 'pending').toLowerCase();
    }

    // TIME FORMATTING
    function formatTime(value) {
        if (!value) return '';

        const date = new Date(value);

        if (Number.isNaN(date.getTime())) return '';

        return date.toLocaleString([], {
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    // LOAD CONVERSATIONS
    async function loadConversations() {
        try {
            const conversations = await api('/chat');

            conversationList.replaceChildren();
            conversationCount.textContent = conversations.length;

            if (conversations.length === 0) {
                const empty = document.createElement('p');
                empty.style.cssText =
                    'padding:15px;color:#5f6c84;font-size:13px;';
                empty.textContent = 'No support requests yet.';
                conversationList.appendChild(empty);
                return;
            }

            conversations.forEach(conversation => {
                const button = document.createElement('button');

                button.type = 'button';
                button.className = 'conversation-card';

                if (Number(conversation.id) === Number(activeConversationId)) {
                    button.classList.add('active');
                }

                const top = document.createElement('div');
                top.className = 'conversation-card-top';

                const subject = document.createElement('span');
                subject.className = 'conversation-subject';
                subject.textContent = conversation.subject;

                const time = document.createElement('span');
                time.className = 'conversation-time';
                time.textContent = formatTime(conversation.last_message_at);

                top.append(subject, time);

                const bottom = document.createElement('div');
                bottom.className = 'conversation-card-bottom';

                const status = document.createElement('span');
                const statusValue = getStatus(conversation.status);

                status.className = `status ${statusValue}`;
                status.textContent = statusValue;

                const arrow = document.createElement('span');
                arrow.className = 'conversation-arrow';
                arrow.textContent = '›';

                bottom.append(status, arrow);
                button.append(top, bottom);

                button.addEventListener('click', () => {
                    openConversation(conversation.id);
                });

                conversationList.appendChild(button);
            });

        } catch (error) {
            showNotification(error.message, false);
        }
    }

    // OPEN CONVERSATION
    async function openConversation(id) {
        stopPolling();

        try {
            const conversation = await api(`/chat/${id}`);

            activeConversationId = id;
            activeConversationStatus = getStatus(conversation.status);

            document.getElementById('chatSubject').textContent =
                conversation.subject;

            document.getElementById('chatStatus').textContent =
                `Status: ${activeConversationStatus}`;

            const isResolved = activeConversationStatus === 'resolved';

            messageForm.hidden = false;
            messageInput.disabled = isResolved;

            messageInput.placeholder = isResolved
                ? 'This conversation has been resolved.'
                : 'Write your message...';

            document.getElementById('sendButton').disabled = isResolved;
            document.getElementById('resolveButton').hidden = isResolved;

            await loadMessages();
            await loadConversations();

            startPolling();

        } catch (error) {
            showNotification(error.message, false);
        }
    }

    // LOAD MESSAGES
    async function loadMessages() {
        if (!activeConversationId || isLoadingMessages) return;

        isLoadingMessages = true;

        const conversationId = activeConversationId;

        try {
            const data = await api(
                `/chat/${conversationId}/messages`
            );

            if (Number(activeConversationId) !== Number(conversationId)) {
                return;
            }

            messagesBox.replaceChildren();

            if (data.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'empty-state';

                const icon = document.createElement('div');
                icon.className = 'empty-icon';
                icon.textContent = '✉';

                const title = document.createElement('h3');
                title.textContent = 'Start the conversation';

                const description = document.createElement('p');
                description.textContent =
                    'Send your first message and our support team will assist you.';

                empty.append(icon, title, description);
                messagesBox.appendChild(empty);
                return;
            }

            data.forEach(message => {
                const isMine =
                    Number(message.sender_id) === Number(currentUserId);

                const row = document.createElement('div');
                row.className = isMine
                    ? 'message-row mine'
                    : 'message-row';

                if (!isMine) {
                    const avatar = document.createElement('div');
                    avatar.className = 'message-avatar';
                    avatar.textContent = 'BS';
                    row.appendChild(avatar);
                }

                const content = document.createElement('div');
                content.className = 'message-content';

                const meta = document.createElement('div');
                meta.className = 'message-meta';

                const senderName = isMine
                    ? 'You'
                    : (message.sender?.name || 'Support Agent');

                meta.textContent =
                    `${senderName} · ${formatTime(message.created_at)}`;

                const bubble = document.createElement('div');
                bubble.className = 'message-bubble';
                bubble.textContent = message.body;

                content.append(meta, bubble);
                row.appendChild(content);

                messagesBox.appendChild(row);
            });

            messagesBox.scrollTop = messagesBox.scrollHeight;

        } catch (error) {
            showNotification(error.message, false);
        } finally {
            isLoadingMessages = false;
        }
    }

    // SEND MESSAGE
    messageForm.addEventListener('submit', async function(event) {
        event.preventDefault();

        if (!activeConversationId) return;

        const body = messageInput.value.trim();

        if (!body) return;

        const button = document.getElementById('sendButton');
        const conversationId = activeConversationId;

        button.disabled = true;

        try {
            await api(
                `/chat/${conversationId}/messages`,
                'POST',
                { body }
            );

            messageInput.value = '';

            await loadMessages();
            await loadConversations();

        } catch (error) {
            showNotification(error.message, false);
        } finally {
            button.disabled = false;
        }
    });

    // TOGGLE NEW CONVERSATION FORM
    document.getElementById('newChatButton')
        .addEventListener('click', () => {
            const form = document.getElementById('newChatForm');
            form.classList.toggle('visible');

            if (form.classList.contains('visible')) {
                document.getElementById('subject').focus();
            }
        });

    // CREATE CONVERSATION
    document.getElementById('newChatForm')
        .addEventListener('submit', async function(event) {
            event.preventDefault();

            const button = document.getElementById('createButton');

            const subject = document.getElementById('subject').value.trim();
            const body = document.getElementById('initialMessage').value.trim();

            if (!subject || !body) {
                showNotification(
                    'Please enter both subject and message.',
                    false
                );
                return;
            }

            button.disabled = true;

            try {
                const data = await api('/chat', 'POST', {
                    subject
                });

                const id = data.conversation.id;

                await api(`/chat/${id}/messages`, 'POST', {
                    body
                });

                this.reset();
                this.classList.remove('visible');

                showNotification('Support request created successfully.');

                await loadConversations();
                await openConversation(id);

            } catch (error) {
                showNotification(error.message, false);
            } finally {
                button.disabled = false;
            }
        });

    // RESOLVE CONVERSATION
    document.getElementById('resolveButton')
        .addEventListener('click', async () => {

            if (!activeConversationId) return;

            if (!confirm('Are you sure you want to resolve this conversation?')) {
                return;
            }

            try {
                await api(
                    `/chat/${activeConversationId}/resolve`,
                    'POST'
                );

                showNotification('Conversation resolved successfully.');

                await openConversation(activeConversationId);

            } catch (error) {
                showNotification(error.message, false);
            }
        });

    // AUTOMATIC MESSAGE REFRESH
    function startPolling() {
        stopPolling();

        pollingTimer = setInterval(async () => {
            if (activeConversationId) {
                await loadMessages();
                await loadConversations();
            }
        }, 3000);
    }

    function stopPolling() {
        if (pollingTimer) {
            clearInterval(pollingTimer);
            pollingTimer = null;
        }
    }

    // INITIAL PAGE LOAD
    loadConversations();

    // CLEAN UP WHEN LEAVING
    window.addEventListener('beforeunload', stopPolling);
</script>

</body>
</html>