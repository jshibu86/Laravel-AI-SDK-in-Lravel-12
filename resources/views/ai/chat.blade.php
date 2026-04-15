@extends('layouts.master')

@section('title', 'AI Assistant')

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/ai/chat.css') }}">
@endsection

@section('content')

{{-- Pass route URLs to JS via data attributes — no inline JS needed --}}
<div id="ai-config"
     data-message-url="{{ route('ai.message') }}"
     data-new-url="{{ route('ai.new') }}"
     style="display:none;">
</div>

<div class="chat-layout">

    {{-- Sidebar --}}
    <div class="sidebar-panel">
        <div class="sidebar-header">
            <span class="sidebar-title">Chats</span>
            <button class="btn-new" id="newChatBtn">
                <i class="mdi mdi-plus"></i> New
            </button>
        </div>
        <div class="conversation-list" id="conversationList">
            @forelse($conversations as $conv)
                <div class="conv-item" data-id="{{ $conv->id }}">
                    <div class="conv-item-title">
                        {{ $conv->title ?? 'Conversation #' . $conv->id }}
                    </div>
                    <div class="conv-item-time">
                        {{ $conv->created_at->diffForHumans() }}
                    </div>
                </div>
            @empty
                <div class="empty-sidebar">
                    <i class="mdi mdi-chat-outline" style="font-size:32px; margin-bottom:8px;"></i>
                    No conversations yet.<br>Click New to start.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Chat Panel --}}
    <div class="chat-panel">
        <div class="chat-header">
            <div class="chat-header-left">
                <div class="ai-avatar">
                    <i class="mdi mdi-robot-outline"></i>
                </div>
                <div>
                    <div class="chat-header-name">AI Assistant</div>
                    <div class="status-badge">
                        <div class="status-dot" id="statusDot"></div>
                        <span id="statusText">Ready</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="chat-messages" id="chatMessages">
            <div class="empty-state" id="emptyState">
                <div class="empty-icon">
                    <i class="mdi mdi-robot-outline"></i>
                </div>
                <div class="empty-title">How can I help you?</div>
                <p class="empty-sub">Ask me anything — I'm here to assist you with your restaurant operations.</p>
                <div class="suggestion-chips">
                    <div class="chip" onclick="sendChip(this)">Show today's orders</div>
                    <div class="chip" onclick="sendChip(this)">Help with menu items</div>
                    <div class="chip" onclick="sendChip(this)">Customer management tips</div>
                    <div class="chip" onclick="sendChip(this)">How to handle refunds?</div>
                </div>
            </div>
        </div>

        <div class="chat-input-area">
            <div class="input-wrapper">
                <textarea id="messageInput"
                          class="msg-textarea"
                          placeholder="Start a new conversation to chat..."
                          rows="1"
                          disabled></textarea>
                <button class="btn-send" id="sendBtn" disabled>
                    <i class="mdi mdi-send"></i>
                </button>
            </div>
            <div class="input-hint">Press Enter to send &nbsp;·&nbsp; Shift+Enter for new line</div>
        </div>
    </div>

</div>
@endsection

@section('script')
    <script src="{{ asset('assets/ai/chat.js') }}"></script>
@endsection