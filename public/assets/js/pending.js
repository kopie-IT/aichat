var PENDING_KEY = 'aichat_pending';
function getPending() { try { return JSON.parse(localStorage.getItem(PENDING_KEY)); } catch(e) { return null; } }
function setPending(data) { localStorage.setItem(PENDING_KEY, JSON.stringify(data)); }
function clearPending() { localStorage.removeItem(PENDING_KEY); if (window.renderRecentChats) window.renderRecentChats(); }