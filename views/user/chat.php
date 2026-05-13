<?php
require_once __DIR__ . '/layout.php';
renderUserHeader('New Chat');
?>

<div id="errorToast" class="fixed top-6 right-6 z-50 bg-red-500 text-white px-6 py-4 rounded-xl shadow-lg hidden flex items-center space-x-3">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    <span id="errorText" class="font-semibold"></span>
</div>

<div class="flex flex-col h-full relative">
    <div class="flex-1 overflow-y-auto" id="chatContainer">
        <div id="emptyState" class="flex flex-col items-center justify-center h-full text-center max-w-2xl mx-auto px-4">
            <div class="w-16 md:w-20 h-16 md:h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mb-4 md:mb-6 shadow-lg shadow-blue-500/25">
                <svg class="w-8 md:w-10 h-8 md:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
            </div>
            <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-1 md:mb-2">How can I help you today?</h2>
            <p class="text-sm md:text-base text-gray-500 mb-6 md:mb-8 max-w-md">Select a model and start a conversation.</p>
        </div>
    </div>

    <div class="shrink-0 px-1.5 md:px-8 pb-2 md:pb-6">
        <div class="mx-auto bg-white rounded-xl md:rounded-2xl shadow-lg md:shadow-xl border border-gray-200 overflow-hidden transition-all">
            <div class="bg-gray-50 border-b border-gray-100 px-2 md:px-4 py-1.5 md:py-2 flex items-center space-x-1.5 md:space-x-3 overflow-x-auto scrollbar-none">
                <select id="modelSelect" class="text-[11px] md:text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold focus:ring-0 focus:outline-none outline-none cursor-pointer rounded-full px-2.5 py-1 md:px-4 md:py-2 appearance-none transition-colors duration-200 min-w-0 max-w-[110px] md:max-w-none" style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2212%22 height=%2212%22 viewBox=%2224 24%22 fill=%22none%22 stroke=%22%236b7280%22 stroke-width=%222%22%3E%3Cpath d=%22M6 9l6 6 6-6%22/%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 8px center; padding-right: 24px;">
                    <option value="">Select Model</option>
                    <?php foreach ($models as $m): ?>
                    <option value="<?= $m['id'] ?>" data-name="<?= htmlspecialchars($m['name']) ?>" data-provider="<?= htmlspecialchars($m['provider_name']) ?>" <?= $m['id'] == $defaultModel ? 'selected' : '' ?>><?= htmlspecialchars($m['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="w-px h-4 bg-gray-300 hidden md:block"></div>
                <select id="personaSelect" class="text-[11px] md:text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold focus:ring-0 focus:outline-none outline-none cursor-pointer rounded-full px-2.5 py-1 md:px-4 md:py-2 appearance-none transition-colors duration-200 min-w-0 max-w-[100px] md:max-w-none" style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2212%22 height=%2212%22 viewBox=%2224 24%22 fill=%22none%22 stroke=%22%236b7280%22 stroke-width=%222%22%3E%3Cpath d=%22M6 9l6 6 6-6%22/%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 8px center; padding-right: 24px;">
                    <option value="">No Persona</option>
                    <?php foreach ($personas as $p): ?>
                    <option value="<?= $p['id'] ?>" data-name="<?= htmlspecialchars($p['name']) ?>"><?= htmlspecialchars($p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if ($voiceEnabled): ?>
                <div class="w-px h-4 bg-gray-300 hidden md:block"></div>
                <button type="button" id="voiceBtn" class="text-gray-400 hover:text-blue-600 p-1 rounded transition" title="Voice Input" onclick="toggleVoice()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>
                </button>
                <?php endif; ?>
            </div>

            <form id="chatForm">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <textarea id="chatInput" rows="1" class="w-full max-h-36 md:max-h-48 p-2.5 md:p-4 bg-transparent border-none focus:ring-0 focus:outline-none outline-none resize-none text-sm md:text-base text-gray-800 placeholder-gray-400" placeholder="Message AI..." required></textarea>
                <div class="flex justify-between items-center px-2.5 md:px-4 py-1.5 md:py-3 bg-white">
                    <span class="hidden md:flex items-center text-xs text-gray-400">
                        <kbd class="px-1.5 py-0.5 bg-gray-100 rounded text-gray-500 font-mono text-[10px] mr-1">Enter</kbd> to send
                    </span>
                    <span class="flex md:hidden text-[10px] text-gray-400">Enter to send</span>
                    <button type="submit" id="sendBtn" class="bg-blue-600 hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white rounded-lg p-1.5 md:p-2.5 transition shadow-sm">
                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </div>
            </form>
        </div>
        <div class="text-center mt-1.5 md:mt-3 text-[10px] md:text-xs text-gray-400">AI can make mistakes. Verify important information.</div>
    </div>
</div>

<template id="userMsgTmpl">
    <div class="group flex justify-end mb-3 md:mb-6 px-1.5 md:px-4">
        <div class="relative max-w-[92%] md:max-w-[75%]">
            <div class="bg-blue-600 text-white rounded-2xl rounded-br-md px-3 md:px-5 py-2 md:py-3 shadow-sm">
                <p class="text-sm leading-relaxed whitespace-pre-wrap break-words"></p>
            </div>
            <div class="flex space-x-1 absolute -bottom-1 right-0 opacity-0 group-hover:opacity-100 hover:opacity-100 focus-within:opacity-100 transition-opacity msg-actions-mobile">
                <button title="Copy" class="bg-blue-700 hover:bg-blue-800 text-white rounded-full p-1.5 shadow" onclick="copyMsg(this)">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                </button>
                <button title="Edit" class="bg-blue-700 hover:bg-blue-800 text-white rounded-full p-1.5 shadow" onclick="editMsg(this)">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </button>
            </div>
        </div>
    </div>
</template>

<template id="assistantMsgTmpl">
    <div class="group flex justify-start mb-3 md:mb-6 px-1.5 md:px-4">
        <div class="flex space-x-1.5 md:space-x-3 w-full md:max-w-[80%]">
            <div class="w-6 h-6 md:w-8 md:h-8 bg-gradient-to-br from-purple-500 to-blue-600 rounded-lg flex items-center justify-center shrink-0 mt-1">
                <svg class="w-3 h-3 md:w-4 md:h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <div class="relative flex-1 min-w-0">
                <div class="bg-gray-100 rounded-2xl rounded-bl-md px-3 md:px-5 py-2 md:py-3 overflow-hidden">
                    <div class="text-sm leading-relaxed text-gray-800 markdown-body"></div>
                </div>
                <div class="flex space-x-1 absolute -bottom-1 left-2 opacity-0 group-hover:opacity-100 hover:opacity-100 focus-within:opacity-100 transition-opacity msg-actions-mobile">
                    <button title="Copy" class="bg-gray-600 hover:bg-gray-700 text-white rounded-full p-1.5 shadow" onclick="copyMsg(this)">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    </button>
                    <?php if ($voiceEnabled): ?>
                    <button title="Read aloud" class="bg-gray-600 hover:bg-gray-700 text-white rounded-full p-1.5 shadow" onclick="speakText(this.closest('.group').querySelector('.markdown-body').textContent)">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path></svg>
                    </button>
                    <?php endif; ?>
                    <button title="Regenerate" class="bg-gray-600 hover:bg-amber-600 text-white rounded-full p-1.5 shadow" onclick="regenerateMsg(this)">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<template id="typingTmpl">
    <div class="flex justify-start mb-3 md:mb-6 px-1.5 md:px-4">
        <div class="flex space-x-1.5 md:space-x-3 max-w-[92%] md:max-w-[75%]">
            <div class="w-6 h-6 md:w-8 md:h-8 bg-gradient-to-br from-purple-500 to-blue-600 rounded-lg flex items-center justify-center shrink-0 mt-1">
                <svg class="w-3 h-3 md:w-4 md:h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <div class="bg-gray-100 rounded-2xl rounded-bl-md px-3 md:px-5 py-2.5 md:py-4 flex items-center space-x-1 md:space-x-1.5">
                <span class="w-1.5 h-1.5 md:w-2 md:h-2 bg-gray-400 rounded-full animate-bounce"></span>
                <span class="w-1.5 h-1.5 md:w-2 md:h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay:0.1s"></span>
                <span class="w-1.5 h-1.5 md:w-2 md:h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay:0.2s"></span>
            </div>
        </div>
    </div>
</template>

<script src="/assets/js/pending.js"></script>
<script>
var chatHistory = [];
var currentFile = null;
var activeModelId = 0;
var activeModelName = '';
var activeProviderName = '';
var activePersonaId = 0;
var isSending = false;
var wastedTokens = 0;

function showError(msg) {
    var t = document.getElementById('errorToast');
    document.getElementById('errorText').textContent = msg;
    t.classList.remove('hidden');
    setTimeout(function() { t.style.opacity = '0'; t.style.transition = 'opacity 0.5s'; setTimeout(function() { t.classList.add('hidden'); t.style.opacity = ''; }, 500); }, 4000);
}

function copyMsg(btn) {
    var bubble = btn.closest('.group').querySelector('.markdown-body') || btn.closest('.group').querySelector('p');
    var text = bubble.textContent;
    navigator.clipboard.writeText(text).then(function() {
        btn.classList.add('bg-green-500');
        var svg = btn.querySelector('svg');
        var orig = svg.innerHTML;
        svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>';
        setTimeout(function() { btn.classList.remove('bg-green-500'); svg.innerHTML = orig; }, 1500);
    }).catch(function() { showError('Copy failed'); });
}

function copyCodeBlock(btn, codeId) {
    var codeEl = document.getElementById(codeId);
    if (!codeEl) return;
    var text = codeEl.textContent;
    navigator.clipboard.writeText(text).then(function() {
        btn.classList.add('copied');
        var origHtml = btn.innerHTML;
        btn.innerHTML = '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"></path></svg> Copied!';
        setTimeout(function() { btn.classList.remove('copied'); btn.innerHTML = origHtml; }, 2000);
    }).catch(function() { showError('Copy failed'); });
}

function getMsgIndex(bubbleEl) {
    var container = document.getElementById('chatContainer');
    var msgs = container.querySelectorAll('.group');
    for (var i = 0; i < msgs.length; i++) { if (msgs[i].contains(bubbleEl)) return i; }
    return -1;
}

function editMsg(btn) {
    var bubble = btn.closest('.group').querySelector('p');
    var origText = bubble.textContent;
    var idx = getMsgIndex(bubble);
    if (idx < 0) return;

    bubble.contentEditable = 'true';
    bubble.focus();
    bubble.classList.add('ring-2', 'ring-yellow-400', 'rounded', 'px-2');

    function saveEdit() {
        bubble.contentEditable = 'false';
        bubble.classList.remove('ring-2', 'ring-yellow-400', 'rounded', 'px-2');
        var newText = bubble.textContent.trim();
        if (!newText || newText === origText) return;

        chatHistory[idx].content = newText;
        chatHistory.splice(idx + 1);
        removeMessagesAfter(idx);
        resendFrom(idx);
    }

    bubble.addEventListener('keydown', function handler(e) {
        if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); bubble.removeEventListener('keydown', handler); saveEdit(); }
    });
    bubble.addEventListener('blur', function handler() { bubble.removeEventListener('blur', handler); saveEdit(); }, {once: true});
}

function removeMessagesAfter(idx) {
    var container = document.getElementById('chatContainer');
    var msgs = container.querySelectorAll('.group');
    for (var i = msgs.length - 1; i > idx; i--) { msgs[i].remove(); }
}

function regenerateMsg(btn) {
    if (isSending) return;
    var group = btn.closest('.group');
    var bubble = group.querySelector('.markdown-body');
    var idx = getMsgIndex(bubble);
    if (idx < 0 || idx >= chatHistory.length - 1) return;

    var oldMsg = chatHistory[chatHistory.length - 1];
    var oldTotal = oldMsg.totalTokens || 0;
    wastedTokens += oldTotal;
    chatHistory.pop();

    var bgEl = group.querySelector('.bg-gray-100');
    if (bgEl) bgEl.classList.add('regenerate-fade-out');

    setTimeout(function() {
        if (bgEl) {
            bgEl.classList.remove('regenerate-fade-out');
            bgEl.innerHTML = '<div class="shimmer-line long"></div><div class="shimmer-line medium"></div><div class="shimmer-line short"></div><div class="flex items-center space-x-2 mt-2"><svg class="w-4 h-4 text-blue-500 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span class="text-xs text-blue-500 font-semibold">Regenerating...</span></div>';
        }

        var actionBtns = group.querySelectorAll('.msg-actions-mobile, [title="Copy"], [title="Regenerate"], [title="Read aloud"]');
        for (var i = 0; i < actionBtns.length; i++) { actionBtns[i].style.display = 'none'; }

        resendFrom(chatHistory.length - 1, group, bgEl);
        document.getElementById('chatInput').focus();
    }, 400);
}

function resendFrom(idx, replaceGroup, replaceBg) {
    var modelSel = document.getElementById('modelSelect');
    var sendBtn = document.getElementById('sendBtn');
    if (!modelSel.value) return;

    var editedMsg = chatHistory[idx];
    var wastedBefore = wastedTokens;
    if (!replaceGroup) addTyping();
    sendBtn.disabled = true;
    isSending = true;
    setPending({
        csrfToken: document.querySelector('input[name="csrf_token"]').value,
        modelId: activeModelId, message: editedMsg.content,
        history: chatHistory.slice(0, idx).filter(function(m) { return m.role !== 'system'; }),
        personaId: activePersonaId, conversationFile: currentFile
    });

    var formData = new FormData();
    formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
    formData.append('model_id', activeModelId);
    formData.append('message', editedMsg.content);
    formData.append('history', JSON.stringify(chatHistory.slice(0, idx).filter(function(m) { return m.role !== 'system'; })));
    if (activePersonaId) formData.append('persona_id', activePersonaId);

    fetch('/chat/send', {method: 'POST', body: formData})
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (!replaceGroup) removeTyping();
            sendBtn.disabled = false; isSending = false; clearPending();
            if (data.success) {
                if (replaceGroup && replaceBg) {
                    var mdBody = document.createElement('div');
                    mdBody.className = 'text-sm leading-relaxed text-gray-800 markdown-body';
                    mdBody.innerHTML = formatContent(data.reply);

                    replaceBg.innerHTML = '';
                    replaceBg.classList.add('regenerate-fade-in');
                    replaceBg.appendChild(mdBody);

                    if (data.images && data.images.length > 0) {
                        for (var i = 0; i < data.images.length; i++) {
                            var img = document.createElement('img');
                            img.src = data.images[i]; img.className = 'rounded-lg max-w-full my-2 shadow';
                            img.loading = 'lazy'; img.style.maxHeight = '400px';
                            mdBody.appendChild(img);
                        }
                    }
                    if (data.promptTokens || data.completionTokens || wastedBefore) {
                        var badge = document.createElement('div');
                        badge.className = 'text-[10px] text-gray-400 mt-2 border-t border-gray-200 pt-2 flex flex-wrap items-center gap-x-2 gap-y-0.5';
                        var html = '<span title="Sent tokens">&#8599; ' + (data.promptTokens || 0).toLocaleString() + '</span><span class="hidden md:inline">&middot;</span><span title="Received tokens">&#8601; ' + (data.completionTokens || 0).toLocaleString() + '</span>';
                        if (data.totalTokens > 0) html += '<span class="hidden md:inline">&middot;</span><span>&Sigma; ' + (data.totalTokens || 0).toLocaleString() + '</span>';
                        if (wastedBefore > 0) html += '<span>&middot;</span><span class="text-amber-500" title="Tokens wasted from discarded responses">&#9888; +' + wastedBefore.toLocaleString() + ' discarded</span>';
                        badge.innerHTML = html;
                        replaceBg.appendChild(badge);
                    }

                    var actionBtns = replaceGroup.querySelectorAll('[style*="display: none"]');
                    for (var i = 0; i < actionBtns.length; i++) { actionBtns[i].style.display = ''; }

                    setTimeout(function() { replaceBg.classList.remove('regenerate-fade-in'); }, 600);
                } else {
                    addMessage('assistant', data.reply, data.promptTokens, data.completionTokens, data.totalTokens, data.images || [], wastedBefore);
                }
                chatHistory.push({role: 'assistant', content: data.reply, images: data.images || [], promptTokens: data.promptTokens, completionTokens: data.completionTokens, totalTokens: data.totalTokens, time: new Date().toISOString()});
                wastedTokens = 0;
                saveToFile();
            } else { showError(data.message); }
        })
        .catch(function() {
            if (!replaceGroup) removeTyping();
            sendBtn.disabled = false; isSending = false; clearPending(); showError('Network error.');
        });
}

function formatContent(text) {
    var html = text;
    html = html.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    html = html.replace(/```(\w*)\n([\s\S]*?)```/g, function(m, lang, code) {
        var langLabel = lang || 'code';
        var codeId = 'code_' + Math.random().toString(36).substr(2, 8);
        return '<pre class="bg-gray-800 rounded-lg my-3"><div class="code-header"><span>' + langLabel + '</span><button class="copy-code-btn" onclick="copyCodeBlock(this,\'' + codeId + '\')"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg> Copy</button></div><code id="' + codeId + '" class="text-green-400">' + code.trim() + '</code></pre>';
    });
    html = html.replace(/`([^`]+)`/g, '<code class="bg-gray-200 text-red-600 px-1.5 py-0.5 rounded text-xs font-mono break-all">$1</code>');
    html = html.replace(/^### (.+)$/gm, '<h4 class="font-bold text-gray-800 mt-3 mb-1">$1</h4>');
    html = html.replace(/^## (.+)$/gm, '<h3 class="font-bold text-gray-800 mt-3 mb-1 text-base">$1</h3>');
    html = html.replace(/^# (.+)$/gm, '<h2 class="font-bold text-gray-800 mt-4 mb-2 text-lg">$1</h2>');
    html = html.replace(/\*\*(.+?)\*\*/g, '<strong class="font-bold">$1</strong>');
    html = html.replace(/\*(.+?)\*/g, '<em>$1</em>');

    var lines = html.split('\n');
    var result = [];
    var inList = false, inOl = false;

    for (var i = 0; i < lines.length; i++) {
        var line = lines[i];
        var ulMatch = line.match(/^[\-\*] (.+)/);
        var olMatch = line.match(/^\d+\. (.+)/);
        if (ulMatch) {
            if (inOl) { result.push('</ol>'); inOl = false; }
            if (!inList) { result.push('<ul class="list-disc pl-5 my-2 space-y-1">'); inList = true; }
            result.push('<li class="text-sm">' + ulMatch[1] + '</li>');
        } else if (olMatch) {
            if (inList) { result.push('</ul>'); inList = false; }
            if (!inOl) { result.push('<ol class="list-decimal pl-5 my-2 space-y-1">'); inOl = true; }
            result.push('<li class="text-sm">' + olMatch[1] + '</li>');
        } else {
            if (inList) { result.push('</ul>'); inList = false; }
            if (inOl) { result.push('</ol>'); inOl = false; }
            result.push(line.trim() === '' ? '<br>' : line);
        }
    }
    if (inList) result.push('</ul>');
    if (inOl) result.push('</ol>');
    html = result.join('\n').replace(/\n/g, '<br>').replace(/<br><\/?h[234]>/gi, function(m) { return m.replace('<br>', ''); }).replace(/<br><\/?[uo]l/gi, function(m) { return m.replace('<br>', ''); }).replace(/<br><\/?pre/gi, function(m) { return m.replace('<br>', ''); }).replace(/<br><br>/g, '<br>');
    return html;
}

function addMessage(role, content, promptTok, complTok, totalTok, images, wastedTok) {
    document.getElementById('emptyState').classList.add('hidden');
    var tmpl = role === 'user' ? document.getElementById('userMsgTmpl') : document.getElementById('assistantMsgTmpl');
    var clone = tmpl.content.cloneNode(true);
    if (role === 'user') {
        clone.querySelector('p').textContent = content;
    } else {
        clone.querySelector('.markdown-body').innerHTML = formatContent(content);
        if (images && images.length > 0) {
            for (var i = 0; i < images.length; i++) {
                var img = document.createElement('img');
                img.src = images[i]; img.className = 'rounded-lg max-w-full my-2 shadow';
                img.loading = 'lazy'; img.style.maxHeight = '400px';
                clone.querySelector('.markdown-body').appendChild(img);
            }
        }
        if (promptTok || complTok || wastedTok) {
            var badge = document.createElement('div');
            badge.className = 'text-[10px] text-gray-400 mt-2 border-t border-gray-200 pt-2 flex flex-wrap items-center gap-x-2 gap-y-0.5';
            var html = '<span title="Sent tokens">&#8599; ' + (promptTok || 0).toLocaleString() + '</span><span class="hidden md:inline">&middot;</span><span title="Received tokens">&#8601; ' + (complTok || 0).toLocaleString() + '</span>';
            if (totalTok > 0) html += '<span class="hidden md:inline">&middot;</span><span>&Sigma; ' + (totalTok || 0).toLocaleString() + '</span>';
            if (wastedTok > 0) html += '<span>&middot;</span><span class="text-amber-500" title="Tokens wasted from discarded responses">&#9888; +' + wastedTok.toLocaleString() + ' discarded</span>';
            badge.innerHTML = html;
            clone.querySelector('.bg-gray-100').appendChild(badge);
        }
    }
    document.getElementById('chatContainer').appendChild(clone);
    scrollToBottom();
}

function addTyping() {
    var tmpl = document.getElementById('typingTmpl');
    var clone = tmpl.content.cloneNode(true);
    clone.firstElementChild.id = 'typingIndicator';
    document.getElementById('chatContainer').appendChild(clone);
    scrollToBottom();
}

function removeTyping() {
    var el = document.getElementById('typingIndicator');
    if (el) el.remove();
}

function scrollToBottom() {
    var container = document.getElementById('chatContainer');
    setTimeout(function() { container.scrollTop = container.scrollHeight; }, 50);
}

function clearChat() {
    var container = document.getElementById('chatContainer');
    var nodes = container.children;
    for (var i = nodes.length - 1; i >= 0; i--) {
        if (!nodes[i].id || (nodes[i].id !== 'emptyState' && nodes[i].id !== 'typingIndicator')) nodes[i].remove();
    }
    document.getElementById('emptyState').classList.remove('hidden');
    chatHistory.length = 0;
    currentFile = null;
    isSending = false;
    wastedTokens = 0;
    clearPending();
}

async function saveToFile() {
    if (chatHistory.length === 0) return;
    try {
        var handle = await getDirHandle();
        if (!handle) return;

        var title = '';
        for (var i = 0; i < chatHistory.length; i++) {
            if (chatHistory[i].role === 'user') { title = chatHistory[i].content; break; }
        }
        title = title ? (title.length > 40 ? title.substring(0, 37) + '...' : title) : 'Chat ' + Date.now();

        var convo = {
            title: title,
            modelId: activeModelId,
            modelName: activeModelName,
            providerName: activeProviderName,
            personaId: activePersonaId,
            updatedAt: new Date().toISOString(),
            messages: chatHistory.slice()
        };

        if (!currentFile) {
            var ts = Date.now();
            var rnd = Math.random().toString(36).substring(2, 6);
            currentFile = 'chat_' + ts + '_' + rnd + '.json';
        }

        var fileHandle = await handle.getFileHandle(currentFile, {create: true});
        var writable = await fileHandle.createWritable();
        await writable.write(JSON.stringify(convo, null, 2));
        await writable.close();

        if (window.renderRecentChats) window.renderRecentChats();
    } catch(e) {
        console.error('Save failed:', e);
    }
}

async function loadConversation(filename) {
    try {
        var handle = await getDirHandle();
        if (!handle) return;
        var fileHandle = await handle.getFileHandle(filename);
        var file = await fileHandle.getFile();
        var text = await file.text();
        var convo = JSON.parse(text);

        clearChat();
        currentFile = filename;
        activeModelId = convo.modelId;
        activeModelName = convo.modelName || '';
        activeProviderName = convo.providerName || '';
        activePersonaId = convo.personaId || 0;

        document.getElementById('modelSelect').value = convo.modelId;
        if (convo.personaId) document.getElementById('personaSelect').value = convo.personaId;

        for (var i = 0; i < convo.messages.length; i++) {
            var m = convo.messages[i];
            chatHistory.push(m);
            addMessage(m.role, m.content, m.promptTokens || 0, m.completionTokens || 0, m.totalTokens || 0, m.images || []);
        }
    } catch(e) {
        showError('Failed to load conversation: ' + e.message);
    }
}

document.getElementById('chatForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var modelSel = document.getElementById('modelSelect');
    var personaSel = document.getElementById('personaSelect');
    var input = document.getElementById('chatInput');
    var sendBtn = document.getElementById('sendBtn');
    var message = input.value.trim();

    if (!modelSel.value) { showError('Please select an AI model first'); return; }
    if (!message) return;

    var opt = modelSel.selectedOptions[0];
    activeModelId = parseInt(modelSel.value);
    activeModelName = opt.getAttribute('data-name') || '';
    activeProviderName = opt.getAttribute('data-provider') || '';
    activePersonaId = personaSel.value ? parseInt(personaSel.value) : 0;

    addMessage('user', message);
    chatHistory.push({role: 'user', content: message, time: new Date().toISOString()});
    isSending = true;

    setPending({
        csrfToken: document.querySelector('input[name="csrf_token"]').value,
        modelId: activeModelId,
        message: message,
        history: chatHistory.filter(function(m) { return m.role !== 'system'; }).slice(0, -1),
        personaId: activePersonaId,
        conversationFile: currentFile
    });

    input.value = '';
    input.style.height = 'auto';
    input.focus();

    addTyping();
    sendBtn.disabled = true;

    var formData = new FormData();
    formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
    formData.append('model_id', activeModelId);
    formData.append('message', message);
    formData.append('history', JSON.stringify(chatHistory.filter(function(m) { return m.role !== 'system'; })));
    if (activePersonaId) formData.append('persona_id', activePersonaId);

    fetch('/chat/send', {method: 'POST', body: formData})
        .then(function(r) { return r.json(); })
        .then(function(data) {
            removeTyping();
            sendBtn.disabled = false;
            isSending = false;
            clearPending();
            if (data.success) {
                addMessage('assistant', data.reply, data.promptTokens, data.completionTokens, data.totalTokens, data.images || [], wastedTokens);
                chatHistory.push({
                    role: 'assistant', content: data.reply, images: data.images || [],
                    promptTokens: data.promptTokens, completionTokens: data.completionTokens,
                    totalTokens: data.totalTokens, time: new Date().toISOString()
                });
                wastedTokens = 0;
                saveToFile();
            } else {
                showError(data.message);
            }
        })
        .catch(function() {
            removeTyping();
            sendBtn.disabled = false;
            isSending = false;
            clearPending();
            showError('Network error.');
        });
});

var tx = document.getElementById('chatInput');
tx.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); document.getElementById('chatForm').dispatchEvent(new Event('submit')); }
});
tx.addEventListener('input', function() { this.style.height = 'auto'; this.style.height = this.scrollHeight + 'px'; if (this.value === '') this.style.height = 'auto'; });

document.getElementById('modelSelect').addEventListener('change', function() {
    if (chatHistory.length > 0) saveToFile();
});

document.getElementById('personaSelect').addEventListener('change', function() {
    var personaId = this.value ? parseInt(this.value) : 0;
    var personaName = this.selectedOptions[0] ? (this.selectedOptions[0].getAttribute('data-name') || '') : '';

    if (isSending) return;
    var modelSel = document.getElementById('modelSelect');
    if (!modelSel.value) { showError('Please select an AI model first'); return; }
    if (!personaId || !personaName) return;

    var greeting = 'I have selected the persona "' + personaName + '". Please adopt this persona and greet me as that character.';
    activePersonaId = personaId;

    addMessage('user', greeting);
    chatHistory.push({role: 'user', content: greeting, time: new Date().toISOString()});
    isSending = true;

    var sendBtn = document.getElementById('sendBtn');
    setPending({
        csrfToken: document.querySelector('input[name="csrf_token"]').value,
        modelId: parseInt(modelSel.value),
        message: greeting,
        history: chatHistory.filter(function(m) { return m.role !== 'system'; }).slice(0, -1),
        personaId: personaId,
        conversationFile: currentFile
    });

    addTyping();
    sendBtn.disabled = true;

    var formData = new FormData();
    formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
    formData.append('model_id', parseInt(modelSel.value));
    formData.append('message', greeting);
    formData.append('history', JSON.stringify(chatHistory.filter(function(m) { return m.role !== 'system'; }).slice(0, -1)));
    if (personaId) formData.append('persona_id', personaId);

    fetch('/chat/send', {method: 'POST', body: formData})
        .then(function(r) { return r.json(); })
        .then(function(data) {
            removeTyping(); sendBtn.disabled = false; isSending = false; clearPending();
            if (data.success) {
                addMessage('assistant', data.reply, data.promptTokens, data.completionTokens, data.totalTokens, data.images || [], 0);
                chatHistory.push({role: 'assistant', content: data.reply, images: data.images || [], promptTokens: data.promptTokens, completionTokens: data.completionTokens, totalTokens: data.totalTokens, time: new Date().toISOString()});
                saveToFile();
            } else { showError(data.message); }
        })
        .catch(function() { removeTyping(); sendBtn.disabled = false; isSending = false; clearPending(); showError('Network error.'); });
});

<?php if ($voiceEnabled): ?>
var recognition = null; var listening = false;
function toggleVoice() {
    if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) { showError('Voice input not supported in this browser'); return; }
    var SR = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!recognition) {
        recognition = new SR(); recognition.continuous = false; recognition.interimResults = false; recognition.lang = 'en-US';
        recognition.onresult = function(e) { document.getElementById('chatInput').value = e.results[0][0].transcript; document.getElementById('chatForm').dispatchEvent(new Event('submit')); };
        recognition.onerror = function(e) { showError('Voice error: ' + e.error); listening = false; updateVoiceBtn(); };
        recognition.onend = function() { listening = false; updateVoiceBtn(); };
    }
    if (listening) { recognition.stop(); } else { recognition.start(); listening = true; }
    updateVoiceBtn();
}
function updateVoiceBtn() {
    var btn = document.getElementById('voiceBtn');
    if (listening) { btn.classList.add('text-red-500'); } else { btn.classList.remove('text-red-500'); }
}
function speakText(text) {
    if (!('speechSynthesis' in window)) return;
    window.speechSynthesis.cancel();
    var u = new SpeechSynthesisUtterance(text); u.lang = 'en-US'; u.rate = 1;
    window.speechSynthesis.speak(u);
}
<?php endif; ?>
</script>

<?php renderUserFooter(); ?>