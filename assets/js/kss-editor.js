(function () {
    function csrf() {
        var input = document.querySelector('input[name="_csrf"]');
        return input ? input.value : '';
    }

    function options(el) {
        return {
            target: el,
            license_key: 'gpl',
            language: 'pt_BR',
            language_url: 'https://cdn.jsdelivr.net/npm/tinymce-i18n@24.12.9/langs7/pt_BR.js',
            menubar: false,
            branding: false,
            promotion: false,
            statusbar: false,
            plugins: 'lists link image autoresize',
            toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link image | removeformat',
            block_formats: 'Parágrafo=p; Título=h3; Subtítulo=h4',
            min_height: parseInt(el.getAttribute('data-editor-height') || '260', 10),
            autoresize_bottom_margin: 16,
            relative_urls: false,
            remove_script_host: false,
            convert_urls: false,
            paste_data_images: true,
            automatic_uploads: true,
            images_file_types: 'jpg,jpeg,png,webp,gif',
            content_style: 'body { font-family: Manrope, sans-serif; font-size: 15px; color: #1e293b; } img { max-width: 100%; height: auto; border-radius: 12px; }',
            images_upload_handler: function (blobInfo) {
                return new Promise(function (resolve, reject) {
                    var xhr = new XMLHttpRequest();
                    xhr.open('POST', '/admin/midia');
                    xhr.onload = function () {
                        var json = {};
                        try { json = JSON.parse(xhr.responseText); } catch (e) {}
                        if (xhr.status < 200 || xhr.status >= 300 || !json.location) {
                            reject(json.error || 'Não foi possível enviar a foto.');
                            return;
                        }
                        resolve(json.location);
                    };
                    xhr.onerror = function () { reject('Falha de rede ao enviar a foto.'); };
                    var form = new FormData();
                    form.append('_csrf', csrf());
                    var name = blobInfo.filename() || 'foto.png';
                    if (!/\.(jpe?g|png|webp|gif)$/i.test(name)) name += '.png';
                    form.append('file', blobInfo.blob(), name);
                    xhr.send(form);
                });
            }
        };
    }

    function attach(el) {
        if (!el || !el.classList || !el.classList.contains('kss-editor')) return;
        if (el.closest('template') || el.getAttribute('data-kss-editor') === '1') return;
        if (typeof tinymce === 'undefined') return;

        var details = el.closest('details');
        if (details && !details.open) {
            if (el.getAttribute('data-kss-wait') === '1') return;
            el.setAttribute('data-kss-wait', '1');
            details.addEventListener('toggle', function () {
                if (details.open) attach(el);
            });
            return;
        }

        el.setAttribute('data-kss-editor', '1');
        tinymce.init(options(el));
    }

    function boot(root) {
        (root || document).querySelectorAll('textarea.kss-editor').forEach(attach);
    }

    window.kssAttachEditor = attach;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { boot(document); });
    } else {
        boot(document);
    }
})();
