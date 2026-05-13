function ajaxNavigate(url, title) {
    if (url.indexOf('/chat') === 0 || url.indexOf('/admin') === 0 || url === '/setup' || url === '/auth/logout') {
        window.location.href = url;
        return;
    }
    showLoader();
    $.get(url, function(html) {
        var doc = new DOMParser().parseFromString(html, 'text/html');
        var content = doc.getElementById('main-content');
        var h2 = doc.querySelector('header h2');
        if (content) {
            $('#main-content').html(content.innerHTML).hide().fadeIn(200);
            var scripts = $('#main-content script').detach();
            scripts.each(function() { if (this.src) { $.getScript(this.src); } else { try { eval(this.textContent); } catch(e) {} } });
        }
        if (h2) $('header h2').text(h2.textContent);
        history.pushState({url: url, title: title || doc.title}, title || doc.title, url);
        highlightSidebarLink(url);
        hideLoader();
    }).fail(function() { hideLoader(); window.location.href = url; });
}

function highlightSidebarLink(url) {
    var links = document.querySelectorAll('a[data-nav-link]');
    for (var i = 0; i < links.length; i++) {
        var href = links[i].getAttribute('href');
        links[i].classList.remove('bg-gray-800', 'bg-blue-600', 'border-l-4', 'border-blue-500');
        if (href === url || (href !== '/' && url.indexOf(href) === 0)) {
            var isAdmin = href === '/admin';
            links[i].classList.add(isAdmin ? 'bg-blue-600' : 'bg-gray-800', 'border-l-4', 'border-blue-500');
        }
    }
}

function showLoader() { $('#loadingModal').removeClass('hidden').find('div').removeClass('scale-95').addClass('scale-100'); }
function hideLoader() { $('#loadingModal').addClass('hidden'); }

function toggleSidebar() {
    var s = document.getElementById('sidebar'); var b = document.getElementById('sidebarBackdrop');
    if (!s) return;
    s.classList.toggle('open'); if (b) b.classList.toggle('show');
}
function mobileCloseSidebar() { if (window.innerWidth < 768) toggleSidebar(); }
if (typeof jQuery !== 'undefined') {
    $(document).ajaxStart(function() { showLoader(); }).ajaxStop(function() { hideLoader(); });
    $(document).ready(function() { $('#main-content').hide().fadeIn(400); highlightSidebarLink(window.location.pathname); });
    window.addEventListener('popstate', function(e) { if (e.state && e.state.url) ajaxNavigate(e.state.url, e.state.title); });
}