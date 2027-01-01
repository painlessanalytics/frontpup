/**
 * FrontPup Clear Cache JS
 * 
 * Creates admin notices for FrontPup actions 
 * Button click ID: frontpup-clear-cache
 */

document.addEventListener("DOMContentLoaded", function(event) {
    if( document.querySelector('li#wp-admin-bar-frontpup-clear-cache .ab-item') ) {
        document.querySelector('li#wp-admin-bar-frontpup-clear-cache .ab-item').addEventListener('click', function(event) {
            // Handle the click event
            event.preventDefault(); // Prevent default link behavior

            const statusElementTop = document.getElementById('wp-admin-bar-frontpup-adminbar-menu');
            const loadingElement = statusElementTop ? statusElementTop.querySelector('.frontpup-wait') : null;
            if (statusElementTop) {
                statusElementTop.classList.remove('frontpup-success');
                statusElementTop.classList.remove('frontpup-error');
                statusElementTop.classList.add('frontpup-off');
                if (loadingElement) {
                    loadingElement.classList.remove('frontpup-wait-off');
                }
            }
            const statusElement = document.getElementById('wp-admin-bar-frontpup-clear-cache-status');
            if (statusElement) {
                const innerElement = statusElement.querySelector('.ab-item');
                if (innerElement) {
                    innerElement.textContent = frontpupClearCache.processing;
                }
            }

            frontpupRequestClearCache().then(result => {
                frontpupShowNotice(result.message, result.type);
            });
        });
    }
});

/**
 * Send the clear cache request. Used by the admin bar and the block editor menu.
 *
 * @return {Promise<{message: string, type: string}>} Always resolves, type is 'success' or 'error'
 */
function frontpupRequestClearCache() {
    const formData = new FormData();
    formData.append('action', 'frontpup_clear_cache_action');
    formData.append('nonce', frontpupClearCache.security_nonce);

    // Configuration options for the fetch request
    const options = {
        method: 'POST', // Specify the HTTP method
        body: formData // Use FormData as the request body
    };

    return fetch(frontpupClearCache.ajax_url, options)
        .then(response => {
            // Handle potential HTTP errors
            if (!response.ok) {
                throw new Error('Error: ' + response.status);
            }
            // Parse the response body as JSON
            return response.json();
        })
        .then(response => {
            // Handle the successful response data
            if( response && response.data && response.success !== undefined ) {
                return { message: response.data, type: response.success ? 'success' : 'error' };
            }
            return { message: 'Unexpected response format', type: 'error' };
        })
        .catch(error => {
            return { message: 'Error: ' + error.message, type: 'error' };
        });
}

function frontpupShowNotice(message, type = 'success') {
    const statusElementTop = document.getElementById('wp-admin-bar-frontpup-adminbar-menu');
    if (statusElementTop) {
        statusElementTop.classList.remove('frontpup-off');
        // Add class based on the type
        if (type === 'success') {
            statusElementTop.classList.remove('frontpup-error');
            statusElementTop.classList.add('frontpup-success');
        } else if (type === 'error') {
            statusElementTop.classList.remove('frontpup-success');
            statusElementTop.classList.add('frontpup-error');
        }
        const loadingElement = statusElementTop.querySelector('.frontpup-wait');
        if (loadingElement) {
            loadingElement.classList.add('frontpup-wait-off');
        }
    }
    const statusElement = document.getElementById('wp-admin-bar-frontpup-clear-cache-status');
    if (statusElement) {
        const innerElement = statusElement.querySelector('.ab-item');
        if (innerElement) {
            innerElement.textContent = message;
        }
    }
}

// eof