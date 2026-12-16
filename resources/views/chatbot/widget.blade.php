
<!-- Floating Chatbot Widget -->
<div class="library-widget" id="libraryWidget">

    <!-- Floating Chatbot Button -->
    <button type="button"
            class="widget-toggle"
            id="widgetToggle"
            aria-label="Open library assistant"
            aria-controls="widgetWindow"
            aria-expanded="false">

        <svg width="28" height="28" viewBox="0 0 24 24"
             fill="none" stroke="currentColor"
             stroke-width="2" stroke-linecap="round"
             stroke-linejoin="round">
            <rect x="3" y="7" width="18" height="14" rx="4"/>
            <path d="M12 3v4"/>
            <circle cx="12" cy="2" r="1"/>
            <path d="M8 12h.01M16 12h.01M8 16h8"/>
        </svg>

        <span class="widget-notification"></span>

    </button>

    <!-- Welcome Tooltip -->
    <div class="widget-tooltip" id="widgetTooltip">
        Need help? Ask me! 👋
    </div>

    <!-- Chatbot Window -->
    <section class="widget-window"
             id="widgetWindow"
             aria-label="Library Assistant"
             hidden>

        <!-- Chat Header -->
        <div class="widget-header">

            <div class="widget-header-info">

                <div class="widget-avatar">
                    <svg width="24" height="24" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round">
                        <rect x="3" y="7" width="18" height="14" rx="4"/>
                        <path d="M12 3v4M8 12h.01M16 12h.01M8 16h8"/>
                    </svg>
                </div>

                <div>
                    <h3>Library Assistant</h3>
                    <p>Here to help you</p>
                </div>

            </div>

            <!-- Header Actions -->
            <div class="widget-header-actions">

                <!-- New Chat Button -->
                <button type="button"
                        class="widget-new-chat"
                        id="widgetNewChat"
                        title="New chat"
                        aria-label="Start a new chat">

                    <svg width="21" height="21" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8
                                 8.5 8.5 0 0 1-7.6 4.7
                                 8.38 8.38 0 0 1-3.8-.9
                                 L3 21l1.9-5.7
                                 a8.38 8.38 0 0 1-.9-3.8
                                 8.5 8.5 0 0 1 4.7-7.6
                                 8.38 8.38 0 0 1 3.8-.9H13"/>
                        <path d="M19 2v8M15 6h8"/>
                    </svg>

                </button>

                <!-- Close Button -->
                <button type="button"
                        class="widget-close"
                        id="widgetClose"
                        title="Close chat"
                        aria-label="Close chat">

                    <svg width="22" height="22" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round">
                        <path d="M18 6L6 18M6 6l12 12"/>
                    </svg>

                </button>

            </div>

        </div>

        <!-- Chat Messages -->
        <div class="widget-messages"
             id="widgetMessages"
             role="log"
             aria-live="polite">
        </div>

        <!-- Welcome Message Template -->
        <template id="widgetWelcomeTemplate">

            <div class="widget-message widget-bot widget-welcome">Hello! 👋 I'm your Library Assistant.<br><br>How can I help you today?</div>

            <!-- Suggested Questions -->
            <div class="widget-suggestions" id="widgetSuggestions">

                <button type="button"
                        data-widget-prompt="What are the library opening hours?">
                    Library opening hours
                </button>

                <button type="button"
                        data-widget-prompt="How many books can I borrow?">
                    Borrowing books
                </button>

                <button type="button"
                        data-widget-prompt="What are E-Resources?">
                    Access e-resources
                </button>

            </div>

        </template>

        <!-- Chat Input -->
        <div class="widget-footer">

            <form id="widgetForm"
                  action="{{ route('chatbot.ask') }}"
                  method="POST"
                  class="widget-form">

                @csrf

                <input type="text"
                       id="widgetInput"
                       name="message"
                       placeholder="Ask a library question..."
                       aria-label="Your question"
                       autocomplete="off"
                       maxlength="500"
                       required>

                <button type="submit"
                        id="widgetSend"
                        class="widget-send"
                        aria-label="Send message">

                    <svg width="20" height="20" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="m22 2-7 20-4-9-9-4 20-7Z"/>
                        <path d="M22 2 11 13"/>
                    </svg>

                </button>

            </form>

            <p class="widget-footer-text">
                University Library Knowledge Assistant
            </p>

        </div>

    </section>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const widgetToggle = document.getElementById('widgetToggle');
    const widgetWindow = document.getElementById('widgetWindow');
    const widgetClose = document.getElementById('widgetClose');
    const widgetNewChat = document.getElementById('widgetNewChat');
    const widgetTooltip = document.getElementById('widgetTooltip');

    const widgetForm = document.getElementById('widgetForm');
    const widgetInput = document.getElementById('widgetInput');
    const widgetSend = document.getElementById('widgetSend');
    const widgetMessages = document.getElementById('widgetMessages');

    const welcomeTemplate =
        document.getElementById('widgetWelcomeTemplate');

    let isSending = false;
    let activeRequest = null;
    let conversationVersion = 0;


    // Scroll to latest message
    function scrollToBottom() {

        widgetMessages.scrollTop =
            widgetMessages.scrollHeight;

    }


    // Enable or disable message input
    function setSendingState(sending) {

        isSending = sending;

        widgetInput.disabled = sending;
        widgetSend.disabled = sending;

    }


    // Reset conversation
    function resetConversation() {

        // Invalidate previous requests
        conversationVersion++;

        // Cancel any pending request
        if (activeRequest) {

            activeRequest.abort();
            activeRequest = null;

        }

        // Remove all chat messages
        widgetMessages.replaceChildren();

        // Restore welcome message and suggested questions
        widgetMessages.appendChild(
            welcomeTemplate.content.cloneNode(true)
        );

        // Reset input
        widgetInput.value = '';

        setSendingState(false);

        widgetMessages.scrollTop = 0;

    }


    // Open chatbot
    function openWidget() {

        widgetWindow.hidden = false;
        widgetTooltip.hidden = true;

        widgetToggle.setAttribute('aria-expanded', 'true');

        widgetToggle.setAttribute(
            'aria-label',
            'Close library assistant'
        );

        scrollToBottom();

        if (!isSending) {
            widgetInput.focus();
        }

    }


    // Close chatbot and clear conversation
    function closeWidget() {

        widgetWindow.hidden = true;
        widgetTooltip.hidden = false;

        widgetToggle.setAttribute('aria-expanded', 'false');

        widgetToggle.setAttribute(
            'aria-label',
            'Open library assistant'
        );

        // Clear the current conversation
        resetConversation();

        widgetToggle.focus();

    }


    // Toggle chatbot
    widgetToggle.addEventListener('click', function () {

        if (widgetWindow.hidden) {

            openWidget();

        } else {

            closeWidget();

        }

    });


    // Close button
    widgetClose.addEventListener('click', closeWidget);


    // Welcome tooltip
    widgetTooltip.addEventListener('click', openWidget);


    // New chat button
    widgetNewChat.addEventListener('click', function () {

        resetConversation();

        widgetInput.focus();

    });


    // Close chatbot using Escape key
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape' && !widgetWindow.hidden) {

            closeWidget();

        }

    });


    // Add chat message
    function addMessage(role, message) {

        const messageElement = document.createElement('div');

        messageElement.className =
            'widget-message ' +
            (role === 'user' ? 'widget-user' : 'widget-bot');

        // Remove unwanted leading and trailing whitespace
        messageElement.textContent = message.trim();

        widgetMessages.appendChild(messageElement);

        scrollToBottom();

        return messageElement;

    }


    // Typing indicator
    function addTypingIndicator() {

        const typingElement = addMessage('bot', '');

        typingElement.innerHTML = `
            <span class="widget-typing" aria-label="Searching">
                <i></i>
                <i></i>
                <i></i>
            </span>
        `;

        return typingElement;

    }


    // Remove suggested questions
    function removeSuggestions() {

        const suggestions =
            document.getElementById('widgetSuggestions');

        if (suggestions) {

            suggestions.remove();

        }

    }


    // Send message to Laravel
    async function sendMessage(message) {

        message = message.trim();

        if (
            !message ||
            isSending ||
            message.length > 500 ||
            widgetWindow.hidden
        ) {

            return;

        }

        // Track the current conversation
        const currentVersion = conversationVersion;

        const requestController = new AbortController();

        activeRequest = requestController;

        setSendingState(true);

        removeSuggestions();

        const userMessage = addMessage('user', message);

        widgetInput.value = '';

        const typingMessage = addTypingIndicator();

        try {

            const response = await fetch(widgetForm.action, {

                method: 'POST',

                signal: requestController.signal,

                headers: {

                    'Content-Type': 'application/json',

                    'Accept': 'application/json',

                    'X-CSRF-TOKEN':
                        widgetForm.querySelector(
                            'input[name="_token"]'
                        ).value

                },

                body: JSON.stringify({

                    message: message,

                    source: 'widget'

                })

            });

            const data = await response.json();

            // Ignore responses from previous conversations
            if (currentVersion !== conversationVersion) {

                return;

            }

            if (
                !response.ok ||
                typeof data.bot_reply !== 'string'
            ) {

                throw new Error(
                    data.message || 'Unable to send message.'
                );

            }

            // Display chatbot answer
            typingMessage.textContent = data.bot_reply.trim();

            // Show the beginning of long answers
            widgetMessages.scrollTop +=
                typingMessage.getBoundingClientRect().top -
                widgetMessages.getBoundingClientRect().top - 12;

        } catch (error) {

            // Ignore cancelled or outdated requests
            if (
                error.name === 'AbortError' ||
                currentVersion !== conversationVersion
            ) {

                return;

            }

            userMessage.remove();

            typingMessage.classList.add('widget-error');

            typingMessage.textContent =
                'Unable to get a response. Please try again.';

            widgetInput.value = message;

            scrollToBottom();

        } finally {

            // Only update the active conversation
            if (currentVersion === conversationVersion) {

                activeRequest = null;

                setSendingState(false);

                if (!widgetWindow.hidden) {

                    widgetInput.focus();

                }

            }

        }

    }


    // Submit question
    widgetForm.addEventListener('submit', function (event) {

        event.preventDefault();

        sendMessage(widgetInput.value);

    });


    // Suggested questions
    // Event delegation supports newly restored buttons
    widgetMessages.addEventListener('click', function (event) {

        const button =
            event.target.closest('[data-widget-prompt]');

        if (button) {

            sendMessage(button.dataset.widgetPrompt);

        }

    });


    // Initialize a fresh conversation on page load
    resetConversation();


    // Reset when leaving the page
    window.addEventListener('pagehide', function () {

        resetConversation();

        widgetWindow.hidden = true;
        widgetTooltip.hidden = false;

        widgetToggle.setAttribute('aria-expanded', 'false');

        widgetToggle.setAttribute(
            'aria-label',
            'Open library assistant'
        );

    });

});
</script>
@endpush
