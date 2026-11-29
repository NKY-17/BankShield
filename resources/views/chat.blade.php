<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>BankShield - Live Support</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            margin: 0;
            min-height: 100vh;
            padding: 25px;
            color: #17243b;
        }

        .chat-container {
            max-width: 1250px;
            margin: auto;
        }

        .chat-header {
            background: #14243d;
            color: white;
            padding: 22px 28px;
            border-radius: 13px 13px 0 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-mark {
            width: 43px;
            height: 43px;
            border: 1px solid rgba(205,177,119,.65);
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d4b878;
            font-size: 21px;
        }

        .brand h1 {
            font-size: 19px;
            letter-spacing: 1px;
            margin: 0;
        }

        .brand p {
            font-size: 11px;
            color: #c4cad4;
            margin: 5px 0 0;
        }

        .header-status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #d4dbe4;
        }

        .online-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #65c59a;
        }

        .chat-main {
            display: grid;
            grid-template-columns: 320px minmax(0,1fr);
            min-height: 680px;
            background: white;
            border-radius: 0 0 13px 13px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(20,35,55,.07);
            border: 1px solid #e7eaf0;
        }

        .chat-sidebar {
            background: #fff;
            border-right: 1px solid #e8ebef;
            padding: 23px 19px;
            min-width: 0;
        }

        .sidebar-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 17px;
        }

        .sidebar-heading h2 {
            font-size: 15px;
            margin: 0;
            color: #17243b;
        }

        .sidebar-label {
            font-size: 10px;
            color: #9299a5;
            letter-spacing: 1px;
            font-weight: 700;
            margin: 24px 0 12px;
        }

        .new-chat-button {
            width: 100%;
            border: 0;
            background: #172b49;
            color: white;
            padding: 13px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .new-chat-button:hover {
            background: #29466d;
        }

        .new-chat-form {
            background: #f7f8fa;
            border: 1px solid #e6e9ee;
            border-radius: 9px;
            padding: 13px;
            margin-top: 13px;
            margin-bottom: 15px;
        }

        .new-chat-form input,
        .new-chat-form textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #dce1e8;
            border-radius: 7px;
            margin-bottom: 9px;
            font-family: inherit;
            font-size: 12px;
            resize: vertical;
        }

        .new-chat-form input:focus,
        .new-chat-form textarea:focus,
        .message-input:focus {
            outline: none;
            border-color: #a18a5b;
            box-shadow: 0 0 0 3px rgba(161,138,91,.10);
        }

        .create-button {
            width: 100%;
            background: #28694f;
            color: white;
            border: 0;
            padding: 11px;
            border-radius: 7px;
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
        }

        .conversation-list {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .conversation-item {
            width: 100%;
            text-align: left;
            padding: 14px;
            border: 1px solid #e9ecf0;
            background: white;
            border-radius: 9px;
            cursor: pointer;
            transition: .2s;
        }

        .conversation-item:hover {
            background: #f7f8fa;
            border-color: #cbd3df;
        }

        .conversation-item.active {
            background: #f0f3f8;
            border-color: #a18a5b;
        }

        .conversation-subject {
            font-size: 12px;
            font-weight: 700;
            color: #253750;
            overflow-wrap: anywhere;
        }

        .conversation-status {
            font-size: 10px;
            color: #858e9c;
            margin-top: 7px;
            text-transform: capitalize;
        }

        .chat-section {
            display: flex;
            flex-direction: column;
            min-width: 0;
            background: #fff;
        }

        .chat-topbar {
            padding: 20px 24px;
            border-bottom: 1px solid #e9ecf0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .chat-topbar h2 {
            font-size: 15px;
            margin: 0;
            color: #17243b;
            overflow-wrap: anywhere;
        }

        .chat-topbar p {
            color: #858e9c;
            font-size: 11px;
            margin: 6px 0 0;
        }

        .resolve-button {
            border: 1px solid #e3baba;
            background: #fff;
            color: #a74747;
            padding: 9px 15px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            flex-shrink: 0;
        }

        .resolve-button:hover {
            background: #fff4f4;
        }

        .messages {
            flex: 1;
            padding: 25px;
            background: #f7f8fa;
            min-height: 450px;
            max-height: 570px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .welcome-message {
            text-align: center;
            color: #8992a0;
            font-size: 12px;
            line-height: 1.8;
            margin: auto;
            max-width: 280px;
        }

        .welcome-icon {
            width: 55px;
            height: 55px;
            background: #f1ecdf;
            color: #a18a5b;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .message-row {
            display: flex;
            justify-content: flex-start;
        }

        .message-row.mine {
            justify-content: flex-end;
        }

        .message-bubble {
            max-width: 78%;
            background: white;
            border: 1px solid #e7eaf0;
            border-radius: 12px 12px 12px 3px;
            padding: 13px 15px;
            box-shadow: 0 2px 5px rgba(20,35,55,.025);
        }

        .message-bubble.mine {
            background: #193653;
            border-color: #193653;
            color: white;
            border-radius: 12px 12px 3px 12px;
        }

        .message-sender {
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 7px;
            color: #a18a5b;
        }

        .message-body {
            font-size: 12px;
            line-height: 1.7;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        .message-time {
            font-size: 9px;
            margin-top: 8px;
            color: #9299a5;
        }

        .message-bubble.mine .message-time {
            color: #c3cedb;
        }

        .message-form {
            border-top: 1px solid #e9ecf0;
            padding: 17px 20px;
            background: white;
        }

        .message-form-inner {
            display: flex;
            gap: 10px;
        }

        .message-input {
            flex: 1;
            min-width: 0;
            border: 1px solid #dce1e8;
            border-radius: 8px;
            padding: 13px;
            font-family: inherit;
            font-size: 12px;
        }

        .send-button {
            background: #172b49;
            color: white;
            border: 0;
            border-radius: 8px;
            padding: 0 23px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .send-button:hover {
            background: #29466d;
        }

        button:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .notification {
            max-width: 1250px;
            margin: 12px auto 0;
            font-size: 12px;
        }

        .hidden {
            display: none !important;
        }

        @media(max-width:800px) {
            body {
                padding: 12px;
            }

            .chat-main {
                grid-template-columns: 1fr;
            }

            .chat-sidebar {
                border-right: 0;
                border-bottom: 1px solid #e8ebef;
            }

            .conversation-list {
                display: grid;
                grid-template-columns: repeat(2,minmax(0,1fr));
            }

            .messages {
                min-height: 350px;
            }
        }

        @media(max-width:480px) {
            .chat-header {
                padding: 18px;
            }

            .header-status {
                display: none;
            }

            .chat-topbar {
                padding: 17px;
            }

            .messages {
                padding: 17px;
            }

            .conversation-list {
                grid-template-columns: 1fr;
            }

            .message-bubble {
                max-width: 90%;
            }

            .send-button {
                padding: 0 15px;
            }
        }
    </style>
</head>

<body>

<div class="chat-container">

    <header class="chat-header">
        <div class="brand">
            <div class="brand-mark">◆</div>
            <div>
                <h1>BANKSHIELD</h1>
                <p>LIVE CUSTOMER SUPPORT</p>
            </div>
        </div>

        <div class="header-status">
            <span class="online-dot"></span>
            Support Center
        </div>
    </header>

    <main class="chat-main">

        <!-- Conversation Sidebar -->
        <aside class="chat-sidebar">

            <div class="sidebar-heading">
                <h2>My Conversations</h2>
            </div>

            <button id="newChatButton" class="new-chat-button">
                + &nbsp; New Conversation
            </button>

            <form id="newChatForm" class="new-chat-form hidden">

                <input
                    type="text"
                    id="subject"
                    maxlength="255"
                    required
                    placeholder="Conversation subject"
                >

                <textarea
                    id="initialMessage"
                    maxlength="5000"
                    required
                    rows="3"
                    placeholder="Describe your issue..."
                ></textarea>

                <button type="submit" id="createButton" class="create-button">
                    Start Conversation
                </button>

            </form>

            <div class="sidebar-label">YOUR SUPPORT HISTORY</div>

            <div id="conversationList" class="conversation-list">
                <p style="color:#8992a0;font-size:12px;">
                    Loading conversations...
                </p>
            </div>

        </aside>

        <!-- Chat Workspace -->
        <section class="chat-section">

            <div class="chat-topbar">

                <div>
                    <h2 id="chatSubject">Welcome to BankShield Support</h2>
                    <p id="chatStatus">Select a conversation to begin.</p>
                </div>

                <button
                    id="resolveButton"
                    class="resolve-button hidden"
                >
                    Resolve
                </button>

            </div>

            <div id="messages" class="messages">
                <div class="welcome-message">
                    <div class="welcome-icon">◆</div>
                    <strong style="color:#354761;font-size:14px;">
                        How can we help you?
                    </strong>
                    <br>
                    Select an existing conversation or start a new one
                    to contact BankShield support.
                </div>
            </div>

            <form id="messageForm" class="message-form hidden">

                <div class="message-form-inner">

                    <input
                        type="text"
                        id="messageInput"
                        maxlength="5000"
                        required
                        placeholder="Write your message..."
                        class="message-input"
                    >

                    <button
                        type="submit"
                        id="sendButton"
                        class="send-button"
                    >
                        Send
                    </button>

                </div>

            </form>

        </section>

    </main>

    <p id="notification" class="notification"></p>

</div>

<script>
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    const conversationList = document.getElementById('conversationList');
    const messagesBox = document.getElementById('messages');
    const messageForm = document.getElementById('messageForm');
    const messageInput = document.getElementById('messageInput');
    const notification = document.getElementById('notification');

    let activeConversationId = null;
    let activeConversationStatus = null;
    let pollingTimer = null;

    // API request helper
    async function api(url, method = 'GET', body = null) {

        const options = {
            method: method,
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
            window.location.href = '/login';
            throw new Error('Please log in again.');
        }

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Something went wrong.');
        }

        return data;
    }

    function showNotification(message, success = true) {
        notification.textContent = message;
        notification.className = success
            ? 'notification'
            : 'notification';

        notification.style.color = success ? '#267451' : '#b04444';
    }

    // Load conversations
    async function loadConversations() {

        try {

            const conversations = await api('/chat');

            conversationList.replaceChildren();

            if (conversations.length === 0) {
                const empty = document.createElement('p');
                empty.style.cssText = 'color:#8992a0;font-size:12px;';
                empty.textContent = 'No conversations yet.';
                conversationList.appendChild(empty);
                return;
            }

            conversations.forEach(conversation => {

                const button = document.createElement('button');

                button.className = 'conversation-item';

                if (conversation.id === activeConversationId) {
                    button.classList.add('active');
                }

                const subject = document.createElement('p');
                subject.className = 'conversation-subject';
                subject.textContent = conversation.subject;

                const status = document.createElement('p');
                status.className = 'conversation-status';
                status.textContent = conversation.status;

                button.append(subject, status);

                button.addEventListener('click', () => {
                    openConversation(conversation.id);
                });

                conversationList.appendChild(button);
            });

        } catch (error) {
            showNotification(error.message, false);
        }
    }

    // Open a conversation
    async function openConversation(id) {

        try {

            const conversation = await api(`/chat/${id}`);

            activeConversationId = id;
            activeConversationStatus = conversation.status;

            document.getElementById('chatSubject').textContent =
                conversation.subject;

            document.getElementById('chatStatus').textContent =
                'Status: ' + conversation.status;

            messageForm.classList.remove('hidden');

            document.getElementById('resolveButton').classList.toggle(
                'hidden',
                conversation.status === 'resolved'
            );

            messageInput.disabled = conversation.status === 'resolved';

            await loadMessages();

            await loadConversations();

            startPolling();

        } catch (error) {
            showNotification(error.message, false);
        }
    }

    // Load messages
    async function loadMessages() {

        if (!activeConversationId) return;

        try {

            const data = await api(
                `/chat/${activeConversationId}/messages`
            );

            messagesBox.replaceChildren();

            if (data.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'welcome-message';
                empty.textContent = 'No messages yet. Start the conversation below.';
                messagesBox.appendChild(empty);
                return;
            }

            data.forEach(message => {

                const wrapper = document.createElement('div');

                const isMine = message.sender_id ===
                    {{ (int) auth()->id() }};

                wrapper.className = isMine
                    ? 'message-row mine'
                    : 'message-row';

                const bubble = document.createElement('div');

                bubble.className = isMine
                    ? 'message-bubble mine'
                    : 'message-bubble';

                const sender = document.createElement('p');
                sender.className = 'message-sender';
                sender.textContent = message.sender?.name || 'User';

                const body = document.createElement('p');
                body.className = 'message-body';
                body.textContent = message.body;

                const time = document.createElement('p');
                time.className = 'message-time';
                time.textContent = new Date(
                    message.created_at
                ).toLocaleString();

                bubble.append(sender, body, time);
                wrapper.appendChild(bubble);

                messagesBox.appendChild(wrapper);

            });

            messagesBox.scrollTop = messagesBox.scrollHeight;

        } catch (error) {
            showNotification(error.message, false);
        }
    }

    // Send message
    messageForm.addEventListener('submit', async function(e) {

        e.preventDefault();

        if (!activeConversationId) return;

        const body = messageInput.value.trim();

        if (!body) return;

        const button = document.getElementById('sendButton');

        button.disabled = true;

        try {

            await api(
                `/chat/${activeConversationId}/messages`,
                'POST',
                { body: body }
            );

            messageInput.value = '';

            await loadMessages();
            await loadConversations();

        } catch (error) {
            showNotification(error.message, false);
        }

        button.disabled = false;

    });

    // Show new conversation form
    document.getElementById('newChatButton')
        .addEventListener('click', function() {

            document.getElementById('newChatForm')
                .classList.toggle('hidden');

        });

    // Create conversation and send initial message
    document.getElementById('newChatForm')
        .addEventListener('submit', async function(e) {

            e.preventDefault();

            const button = document.getElementById('createButton');

            button.disabled = true;

            try {

                const subject = document.getElementById('subject').value.trim();
                const body = document.getElementById('initialMessage').value.trim();

                if (!subject || !body) {
                    throw new Error('Please enter both subject and message.');
                }

                const data = await api('/chat', 'POST', {
                    subject: subject
                });

                const id = data.conversation.id;

                await api(`/chat/${id}/messages`, 'POST', {
                    body: body
                });

                document.getElementById('newChatForm').reset();
                document.getElementById('newChatForm').classList.add('hidden');

                showNotification('Conversation created successfully!');

                await loadConversations();
                await openConversation(id);

            } catch (error) {
                showNotification(error.message, false);
            }

            button.disabled = false;

        });

    // Resolve conversation
    document.getElementById('resolveButton')
        .addEventListener('click', async function() {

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

    // Automatic message refresh
    function startPolling() {

        if (pollingTimer) {
            clearInterval(pollingTimer);
        }

        pollingTimer = setInterval(async () => {

            if (activeConversationId) {
                await loadMessages();
            }

        }, 3000);

    }

    // Initial page load
    loadConversations();

</script>

</body>
</html>
