<div class="chat-input-box d-none" id="chat-input-container">
    <div id="file-preview-container" class="d-none">
        <span style="font-weight:bold;">Attached File:</span> <span id="file-preview-name"></span>
        <button type="button" id="remove-file-btn" class="btn btn-sm btn-danger" style="margin-left:10px;">X Remove</button>
    </div>
    
    <form id="message-form" enctype="multipart/form-data" style="margin-top:5px; display:flex; gap:10px; width:100%;">
        <label for="chat-file-input" class="btn btn-secondary" style="margin:0; cursor:pointer; display:flex; align-items:center;">Attach</label>
        
        <input type="hidden" id="receiver_id" name="receiver_id">
        <input type="file" id="chat-file-input" name="file" style="display:none;">
        
        <input type="text" id="message-input" name="message" placeholder="Type your message here..." autocomplete="off" style="flex:1; padding:8px; border:1px solid #ccc; border-radius:3px;">
        
        <button type="submit" id="send-button" class="btn btn-primary" style="padding:8px 20px; font-weight:bold;">Send</button>
    </form>
</div>
