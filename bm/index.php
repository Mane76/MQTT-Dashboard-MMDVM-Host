<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brandmeister TG Manager</title>
    <style>
        :root {
            --bg: #0d1117;
            --panel: #161b22;
            --border: #30363d;
            --text: #c9d1d9;
            --accent: #58a6ff;
            --accent-hover: #79b8ff;
            --danger: #f85149;
            --danger-hover: #ff6b63;
            --success: #3fb950;
            --success-hover: #56d364;
            --muted: #8b949e;
            --ts1: #58a6ff;
            --ts2: #f0883e;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }
        .header {
            background: var(--panel);
            border-bottom: 1px solid var(--border);
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .header h1 {
            font-size: 1.4em;
            color: var(--accent);
        }
        .header h1 span {
            color: var(--muted);
            font-weight: normal;
            font-size: 0.75em;
        }
        .status-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85em;
        }
        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }
        .status-dot.ok { background: var(--success); }
        .status-dot.err { background: var(--danger); }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px;
        }
        .info-bar {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 0.85em;
            color: var(--muted);
        }
        .info-bar strong { color: var(--text); }
        .read-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .read-bar h2 { font-size: 1.1em; color: var(--text); }
        .slots-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
        }
        @media (max-width: 700px) {
            .slots-grid { grid-template-columns: 1fr; }
        }
        .slot-panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
        }
        .slot-header {
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
        }
        .slot-header.ts1 { border-left: 3px solid var(--ts1); }
        .slot-header.ts2 { border-left: 3px solid var(--ts2); }
        .slot-badge { font-weight: 700; font-size: 0.95em; }
        .ts1 .slot-badge { color: var(--ts1); }
        .ts2 .slot-badge { color: var(--ts2); }
        .tg-count {
            background: var(--bg);
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 0.8em;
            color: var(--muted);
        }
        .tg-list {
            list-style: none;
            padding: 8px;
            min-height: 60px;
            max-height: 350px;
            overflow-y: auto;
        }
        .tg-list:empty::after {
            content: 'Keine TGs hinterlegt';
            display: block;
            text-align: center;
            padding: 20px;
            color: var(--muted);
            font-size: 0.9em;
        }
        .tg-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 12px;
            margin-bottom: 4px;
            background: var(--bg);
            border-radius: 6px;
            transition: background 0.15s;
        }
        .tg-item:hover { background: #1c2129; }
        .tg-id {
            font-weight: 700;
            font-size: 1em;
            font-family: 'Consolas', 'Monaco', monospace;
        }
        .controls-panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .controls-panel h2 {
            font-size: 1em;
            color: var(--muted);
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .controls-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        .field-group { display: flex; flex-direction: column; gap: 4px; }
        .field-group label {
            font-size: 0.8em;
            color: var(--muted);
            text-transform: uppercase;
        }
        .field-group input,
        .field-group select {
            background: var(--bg);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 0.9em;
        }
        .field-group input { width: 140px; }
        .field-group select { width: 120px; }
        .action-buttons {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            flex-wrap: wrap;
        }
        .btn {
            padding: 8px 18px;
            border: 1px solid transparent;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9em;
            font-weight: 600;
            transition: all 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn:active { transform: scale(0.97); }
        .btn-accent { background: var(--accent); color: #000; }
        .btn-accent:hover { background: var(--accent-hover); }
        .btn-success { background: var(--success); color: #000; }
        .btn-success:hover { background: var(--success-hover); }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-danger:hover { background: var(--danger-hover); }
        .btn-outline {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text);
        }
        .btn-outline:hover { background: var(--border); }
        .btn-sm { padding: 5px 12px; font-size: 0.8em; }
        .status-bar {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 100;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .status-msg {
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 0.9em;
            font-weight: 500;
            animation: slideIn 0.3s ease, fadeOut 0.5s ease 2.5s forwards;
            max-width: 400px;
        }
        .status-msg.success { background: #238636; color: #fff; border: 1px solid #2ea043; }
        .status-msg.error { background: #da3633; color: #fff; border: 1px solid #f85149; }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to   { transform: translateX(0);    opacity: 1; }
        }
        @keyframes fadeOut { to { opacity: 0; transform: translateY(10px); } }
        .spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid rgba(0,0,0,0.2);
            border-top-color: #000;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }
        .spinner.light {
            border-color: rgba(255,255,255,0.2);
            border-top-color: #fff;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .footer {
            text-align: center;
            padding: 20px;
            color: var(--muted);
            font-size: 0.8em;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Brandmeister TG Manager <span>API v2</span></h1>
        <div class="status-badge" id="statusBadge">
            <span class="status-dot" id="statusDot"></span>
            <span id="statusText">Warte auf Konfiguration...</span>
        </div>
    </div>

    <div class="container">

        <div class="info-bar">
            Konfiguration wird aus <strong>/etc/bm-manager/api.key</strong> gelesen.
            <br>Gerät: <strong id="infoDevice">—</strong> &nbsp;|&nbsp;
            Schlüssel: <strong id="infoKey">—</strong>
        </div>

        <div class="read-bar">
            <h2>Statische Talkgroups</h2>
            <button class="btn btn-accent" id="btnRead" onclick="readTGs()">
                🔄 Aktualisieren
            </button>
        </div>

        <div class="slots-grid">
            <div class="slot-panel ts1">
                <div class="slot-header ts1">
                    <span class="slot-badge">⚡ Slot 1</span>
                    <span class="tg-count" id="count1">0 TGs</span>
                </div>
                <ul class="tg-list" id="list1"></ul>
            </div>
            <div class="slot-panel ts2">
                <div class="slot-header ts2">
                    <span class="slot-badge">⚡ Slot 2</span>
                    <span class="tg-count" id="count2">0 TGs</span>
                </div>
                <ul class="tg-list" id="list2"></ul>
            </div>
        </div>

        <div class="controls-panel">
            <h2>TG verwalten</h2>
            <div class="controls-row">
                <div class="field-group">
                    <label for="inputTG">Talkgroup</label>
                    <input type="number" id="inputTG" min="1" max="999999" placeholder="z.B. 91">
                </div>
                <div class="field-group">
                    <label for="inputSlot">Slot</label>
                    <select id="inputSlot">
                        <option value="1" selected>Slot 1</option>
                        <option value="2">Slot 2</option>
                    </select>
                </div>
            </div>
            <div class="action-buttons">
                <button class="btn btn-success" onclick="addTG()">➕ Hinzufügen</button>
                <button class="btn btn-danger" onclick="delTG()">🗑️ Löschen</button>
                <span style="width:1px;background:var(--border);margin:0 8px;"></span>
                <button class="btn btn-danger btn-sm" onclick="dropDyn(1)">Drop Dynamic Slot 1</button>
                <button class="btn btn-danger btn-sm" onclick="dropDyn(2)">Drop Dynamic Slot 2</button>
            </div>
        </div>

    </div>

    <div class="status-bar" id="statusBar"></div>

    <div class="footer">
        Brandmeister API v2 Manager &mdash; Konfiguration: /etc/bm-manager/api.key
    </div>

    <input type="hidden" id="csrf" value="<?= $_SESSION['csrf_token'] ?>">

    <script>
        const CSRF = document.getElementById('csrf').value;
        const $ = (id) => document.getElementById(id);

        function showStatus(msg, type) {
            const bar = $('statusBar');
            const el = document.createElement('div');
            el.className = 'status-msg ' + type;
            el.textContent = msg;
            bar.appendChild(el);
            setTimeout(() => el.remove(), 3200);
        }

        function setLoading(btn, loading) {
            if (loading) {
                btn.dataset.orig = btn.innerHTML;
                btn.innerHTML = '<span class="spinner"></span>';
                btn.disabled = true;
            } else {
                btn.innerHTML = btn.dataset.orig || btn.innerHTML;
                btn.disabled = false;
            }
        }

        function setStatus(ok, text) {
            $('statusDot').className = 'status-dot ' + (ok ? 'ok' : 'err');
            $('statusText').textContent = text;
        }

        function updateInfo() {
            const dot = $('statusDot');
            const text = $('statusText');
            const dev = '<?= DEVICE_ID ?>';
            const key = '<?= BM_API_KEY ?>';

            $('infoDevice').textContent = dev || 'nicht gesetzt';
            $('infoKey').textContent = key ? key.substring(0, 12) + '...' + key.substring(key.length - 6) : 'nicht gesetzt';

            if (dev && key) {
                dot.className = 'status-dot ok';
                text.textContent = 'Verbunden';
            } else {
                dot.className = 'status-dot err';
                text.textContent = 'Key oder Device-ID fehlt';
            }
        }

        async function apiCall(action, params = {}) {
            const body = new URLSearchParams({ a: action, csrf: CSRF, ...params });
            const resp = await fetch('api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: body
            });
            return resp.json();
        }

        async function readTGs() {
            const btn = $('btnRead');
            setLoading(btn, true);
            try {
                const data = await apiCall('read');
                if (!data.success) {
                    showStatus('Fehler: ' + (data.error || 'Unbekannt'), 'error');
                    return;
                }
                renderList(1, data.slot1 || []);
                renderList(2, data.slot2 || []);
                $('count1').textContent = (data.slot1 || []).length + ' TGs';
                $('count2').textContent = (data.slot2 || []).length + ' TGs';
                showStatus((data.count || 0) + ' statische TGs geladen', 'success');
            } catch (e) {
                showStatus('Netzwerkfehler: ' + e.message, 'error');
            } finally {
                setLoading(btn, false);
            }
        }

        function renderList(slot, tgs) {
            const list = $('list' + slot);
            list.innerHTML = '';
            tgs.forEach(tg => {
                const li = document.createElement('li');
                li.className = 'tg-item';
                li.innerHTML = `
                    <span class="tg-id">${String(tg).padStart(5, '0')}</span>
                    <button class="btn btn-danger btn-sm" onclick="quickDel(${tg}, ${slot})">✕</button>
                `;
                list.appendChild(li);
            });
        }

        async function addTG() {
            const tg = parseInt($('inputTG').value);
            const slot = parseInt($('inputSlot').value);
            if (!tg || tg < 1) { showStatus('Bitte gültige TG-ID eingeben', 'error'); return; }
            const data = await apiCall('add', { tg, slot });
            if (data.success) {
                showStatus('TG ' + tg + ' zu Slot ' + slot + ' hinzugefügt', 'success');
                $('inputTG').value = '';
                readTGs();
            } else {
                showStatus('Fehler: ' + (data.error || 'Unbekannt'), 'error');
            }
        }

        async function delTG() {
            const tg = parseInt($('inputTG').value);
            const slot = parseInt($('inputSlot').value);
            if (!tg || tg < 1) { showStatus('Bitte gültige TG-ID eingeben', 'error'); return; }
            if (!confirm('TG ' + tg + ' von Slot ' + slot + ' löschen?')) return;
            const data = await apiCall('del', { tg, slot });
            if (data.success) {
                showStatus('TG ' + tg + ' von Slot ' + slot + ' gelöscht', 'success');
                $('inputTG').value = '';
                readTGs();
            } else {
                showStatus('Fehler: ' + (data.error || 'Unbekannt'), 'error');
            }
        }

        async function quickDel(tg, slot) {
            if (!confirm('TG ' + tg + ' von Slot ' + slot + ' löschen?')) return;
            const data = await apiCall('del', { tg, slot });
            if (data.success) {
                showStatus('TG ' + tg + ' von Slot ' + slot + ' gelöscht', 'success');
                readTGs();
            } else {
                showStatus('Fehler: ' + (data.error || 'Unbekannt'), 'error');
            }
        }

        async function dropDyn(slot) {
            if (!confirm('Alle dynamischen TGs auf Slot ' + slot + ' löschen?')) return;
            const data = await apiCall('dropdyn', { slot });
            if (data.success) {
                showStatus('Alle dynamischen TGs auf Slot ' + slot + ' gelöscht', 'success');
            } else {
                showStatus('Fehler: ' + (data.error || 'Unbekannt'), 'error');
            }
        }

        // Init
        updateInfo();
        if ('<?= DEVICE_ID ?>' && '<?= BM_API_KEY ?>') {
            readTGs();
        }
    </script>
</body>
</html>
