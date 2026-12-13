if (!window.ResizeObserver || !window.MutationObserver) return;

function start() {
    const seen = new WeakSet();
    const wrapped = new WeakSet();
    const sizes = new ResizeObserver(entries => {
        for (const {target, contentRect} of entries) {
            if (!contentRect.height || !contentRect.width) continue;
            requestAnimationFrame(() => {
                if (target.isConnected && target.env && target.env.editor) {
                    const editor = target.env.editor;
                    if (forceWrap) {
                        const session = editor.getSession();
                        if (!wrapped.has(session)) {
                            wrapped.add(session);
                            session.setUseWrapMode(true);
                        }
                    }
                    editor.resize(true);
                }
            });
        }
    });

    function attach(el) {
        if (seen.has(el) || el.closest('.x-window, .x-menu')) return;
        seen.add(el);
        el.classList.add('av-fit');
        sizes.observe(el);
    }

    function scan(root) {
        if (root.matches(selector)) attach(root);
        root.querySelectorAll(selector).forEach(attach);
    }

    const changes = new MutationObserver(records => {
        for (const record of records) {
            // Ace updates its internal lines on every keystroke.
            if (record.target.closest('.av-fit')) continue;
            const editor = record.target.closest(selector);
            if (editor) { attach(editor); continue; }
            for (const node of record.addedNodes) {
                if (node.nodeType === 1) scan(node);
            }
        }
    });
    changes.observe(document.body, {childList:true, subtree:true});
    scan(document.body);
}
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start, {once:true});
} else start();
