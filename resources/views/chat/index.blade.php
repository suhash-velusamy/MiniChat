@extends('layouts.app')

@section('content')
<div class="container">
    <header class="header">
        <h1>Minichat</h1>
        <div class="user-controls">
            <span>Welcome, {{ Auth::user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">Logout</button>
            </form>
        </div>
    </header>

    <div class="main-content">
        <aside class="sidebar">
            <div class="tabs">
                <button id="filter-all" class="btn active">All</button>
                <button id="filter-unread" class="btn">Unread (<span id="unread-filter-count">0</span>)</button>
                <button id="new-chat-btn" class="btn">Directory</button>
            </div>
            
            <div class="search-wrap">
                <input type="text" id="search-users" placeholder="Search by name...">
            </div>
            
            <div id="offline-banner" class="d-none" style="padding:8px; background:#ffc107; text-align:center; font-size:13px; font-weight:bold; border-bottom:1px solid #ccc;">
                Warning: You are offline
            </div>
            
            <div id="users-list" class="users-list">
                <!-- JS dynamically injects items here -->
            </div>

            <div id="all-users-list" class="users-list d-none">
                <!-- Directory list -->
            </div>
        </aside>

        <main class="chat-area" id="chat-area">
            <div class="chat-header">
                <h3 id="active-user-name">Please select a chat</h3>
            </div>
            
            <div class="chat-messages" id="chat-messages">
                <!-- Messages JS injected here -->
            </div>
            
            <x-message-form />
        </main>
    </div>
</div>

<input type="hidden" id="auth-user-id" value="{{ Auth::user()->id }}">
<script>
    window.AuthUser = {
        id: {{ Auth::user()->id }},
        name: "{{ Auth::user()->name }}"
    };
    window.routes = {
        getUsers: "{{ route('chat.getUsers') }}",
        getMessages: "{{ route('chat.getMessages', ':id') }}",
        sendMessage: "{{ route('chat.sendMessage') }}"
    };
</script>
<script src="{{ asset('js/chat.js') }}"></script>
@endsection
 
