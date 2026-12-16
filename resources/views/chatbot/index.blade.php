@extends('layouts.app')

@section('title', 'Chatbot | University Library Knowledge Assistant')

@section('content')

<section class="card chat-card">

    <div class="chat-head">
        <div class="chat-title">
            <span class="avatar" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/></svg>
            </span>
            <div>
                <h1>Library Assistant</h1>
                <p><i class="dot-live"></i> Answers from the library FAQ</p>
            </div>
        </div>

        <form action="{{ route('chatbot.clear') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm">New chat</button>
        </form>
    </div>

    <div class="chat-scroll" id="chatBox">
        <div class="chat-stream" id="chatStream">

            @if(empty($chatHistory))
                <div class="chat-empty" id="chatEmpty">
                    <span class="avatar" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/></svg>
                    </span>
                    <h2>How can I help you today?</h2>
                    <p>Ask about opening hours, borrowing, your library account or e-resources.</p>

                    <div class="ask-chips">
                        <button type="button" class="chip" data-prompt="What are the library opening hours?">Opening hours</button>
                        <button type="button" class="chip" data-prompt="How many books can I borrow?">Borrowing books</button>
                        <button type="button" class="chip" data-prompt="What are E-Resources?">What are e-resources?</button>
                    </div>
                </div>
            @endif

            @foreach($chatHistory as $chat)
                @if($chat['role'] === 'user')
                    <div class="msg msg-user">
                        <div class="msg-body">{{ $chat['message'] }}</div>
                    </div>
                @else
                    <div class="msg msg-bot">
                        <span class="avatar" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/></svg>
                        </span>
                        <div class="msg-body">{{ $chat['message'] }}</div>
                    </div>
                @endif
            @endforeach

        </div>
    </div>

    <div class="composer-wrap">
        <form id="chatForm" action="{{ route('chatbot.ask') }}" method="POST" class="composer">
            @csrf

            <input
                type="text"
                id="messageInput"
                name="message"
                placeholder="Ask a library question…"
                autocomplete="off"
                maxlength="500"
                required
                aria-label="Your question"
            >

            <button type="submit" id="sendButton" class="send" aria-label="Send">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
            </button>
        </form>

        @error('message')
            <div class="field-error">{{ $message }}</div>
        @enderror

        <p class="fine-print">Answers come from the library FAQ. For anything else, please contact library staff.</p>
    </div>

</section>

@endsection

@section('panel')
    <div class="panel-badge">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3M12 17h.01"/></svg>
    </div>

    <h3>Try asking</h3>
    <p class="sub">Tap a question to send it</p>

    <div class="panel-list">
        <button type="button" data-prompt="What are the library opening hours?">What are the library opening hours?</button>
        <button type="button" data-prompt="How many books can I borrow?">How many books can I borrow?</button>
        <button type="button" data-prompt="How can I find a book in the library?">How can I find a book in the library?</button>
        <button type="button" data-prompt="How do I activate My Library Account?">How do I activate My Library Account?</button>
        <button type="button" data-prompt="Where can I find past-year exam papers?">Where can I find past-year exam papers?</button>
    </div>

    <a href="{{ route('faqs.index') }}" class="btn">Browse all FAQs</a>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const chatForm = document.getElementById('chatForm');
    const messageInput = document.getElementById('messageInput');
    const sendButton = document.getElementById('sendButton');
    const chatBox = document.getElementById('chatBox');
    const chatStream = document.getElementById('chatStream');

    const botIcon =
        '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/></svg>';

    function scrollToBottom() {
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    function hideEmptyState() {
        const empty = document.getElementById('chatEmpty');
        if (empty) empty.remove();
    }

    // Add a message to the stream. Returns the element so it can be updated or removed.
    function addMessage(role, text) {
        hideEmptyState();

        const row = document.createElement('div');
        row.className = 'msg ' + (role === 'user' ? 'msg-user' : 'msg-bot');

        if (role !== 'user') {
            const avatar = document.createElement('span');
            avatar.className = 'avatar';
            avatar.setAttribute('aria-hidden', 'true');
            avatar.innerHTML = botIcon;
            row.appendChild(avatar);
        }

        const body = document.createElement('div');
        body.className = 'msg-body';
        body.textContent = text; // textContent prevents HTML injection
        row.appendChild(body);

        chatStream.appendChild(row);
        scrollToBottom();
        return row;
    }

    function addTyping() {
        const row = addMessage('bot', '');
        row.querySelector('.msg-body').innerHTML =
            '<span class="typing" aria-label="Searching"><i></i><i></i><i></i></span>';
        return row;
    }

    async function sendMessage(message) {

        let replyShown = false;

        sendButton.disabled = true;
        messageInput.disabled = true;

        const userRow = addMessage('user', message);
        messageInput.value = '';

        const loadingRow = addTyping();

        try {
            const response = await fetch(chatForm.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': chatForm.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({ message: message })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Unable to send message.');
            }

            loadingRow.querySelector('.msg-body').textContent = data.bot_reply;

            // Long answers: show the start of the reply, not the end
            chatBox.scrollTop = Math.max(0, loadingRow.offsetTop - 16);
            replyShown = true;

        } catch (error) {
            userRow.remove();
            loadingRow.classList.add('msg-error');
            loadingRow.querySelector('.msg-body').textContent = 'Error: ' + error.message;
            messageInput.value = message; // restore for retry
        } finally {
            sendButton.disabled = false;
            messageInput.disabled = false;
            messageInput.focus();
            if (!replyShown) scrollToBottom();
        }
    }

    chatForm.addEventListener('submit', function (event) {
        event.preventDefault();
        const message = messageInput.value.trim();
        if (message !== '') sendMessage(message);
    });

    // Suggestion chips (centre + right panel)
    document.querySelectorAll('[data-prompt]').forEach(function (el) {
        el.addEventListener('click', function () {
            if (!messageInput.disabled) sendMessage(el.dataset.prompt);
        });
    });

    // Question passed from another page (?q=...)
    const params = new URLSearchParams(window.location.search);
    const preset = (params.get('q') || '').trim().slice(0, 500);
    if (preset) {
        history.replaceState(null, '', window.location.pathname);
        sendMessage(preset);
    }

    scrollToBottom();
});
</script>
@endpush
