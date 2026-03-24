$(document).ready(function() {
    let activeUserId = null;
    let autoRefreshInterval = null;
    let currentFilter = 'all';

    function updateOnlineStatus() {
        if (navigator.onLine) {
            $('#offline-banner').addClass('d-none');
            if (activeUserId) startAutoRefresh();
        } else {
            $('#offline-banner').removeClass('d-none');
            stopAutoRefresh();
        }
    }
    
    window.addEventListener('online', updateOnlineStatus);
    window.addEventListener('offline', updateOnlineStatus);
    updateOnlineStatus();

    loadUsers();

    $('#search-users').on('keyup', function() {
        let val = $(this).val().toLowerCase();
        $('.user-item').each(function() {
            let name = $(this).data('name').toLowerCase();
            $(this).toggle(name.indexOf(val) > -1);
        });
    });

    $('#filter-all').click(function() {
        currentFilter = 'all';
        $('.tabs .btn').removeClass('active');
        $(this).addClass('active');
        $('#users-list').removeClass('d-none');
        $('#all-users-list').addClass('d-none');
        loadUsers();
    });

    $('#filter-unread').click(function() {
        currentFilter = 'unread';
        $('.tabs .btn').removeClass('active');
        $(this).addClass('active');
        $('#users-list').removeClass('d-none');
        $('#all-users-list').addClass('d-none');
        loadUsers();
    });

    $('#new-chat-btn').click(function() {
        currentFilter = 'directory';
        $('.tabs .btn').removeClass('active');
        $(this).addClass('active');
        $('#users-list').addClass('d-none');
        $('#all-users-list').removeClass('d-none');
        
        $.get(window.routes.getUsers, function(users) {
            let list = $('#all-users-list');
            list.empty();
            let sortedUsers = users.sort((a,b) => a.name.localeCompare(b.name));
            
            if (sortedUsers.length === 0) {
                list.html('<li style="padding:15px;">No contacts found in system.</li>');
                return;
            }
            
            sortedUsers.forEach(user => {
                list.append(`
                <div class="user-item" data-id="${user.id}" data-name="${user.name}">
                    <div class="user-head">
                        <span class="name">${escapeHtml(user.name)}</span>
                    </div>
                    <div class="last-msg">Click to start messaging</div>
                </div>`);
            });
        });
    });

    $(document).on('click', '.user-item', function() {
        const userId = $(this).data('id');
        const userName = $(this).data('name');
        
        activeUserId = userId;
        $('#active-user-name').text("Chatting with " + userName);
        $('#receiver_id').val(userId);
        
        $('#chat-input-container').removeClass('d-none');
        
        $('.user-item').css('background', '');
        $(this).css('background', '#e2e6ea');

        loadMessages(userId);
        startAutoRefresh();
        
        let badge = $(this).find('.badge');
        if(badge.length > 0) {
             badge.remove();
             let val = parseInt(badge.text()) || 0;
             let currentGlobal = parseInt($('#unread-filter-count').text()) || 0;
             let newGlobal = Math.max(0, currentGlobal - val);
             $('#unread-filter-count').text(newGlobal);
        }
    });

    $('#chat-file-input').change(function() {
        const file = this.files[0];
        if (file) {
            $('#file-preview-name').text(file.name);
            $('#file-preview-container').removeClass('d-none');
        }
    });
    
    $('#remove-file-btn').click(function() {
        $('#chat-file-input').val('');
        $('#file-preview-container').addClass('d-none');
    });

    let isEditingMsgId = null;

    $('#message-form').submit(function(e) {
        e.preventDefault();
        
        if (!$('#message-input').val().trim() && !$('#chat-file-input')[0].files[0]) return;
        
        let formData = new FormData(this);
        if (isEditingMsgId) formData.append('edit_message_id', isEditingMsgId);

        $('#send-button').text('Sending...').prop('disabled', true);

        $.ajax({
            url: window.routes.sendMessage,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function() {
                $('#message-input').val('');
                $('#chat-file-input').val('');
                $('#file-preview-container').addClass('d-none');
                $('#send-button').text('Send').prop('disabled', false);
                isEditingMsgId = null;
                
                loadMessages(activeUserId);
                if(currentFilter !== 'directory') loadUsers();
            },
            error: function() {
                alert('Error sending message!');
                $('#send-button').text('Send').prop('disabled', false);
            }
        });
    });

    $('#chat-messages').on('click', '.btn-edit-msg', function() {
        isEditingMsgId = $(this).data('id');
        $('#message-input').val($(this).data('text')).focus();
    });

    $('#chat-messages').on('click', '.btn-delete-msg', function() {
        if(confirm("Delete this message permanently?")) {
            $.post('/delete-message', { message_id: $(this).data('id') }, function() {
                loadMessages(activeUserId);
                if(currentFilter !== 'directory') loadUsers();
            });
        }
    });

    $('#chat-messages').on('click', '.btn-forward-msg', function() {
        const messageId = $(this).data('id');
        const receiverId = prompt("Enter the User ID to forward this message to:");
        if (receiverId) {
            $.post('/forward-message', {
                message_ids: [messageId],
                receiver_id: receiverId
            }, function() {
                alert("Message forwarded!");
            }).fail(function() {
                alert("Forward failed. Please make sure the User ID is correct.");
            });
        }
    });

    function loadUsers() {
        if (currentFilter === 'directory') return;

        $.ajax({
            url: window.routes.getUsers,
            method: 'GET',
            success: function(users) {
                const list = $('#users-list');
                
                if (users.length === 0) {
                    list.html('<div style="padding:15px;color:#666;">No users found.</div>');
                    return;
                }
                
                let totalUnread = users.reduce((sum, u) => sum + u.unread_count, 0);
                $('#unread-filter-count').text(totalUnread);

                let displayUsers = users.filter(u => u.last_message || u.unread_count > 0);
                if (currentFilter === 'unread') {
                    displayUsers = displayUsers.filter(u => u.unread_count > 0);
                }
                
                if (displayUsers.length === 0) {
                    list.html('<div style="padding:15px;color:#666;">No recent chats in your history. Go to Directory to start.</div>');
                    return;
                }

                list.empty();
                
                displayUsers.forEach(function(user) {
                    let badgeHtml = user.unread_count > 0 ? `<span class="badge">${user.unread_count}</span>` : '';
                    let msgText = '';
                    let timeText = '';

                    if (user.last_message) {
                        msgText = escapeHtml(user.last_message);
                        if (user.last_message_is_mine) msgText = "You: " + msgText;
                        
                        let d = new Date(user.last_message_time);
                        timeText = isNaN(d) ? user.last_message_time : d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    }

                    list.append(`
                        <div class="user-item" data-id="${user.id}" data-name="${user.name}" ${user.id == activeUserId ? 'style="background:#e2e6ea;"' : ''}>
                            <div class="user-head">
                                <span class="name">${escapeHtml(user.name)}</span>
                                <span style="font-size:11px;color:#666;">${timeText}</span>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                                <span class="last-msg" style="${user.unread_count > 0 ? 'font-weight:bold;color:#333;' : ''}">${msgText}</span>
                                ${badgeHtml}
                            </div>
                        </div>
                    `);
                });
            }
        });
    }

    function loadMessages(userId) {
        $.ajax({
            url: window.routes.getMessages.replace(':id', userId),
            method: 'GET',
            success: function(messages) {
                const chatBox = $('#chat-messages');
                chatBox.empty();
                
                if(messages.length === 0) {
                     chatBox.html('<div style="text-align:center; padding:20px; color:#666;">No messages yet. Say hello!</div>');
                     return;
                }

                messages.forEach(function(msg) {
                    const isSent = (msg.sender_id == window.AuthUser.id);
                    const bubbleClass = isSent ? 'message-sent' : 'message-received';
                    
                    const date = new Date(msg.created_at);
                    const timeStr = isNaN(date) ? "" : date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    
                    let statusHtml = '';
                    if (isSent) {
                        statusHtml = msg.is_read ? ' (Read)' : ' (Delivered)';
                    }

                    let fileHtml = '';
                    if (msg.file_path && !msg.is_deleted) {
                        const fileUrl = '/storage/' + msg.file_path;
                        if (msg.file_type && msg.file_type.startsWith('image/')) {
                            fileHtml = `<div style="margin-bottom:5px;"><img src="${fileUrl}" style="max-width:200px; border:1px solid #ccc; display:block;" /></div>`;
                        } else {
                            fileHtml = `<div style="margin-bottom:5px;">[File] <a href="${fileUrl}" target="_blank">${escapeHtml(msg.file_name)}</a></div>`;
                        }
                    }

                    let extraText = msg.is_edited && !msg.is_deleted ? ' [Edited]' : '';
                    let mainText = msg.is_deleted ? '<i>Message removed</i>' : escapeHtml(msg.message);

                    let actionLinks = '';
                    if (!msg.is_deleted) {
                        actionLinks = `<a class="btn-forward-msg" data-id="${msg.id}">Forward</a>`;
                        if (isSent) {
                            actionLinks += ` | <a class="btn-edit-msg" data-id="${msg.id}" data-text="${escapeHtml(msg.message)}">Edit</a> | <a class="btn-delete-msg" data-id="${msg.id}">Delete</a>`;
                        }
                    }

                    chatBox.append(`
                        <div class="message-bubble ${bubbleClass}">
                            ${fileHtml}
                            <div class="message-text">
                                ${mainText} ${extraText}
                            </div>
                            <div class="message-meta">
                                <span>${timeStr}${statusHtml}</span>
                                <span style="margin-left:10px;">${actionLinks}</span>
                            </div>
                        </div>
                    `);
                });
                scrollToBottom();
            }
        });
    }

    function scrollToBottom() {
        const chatBox = $('#chat-messages');
        chatBox.scrollTop(chatBox[0].scrollHeight);
    }

    function startAutoRefresh() {
        if (!autoRefreshInterval && activeUserId) {
            autoRefreshInterval = setInterval(() => {
                if (navigator.onLine) loadMessages(activeUserId);
            }, 3000);
        }
    }

    function stopAutoRefresh() {
        if (autoRefreshInterval) {
            clearInterval(autoRefreshInterval);
            autoRefreshInterval = null;
        }
    }

    function escapeHtml(unsafe) {
        if (!unsafe) return '';
        return unsafe.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
    }

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });
});
