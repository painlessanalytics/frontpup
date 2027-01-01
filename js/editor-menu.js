/**
 * FrontPup Editor Menu JS
 *
 * Adds "Clear CloudFront Cache" to the options menu (three dots) of the post and
 * site editors. The request is sent by frontpupRequestClearCache() in admin-bar.js.
 */

(function(wp) {
    // wp.editor has PluginMoreMenuItem since WordPress 6.6. Before that each editor has its own, and
    // both can be loaded on the same page, so PHP tells us which one belongs to this screen.
    const source = [wp.editor, wp[frontpupEditorMenu.editor]].find(editor => editor && editor.PluginMoreMenuItem);
    if (!source) {
        return;
    }

    const processingId = 'frontpup-clear-cache-processing';
    const resultId = 'frontpup-clear-cache-result';
    let running = false;

    function clearCache() {
        if (running) {
            return;
        }
        running = true;

        // Separate notices: a snackbar that is updated keeps its first timer, so the
        // result of a slow request would disappear too soon.
        const notices = wp.data.dispatch('core/notices');
        notices.removeNotice(resultId);
        notices.createNotice('info', frontpupClearCache.processing, {
            id: processingId,
            type: 'snackbar',
        });

        frontpupRequestClearCache().then(result => {
            running = false;
            notices.removeNotice(processingId);
            notices.createNotice(result.type, result.message, {
                id: resultId,
                type: 'snackbar',
            });
        });
    }

    wp.plugins.registerPlugin('frontpup-clear-cache', {
        render: () => wp.element.createElement(
            source.PluginMoreMenuItem,
            { icon: 'cloud', onClick: clearCache },
            frontpupEditorMenu.label
        ),
    });
})(window.wp);

// eof
