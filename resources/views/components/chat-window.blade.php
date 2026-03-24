<div class="chat-container d-none" id="chat-container">
    <!-- Chat Header -->
    <div class="chat-header">
        <div class="chat-user-profile">
            <div class="avatar" id="active-user-avatar">A</div>
            <div class="chat-user-info">
                <div class="chat-user-name" id="active-user-name">User Name</div>
                <div class="chat-user-status">click here for contact info</div>
            </div>
        </div>
        <div class="chat-actions">
            <!-- Dummy icons -->
            <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
        </div>
    </div>

    <!-- Chat Messages -->
    <div class="chat-body" id="chat-messages">
        <!-- Messages will be injected by AJAX -->
    </div>

    <!-- Chat Input Area -->
    <x-message-form />
</div>
