<script>
(function () {
    if (window.assetaBulkPrint) {
        return;
    }

    function jsString(value) {
        return JSON.stringify(String(value))
            .replace(/</g, '\\u003c')
            .replace(/\u2028/g, '\\u2028')
            .replace(/\u2029/g, '\\u2029');
    }

    function htmlEscape(value) {
        return String(value).replace(/[&<>"']/g, function (character) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[character];
        });
    }

    function loadingPage(title, script) {
        return '<!doctype html><html lang="id"><head><meta charset="utf-8">'
            + '<meta name="viewport" content="width=device-width, initial-scale=1">'
            + '<title>Menyiapkan dokumen…</title>'
            + '<style>'
            + '*{box-sizing:border-box}'
            + 'body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#f8fafc;color:#0f172a;font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;padding:24px}'
            + '.card{width:100%;max-width:400px;border:1px solid #e2e8f0;border-radius:20px;background:#fff;padding:28px 24px;text-align:center;box-shadow:0 20px 45px -20px rgba(15,23,42,.25)}'
            + '.donut{width:56px;height:56px;margin:0 auto 18px;border-radius:9999px;border:5px solid #dbeafe;border-top-color:#1e3a8a;animation:spin .8s linear infinite}'
            + '@keyframes spin{to{transform:rotate(360deg)}}'
            + 'h1{font-size:15px;font-weight:700;margin:0;line-height:1.4}'
            + 'p{margin:8px 0 0;font-size:12px;line-height:1.6;color:#64748b}'
            + '.error{color:#b91c1c}'
            + '.done{animation:none;border-color:#10b981;border-top-color:#10b981}'
            + 'button{margin-top:18px;border:1px solid #cbd5e1;background:#fff;color:#334155;border-radius:12px;padding:8px 14px;font-size:12px;font-weight:600;cursor:pointer}'
            + '</style></head><body><main class="card">'
            + '<div id="donut" class="donut" role="status" aria-label="Memuat"></div>'
            + '<h1 id="title">' + htmlEscape(title) + '</h1>'
            + '<p id="hint">Dokumen sedang dirender. Mohon tunggu sebentar…</p>'
            + '<button id="close" type="button" onclick="window.close()">Tutup tab</button>'
            + '</main><script>'
            + 'var __startedAt=Date.now();'
            + 'setInterval(function(){'
            + 'var hint=document.getElementById("hint");'
            + 'if(hint&&!hint.classList.contains("error")&&hint.dataset.done!=="1"){'
            + 'var seconds=Math.floor((Date.now()-__startedAt)/1000);'
            + 'if(seconds>=1){hint.textContent="Dokumen sedang dirender ("+seconds+" detik)…";}'
            + '}'
            + '},1000);'
            + '<\/script><script>' + script + '<\/script></body></html>';
    }

    function notifyScript() {
        return 'function notifyOpener(){try{if(window.opener&&!window.opener.closed){window.opener.dispatchEvent(new CustomEvent("bulk-print-finished"));}}catch(e){}}';
    }

    window.assetaBulkPrint = function (form, mode) {
        var win = window.open('', '_blank');

        if (!win) {
            return false;
        }

        var title = form.dataset.printLabel || 'Menyiapkan dokumen…';
        var action = form.getAttribute('action') || window.location.href;
        var filename = form.dataset.filename || 'dokumen.pdf';
        var formData = new FormData(form);
        var script;

        if (mode === 'label') {
            var params = [];
            formData.forEach(function (value, key) {
                params.push([key, value]);
            });

            script = notifyScript() + ';'
                + '(function(){'
                + 'window.addEventListener("pagehide", notifyOpener);'
                + 'var pairs=' + jsString(JSON.stringify(params)) + ';'
                + 'var form=document.createElement("form");'
                + 'form.method="POST";form.action=' + jsString(action) + ';form.style.display="none";'
                + 'pairs.forEach(function(pair){var input=document.createElement("input");input.type="hidden";input.name=pair[0];input.value=pair[1];form.appendChild(input);});'
                + 'document.body.appendChild(form);'
                + 'form.submit();'
                + '})();';
        } else {
            var bodyParts = [];
            formData.forEach(function (value, key) {
                bodyParts.push(encodeURIComponent(key) + '=' + encodeURIComponent(value));
            });

            script = notifyScript() + ';'
                + '(function(){'
                + 'var action=' + jsString(action) + ';'
                + 'var body=' + jsString(bodyParts.join('&')) + ';'
                + 'var filename=' + jsString(filename) + ';'
                + 'var controller=(typeof AbortController!=="undefined")?new AbortController():null;'
                + 'var timeoutId=null;'
                + 'if(controller){timeoutId=setTimeout(function(){controller.abort();},180000);}'
                + 'function clearTimeoutGuard(){if(timeoutId){clearTimeout(timeoutId);timeoutId=null;}}'
                + 'var options={method:"POST",headers:{"Content-Type":"application/x-www-form-urlencoded;charset=UTF-8","X-Requested-With":"XMLHttpRequest"},body:body,credentials:"same-origin"};'
                + 'if(controller){options.signal=controller.signal;}'
                + 'fetch(action,options)'
                + '.then(function(response){'
                + 'clearTimeoutGuard();'
                + 'var type=response.headers.get("content-type")||"";'
                + 'if(!response.ok){return response.text().then(function(text){var message=type.indexOf("text/plain")===0?text.trim():"Gagal membuat dokumen (kode "+response.status+").";throw new Error(message);});}'
                + 'var disposition=response.headers.get("content-disposition")||"";'
                + 'var match=/filename="?([^";]+)"?/i.exec(disposition);'
                + 'if(match&&match[1]){filename=match[1];}'
                + 'return response.blob().then(function(blob){'
                + 'var url=URL.createObjectURL(blob);'
                + 'var link=document.createElement("a");link.href=url;link.download=filename;document.body.appendChild(link);link.click();link.remove();'
                + 'setTimeout(function(){URL.revokeObjectURL(url);},60000);'
                + 'document.getElementById("donut").className="donut done";'
                + 'document.getElementById("title").textContent="Dokumen siap diunduh";'
                + 'var hint=document.getElementById("hint");hint.dataset.done="1";hint.textContent=filename+" sedang diunduh…";'
                + 'notifyOpener();'
                + 'setTimeout(function(){window.close();},1200);'
                + '});'
                + '}).catch(function(error){'
                + 'clearTimeoutGuard();'
                + 'var donut=document.getElementById("donut");if(donut){donut.style.display="none";}'
                + 'document.getElementById("title").textContent="Gagal membuat dokumen";'
                + 'var message=(error&&error.name==="AbortError")?"Waktu tunggu habis (3 menit). Coba lagi atau pilih lebih sedikit aset.":((error&&error.message)?error.message:"Terjadi kesalahan.");'
                + 'var hint=document.getElementById("hint");hint.textContent=message;hint.className="error";'
                + 'notifyOpener();'
                + '});'
                + '})();';
        }

        win.document.open();
        win.document.write(loadingPage(title, script));
        win.document.close();

        return true;
    };
})();
</script>
