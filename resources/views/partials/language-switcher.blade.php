{{-- ═══ GOOGLE TRANSLATE ═══ --}}
{{-- Google's own widget UI can't be reliably restyled (part of it renders in a cross-origin
     iframe, and its internal class names are auto-generated/unstable), so it's kept invisible
     and only used as the translation engine. Our own dropdown drives it via the `googtrans`
     cookie, which Google's script reads at page-load time to decide what to auto-translate to
     — this avoids depending on its internal .goog-te-combo select, which isn't reliably present
     across versions. Switching language triggers a full reload since that's when Google applies it. --}}
<div id="google_translate_element"
     style="position:fixed;top:0;left:0;width:200px;height:40px;opacity:0;pointer-events:none;z-index:-1;overflow:hidden"></div>

<div class="lang-switcher-wrap">
    <select id="langSwitcher" onchange="__bwbeersSetLang(this.value)"
            style="background:rgba(10,10,20,0.92);border:1px solid rgba(255,255,255,0.12);border-radius:10px;
                   padding:7px 12px;color:rgba(255,255,255,0.75);font-size:12.5px;font-weight:600;
                   backdrop-filter:blur(16px);outline:none;cursor:pointer;appearance:none;-webkit-appearance:none">
        <option value="">🌐 Language</option>
        <option value="es">🇲🇽 Español (México)</option>
        <option value="fr">Français</option>
        <option value="pt">Português</option>
        <option value="de">Deutsch</option>
        <option value="it">Italiano</option>
        <option value="zh-CN">中文</option>
        <option value="ar">العربية</option>
        <option value="hi">हिन्दी</option>
        <option value="ru">Русский</option>
        <option value="ja">日本語</option>
        <option value="en">English</option>
    </select>
</div>

<style>
/* Hide Google Translate's top banner + the layout shift it causes */
.goog-te-banner-frame { display: none !important; }
body { top: 0 !important; }

.lang-switcher-wrap{position:fixed;bottom:16px;right:16px;z-index:1000}
@media(max-width:640px){
    /* clears the dashboard's mobile bottom nav bar (58px + safe-area), harmless on pages without one */
    .lang-switcher-wrap{bottom:calc(74px + env(safe-area-inset-bottom,0px))}
}
</style>

<script type="text/javascript">
/* ─── GOOGLE TRANSLATE via the googtrans cookie ─── */
(function () {
    var SUPPORTED = ['es', 'fr', 'pt', 'de', 'it', 'zh-CN', 'ar', 'hi', 'ru', 'ja'];

    function clearGoogTransCookie() {
        var expire = 'expires=Thu, 01 Jan 1970 00:00:00 UTC;';
        document.cookie = 'googtrans=; ' + expire + ' path=/;';
        document.cookie = 'googtrans=; ' + expire + ' path=/; domain=' + location.hostname + ';';
    }

    function setGoogTransCookie(lang) {
        clearGoogTransCookie();
        if (!lang) return;
        var value = '/en/' + lang;
        document.cookie = 'googtrans=' + value + '; path=/;';
        document.cookie = 'googtrans=' + value + '; path=/; domain=' + location.hostname + ';';
    }

    /* Manual selection from the dropdown: save it, sync the cookie, reload to apply */
    window.__bwbeersSetLang = function (lang) {
        localStorage.setItem('bwbeers_lang', lang);
        setGoogTransCookie(lang);
        location.reload();
    };

    /* Resolve the active language: a saved manual choice always wins, else auto-detect
       the visitor's browser language on their first visit. */
    var saved = localStorage.getItem('bwbeers_lang');
    var lang = saved;
    if (lang === null) {
        var browserLang = (navigator.language || 'en').split('-')[0];
        lang = SUPPORTED.find(function (l) { return l.split('-')[0] === browserLang; }) || '';
        localStorage.setItem('bwbeers_lang', lang);
    }

    /* Keep the cookie in sync on every load so Google's own init picks it up */
    setGoogTransCookie(lang);

    /* Keep <html lang> matching the actually-displayed language. Otherwise the browser
       itself (Chrome's built-in translate bar, independent of our widget) notices the
       mismatch and shows its own native "Translated to X" bar above the page — which we
       have no way to hide or move since it's browser chrome, not part of our DOM. */
    document.documentElement.setAttribute('lang', lang || 'en');

    document.addEventListener('DOMContentLoaded', function () {
        var select = document.getElementById('langSwitcher');
        if (select) select.value = lang;
    });

    /* Google sometimes re-applies the banner iframe / body offset via inline styles after our
       CSS has already loaded, which can out-rank a plain stylesheet rule. Actively strip both
       whenever the DOM changes so the banner can never sit on top of the nav bar. */
    function suppressBanner() {
        var frame = document.querySelector('iframe.goog-te-banner-frame');
        if (frame) frame.remove();
        if (document.body) document.body.style.setProperty('top', '0px', 'important');
    }
    suppressBanner();
    new MutationObserver(suppressBanner).observe(document.documentElement, {
        childList: true, subtree: true, attributes: true, attributeFilter: ['style', 'class']
    });
})();

function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'es,fr,pt,de,it,zh-CN,ar,hi,ru,ja',
        autoDisplay: false,
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
        multilanguagePage: true,
    }, 'google_translate_element');
}
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
