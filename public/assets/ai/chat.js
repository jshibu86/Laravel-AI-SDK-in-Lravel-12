// chat.js — AI Assistant Chat Logic

var currentConversationId = null;
var isLoading = false;
var AI_MESSAGE_URL = document.getElementById("ai-config").dataset.messageUrl;
var AI_NEW_URL = document.getElementById("ai-config").dataset.newUrl;
var CSRF_TOKEN = document
    .querySelector('meta[name="csrf-token"]')
    .getAttribute("content");

// ── Init ──────────────────────────────────────────────────────
$(function () {
    // Auto-resize textarea
    $("#messageInput").on("input", function () {
        this.style.height = "auto";
        this.style.height = Math.min(this.scrollHeight, 120) + "px";
    });

    // New conversation button
    $("#newChatBtn").on("click", function () {
        $.ajax({
            url: AI_NEW_URL,
            method: "POST",
            data: { _token: CSRF_TOKEN },
            success: function (response) {
                if (!response.success) return;

                currentConversationId = response.conversation_id;
                console.log("currentConversationId2:", currentConversationId);

                // Reset chat area
                $("#chatMessages").html("");
                appendEmptyState();

                // Enable input
                enableInput();
                $("#messageInput").focus();

                // Add to sidebar
                var item = $(
                    '<div class="conv-item active" data-id="' +
                        response.conversation_id +
                        '">' +
                        '<div class="conv-item-title">New Conversation</div>' +
                        '<div class="conv-item-time">Just now</div>' +
                        "</div>",
                );

                $(".empty-sidebar").remove();
                $(".conv-item").removeClass("active");
                $("#conversationList").prepend(item);
            },
            error: function () {
                toastr.error("Failed to create conversation");
            },
        });
    });

    // Load existing conversation
    $(document).on("click", ".conv-item", function () {
        var convId = $(this).data("id");
        if (convId === currentConversationId) return;

        currentConversationId = convId;
        console.log("currentConversationId1:", currentConversationId);
        $(".conv-item").removeClass("active");
        $(this).addClass("active");
        enableInput();

        $.ajax({
            url: "/ai/messages/" + convId,
            success: function (response) {
                $("#chatMessages").html("");
                if (!response.messages || response.messages.length === 0) {
                    appendEmptyState();
                } else {
                    response.messages.forEach(function (msg) {
                        appendMessage(msg.role, msg.content);
                    });
                    scrollToBottom();
                }
            },
            error: function () {
                toastr.error("Failed to load messages");
            },
        });
    });

    // Send on Enter (Shift+Enter = new line)
    $("#messageInput").on("keydown", function (e) {
        if (e.which === 13 && !e.shiftKey && !isLoading) {
            e.preventDefault();
            sendMessage();
        }
    });

    // Send button click
    $("#sendBtn").on("click", function () {
        if (!isLoading) sendMessage();
    });
});

// ── Send Message ──────────────────────────────────────────────
function sendMessage() {
    var message = $("#messageInput").val().trim();
    if (!message) {
        toastr.warning("Please type a message");
        return;
    }
    console.log("currentConversationId", currentConversationId);
    if (!currentConversationId) {
        toastr.info("Please start a new conversation first");
        return;
    }

    // Clear input and show user message
    $("#messageInput").val("").css("height", "auto");
    $("#emptyState").remove();
    appendMessage("user", message);
    scrollToBottom();

    // Show loading state
    isLoading = true;
    disableInput();
    setStatus("thinking");
    appendTypingIndicator();
    console.log("currentConversationId3:", currentConversationId);
    $.ajax({
        url: AI_MESSAGE_URL,
        method: "POST",
        data: {
            _token: CSRF_TOKEN,
            conversation_id: currentConversationId,
            message: message,
        },
        success: function (response) {
            removeTypingIndicator();
            isLoading = false;
            enableInput();
            setStatus("ready");

            if (response.success) {
                appendMessage("assistant", response.reply);
                scrollToBottom();
            } else {
                appendMessage(
                    "assistant",
                    "Sorry, something went wrong. Please try again.",
                );
                scrollToBottom();
            }
        },
        error: function (xhr) {
            removeTypingIndicator();
            isLoading = false;
            enableInput();
            setStatus("ready");

            var msg = "Connection error. Please try again.";
            if (xhr.responseJSON && xhr.responseJSON.error) {
                msg = xhr.responseJSON.error;
            }
            appendMessage("assistant", msg);
            scrollToBottom();
        },
    });
}

// ── Suggestion Chips ──────────────────────────────────────────
function sendChip(el) {
    console.log("currentConversationId4:", currentConversationId);
    if (!currentConversationId) {
        toastr.info("Start a new conversation first");
        return;
    }
    $("#messageInput").val($(el).text()).focus();
    sendMessage();
}

// ── UI Helpers ────────────────────────────────────────────────
function appendMessage(role, content) {
    var isUser = role === "user";
    var html =
        '<div class="msg-row ' +
        (isUser ? "user" : "") +
        '">' +
        '<div class="msg-avatar ' +
        (isUser ? "user" : "ai") +
        '">' +
        '<i class="mdi ' +
        (isUser ? "mdi-account" : "mdi-robot-outline") +
        '"></i>' +
        "</div>" +
        '<div class="msg-content">' +
        '<div class="msg-name">' +
        (isUser ? "You" : "AI Assistant") +
        "</div>" +
        '<div class="msg-bubble ' +
        (isUser ? "user" : "ai") +
        '">' +
        escapeHtml(content) +
        "</div>" +
        "</div>" +
        "</div>";
    $("#chatMessages").append(html);
}

function appendTypingIndicator() {
    var html =
        '<div id="typingIndicator" class="msg-row">' +
        '<div class="msg-avatar ai"><i class="mdi mdi-robot-outline"></i></div>' +
        '<div class="msg-content">' +
        '<div class="msg-name">AI Assistant</div>' +
        '<div class="typing-bubble">' +
        '<div class="typing-dot"></div>' +
        '<div class="typing-dot"></div>' +
        '<div class="typing-dot"></div>' +
        "</div></div></div>";
    $("#chatMessages").append(html);
    scrollToBottom();
}

function removeTypingIndicator() {
    $("#typingIndicator").remove();
}

function appendEmptyState() {
    var html =
        '<div class="empty-state" id="emptyState">' +
        '<div class="empty-icon"><i class="mdi mdi-robot-outline"></i></div>' +
        '<div class="empty-title">How can I help you?</div>' +
        '<p class="empty-sub">Ask me anything about your restaurant operations.</p>' +
        '<div class="suggestion-chips">' +
        '<div class="chip" onclick="sendChip(this)">Show today\'s orders</div>' +
        '<div class="chip" onclick="sendChip(this)">Help with menu items</div>' +
        '<div class="chip" onclick="sendChip(this)">Customer management tips</div>' +
        '<div class="chip" onclick="sendChip(this)">How to handle refunds?</div>' +
        "</div></div>";
    $("#chatMessages").html(html);
}

function enableInput() {
    $("#messageInput").prop("disabled", false).focus();
    $("#sendBtn").prop("disabled", false);
}

function disableInput() {
    $("#messageInput").prop("disabled", true);
    $("#sendBtn").prop("disabled", true);
}

function setStatus(state) {
    if (state === "thinking") {
        $("#statusDot").addClass("thinking");
        $("#statusText").text("Thinking...");
    } else {
        $("#statusDot").removeClass("thinking");
        $("#statusText").text("Ready");
    }
}

function scrollToBottom() {
    var el = document.getElementById("chatMessages");
    if (el) el.scrollTop = el.scrollHeight;
}

function escapeHtml(text) {
    return String(text)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/\n/g, "<br>");
}
