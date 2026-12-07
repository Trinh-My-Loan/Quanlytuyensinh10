(function () {
    'use strict';
    function updateFragment() {
        var fragment;
        try { fragment = decodeURIComponent(window.location.hash.slice(1)); } catch (error) { return; }
        if (!fragment) return;
        var target = document.getElementById(fragment);
        if (target && target.dataset.secureAnchor) {
            history.replaceState(history.state, '', location.pathname + location.search + '#' + target.dataset.secureAnchor);
            target.scrollIntoView();
            return;
        }
        if (fragment.indexOf('ref_id_') === 0) {
            var anchors = document.querySelectorAll('[data-secure-anchor]');
            for (var i = 0; i < anchors.length; i++) {
                if (anchors[i].dataset.secureAnchor === fragment) { anchors[i].scrollIntoView(); return; }
            }
        } else if (/^[a-z][a-z0-9_-]*[-:][0-9]+$/i.test(fragment)) {
            // Old links can leave a fragment belonging to a different page.
            history.replaceState(history.state, '', location.pathname + location.search);
        }
    }
    window.addEventListener('hashchange', updateFragment);
    updateFragment();
})();
