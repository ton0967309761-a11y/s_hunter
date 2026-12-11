<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VaultHub — ศูนย์รวมข้อมูล ข้อสอบ เกม และอื่นๆ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base: #090d1a;
            --bg-card: rgba(19, 27, 46, 0.78);
            --bg-card-hover: rgba(26, 36, 62, 0.92);
            --border-subtle: rgba(255, 255, 255, 0.08);
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --accent-cyan: #00d2ff;
            --accent-blue: #007bff;
            --accent-orange: #ff9f1c;
            --accent-pink: #ff4d8d;
            --grad-primary: linear-gradient(135deg, #00d2ff 0%, #007bff 100%);
            --radius-lg: 22px;
            --radius-md: 14px;
            --radius-sm: 10px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Noto Sans Thai', 'Inter', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* Ambient background glows matching reference UI */
        body::before,
        body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            filter: blur(120px);
            z-index: -1;
            pointer-events: none;
        }

        body::before {
            width: 520px;
            height: 520px;
            background: radial-gradient(circle, rgba(255, 77, 141, 0.22), transparent 70%);
            top: -120px;
            right: -100px;
        }

        body::after {
            width: 560px;
            height: 560px;
            background: radial-gradient(circle, rgba(0, 123, 255, 0.22), transparent 70%);
            bottom: -140px;
            left: -120px;
        }

        .app-shell {
            display: grid;
            grid-template-columns: 270px 1fr;
            gap: 24px;
            max-width: 1440px;
            margin: 0 auto;
            padding: 24px;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .glass-card {
            background: var(--bg-card);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            padding: 22px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
        }

        .brand-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 1.15rem;
            letter-spacing: -0.02em;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--grad-primary);
            display: grid;
            place-items: center;
            font-size: 1rem;
            box-shadow: 0 6px 16px rgba(0, 210, 255, 0.35);
        }

        .profile-box {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .avatar-ring {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            padding: 3px;
            background: var(--grad-primary);
            flex-shrink: 0;
        }

        .avatar-inner {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: #131b2e;
            display: grid;
            place-items: center;
            font-size: 1.35rem;
        }

        .profile-meta h3 {
            font-size: 1rem;
            font-weight: 600;
        }

        .profile-meta span {
            font-size: 0.78rem;
            color: var(--accent-cyan);
        }

        .nav-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .nav-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 13px 16px;
            border: none;
            border-radius: var(--radius-md);
            background: transparent;
            color: var(--text-secondary);
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .nav-btn:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-primary);
        }

        .nav-btn.active {
            background: var(--grad-primary);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 10px 24px rgba(0, 149, 255, 0.35);
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-badge {
            font-size: 0.75rem;
            padding: 2px 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
        }

        .nav-btn.active .nav-badge {
            background: rgba(255, 255, 255, 0.25);
        }

        /* Main Content */
        .main-content {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .top-stats {
            display: grid;
            grid-template-columns: 1.3fr 1fr 1fr;
            gap: 18px;
        }

        .hero-stat {
            background: var(--grad-primary);
            border-radius: var(--radius-lg);
            padding: 22px;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 16px 36px rgba(0, 149, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        .hero-stat::after {
            content: '';
            position: absolute;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            right: -40px;
            top: -40px;
        }

        .stat-label {
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            margin: 6px 0;
        }

        .stat-sub {
            font-size: 0.8rem;
            opacity: 0.85;
        }

        .mini-stat {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .mini-stat-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 10px;
        }

        .pill-dot {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .dot-cyan { background: var(--accent-cyan); }
        .dot-orange { background: var(--accent-orange); }
        .dot-pink { background: var(--accent-pink); }

        .progress-track {
            height: 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            overflow: hidden;
            margin-top: 14px;
        }

        .progress-fill {
            height: 100%;
            border-radius: 999px;
            background: var(--grad-primary);
            transition: width 0.4s ease;
        }

        /* Toolbar */
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 240px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 13px 18px 13px 44px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-subtle);
            background: var(--bg-card);
            color: var(--text-primary);
            font-family: inherit;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s;
        }

        .search-box input:focus {
            border-color: var(--accent-cyan);
        }

        .search-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
        }

        .btn-primary {
            padding: 13px 22px;
            border: none;
            border-radius: var(--radius-md);
            background: var(--grad-primary);
            color: #fff;
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 8px 22px rgba(0, 149, 255, 0.3);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(0, 149, 255, 0.45);
        }

        .btn-outline {
            padding: 10px 16px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-subtle);
            background: rgba(255, 255, 255, 0.04);
            color: var(--text-primary);
            font-family: inherit;
            font-size: 0.85rem;
            cursor: pointer;
            transition: background 0.15s;
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        /* Items Grid */
        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 18px;
        }

        .item-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
            transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease;
        }

        .item-card:hover {
            transform: translateY(-3px);
            background: var(--bg-card-hover);
            border-color: rgba(0, 210, 255, 0.35);
        }

        .item-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .cat-pill {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .cat-exam { background: rgba(0, 210, 255, 0.15); color: var(--accent-cyan); }
        .cat-game { background: rgba(255, 159, 28, 0.15); color: var(--accent-orange); }
        .cat-other { background: rgba(255, 77, 141, 0.15); color: var(--accent-pink); }

        .fav-btn {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: var(--text-secondary);
            transition: transform 0.15s;
        }

        .fav-btn.active {
            color: var(--accent-pink);
        }

        .fav-btn:hover {
            transform: scale(1.15);
        }

        .item-title {
            font-size: 1.08rem;
            font-weight: 600;
            line-height: 1.4;
        }

        .item-tag {
            font-size: 0.8rem;
            color: var(--accent-cyan);
            margin-top: 2px;
        }

        .item-desc {
            font-size: 0.88rem;
            color: var(--text-secondary);
            line-height: 1.55;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .item-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 12px;
            border-top: 1px solid var(--border-subtle);
            gap: 8px;
        }

        .item-links {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .link-chip {
            font-size: 0.78rem;
            padding: 5px 10px;
            border-radius: 8px;
            background: rgba(0, 123, 255, 0.18);
            color: #7cc4ff;
            text-decoration: none;
        }

        .link-chip:hover {
            background: rgba(0, 123, 255, 0.32);
        }

        .item-actions {
            display: flex;
            gap: 6px;
        }

        .icon-btn {
            background: rgba(255, 255, 255, 0.06);
            border: none;
            color: var(--text-secondary);
            width: 32px;
            height: 32px;
            border-radius: 8px;
            cursor: pointer;
            display: grid;
            place-items: center;
            font-size: 0.85rem;
        }

        .icon-btn:hover {
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
        }

        .icon-btn.delete:hover {
            background: rgba(239, 68, 68, 0.25);
            color: #fca5a5;
        }

        /* Modal */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(4, 7, 15, 0.75);
            backdrop-filter: blur(8px);
            display: none;
            place-items: center;
            padding: 20px;
            z-index: 50;
        }

        .modal-backdrop.open {
            display: grid;
        }

        .modal-card {
            width: 100%;
            max-width: 540px;
            background: #121a2f;
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            padding: 26px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.6);
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 11px 14px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-subtle);
            background: rgba(255, 255, 255, 0.04);
            color: var(--text-primary);
            font-family: inherit;
            font-size: 0.92rem;
            outline: none;
        }

        .form-group select option {
            background: #121a2f;
            color: #f1f5f9;
        }

        .form-group textarea {
            min-height: 95px;
            resize: vertical;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 18px;
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 48px 20px;
            color: var(--text-secondary);
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            border: 1px dashed var(--border-subtle);
        }

        @media (max-width: 960px) {
            .app-shell {
                grid-template-columns: 1fr;
            }
            .top-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="glass-card">
                <div class="brand-row">
                    <div class="brand-logo">
                        <div class="brand-icon">⚡</div>
                        <span>VaultHub.</span>
                    </div>
                </div>
                <div class="profile-box">
                    <div class="avatar-ring">
                        <div class="avatar-inner">🗂️</div>
                    </div>
                    <div class="profile-meta">
                        <h3>คลังข้อมูลส่วนตัว</h3>
                        <span>● Online • Port 30000</span>
                    </div>
                </div>
            </div>

            <div class="glass-card">
                <nav class="nav-list" id="navList">
                    <button class="nav-btn active" data-filter="all">
                        <span class="nav-left">🏠 หน้าหลัก (ทั้งหมด)</span>
                        <span class="nav-badge" id="badge-all">0</span>
                    </button>
                    <button class="nav-btn" data-filter="exam">
                        <span class="nav-left">📝 ข้อสอบ (Exams)</span>
                        <span class="nav-badge" id="badge-exam">0</span>
                    </button>
                    <button class="nav-btn" data-filter="game">
                        <span class="nav-left">🎮 เกม (Games)</span>
                        <span class="nav-badge" id="badge-game">0</span>
                    </button>
                    <button class="nav-btn" data-filter="other">
                        <span class="nav-left">📦 อื่นๆ (Others)</span>
                        <span class="nav-badge" id="badge-other">0</span>
                    </button>
                    <button class="nav-btn" data-filter="favorite">
                        <span class="nav-left">❤️ รายการโปรด</span>
                        <span class="nav-badge" id="badge-favorite">0</span>
                    </button>
                </nav>
            </div>
        </aside>

        <main class="main-content">
            <section class="top-stats">
                <div class="hero-stat">
                    <div>
                        <div class="stat-label">ข้อมูลทั้งหมดในคลัง</div>
                        <div class="stat-value" id="stat-total">0</div>
                    </div>
                    <div class="stat-sub">รองรับ ข้อสอบ, เกม, ลิงก์ และไฟล์แนบ</div>
                </div>

                <div class="glass-card mini-stat">
                    <div class="stat-label">สัดส่วนหมวดหมู่</div>
                    <div class="mini-stat-row">
                        <span class="pill-dot"><span class="dot dot-cyan"></span> ข้อสอบ</span>
                        <strong id="stat-exam">0</strong>
                    </div>
                    <div class="mini-stat-row">
                        <span class="pill-dot"><span class="dot dot-orange"></span> เกม</span>
                        <strong id="stat-game">0</strong>
                    </div>
                    <div class="mini-stat-row">
                        <span class="pill-dot"><span class="dot dot-pink"></span> อื่นๆ</span>
                        <strong id="stat-other">0</strong>
                    </div>
                </div>

                <div class="glass-card mini-stat">
                    <div>
                        <div class="stat-label">รายการโปรด (Favorites)</div>
                        <div class="stat-value" style="font-size: 1.8rem;" id="stat-fav">0</div>
                    </div>
                    <div>
                        <div class="progress-track">
                            <div class="progress-fill" id="fav-progress" style="width: 0%;"></div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="toolbar">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="searchInput" placeholder="ค้นหาชื่อ, แท็ก, หรือรายละเอียด...">
                </div>
                <button class="btn-primary" id="openAddModal">+ เพิ่มข้อมูลใหม่</button>
            </section>

            <section class="items-grid" id="itemsGrid"></section>
        </main>
    </div>

    <!-- Add / Edit Modal -->
    <div class="modal-backdrop" id="itemModal">
        <div class="modal-card">
            <div class="modal-header">
                <h2 id="modalTitle">เพิ่มข้อมูลใหม่</h2>
                <button class="icon-btn" id="closeModal">✕</button>
            </div>
            <form id="itemForm">
                <input type="hidden" name="id" id="fieldId">
                <div class="form-group">
                    <label>ชื่อรายการ *</label>
                    <input type="text" name="title" id="fieldTitle" required placeholder="เช่น ข้อสอบฟิสิกส์ ม.5 หรือ Elden Ring">
                </div>
                <div class="form-group">
                    <label>หมวดหมู่</label>
                    <select name="category" id="fieldCategory">
                        <option value="exam">📝 ข้อสอบ (Exams)</option>
                        <option value="game">🎮 เกม (Games)</option>
                        <option value="other">📦 อื่นๆ (Others)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>แท็ก / หมวดย่อย</label>
                    <input type="text" name="tag" id="fieldTag" placeholder="เช่น คณิตศาสตร์ • 2568 หรือ Action RPG • PC">
                </div>
                <div class="form-group">
                    <label>รายละเอียด / บันทึก</label>
                    <textarea name="description" id="fieldDescription" placeholder="จดบันทึกข้อมูลสำคัญ เฉลย หรือรายละเอียดเพิ่มเติม..."></textarea>
                </div>
                <div class="form-group">
                    <label>ลิงก์อ้างอิง (URL)</label>
                    <input type="url" name="url" id="fieldUrl" placeholder="https://...">
                </div>
                <div class="form-group">
                    <label>แนบไฟล์ (PDF, รูปภาพ, ZIP ฯลฯ)</label>
                    <input type="file" name="file" id="fieldFile">
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-outline" id="cancelModal">ยกเลิก</button>
                    <button type="submit" class="btn-primary">บันทึกข้อมูล</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Passcode Modal -->
    <div class="modal-backdrop" id="passModal">
        <div class="modal-card" style="max-width: 400px;">
            <div class="modal-header">
                <h2>🔒 กรุณาใส่รหัสผ่าน</h2>
                <button class="icon-btn" id="closePassModal">✕</button>
            </div>
            <form id="passForm">
                <div class="form-group">
                    <label>รหัสเข้าใช้งาน (จากไฟล์ past.tex)</label>
                    <input type="password" id="passCodeInput" required placeholder="กรอกรหัสผ่าน..." autocomplete="off">
                    <div id="passError" style="color: #fca5a5; font-size: 0.82rem; margin-top: 6px; display: none;"></div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-outline" id="cancelPassModal">ยกเลิก</button>
                    <button type="submit" class="btn-primary">ยืนยัน</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let allItems = [];
        let currentFilter = 'all';
        let searchQuery = '';

        const itemsGrid = document.getElementById('itemsGrid');
        const itemModal = document.getElementById('itemModal');
        const itemForm = document.getElementById('itemForm');

        const categoryLabels = {
            exam: { label: '📝 ข้อสอบ', cls: 'cat-exam' },
            game: { label: '🎮 เกม', cls: 'cat-game' },
            other: { label: '📦 อื่นๆ', cls: 'cat-other' }
        };

        async function loadItems() {
            const res = await fetch('api.php');
            const data = await res.json();
            allItems = data.items || [];
            updateStats(data.stats || {});
            renderItems();
        }

        function updateStats(stats) {
            const total = stats.total || 0;
            const fav = stats.favorite || 0;
            document.getElementById('stat-total').textContent = total;
            document.getElementById('stat-exam').textContent = stats.exam || 0;
            document.getElementById('stat-game').textContent = stats.game || 0;
            document.getElementById('stat-other').textContent = stats.other || 0;
            document.getElementById('stat-fav').textContent = fav;

            document.getElementById('badge-all').textContent = total;
            document.getElementById('badge-exam').textContent = stats.exam || 0;
            document.getElementById('badge-game').textContent = stats.game || 0;
            document.getElementById('badge-other').textContent = stats.other || 0;
            document.getElementById('badge-favorite').textContent = fav;

            const pct = total > 0 ? Math.round((fav / total) * 100) : 0;
            document.getElementById('fav-progress').style.width = pct + '%';
        }

        function escapeHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function renderItems() {
            const filtered = allItems.filter(item => {
                if (currentFilter === 'favorite' && !item.favorite) return false;
                if (['exam', 'game', 'other'].includes(currentFilter) && item.category !== currentFilter) return false;
                if (searchQuery) {
                    const q = searchQuery.toLowerCase();
                    const hay = `${item.title} ${item.tag} ${item.description}`.toLowerCase();
                    if (!hay.includes(q)) return false;
                }
                return true;
            });

            if (filtered.length === 0) {
                itemsGrid.innerHTML = `<div class="empty-state">ยังไม่มีข้อมูลในหมวดนี้ กดปุ่ม <strong>+ เพิ่มข้อมูลใหม่</strong> เพื่อเริ่มต้นได้เลย</div>`;
                return;
            }

            itemsGrid.innerHTML = filtered.map(item => {
                const cat = categoryLabels[item.category] || categoryLabels.other;
                const urlLink = item.url
                    ? (item.require_pass
                        ? `<button class="link-chip" style="border:none;cursor:pointer;font-family:inherit;" onclick="openProtectedLink('${escapeHtml(item.url)}')">🔒 เปิดข้อสอบ</button>`
                        : `<a class="link-chip" href="${escapeHtml(item.url)}" target="_blank" rel="noopener">🔗 เปิดลิงก์</a>`)
                    : '';
                const fileLink = item.file_path ? `<a class="link-chip" href="${escapeHtml(item.file_path)}" download="${escapeHtml(item.file_name)}">📎 ${escapeHtml(item.file_name || 'ดาวน์โหลดไฟล์')}</a>` : '';
                return `
                    <article class="item-card">
                        <div>
                            <div class="item-header">
                                <span class="cat-pill ${cat.cls}">${cat.label}</span>
                                <button class="fav-btn ${item.favorite ? 'active' : ''}" onclick="toggleFav('${item.id}')" title="รายการโปรด">
                                    ${item.favorite ? '♥' : '♡'}
                                </button>
                            </div>
                            <h3 class="item-title" style="margin-top: 10px;">${escapeHtml(item.title)}</h3>
                            ${item.tag ? `<div class="item-tag">${escapeHtml(item.tag)}</div>` : ''}
                            <p class="item-desc" style="margin-top: 10px;">${escapeHtml(item.description || 'ไม่มีรายละเอียดเพิ่มเติม')}</p>
                        </div>
                        <div class="item-footer">
                            <div class="item-links">${urlLink}${fileLink}</div>
                            <div class="item-actions">
                                <button class="icon-btn" onclick="editItem('${item.id}')" title="แก้ไข">✏️</button>
                                <button class="icon-btn delete" onclick="deleteItem('${item.id}')" title="ลบ">🗑️</button>
                            </div>
                        </div>
                    </article>
                `;
            }).join('');
        }

        async function toggleFav(id) {
            await fetch('api.php?action=toggle_favorite', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            });
            const passModal = document.getElementById('passModal');
        const passForm = document.getElementById('passForm');
        const passCodeInput = document.getElementById('passCodeInput');
        const passError = document.getElementById('passError');
        let pendingProtectedUrl = '';

        function openProtectedLink(url) {
            pendingProtectedUrl = url;
            passCodeInput.value = '';
            passError.style.display = 'none';
            passModal.classList.add('open');
            setTimeout(() => passCodeInput.focus(), 50);
        }

        const closePassModal = () => passModal.classList.remove('open');
        document.getElementById('closePassModal').addEventListener('click', closePassModal);
        document.getElementById('cancelPassModal').addEventListener('click', closePassModal);

        passForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            passError.style.display = 'none';
            const res = await fetch('api.php?action=verify_pass', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ code: passCodeInput.value })
            });
            const data = await res.json().catch(() => ({}));
            if (res.ok && data.valid) {
                closePassModal();
                window.open(pendingProtectedUrl, '_blank', 'noopener');
            } else {
                passError.textContent = data.error || 'รหัสผ่านไม่ถูกต้อง';
                passError.style.display = 'block';
            }
        });

        loadItems();
        }

        async function deleteItem(id) {
            if (!confirm('ต้องการลบรายการนี้ใช่หรือไม่?')) return;
            await fetch('api.php?action=delete', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            });
            const passModal = document.getElementById('passModal');
        const passForm = document.getElementById('passForm');
        const passCodeInput = document.getElementById('passCodeInput');
        const passError = document.getElementById('passError');
        let pendingProtectedUrl = '';

        function openProtectedLink(url) {
            pendingProtectedUrl = url;
            passCodeInput.value = '';
            passError.style.display = 'none';
            passModal.classList.add('open');
            setTimeout(() => passCodeInput.focus(), 50);
        }

        const closePassModal = () => passModal.classList.remove('open');
        document.getElementById('closePassModal').addEventListener('click', closePassModal);
        document.getElementById('cancelPassModal').addEventListener('click', closePassModal);

        passForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            passError.style.display = 'none';
            const res = await fetch('api.php?action=verify_pass', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ code: passCodeInput.value })
            });
            const data = await res.json().catch(() => ({}));
            if (res.ok && data.valid) {
                closePassModal();
                window.open(pendingProtectedUrl, '_blank', 'noopener');
            } else {
                passError.textContent = data.error || 'รหัสผ่านไม่ถูกต้อง';
                passError.style.display = 'block';
            }
        });

        loadItems();
        }

        function editItem(id) {
            const item = allItems.find(i => i.id === id);
            if (!item) return;
            document.getElementById('modalTitle').textContent = 'แก้ไขข้อมูล';
            document.getElementById('fieldId').value = item.id;
            document.getElementById('fieldTitle').value = item.title || '';
            document.getElementById('fieldCategory').value = item.category || 'other';
            document.getElementById('fieldTag').value = item.tag || '';
            document.getElementById('fieldDescription').value = item.description || '';
            document.getElementById('fieldUrl').value = item.url || '';
            document.getElementById('fieldFile').value = '';
            itemModal.classList.add('open');
        }

        document.getElementById('openAddModal').addEventListener('click', () => {
            document.getElementById('modalTitle').textContent = 'เพิ่มข้อมูลใหม่';
            itemForm.reset();
            document.getElementById('fieldId').value = '';
            if (['exam', 'game', 'other'].includes(currentFilter)) {
                document.getElementById('fieldCategory').value = currentFilter;
            }
            itemModal.classList.add('open');
        });

        const closeModal = () => itemModal.classList.remove('open');
        document.getElementById('closeModal').addEventListener('click', closeModal);
        document.getElementById('cancelModal').addEventListener('click', closeModal);

        itemForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(itemForm);
            const res = await fetch('api.php', { method: 'POST', body: formData });
            if (res.ok) {
                closeModal();
                const passModal = document.getElementById('passModal');
        const passForm = document.getElementById('passForm');
        const passCodeInput = document.getElementById('passCodeInput');
        const passError = document.getElementById('passError');
        let pendingProtectedUrl = '';

        function openProtectedLink(url) {
            pendingProtectedUrl = url;
            passCodeInput.value = '';
            passError.style.display = 'none';
            passModal.classList.add('open');
            setTimeout(() => passCodeInput.focus(), 50);
        }

        const closePassModal = () => passModal.classList.remove('open');
        document.getElementById('closePassModal').addEventListener('click', closePassModal);
        document.getElementById('cancelPassModal').addEventListener('click', closePassModal);

        passForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            passError.style.display = 'none';
            const res = await fetch('api.php?action=verify_pass', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ code: passCodeInput.value })
            });
            const data = await res.json().catch(() => ({}));
            if (res.ok && data.valid) {
                closePassModal();
                window.open(pendingProtectedUrl, '_blank', 'noopener');
            } else {
                passError.textContent = data.error || 'รหัสผ่านไม่ถูกต้อง';
                passError.style.display = 'block';
            }
        });

        loadItems();
            } else {
                const err = await res.json().catch(() => ({}));
                alert(err.error || 'เกิดข้อผิดพลาดในการบันทึก');
            }
        });

        document.getElementById('navList').addEventListener('click', (e) => {
            const btn = e.target.closest('.nav-btn');
            if (!btn) return;
            document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentFilter = btn.dataset.filter;
            renderItems();
        });

        document.getElementById('searchInput').addEventListener('input', (e) => {
            searchQuery = e.target.value.trim();
            renderItems();
        });

        const passModal = document.getElementById('passModal');
        const passForm = document.getElementById('passForm');
        const passCodeInput = document.getElementById('passCodeInput');
        const passError = document.getElementById('passError');
        let pendingProtectedUrl = '';

        function openProtectedLink(url) {
            pendingProtectedUrl = url;
            passCodeInput.value = '';
            passError.style.display = 'none';
            passModal.classList.add('open');
            setTimeout(() => passCodeInput.focus(), 50);
        }

        const closePassModal = () => passModal.classList.remove('open');
        document.getElementById('closePassModal').addEventListener('click', closePassModal);
        document.getElementById('cancelPassModal').addEventListener('click', closePassModal);

        passForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            passError.style.display = 'none';
            const res = await fetch('api.php?action=verify_pass', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ code: passCodeInput.value })
            });
            const data = await res.json().catch(() => ({}));
            if (res.ok && data.valid) {
                closePassModal();
                window.open(pendingProtectedUrl, '_blank', 'noopener');
            } else {
                passError.textContent = data.error || 'รหัสผ่านไม่ถูกต้อง';
                passError.style.display = 'block';
            }
        });

        loadItems();
    </script>
</body>
</html>
