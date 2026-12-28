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

    function jsValue(value) {
        return JSON.stringify(value)
            .replace(/</g, '\\u003c')
            .replace(/\u2028/g, '\\u2028')
            .replace(/\u2029/g, '\\u2029');
    }

    function htmlEscape(value) {
        return String(value).replace(/[&<>"']/g, function (character) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[character];
        });
    }

    function loadingPage(title, script, estimatedMs, progressKey, progressUrl) {
        return '<!doctype html><html lang="id"><head><meta charset="utf-8">'
            + '<meta name="viewport" content="width=device-width, initial-scale=1">'
            + '<title>Menyiapkan dokumen…</title>'
            + '<style>'
            + '*{box-sizing:border-box}'
            + 'body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#f8fafc;color:#0f172a;font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;padding:24px}'
            + '.card{width:100%;max-width:400px;border:1px solid #e2e8f0;border-radius:20px;background:#fff;padding:28px 24px;text-align:center;box-shadow:0 20px 45px -20px rgba(15,23,42,.25)}'
            + '.donut-wrap{position:relative;width:56px;height:56px;margin:0 auto 18px}'
            + '.donut{width:56px;height:56px;border-radius:9999px;border:5px solid #dbeafe;border-top-color:#1e3a8a;animation:spin .8s linear infinite}'
            + '@keyframes spin{to{transform:rotate(360deg)}}'
            + '.percent{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#1e3a8a}'
            + '.percent.done{color:#047857}'
            + 'h1{font-size:15px;font-weight:700;margin:0;line-height:1.4}'
            + 'p{margin:8px 0 0;font-size:12px;line-height:1.6;color:#64748b}'
            + '.error{color:#b91c1c}'
            + '.done{animation:none;border-color:#10b981;border-top-color:#10b981}'
            + 'button{margin-top:18px;border:1px solid #cbd5e1;background:#fff;color:#334155;border-radius:12px;padding:8px 14px;font-size:12px;font-weight:600;cursor:pointer}'
            + '</style></head><body><main class="card">'
            + '<div id="progress" class="donut-wrap" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-label="Progres render dokumen">'
            + '<div id="donut" class="donut"></div>'
            + '<span id="percent" class="percent">0%</span>'
            + '</div>'
            + '<h1 id="title">' + htmlEscape(title) + '</h1>'
            + '<p id="hint">Dokumen sedang dirender. Mohon tunggu sebentar…</p>'
            + '<button id="close" type="button" onclick="window.close()">Tutup tab</button>'
            + '</main><script>'
            + 'var __startedAt=Date.now();'
            + 'var __estimatedMs=' + Math.max(4000, estimatedMs) + ';'
            + 'var __progressKey=' + jsString(progressKey || '') + ';'
            + 'var __progressUrl=' + jsString(progressUrl || '') + ';'
            + 'var __server=null;'
            + 'var __hasServer=false;'
            + 'function __pollProgress(){'
            + 'if(!__progressKey||!__progressUrl){return;}'
            + 'fetch(__progressUrl+(__progressUrl.indexOf("?")>=0?"&":"?")+"key="+encodeURIComponent(__progressKey),{credentials:"same-origin",headers:{"Accept":"application/json"}})'
            + '.then(function(r){return r.ok?r.json():null;})'
            + '.then(function(data){'
            + 'if(data&&data.total>0&&typeof data.percent==="number"){'
            + '__server=data;__hasServer=true;'
            + 'var hint=document.getElementById("hint");'
            + 'if(hint&&!hint.classList.contains("error")&&hint.dataset.done!=="1"&&data.stage){hint.textContent=String(data.stage);}'
            + '}'
            + '}).catch(function(){});'
            + '}'
            + 'setInterval(__pollProgress,350);__pollProgress();'
            + 'setInterval(function(){'
            + 'var hint=document.getElementById("hint");'
            + 'var percent=document.getElementById("percent");'
            + 'if(hint&&percent&&!hint.classList.contains("error")&&hint.dataset.done!=="1"){'
            + 'var pct;'
            + 'if(__hasServer&&__server&&__server.total>0){pct=Math.min(99,Math.max(0,Math.round(__server.percent)));}'
            + 'else{var elapsed=Date.now()-__startedAt;pct=Math.min(94,Math.max(0,Math.round(95*(1-Math.exp(-elapsed/(__estimatedMs*0.55))))));}'
            + 'percent.textContent=pct+"%";'
            + 'var progress=document.getElementById("progress");if(progress){progress.setAttribute("aria-valuenow",String(pct));}'
            + '}'
            + '},200);'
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
        var count = parseInt(form.dataset.printCount || '0', 10) || 0;
        var estimatedMs = Math.max(4000, count * 180);
        var progressUrl = form.dataset.progressUrl || '';
        var progressKey = '';
        if (window.crypto && window.crypto.getRandomValues) {
            var bytes = new Uint8Array(12);
            window.crypto.getRandomValues(bytes);
            for (var index = 0; index < bytes.length; index++) {
                progressKey += ('0' + bytes[index].toString(16)).slice(-2);
            }
        } else {
            progressKey = Date.now().toString(36) + Math.random().toString(36).slice(2);
        }
        progressKey = 'exp-' + progressKey;
        var formData = new FormData(form);
        var script;

        if (mode === 'label') {
            var params = [['progress_key', progressKey]];
            formData.forEach(function (value, key) {
                params.push([key, value]);
            });

            script = notifyScript() + ';'
                + '(function(){'
                + 'window.addEventListener("pagehide", notifyOpener);'
                + 'var pairs=' + jsValue(params) + ';'
                + 'var form=document.createElement("form");'
                + 'form.method="POST";form.action=' + jsString(action) + ';form.style.display="none";'
                + 'pairs.forEach(function(pair){var input=document.createElement("input");input.type="hidden";input.name=pair[0];input.value=pair[1];form.appendChild(input);});'
                + 'var submitForm=function(){document.body.appendChild(form);form.submit();};'
                + 'if(document.readyState==="complete"){submitForm();}else{window.addEventListener("DOMContentLoaded",submitForm,{once:true});}'
                + '})();';
        } else if (mode === 'zip') {
            var zipParts = ['progress_key=' + encodeURIComponent(progressKey)];
            formData.forEach(function (value, key) {
                zipParts.push(encodeURIComponent(key) + '=' + encodeURIComponent(value));
            });
            var csrfToken = formData.get('_token') || (form.querySelector('input[name="_token"]') ? form.querySelector('input[name="_token"]').value : '');

            script = notifyScript() + ';'
                + '(function(){'
                + 'var base=' + jsString(action) + ';'
                + 'var startBody=' + jsString(zipParts.join('&')) + ';'
                + 'var filename=' + jsString(filename) + ';'
                + 'var csrfToken=' + jsString(csrfToken) + ';'
                + 'var headers={"Content-Type":"application/x-www-form-urlencoded;charset=UTF-8","X-Requested-With":"XMLHttpRequest","X-CSRF-TOKEN":csrfToken};'
                + 'var jobId="";'
                + 'function fail(message){'
                + 'var donut=document.getElementById("donut");if(donut){donut.style.display="none";}'
                + 'var percent=document.getElementById("percent");if(percent){percent.style.display="none";}'
                + 'document.getElementById("title").textContent="Gagal membuat dokumen";'
                + 'var hint=document.getElementById("hint");hint.textContent=message;hint.className="error";'
                + 'notifyOpener();'
                + '}'
                + 'function request(url,options,timeoutMs){'
                + 'var controller=(typeof AbortController!=="undefined")?new AbortController():null;'
                + 'var timer=null;'
                + 'if(controller){options.signal=controller.signal;timer=setTimeout(function(){controller.abort();},timeoutMs||180000);}'
                + 'return fetch(url,options).then(function(response){if(timer){clearTimeout(timer);}return response;},function(error){if(timer){clearTimeout(timer);}throw error;});'
                + '}'
                + 'function errorMessage(response){'
                + 'var type=response.headers.get("content-type")||"";'
                + 'return response.text().then(function(text){'
                + 'var trimmed=text.trim();'
                + 'if(type.indexOf("application/json")===0){try{var data=JSON.parse(trimmed);if(data&&data.message){return String(data.message);}}catch(e){}}'
                + 'if(type.indexOf("text/plain")===0&&trimmed){return trimmed;}'
                + 'return "Gagal membuat dokumen (kode "+response.status+").";'
                + '});'
                + '}'
                + 'request(base+"/start",{method:"POST",headers:headers,body:startBody,credentials:"same-origin"},120000)'
                + '.then(function(response){if(!response.ok){return errorMessage(response).then(function(message){throw new Error(message);});}return response.json();})'
                + '.then(function(job){if(!job||!job.job){throw new Error("Sesi unduhan PNG tidak valid.");}jobId=job.job;return job;})'
                + '.then(function(){'
                + 'function processNext(){'
                + 'return request(base+"/"+encodeURIComponent(jobId)+"/process",{method:"POST",headers:headers,body:"",credentials:"same-origin"},120000)'
                + '.then(function(response){if(!response.ok){return errorMessage(response).then(function(message){throw new Error(message);});}return response.json();})'
                + '.then(function(data){'
                + 'if(data&&typeof data.done==="number"&&data.total>0){'
                + '__server={done:data.done,total:data.total,percent:Math.round((data.done/data.total)*100),stage:"Menyiapkan label PNG "+data.done+"/"+data.total+"…"};__hasServer=true;'
                + 'var hint=document.getElementById("hint");if(hint&&hint.dataset.done!=="1"&&!hint.classList.contains("error")){hint.textContent="Menyiapkan label PNG "+data.done+"/"+data.total+"…";}'
                + '}'
                + 'if(data&&data.completed){return data;}return processNext();'
                + '});'
                + '}'
                + 'return processNext();'
                + '})'
                + '.then(function(){'
                + 'return request(base+"/"+encodeURIComponent(jobId)+"/download",{method:"GET",headers:{"Accept":"application/zip"},credentials:"same-origin"},180000);'
                + '})'
                + '.then(function(response){'
                + 'if(!response.ok){return errorMessage(response).then(function(message){throw new Error(message);});}'
                + 'var disposition=response.headers.get("content-disposition")||"";'
                + 'var match=/filename="?([^";]+)"?/i.exec(disposition);'
                + 'if(match&&match[1]){filename=match[1];}'
                + 'return response.blob().then(function(blob){'
                + 'var url=URL.createObjectURL(blob);'
                + 'var link=document.createElement("a");link.href=url;link.download=filename;document.body.appendChild(link);link.click();link.remove();'
                + 'setTimeout(function(){URL.revokeObjectURL(url);},60000);'
                + 'document.getElementById("donut").className="donut done";'
                + 'var percent=document.getElementById("percent");if(percent){percent.textContent="100%";percent.className="percent done";}'
                + 'var progress=document.getElementById("progress");if(progress){progress.setAttribute("aria-valuenow","100");}'
                + 'document.getElementById("title").textContent="Dokumen siap diunduh";'
                + 'var hint=document.getElementById("hint");hint.dataset.done="1";hint.textContent=filename+" sedang diunduh…";'
                + 'notifyOpener();'
                + 'setTimeout(function(){window.close();},1200);'
                + '});'
                + '})'
                + '.catch(function(error){'
                + 'var message=(error&&error.name==="AbortError")?"Waktu tunggu habis. Coba lagi.":((error&&error.message)?error.message:"Terjadi kesalahan.");'
                + 'fail(message);'
                + '});'
                + '})();';
        } else if (mode === 'profile') {
            var profileParts = ['progress_key=' + encodeURIComponent(progressKey)];
            formData.forEach(function (value, key) {
                profileParts.push(encodeURIComponent(key) + '=' + encodeURIComponent(value));
            });
            var profileCsrf = formData.get('_token') || (form.querySelector('input[name="_token"]') ? form.querySelector('input[name="_token"]').value : '');

            script = notifyScript() + ';'
                + '(function(){'
                + 'var base=' + jsString(action) + ';'
                + 'var startBody=' + jsString(profileParts.join('&')) + ';'
                + 'var filename=' + jsString(filename) + ';'
                + 'var csrfToken=' + jsString(profileCsrf) + ';'
                + 'var headers={"Content-Type":"application/x-www-form-urlencoded;charset=UTF-8","X-Requested-With":"XMLHttpRequest","X-CSRF-TOKEN":csrfToken};'
                + 'var jobId="";'
                + 'function fail(message){'
                + 'var donut=document.getElementById("donut");if(donut){donut.style.display="none";}'
                + 'var percent=document.getElementById("percent");if(percent){percent.style.display="none";}'
                + 'document.getElementById("title").textContent="Gagal membuat dokumen";'
                + 'var hint=document.getElementById("hint");hint.textContent=message;hint.className="error";'
                + 'notifyOpener();'
                + '}'
                + 'function request(url,options,timeoutMs){'
                + 'var controller=(typeof AbortController!=="undefined")?new AbortController():null;'
                + 'var timer=null;'
                + 'if(controller){options.signal=controller.signal;timer=setTimeout(function(){controller.abort();},timeoutMs||180000);}'
                + 'return fetch(url,options).then(function(response){if(timer){clearTimeout(timer);}return response;},function(error){if(timer){clearTimeout(timer);}throw error;});'
                + '}'
                + 'function errorMessage(response){'
                + 'var type=response.headers.get("content-type")||"";'
                + 'return response.text().then(function(text){'
                + 'var trimmed=text.trim();'
                + 'if(type.indexOf("application/json")===0){try{var data=JSON.parse(trimmed);if(data&&data.message){return String(data.message);}}catch(e){}}'
                + 'if(type.indexOf("text/plain")===0&&trimmed){return trimmed;}'
                + 'return "Gagal membuat dokumen (kode "+response.status+").";'
                + '});'
                + '}'
                + 'request(base+"/start",{method:"POST",headers:headers,body:startBody,credentials:"same-origin"},120000)'
                + '.then(function(response){if(!response.ok){return errorMessage(response).then(function(message){throw new Error(message);});}return response.json();})'
                + '.then(function(job){if(!job||!job.job){throw new Error("Sesi cetak profil tidak valid.");}jobId=job.job;return job;})'
                + '.then(function(){'
                + 'function processNext(){'
                + 'return request(base+"/"+encodeURIComponent(jobId)+"/process",{method:"POST",headers:headers,body:"",credentials:"same-origin"},180000)'
                + '.then(function(response){if(!response.ok){return errorMessage(response).then(function(message){throw new Error(message);});}return response.json();})'
                + '.then(function(data){'
                + 'if(data&&typeof data.done==="number"&&data.total>0){'
                + '__server={done:data.done,total:data.total,percent:Math.round((data.done/data.total)*100),stage:"Menyiapkan PDF profil "+data.done+"/"+data.total+"…"};__hasServer=true;'
                + 'var hint=document.getElementById("hint");if(hint&&hint.dataset.done!=="1"&&!hint.classList.contains("error")){hint.textContent="Menyiapkan PDF profil "+data.done+"/"+data.total+"…";}'
                + '}'
                + 'if(data&&data.completed){return data;}return processNext();'
                + '});'
                + '}'
                + 'return processNext();'
                + '})'
                + '.then(function(){'
                + 'return request(base+"/"+encodeURIComponent(jobId)+"/download",{method:"GET",headers:{"Accept":"application/pdf"},credentials:"same-origin"},300000);'
                + '})'
                + '.then(function(response){'
                + 'if(!response.ok){return errorMessage(response).then(function(message){throw new Error(message);});}'
                + 'var disposition=response.headers.get("content-disposition")||"";'
                + 'var match=/filename="?([^";]+)"?/i.exec(disposition);'
                + 'if(match&&match[1]){filename=match[1];}'
                + 'return response.blob().then(function(blob){'
                + 'var url=URL.createObjectURL(blob);'
                + 'var link=document.createElement("a");link.href=url;link.download=filename;document.body.appendChild(link);link.click();link.remove();'
                + 'setTimeout(function(){URL.revokeObjectURL(url);},60000);'
                + 'document.getElementById("donut").className="donut done";'
                + 'var percent=document.getElementById("percent");if(percent){percent.textContent="100%";percent.className="percent done";}'
                + 'var progress=document.getElementById("progress");if(progress){progress.setAttribute("aria-valuenow","100");}'
                + 'document.getElementById("title").textContent="Dokumen siap diunduh";'
                + 'var hint=document.getElementById("hint");hint.dataset.done="1";hint.textContent=filename+" sedang diunduh…";'
                + 'notifyOpener();'
                + 'setTimeout(function(){window.close();},1200);'
                + '});'
                + '})'
                + '.catch(function(error){'
                + 'var message=(error&&error.name==="AbortError")?"Waktu tunggu habis. Coba lagi.":((error&&error.message)?error.message:"Terjadi kesalahan.");'
                + 'fail(message);'
                + '});'
                + '})();';
        } else {
            var bodyParts = ['progress_key=' + encodeURIComponent(progressKey)];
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
                + 'var percent=document.getElementById("percent");if(percent){percent.textContent="100%";percent.className="percent done";}'
                + 'var progress=document.getElementById("progress");if(progress){progress.setAttribute("aria-valuenow","100");}'
                + 'document.getElementById("title").textContent="Dokumen siap diunduh";'
                + 'var hint=document.getElementById("hint");hint.dataset.done="1";hint.textContent=filename+" sedang diunduh…";'
                + 'notifyOpener();'
                + 'setTimeout(function(){window.close();},1200);'
                + '});'
                + '}).catch(function(error){'
                + 'clearTimeoutGuard();'
                + 'var donut=document.getElementById("donut");if(donut){donut.style.display="none";}'
                + 'var percent=document.getElementById("percent");if(percent){percent.style.display="none";}'
                + 'document.getElementById("title").textContent="Gagal membuat dokumen";'
                + 'var message=(error&&error.name==="AbortError")?"Waktu tunggu habis (3 menit). Coba lagi atau pilih lebih sedikit aset.":((error&&error.message)?error.message:"Terjadi kesalahan.");'
                + 'var hint=document.getElementById("hint");hint.textContent=message;hint.className="error";'
                + 'notifyOpener();'
                + '});'
                + '})();';
        }

        win.document.open();
        win.document.write(loadingPage(title, script, estimatedMs, progressKey, progressUrl));
        win.document.close();

        return true;
    };
})();
</script>
