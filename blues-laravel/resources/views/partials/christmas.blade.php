{{-- ── TopVerifi Christmas theme (shared by public + dashboard layouts) ── --}}
<style>
.xmas-strip { background:linear-gradient(90deg,#166534,#15803d 50%,#166534); color:#fff !important; text-align:center; font-size:.85rem; font-weight:600; padding:.5rem 1rem; position:relative; z-index:60; box-shadow:inset 0 -2px 0 rgba(250,204,21,.45); }
.xmas-strip a { color:#fde68a !important; text-decoration:underline; text-underline-offset:3px; }
header.xmas-header { background:linear-gradient(90deg,#6d28d9,#9d2a9e,#d0283a) !important; border-bottom-color:transparent !important; }
header.xmas-header .nav-link, header.xmas-header span.font-bold, header.xmas-header h1, header.xmas-header .text-white { color:#fff !important; }
header.xmas-header .text-brand { color:#fde68a !important; }
header.xmas-header .text-slate-400, header.xmas-header .text-slate-300 { color:rgba(255,255,255,.85) !important; }
header.xmas-header .btn-primary { background:linear-gradient(180deg,#ef4444,#b91c1c) !important; border-radius:9999px; box-shadow:0 6px 16px rgba(0,0,0,.25); }
header.xmas-header .btn-outline { border-color:rgba(255,255,255,.5) !important; color:#fff !important; border-radius:9999px; }
header.xmas-header .theme-toggle, header.xmas-header button svg { color:#fff !important; }
body { background-image:radial-gradient(1100px 420px at 15% -5%,rgba(124,58,237,.22),transparent 60%),radial-gradient(900px 380px at 95% 0%,rgba(220,38,38,.18),transparent 60%); background-repeat:no-repeat; }
footer.xmas-footer { border-top:3px solid transparent !important; border-image:linear-gradient(90deg,#6d28d9,#c026d3,#dc2626,#16a34a) 1 !important; }
#dash-sidebar.xmas-sidebar > div:first-child { background:linear-gradient(90deg,#6d28d9,#b0287a,#d0283a); border-bottom-color:transparent !important; }
#dash-sidebar.xmas-sidebar > div:first-child span, #dash-sidebar.xmas-sidebar > div:first-child .text-brand { color:#fff !important; }
#dash-sidebar.xmas-sidebar > div:first-child .text-brand { color:#fde68a !important; }
#xmas-snow { position:fixed; inset:0; pointer-events:none; z-index:45; overflow:hidden; }
#xmas-snow i { position:absolute; top:-20px; color:#fff; opacity:.75; font-style:normal; text-shadow:0 0 4px rgba(124,58,237,.5); animation:xmas-snowfall linear infinite; }
[data-theme="light"] #xmas-snow i { color:#c4b5fd; }
@keyframes xmas-snowfall { to { transform:translateY(110vh) rotate(360deg); } }
@media (prefers-reduced-motion: reduce) { #xmas-snow { display:none; } }
</style>
<div id="xmas-snow" aria-hidden="true"></div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('header').forEach(function (h) { if (!h.closest('main')) h.classList.add('xmas-header'); });
    document.querySelectorAll('footer').forEach(function (f) { f.classList.add('xmas-footer'); });
    var sb = document.getElementById('dash-sidebar'); if (sb) sb.classList.add('xmas-sidebar');
    var snow = document.getElementById('xmas-snow');
    if (!snow || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var count = window.innerWidth < 640 ? 14 : 26;
    for (var i = 0; i < count; i++) {
        var f = document.createElement('i');
        f.textContent = '❄';
        f.style.left = (Math.random() * 100) + '%';
        f.style.fontSize = (8 + Math.random() * 12) + 'px';
        f.style.animationDuration = (10 + Math.random() * 12) + 's';
        f.style.animationDelay = (-Math.random() * 20) + 's';
        snow.appendChild(f);
    }
});
</script>
