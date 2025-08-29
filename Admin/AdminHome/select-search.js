// Load Select2 library dynamically if not already loaded
function loadSelect2(callback) {
    if (!window.jQuery || !jQuery.fn.select2) {
        if (!window.jQuery) {
            var script = document.createElement('script');
            script.src = 'https://code.jquery.com/jquery-3.6.0.min.js';
            script.onload = function() {
                loadSelect2Library(callback);
            };
            document.head.appendChild(script);
        } else {
            loadSelect2Library(callback);
        }
    } else {
        callback();
    }
}

function loadSelect2Library(callback) {
    var link = document.createElement('link');
    link.href = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css';
    link.rel = 'stylesheet';
    document.head.appendChild(link);
    
    var script = document.createElement('script');
    script.src = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
    script.onload = callback;
    document.head.appendChild(script);
}

// Add our custom CSS through JavaScript
function addCustomSelect2CSS() {
    var style = document.createElement('style');
    style.type = 'text/css';
    style.innerHTML = `
        /* Custom styles for select2 elements */
        .select2-container--default .select2-selection--single {
            border: 2px solid #D0D2D4 !important;
            height: 42px !important;
            padding: 10px 12px !important;
			margin-bottom:-5px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 24px !important;
        }
        /* Make sure the dropdown matches the input style */
        .select2-container--default .select2-dropdown {
            border: 2px solid #D0D2D4 !important;
        }
    `;
    document.head.appendChild(style);
}

// Initialize select2 on elements with class 'select-search'
function initSelectSearch() {
    document.querySelectorAll('select.select-search').forEach(function(select) {
        // Apply select2 with minimal configuration
        $(select).select2({
            minimumResultsForSearch: 1,
            width: '100%',
            dropdownParent: select.closest('.form-group'),
            templateResult: function(data) {
                // Preserve original styling of options
                var $result = $('<span>').text(data.text);
                return $result;
            }
        });
        
        // Ensure it doesn't break form-control styling
        $(select).on('select2:open', function() {
            document.querySelector('.select2-container--open .select2-search__field').focus();
        });
    });
}

// When DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    loadSelect2(function() {
        addCustomSelect2CSS();
        initSelectSearch();
    });
});

// Also initialize if script is loaded after DOM is ready
if (document.readyState === 'complete' || document.readyState === 'interactive') {
    loadSelect2(function() {
        addCustomSelect2CSS();
        initSelectSearch();
    });
}