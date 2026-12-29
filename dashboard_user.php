<?php
// Ensure consistent session configuration
$sessionPath = __DIR__ . '/sessions';
if (is_dir($sessionPath) && is_writable($sessionPath)) {
    session_save_path($sessionPath);
}
session_start();
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'user') {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigiBuild - Executive VR-BIM Platform (User)</title>
    <link rel="icon" type="image/png" href="logo1.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
</head>
<body>
    <nav class="executive-nav">
        <div class="nav-container">
            <div class="logo-section">
                <div class="logo">
                    <img src="logo1.png" alt="DigiBuild" class="nav-logo-img">
                    <span>DigiBuild</span>
                </div>
                <div class="user-section">
                    <div class="user-info">
                        <img src="https://picsum.photos/seed/user/40/40.jpg" alt="User" class="user-avatar">
                        <div style="display:flex;flex-direction:column;line-height:1.1">
                            <span class="user-name"><?php echo htmlspecialchars($_SESSION['name'] ?? 'User'); ?></span>
                            <span class="user-title">Viewer</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="nav-menu">
                <a href="#dashboard" class="nav-item active" data-page="dashboard"><span>Dashboard</span></a>
                <a href="#overview" class="nav-item" data-page="overview"><span>Project Overview</span></a>
                <a href="#vr" class="nav-item" data-page="vr"><span>VR Walkthrough</span></a>
                <a href="#review" class="nav-item" data-page="review"><span>Design Review</span></a>
                <a href="#construction" class="nav-item" data-page="construction"><span>Construction & Safety</span></a>
                <a href="#security" class="nav-item" data-page="security"><span>Access & Security</span></a>
                <a class="logout-btn" href="logout.php">Logout</a>
            </div>

            <button id="navToggle" class="hamburger" aria-label="Toggle navigation" aria-expanded="false">
                <i class="fa fa-bars" aria-hidden="true"></i>
            </button>
            <div id="navBackdrop" class="nav-backdrop" aria-hidden="true"></div>
        </div>
    </nav>

    <main class="main-content">
        <div id="dashboard" class="page active">
            <div class="page-header">
                <h1>Executive Dashboard</h1>
                <p>View-only dashboard (admin-managed)</p>
            </div>

            <div class="status-card" style="margin-top:14px;">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                    <div>
                        <div style="font-weight:800;margin-bottom:6px;">Projects / Building Models</div>
                        <div class="hint-text">Choose a project to view its full data.</div>
                    </div>
                    <div class="project-select-wrapper" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
                                <div style="display:flex;flex-direction:column;gap:6px">
                                    <div style="display:flex;gap:8px;align-items:center">
                                        <select id="projectSelect" class="project-select" style="min-width:200px;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,0.10);background:rgba(5,32,51,0.9);color:var(--text);outline:none;display:none">
                                        </select>
                                        <button id="openProjectPopup" class="action-btn"><img src="chooseproject.png" alt="Choose Project" class="icon-img"><span style="margin-left:6px">Choose Project</span></button>
                                    </div>
                                </div>
                    </div>
                </div>
            </div>

            <!-- Project Preview Rectangle -->
            <div class="triangle-preview">
                <div class="triangle-container preview-container" style="cursor:pointer;position:relative;">
                    <img id="trianglePreviewImg" class="triangle-image" src="" alt="Project Preview" style="display:none;">
                    <div id="trianglePreviewPlaceholder" class="triangle-image-placeholder">
                        <div>
                            <div style="font-size:12px;color:var(--muted);margin-bottom:8px;">📋 Project Preview</div>
                            <div style="font-size:13px;">Select a project to view preview</div>
                        </div>
                    </div>
                    <div id="previewTooltip" class="preview-tooltip" style="display:none;"></div>
                </div>
            </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="status-card primary">
                    <div class="card-header">
                        <img src="projecticon.png" alt="Project Icon" class="icon-img">
                        <h2 id="projectName">Project</h2>
                    </div>
                    <div class="status-indicator">
                        <span class="status-text">Project Status</span>
                        <span class="status-value" id="projectProgressValue">0% Complete</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" id="projectProgressFill" style="width: 0%"></div>
                    </div>
                </div>

                <div class="status-card secondary">
                    <div class="card-header">
                        <img src="riskmanagement.png" alt="Risk Management" class="icon-img">
                        <h2>Risk Management</h2>
                    </div>
                    <div id="riskList" class="risk-list"></div>
                </div>

                <div class="status-card tertiary">
                    <div class="card-header">
                        <img src="milestoneprogress.png" alt="Milestone Progress" class="icon-img">
                        <h2>Milestone Progress</h2>
                    </div>
                    <div class="milestone-list" id="milestoneList"></div>
                </div>
            </div>

            <div class="stats-container">
                <div class="stat-item">
                    <div class="stat-icon"><img src="budgetutilized.png" alt="Budget Utilized" class="stat-icon-img"></div>
                    <div class="stat-content">
                        <div id="statBudgetValue" class="stat-value">$0</div>
                        <div class="stat-label">Budget Utilized</div>
                        <div class="stat-progress"><div id="statBudgetBar" class="stat-bar" style="width: 0%"></div></div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><img src="teammembers.png" alt="Team Members" class="stat-icon-img"></div>
                    <div class="stat-content">
                        <div id="statTeamValue" class="stat-value">0</div>
                        <div class="stat-label">Team Members</div>
                        <div class="stat-progress"><div id="statTeamBar" class="stat-bar" style="width: 0%"></div></div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><img src="daysremaining.png" alt="Days Remaining" class="stat-icon-img"></div>
                    <div class="stat-content">
                        <div id="statDaysValue" class="stat-value">0</div>
                        <div class="stat-label">Days Remaining</div>
                        <div class="stat-progress"><div id="statDaysBar" class="stat-bar" style="width: 0%"></div></div>
                    </div>
                </div>
            </div>
        </div>

        <div id="overview" class="page" style="margin-top:28px;">
            <div class="page-header">
                <h1>Project Overview</h1>
                <p>Visual model preview</p>
            </div>
            <div class="status-card" style="margin-top:16px;">
                <div class="card-header">
                    <img src="projection.png" alt="3D Model" class="icon-img">
                    <h2>3D Model Preview</h2>
                </div>
                <div style="margin-top:12px;">
                    <model-viewer id="modelViewer" src="model.glb" alt="Project 3D model" camera-controls auto-rotate exposure="1"
                        style="width:100%; height:420px; background-color:#0b1922; border-radius:12px; border:1px solid rgba(255,255,255,0.06);">
                    </model-viewer>
                    <div class="model-actions">
                        <button id="fullscreenBtn" class="view-3d-btn">
                            <img src="quickvr.png" alt="Quick VR View" class="icon-img">
                            <span>Full Screen View</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div id="vr" class="page" style="margin-top:28px;">
            <div class="page-header">
                <h1>VR Walkthrough</h1>
                <p>Walkthrough model</p>
            </div>
            <div class="status-card" style="margin-top:16px;">
                <div class="card-header">
                    <img src="quickvr.png" alt="VR Walkthrough" class="icon-img">
                    <h2>Walkthrough Viewer</h2>
                </div>
                <div style="margin-top:12px;">
                    <model-viewer id="walkthroughViewer" src="walkthrough.glb" alt="VR Walkthrough model" camera-controls auto-rotate exposure="1"
                        style="width:100%; height:480px; background-color:#0b1922; border-radius:12px; border:1px solid rgba(255,255,255,0.06);">
                    </model-viewer>
                    <div style="margin-top:12px; display:flex; gap:10px; flex-wrap:wrap;">
                        <button id="walkthroughFullscreenBtn" class="view-3d-btn" style="margin-left:auto;">
                            <img src="quickvr.png" alt="Quick VR View" class="icon-img">
                            <span>Full Screen View</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div id="review" class="page" style="margin-top:28px;">
            <div class="page-header">
                <h1>Design Review</h1>
                <p>Admin-managed review content + your comments</p>
            </div>
            <div class="status-card" style="margin-top:16px;">
                <div class="card-header">
                    <img src="approve.png" alt="Review" class="icon-img">
                    <h2>Review</h2>
                </div>
                <div id="reviewRender" style="margin-top:12px;"></div>
                <div style="margin-top:14px;">
                    <div style="font-weight:900;margin-bottom:8px;">Your Comment</div>
                    <textarea id="commentTextReview" class="json-editor" style="min-height:120px" placeholder="Write your review / revisions..."></textarea>
                    <div style="display:flex;justify-content:flex-end;margin-top:10px;">
                        <button id="submitCommentReview" class="action-btn primary"><img src="approve.png" alt="Approve Phase" class="icon-img"><span>Submit</span></button>
                    </div>
                    <div id="commentsReview" style="margin-top:12px;"></div>
                    <div style="margin-top:8px;"><button id="pendingCommentsReviewBtn" class="action-btn" style="background:#ffb400;color:#000;padding:8px 10px;border-radius:8px;">View Pending Comments</button></div>
                </div>
            </div>
        </div>

        <div id="construction" class="page" style="margin-top:28px;">
            <div class="page-header">
                <h1>Construction & Safety</h1>
                <p>Admin-managed content + your comments</p>
            </div>
            <div class="status-card" style="margin-top:16px;">
                <div class="card-header">
                    <i class="fas fa-hard-hat"></i>
                    <h2>Construction & Safety</h2>
                </div>
                <div id="constructionRender" style="margin-top:12px;"></div>
                <!-- Construction comments removed for users -->
            </div>
        </div>

        <div id="security" class="page" style="margin-top:28px;">
            <div class="page-header">
                <h1>Access & Security</h1>
                <p>Admin-managed content + your comments</p>
            </div>
            <div class="status-card" style="margin-top:16px;">
                <div class="card-header">
                    <i class="fas fa-user-shield"></i>
                    <h2>Access & Security</h2>
                </div>
                <div id="securityRender" style="margin-top:12px;"></div>
                <!-- Security comments removed for users -->
            </div>
        </div>
    </main>

    <div id="pendingCommentsModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.55);align-items:center;justify-content:center;z-index:9999;">
        <div style="width:880px;max-width:92%;background:#fff;color:#000;padding:18px;border-radius:12px;max-height:80vh;overflow:auto;box-shadow:0 10px 30px rgba(0,0,0,0.4)">
            <div style="display:flex;align-items:center;gap:12px;">
                <h3 id="pendingCommentsModalTitle" style="margin:0;font-size:18px">Pending Comments</h3>
                <div style="margin-left:auto"><button id="pendingCommentsModalClose" class="action-btn">Close</button></div>
            </div>
            <div id="pendingCommentsModalContent" style="margin-top:12px;"></div>
        </div>
    </div>

    <!-- Fullscreen Image Preview Modal -->
    <div id="fullscreenPreviewModal" class="crop-modal-overlay">
        <div style="position:relative;max-width:98vw;max-height:98vh;display:flex;flex-direction:column;">
            <button id="fullscreenPreviewClose" style="position:absolute;top:-40px;right:0;background:none;border:none;color:var(--accent);font-size:28px;cursor:pointer;z-index:10001;width:40px;height:40px;display:flex;align-items:center;justify-content:center;" title="Close"><i class="fas fa-times"></i></button>
            <img id="fullscreenPreviewImg" src="" alt="Project Preview" style="max-width:100%;max-height:95vh;object-fit:contain;border-radius:12px;">
        </div>
    </div>

    <!-- Project selector popup -->
    <div id="projectPopup" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.55);align-items:center;justify-content:center;z-index:20000;">
        <div style="width:720px;max-width:96%;background:var(--card);color:var(--text);padding:14px;border-radius:12px;border:1px solid rgba(255,255,255,0.12);max-height:80vh;overflow:auto;box-shadow:0 12px 36px rgba(0,0,0,0.5)">
            <div style="display:flex;align-items:center;gap:12px">
                <h3 style="margin:0;color:var(--text)">Select Project</h3>
                <div style="margin-left:auto"><button id="projectPopupClose" class="action-btn"><i class="fas fa-times"></i></button></div>
            </div>
            <div style="margin-top:12px;">
                <div style="display:flex;gap:8px;margin-bottom:12px;">
                    <input id="projectSearch" placeholder="Search projects…" style="flex:1;padding:8px 10px;border-radius:10px;border:1px solid rgba(255,255,255,0.10);background:rgba(5,32,51,0.75);color:var(--text);outline:none;">
                    <button id="searchButton" class="action-btn"><i class="fas fa-search"></i> Search</button>
                </div>
                <div id="projectList" style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px;max-height:300px;overflow-y:auto;"></div>
                <button id="loadMoreProjects" class="action-btn" style="margin-top:12px;display:none;">Load More</button>
            </div>
        </div>
    </div>

    <!-- Project loading popup -->
    <div id="projectLoadingModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.55);align-items:center;justify-content:center;z-index:21000;">
        <div style="width:400px;max-width:90%;background:var(--card);color:var(--text);padding:18px;border-radius:12px;border:1px solid rgba(255,255,255,0.12);display:flex;align-items:center;gap:12px;box-shadow:0 8px 22px rgba(0,0,0,0.4)">
            <div class="spinner" style="width:36px;height:36px;border-width:5px;border-color:rgba(0,255,102,0.3) rgba(0,255,102,0.3) var(--accent) var(--accent)"></div>
            <div class="loading-text" style="font-weight:700;color:var(--text)">Loading project…</div>
        </div>
    </div>

        <!-- Shortcut palette -->
        <div id="shortcutPalette" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.55);align-items:center;justify-content:center;z-index:20500;" role="dialog" aria-modal="true" aria-label="Keyboard Shortcuts">
            <div style="width:520px;max-width:94%;background:var(--card);color:var(--text);padding:14px;border-radius:12px;border:1px solid rgba(255,255,255,0.12);box-shadow:0 12px 36px rgba(0,0,0,0.5);">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px">
                    <strong style="font-size:16px;color:var(--text)">Keyboard Shortcuts</strong>
                    <div style="margin-left:auto"><button id="closeShortcut" class="action-btn"><i class="fas fa-times"></i></button></div>
                </div>
                <div style="margin-top:6px;display:flex;flex-direction:column;gap:10px">
                    <div style="display:flex;justify-content:space-between;align-items:center">
                        <div style="color:var(--text)"><kbd style="background:rgba(255,255,255,0.12);color:var(--text);border-radius:4px;padding:4px 6px;margin-right:6px">Ctrl</kbd><kbd style="background:rgba(255,255,255,0.12);color:var(--text);border-radius:4px;padding:4px 6px">K</kbd> — Open Choose Project</div>
                        <button id="openChooseProjectShortcut" class="action-btn">Open</button>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center">
                        <div style="color:var(--text)"><kbd style="background:rgba(255,255,255,0.12);color:var(--text);border-radius:4px;padding:4px 6px">?</kbd> — Show Shortcuts</div>
                        <div style="width:72px"></div>
                    </div>
                </div>
            </div>
        </div>

    <script>
        const API_BASE = 'api.php';
        // Loading & Toast helpers
        function showLoading() { document.body.setAttribute('data-loading','1'); const g = document.getElementById('globalLoader'); if (g) g.style.display = 'flex'; }
        function hideLoading() { document.body.removeAttribute('data-loading'); const g = document.getElementById('globalLoader'); if (g) g.style.display = 'none'; }
        function showToast(text, type = 'success', timeout = 3500) {
            try {
                const c = document.getElementById('toasts') || (function(){ const d = document.createElement('div'); d.id='toasts'; document.body.appendChild(d); return d; })();
                const t = document.createElement('div');
                const toastType = (type && typeof type === 'string') ? type : 'success';
                t.className = 'toast ' + toastType;
                t.setAttribute('role','status');
                t.setAttribute('aria-live','polite');
                t.tabIndex = 0;

                const msg = document.createElement('div'); msg.textContent = text || '';
                t.appendChild(msg);

                const closeBtn = document.createElement('button');
                closeBtn.className = 'close-btn';
                closeBtn.setAttribute('aria-label','Dismiss');
                closeBtn.innerHTML = '✕';
                closeBtn.addEventListener('click', () => { try{ close(); } catch(e){} });
                t.appendChild(closeBtn);

                // insert at end; CSS container uses column-reverse so newest appear on top
                c.appendChild(t);

                // animate in
                requestAnimationFrame(() => t.classList.add('show'));

                let autoTid = null;
                if (timeout && timeout > 0) {
                    autoTid = setTimeout(() => close(), Number(timeout));
                }

                function close(){
                    try{ if(autoTid) clearTimeout(autoTid); }catch(e){}
                    t.classList.remove('show');
                    t.style.opacity = '0';
                    t.style.transform = 'translateY(6px)';
                    setTimeout(()=> { try{ t.remove(); } catch(e){} }, 260);
                }

                // allow dismiss with Escape when focused
                t.addEventListener('keydown', (ev) => { if (ev.key === 'Escape') { close(); } });

                return { close };
            } catch (e) { console.warn('showToast failed', e); return { close: ()=>{} }; }
        }

        // Modal helpers: use .show class to trigger CSS transitions
        function openModal(modal){
            if(!modal) return;
            modal.style.display = 'flex';
            requestAnimationFrame(()=> modal.classList.add('show'));
        }
        function closeModal(modal){
            if(!modal) return;
            // clear any auto-close timer
            try { if(modal.dataset && modal.dataset._autoCloseTimer){ clearTimeout(Number(modal.dataset._autoCloseTimer)); delete modal.dataset._autoCloseTimer; } } catch(e){}
            modal.classList.remove('show');
            setTimeout(()=> { if(!modal.classList.contains('show')) modal.style.display = 'none'; }, 260);
        }

        // Open modal with an optional automatic fallback close after `ms` milliseconds
        function openModalWithTimeout(modal, ms){
            openModal(modal);
            if(!modal || !ms) return;
            try{
                if(modal.dataset && modal.dataset._autoCloseTimer) clearTimeout(Number(modal.dataset._autoCloseTimer));
                const tid = setTimeout(()=> { try{ if(modal && modal.classList.contains('show')) closeModal(modal); } catch(e){} }, Number(ms));
                if(modal.dataset) modal.dataset._autoCloseTimer = String(tid);
            } catch(e){ console.warn('openModalWithTimeout failed', e); }
        }

        // Non-blocking persistent loading toast helper
        function showLoadingToast(text){
            try{
                const c = document.getElementById('toasts') || (function(){ const d = document.createElement('div'); d.id='toasts'; document.body.appendChild(d); return d; })();
                const t = document.createElement('div'); t.className = 'toast loading';
                t.setAttribute('role','status'); t.setAttribute('aria-live','polite'); t.tabIndex = 0;
                const sp = document.createElement('div'); sp.className = 'spinner';
                const msg = document.createElement('div'); msg.textContent = text || 'Loading...';
                t.appendChild(sp); t.appendChild(msg);

                const closeBtn = document.createElement('button');
                closeBtn.className = 'close-btn'; closeBtn.setAttribute('aria-label','Dismiss'); closeBtn.innerHTML = '✕';
                closeBtn.addEventListener('click', () => { try{ close(); } catch(e){} });
                t.appendChild(closeBtn);

                c.appendChild(t);
                requestAnimationFrame(()=> t.classList.add('show'));

                function close(){ t.classList.remove('show'); t.style.opacity='0'; t.style.transform='translateY(6px)'; setTimeout(()=> t.remove(), 260); }

                return { close };
            } catch(e){ console.warn('showLoadingToast failed', e); return { close: ()=>{} }; }
        }

        async function apiGet(action, params = {}) {
            const url = new URL(API_BASE, window.location.href);
            url.searchParams.set('action', action);
            Object.entries(params).forEach(([k, v]) => url.searchParams.set(k, String(v)));
            showLoading();
            try {
                const res = await fetch(url.toString(), { credentials: 'same-origin' });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) { const err = data.error || `HTTP ${res.status}`; showToast(err, 'error'); throw new Error(err); }
                return data;
            } catch (err) {
                showToast(err.message || 'Request failed', 'error');
                throw err;
            } finally { hideLoading(); }
        }

        async function apiPost(action, body = {}, params = {}) {
            const url = new URL(API_BASE, window.location.href);
            url.searchParams.set('action', action);
            Object.entries(params).forEach(([k, v]) => url.searchParams.set(k, String(v)));
            showLoading();
            try {
                const res = await fetch(url.toString(), {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(body),
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) { const err = data.error || `HTTP ${res.status}`; showToast(err, 'error'); throw new Error(err); }
                showToast(data.ok ? 'Done' : 'Success', 'success');
                return data;
            } catch (err) {
                showToast(err.message || 'Request failed', 'error');
                throw err;
            } finally { hideLoading(); }
        }

        // Validate file is GLB or GLTF only (no Navisworks or other unsupported formats)
        function isValidModel3DFile(filename) {
            if (!filename || typeof filename !== 'string') return false;
            const lower = filename.toLowerCase();
            return lower.endsWith('.glb') || lower.endsWith('.gltf');
        }

        function clampPct(n) {
            const x = Number(n);
            if (!Number.isFinite(x)) return 0;
            return Math.max(0, Math.min(100, Math.round(x)));
        }

        // Debounce helper to reduce frequent calls from rapid input events
        function debounce(fn, wait = 250){
            let tid = null;
            return function(...args){
                if (tid) clearTimeout(tid);
                const ctx = this;
                tid = setTimeout(() => { tid = null; try { fn.apply(ctx, args); } catch(e){ console.warn('debounce callback failed', e); } }, Number(wait));
            };
        }

        function toggleFullscreen(el) {
            if (!el) return;
            const doc = document;
            const isFs = doc.fullscreenElement || doc.webkitFullscreenElement;
            // If already fullscreen -> exit
            if (isFs) {
                if (doc.exitFullscreen) doc.exitFullscreen();
                else if (doc.webkitExitFullscreen) doc.webkitExitFullscreen();
                return;
            }

            // helpers to show UI while in fullscreen with animation
            const makeFsExitButton = () => {
                let btn = document.getElementById('fsExitBtn');
                if (!btn) {
                    btn = document.createElement('button');
                    btn.id = 'fsExitBtn';
                    btn.className = 'fs-exit-btn';
                    btn.setAttribute('aria-label', 'Exit fullscreen');
                    btn.innerHTML = '<i class="fa fa-times" aria-hidden="true"></i><span style="margin-left:8px">Exit Fullscreen</span>';
                    btn.addEventListener('click', () => {
                        if (doc.exitFullscreen) doc.exitFullscreen(); 
                        else if (doc.webkitExitFullscreen) doc.webkitExitFullscreen();
                    });
                    document.body.appendChild(btn);
                    // ensure it's hidden initially
                    btn.style.display = 'none';
                }
                // show with animation
                btn.style.display = '';
                // force a frame then add class to trigger transition
                requestAnimationFrame(() => btn.classList.add('show'));
            };

            const hideFsExitButton = () => {
                const btn = document.getElementById('fsExitBtn');
                if (!btn) return;
                if (!btn.classList.contains('show')) { btn.style.display = 'none'; return; }
                btn.classList.remove('show');
                const onEnd = (ev) => {
                    if (ev.propertyName === 'opacity' || ev.propertyName === 'transform') {
                        btn.style.display = 'none';
                        btn.removeEventListener('transitionend', onEnd);
                    }
                };
                btn.addEventListener('transitionend', onEnd);
            };

            const makeFsEscHint = () => {
                let hint = document.getElementById('fsEscHint');
                if (!hint) {
                    hint = document.createElement('div');
                    hint.id = 'fsEscHint';
                    hint.className = 'fs-esc-hint';
                    hint.setAttribute('aria-live','polite');
                    hint.textContent = 'Press ESC to exit fullscreen';
                    document.body.appendChild(hint);
                }
                hint.classList.add('show');
                if (window._fsEscHintTimeout) clearTimeout(window._fsEscHintTimeout);
                window._fsEscHintTimeout = setTimeout(() => {
                    hint.classList.remove('show');
                    window._fsEscHintTimeout = null;
                }, 2000);
            };

            const onFsChange = () => {
                const nowFs = doc.fullscreenElement || doc.webkitFullscreenElement;
                const hint = document.getElementById('fsEscHint');
                if (!nowFs) {
                    hideFsExitButton();
                    if (hint) hint.classList.remove('show');
                    if (window._fsEscHintTimeout) { clearTimeout(window._fsEscHintTimeout); window._fsEscHintTimeout = null; }
                    document.removeEventListener('fullscreenchange', onFsChange);
                    document.removeEventListener('webkitfullscreenchange', onFsChange);
                    document.body.style.overflow = '';
                }
            };

            document.addEventListener('fullscreenchange', onFsChange);
            document.addEventListener('webkitfullscreenchange', onFsChange);

            // Request fullscreen
            if (el.requestFullscreen) el.requestFullscreen();
            else if (el.webkitRequestFullscreen) el.webkitRequestFullscreen();
            else { alert('Fullscreen not supported in this browser'); return; }

            // Decide which hint to show depending on device width
            const isSmall = window.innerWidth <= 980;
            if (isSmall) {
                makeFsExitButton();
            } else {
                makeFsEscHint();
            }
        }

        // Restore any overlays that were previously hidden by the client
        window.restoreHiddenOverlays = function() {
            try {
                const sel = '[data-_saved-display],[data-_prev-display],[data-_saved-display]';
                const els = Array.from(document.querySelectorAll(sel));
                els.forEach(el => {
                    const prev = el.getAttribute('data-_saved-display');
                    const prev2 = el.getAttribute('data-_prev-display');
                    if (prev !== null) {
                        el.style.display = prev || '';
                        el.removeAttribute('data-_saved-display');
                    }
                    if (prev2 !== null) {
                        el.style.display = prev2 || '';
                        el.removeAttribute('data-_prev-display');
                    }
                });
                const b = document.getElementById('overlayHiddenBanner'); if (b) b.remove();
                return true;
            } catch (e) { console.error('restoreHiddenOverlays failed', e); return false; }
        };

        async function renderReview(data) {
            const el = document.getElementById('reviewRender');
            const r = data?.review;
            if (!el) return;
            if (!r) { el.textContent = 'No review data.'; return; }
            // merge approved comments into issues for display
            try {
                const projectId = Number(document.getElementById('projectSelect')?.value || 0);
                if (projectId) {
                    const commentsRes = await apiGet('comments_list', { project_id: projectId, section: 'review' });
                    const comments = commentsRes.comments || [];
                    const mod = data.commentsModeration || {};
                    const approved = comments.filter(c => mod[c.id] && mod[c.id].approved === true).map(c => ({
                        title: (String(c.comment_text || '').split('\n')[0] || '').slice(0,120),
                        severity: 'Minor',
                        status: 'Open',
                        description: c.comment_text || '',
                        reported_by: c.user_name || '',
                        reported_at: c.created_at || ''
                    }));
                    if (approved.length) r.issues = (r.issues || []).concat(approved);
                }
            } catch (err) { console.warn('merge approved comments failed', err); }

            const issuesHtml = (r.issues || []).map(i => `
                <div class="status-card" style="margin-top:10px;">
                    <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap">
                        <div style="font-weight:900">${i.title || ''}</div>
                        <div class="hint-text">${i.severity || ''} — ${i.status || ''}</div>
                    </div>
                    <div class="hint-text" style="margin-top:8px;">${i.description || ''}</div>
                </div>
            `).join('');
            el.innerHTML = `
                <div class="status-card">
                    <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;align-items:center">
                        <div style="font-weight:900">Overall Approval Status</div>
                        <div class="action-btn" style="pointer-events:none">
                            <i class="fas fa-hourglass-half"></i>
                            <span>${r.approvalStatus?.label || 'Pending'}</span>
                        </div>
                    </div>
                </div>
                <div style="margin-top:12px;">
                    <div style="font-weight:900;margin-bottom:8px;">Issues</div>
                    ${issuesHtml || '<div class="hint-text">No issues.</div>'}
                </div>
            `;
        }
        function renderConstruction(data) {
            const el = document.getElementById('constructionRender');
            const c = data?.construction;
            if (!el) return;
            if (!c) { el.textContent = 'No construction data.'; return; }
            const phases = (c.timeline?.phases || []).map(p => `
                <div class="status-card" style="margin-top:10px;">
                    <div style="display:flex;justify-content:space-between;gap:10px;align-items:center">
                        <div style="font-weight:900">Phase ${p.number}: ${p.title}</div>
                        <div class="hint-text">${p.state || ''}</div>
                    </div>
                    <div class="hint-text" style="margin-top:6px;">${p.note || ''}</div>
                </div>
            `).join('');
            el.innerHTML = `<div class="status-card">${phases || ''}</div>`;
        }
        function renderSecurity(data) {
            const el = document.getElementById('securityRender');
            const s = data?.security;
            if (!el) return;
            if (!s) { el.textContent = 'No security data.'; return; }
            const access = (s.accessCards || []).map(a => `
                <div class="status-card">
                    <div style="display:flex;justify-content:space-between;gap:10px;align-items:center">
                        <div style="font-weight:900">${a.title || ''}</div>
                        <div class="action-btn" style="pointer-events:none"><i class="fas fa-user-shield"></i><span>${a.badge || ''}</span></div>
                    </div>
                    <ul style="margin:10px 0 0 0;padding-left:18px;color:var(--muted)">
                        ${(a.features || []).map(f => `<li>${f}</li>`).join('')}
                    </ul>
                </div>
            `).join('');
            el.innerHTML = `<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;">${access}</div>`;
        }

        async function loadSections(projectId) {
            const res = await apiGet('sections_get', { project_id: projectId });
            return res.sections;
        }

        function escapeHtml(unsafe) {
            return String(unsafe || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        async function loadComments(projectId, section, containerId) {
            const el = document.getElementById(containerId);
            if (!el) return;
            el.innerHTML = '<div class="hint-text">Loading comments...</div>';
            try {
                const [res, sectionsRes] = await Promise.all([
                    apiGet('comments_list', { project_id: projectId, section }),
                    apiGet('sections_get', { project_id: projectId })
                ]);
                const comments = res.comments || [];
                const sections = sectionsRes.sections || {};
                const mod = sections.commentsModeration || {};
                    const visibleComments = comments.filter(c => {
                        const meta = mod[c.id] || {};
                        return meta.approved !== false;
                    });

                    if (!visibleComments.length) { el.innerHTML = '<div class="hint-text">No comments yet.</div>'; return; }

                    el.innerHTML = visibleComments.map(c => {
                        const meta = mod[c.id] || {};
                        const approved = meta.approved === true;
                        const status = meta.status || '';
                        const badge = approved ? '<span style="background:#1b8c4a;color:#fff;padding:6px 10px;border-radius:999px;font-size:12px">Approved</span>' : '<span style="background:#6c757d;color:#fff;padding:6px 10px;border-radius:999px;font-size:12px">Pending</span>';
                        const statusLabel = status ? `<span style="margin-left:8px;color:var(--muted);font-size:13px">${escapeHtml(status)}</span>` : '';
                        return `
                            <div class="status-card" style="margin-top:10px;">
                                <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap">
                                    <div style="font-weight:900">${escapeHtml(c.user_name)} ${statusLabel}</div>
                                    <div style="display:flex;align-items:center;gap:8px">${badge}<div class="hint-text">${escapeHtml(c.created_at)}</div></div>
                                </div>
                                <div class="hint-text" style="margin-top:8px;white-space:pre-wrap">${escapeHtml(c.comment_text)}</div>
                            </div>
                        `;
                    }).join('');
            } catch (err) {
                console.error('Failed to load comments', err);
                el.innerHTML = '<div class="hint-text">Failed to load comments.</div>';
            }
        }

        // Show pending comments in a modal (pending = not explicitly approved or disapproved)
        async function showPendingComments(section) {
            const modal = document.getElementById('pendingCommentsModal');
            const content = document.getElementById('pendingCommentsModalContent');
            const title = document.getElementById('pendingCommentsModalTitle');
            content.innerHTML = '<div class="hint-text">Loading...</div>';
            openModal(modal);
            try {
                const projectId = Number(document.getElementById('projectSelect')?.value || 0);
                title.textContent = (section || 'Comments').replace(/^[a-z]/, s => s.toUpperCase()) + ' — Pending';
                const [res, sectionsRes] = await Promise.all([
                    apiGet('comments_list', { project_id: projectId, section }),
                    apiGet('sections_get', { project_id: projectId })
                ]);
                const comments = res.comments || [];
                const sections = sectionsRes.sections || {};
                const mod = sections.commentsModeration || {};
                const pending = comments.filter(c => {
                    const meta = mod[c.id] || {};
                    return (meta.approved === undefined || meta.approved === null);
                });
                if (!pending.length) { content.innerHTML = '<div class="hint-text">No pending comments for now.</div>'; return; }
                content.innerHTML = pending.map(c => `
                    <div class="status-card" style="margin-top:8px;">
                        <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap">
                            <div style="font-weight:900">${escapeHtml(c.user_name || '')}</div>
                            <div class="hint-text">${escapeHtml(c.created_at || '')}</div>
                        </div>
                        <div style="margin-top:8px;white-space:pre-wrap">${escapeHtml(c.comment_text || '')}</div>
                    </div>
                `).join('');
            } catch (err) {
                console.error('Failed to load pending comments', err);
                content.innerHTML = '<div class="hint-text">Failed to load pending comments from user.</div>';
            }
        }

        function applyProjectToUI(p) {
            const pct = clampPct(p.progress);
            document.getElementById('projectName').textContent = p.name || 'Project';
            document.getElementById('projectProgressValue').textContent = `${pct}% Complete`;
            document.getElementById('projectProgressFill').style.width = `${pct}%`;
            
            // Validate model file before loading (only GLB/GLTF allowed)
            const modelViewer = document.getElementById('modelViewer');
            if (modelViewer && p.modelSrc && isValidModel3DFile(p.modelSrc)) {
                modelViewer.setAttribute('src', p.modelSrc);
            } else if (modelViewer) {
                modelViewer.setAttribute('src', 'model.glb');
                if (p.modelSrc) console.warn('Skipping invalid model file:', p.modelSrc);
            }
            
            // Validate walkthrough file before loading (only GLB/GLTF allowed)
            const walkthroughViewer = document.getElementById('walkthroughViewer');
            if (walkthroughViewer && p.walkthroughSrc && isValidModel3DFile(p.walkthroughSrc)) {
                walkthroughViewer.setAttribute('src', p.walkthroughSrc);
            } else if (walkthroughViewer) {
                walkthroughViewer.setAttribute('src', 'walkthrough.glb');
                if (p.walkthroughSrc) console.warn('Skipping invalid walkthrough file:', p.walkthroughSrc, '(Only GLB/GLTF formats supported)');
            }

            // Update preview image
            const triangleImg = document.getElementById('trianglePreviewImg');
            const trianglePlaceholder = document.getElementById('trianglePreviewPlaceholder');
            const previewTooltip = document.getElementById('previewTooltip');
            if (p.previewImage) {
                if (triangleImg) {
                    triangleImg.src = p.previewImage;
                    triangleImg.style.display = 'block';
                }
                if (trianglePlaceholder) trianglePlaceholder.style.display = 'none';
                if (previewTooltip) previewTooltip.textContent = p.name || 'Project Preview';
            } else {
                if (triangleImg) triangleImg.style.display = 'none';
                if (trianglePlaceholder) trianglePlaceholder.style.display = 'flex';
                if (previewTooltip) previewTooltip.textContent = '';
            }

            const riskList = document.getElementById('riskList');
            const risks = Array.isArray(p.risks) ? p.risks : [];
            riskList.innerHTML = risks.map(r => {
                const cls = r.level === 'high' ? 'risk-high' : r.level === 'medium' ? 'risk-medium' : 'risk-low';
                return `<div class="risk-item"><i class="fas fa-circle ${cls}"></i><span>${r.text || ''}</span></div>`;
            }).join('') || '<div class="hint-text">No risks.</div>';

            const ms = Array.isArray(p.milestones) ? p.milestones : [];
            const milestoneList = document.getElementById('milestoneList');
            milestoneList.innerHTML = ms.map(m => {
                const done = !!m.completed;
                return `
                    <div class="${done ? 'milestone-completed' : 'milestone-pending'}">
                        <i class="${done ? 'fas fa-check-circle' : 'far fa-circle'}"></i>
                        <span>${m.title || ''}</span>
                        <span class="milestone-date">${m.date || ''}</span>
                    </div>
                `;
            }).join('') || '<div class="hint-text">No milestones.</div>';

            const stats = p.stats || {};
            document.getElementById('statBudgetValue').textContent = stats.budget || '$0';
            document.getElementById('statBudgetBar').style.width = `${clampPct(stats.budgetPct ?? 0)}%`;
            document.getElementById('statTeamValue').textContent = stats.team ?? '0';
            document.getElementById('statTeamBar').style.width = `${clampPct(stats.teamPct ?? 0)}%`;
            document.getElementById('statDaysValue').textContent = stats.days ?? '0';
            document.getElementById('statDaysBar').style.width = `${clampPct(stats.daysPct ?? 0)}%`;
        }

        document.addEventListener('DOMContentLoaded', async () => {
            // tab navigation
            const navItems = document.querySelectorAll('.nav-menu .nav-item');
            const pages = document.querySelectorAll('.page');
            function showPage(id) {
                pages.forEach(p => p.classList.remove('active'));
                const el = document.getElementById(id);
                if (el) el.classList.add('active');
            }
            navItems.forEach(item => item.addEventListener('click', (e) => {
                e.preventDefault();
                navItems.forEach(n => n.classList.remove('active'));
                item.classList.add('active');
                const target = item.getAttribute('href');
                if (target && target.startsWith('#')) {
                    showPage(target.slice(1));
                    history.replaceState(null, '', target);
                }
                // If on small screen, auto-close the mobile nav so user doesn't need to toggle again
                try { if (window.innerWidth <= 980) setNavOpen(false); } catch (err) { /* ignore if not available */ }
            }));

            // mobile nav toggle (robust)
            const navToggle = document.querySelector('.hamburger');
            const navBackdrop = document.getElementById('navBackdrop') || document.querySelector('.nav-backdrop');
            const executiveNav = document.querySelector('.executive-nav');
            function setNavOpen(open){
              if(!executiveNav) return;
              const willOpen = open === undefined ? !executiveNav.classList.contains('nav-open') : !!open;
              executiveNav.classList.toggle('nav-open', willOpen);
              if(navToggle) navToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
              if(navBackdrop) navBackdrop.setAttribute('aria-hidden', willOpen ? 'false' : 'true');
              document.body.style.overflow = willOpen ? 'hidden' : '';
            }
            if(navToggle) navToggle.addEventListener('click', ()=> setNavOpen());
            if(navBackdrop) navBackdrop.addEventListener('click', ()=> setNavOpen(false));
            document.addEventListener('keydown', (e)=> { if(e.key === 'Escape') setNavOpen(false); });
            window.addEventListener('resize', ()=>{ if(window.innerWidth > 980) { if(executiveNav) executiveNav.classList.remove('nav-open'); if(navToggle) navToggle.setAttribute('aria-expanded','false'); if(navBackdrop) navBackdrop.setAttribute('aria-hidden','true'); document.body.style.overflow = ''; } });

            // Add error handling for model-viewer elements to prevent freezing
            const mvElem = document.getElementById('modelViewer');
            const wvElem = document.getElementById('walkthroughViewer');
            
            if (wvElem) {
                wvElem.addEventListener('error', (e) => {
                    console.error('Walkthrough model failed to load:', e);
                    wvElem.removeAttribute('src');
                    showToast('Failed to load walkthrough model. Only GLB and GLTF formats are supported.', 'error');
                });
                wvElem.addEventListener('load', () => {
                    console.log('Walkthrough model loaded successfully');
                });
            }
            
            if (mvElem) {
                mvElem.addEventListener('error', (e) => {
                    console.error('Model failed to load:', e);
                    mvElem.removeAttribute('src');
                });
                mvElem.addEventListener('load', () => {
                    console.log('Model loaded successfully');
                });
            }

            document.getElementById('fullscreenBtn').addEventListener('click', () => toggleFullscreen(document.getElementById('modelViewer')));
            document.getElementById('walkthroughFullscreenBtn').addEventListener('click', () => toggleFullscreen(document.getElementById('walkthroughViewer')));

            // Load projects from DB (admin uploads/updates)
            let projects = [];
            let currentProjectLimit = 10;
            try {
                const projectsRes = await apiGet('projects_get');
                projects = projectsRes.projects || [];
                if (!projects.length) {
                    alert('No projects found yet. Ask admin to create at least one project.');
                    return;
                }
            } catch (err) {
                console.error('projects_get failed', err);
                // detect potential overlay elements blocking the UI
                const overlays = Array.from(document.querySelectorAll('*')).filter(el => {
                    try {
                        const st = window.getComputedStyle(el);
                        return (st.position === 'fixed' || st.position === 'absolute') && st.display !== 'none' && parseInt(st.zIndex||0) >= 999;
                    } catch (e) { return false; }
                });
                if (overlays.length) {
                    console.warn('Detected overlaying elements that may block interaction:', overlays);
                    // hide detected overlays so user can interact, but keep them in data-attr to restore if needed
                    overlays.forEach(el => { el.dataset._savedDisplay = el.style.display || ''; el.style.display = 'none'; });
                    const banner = document.createElement('div');
                    banner.id = 'overlayHiddenBanner';
                    banner.style.background = '#ffc107'; banner.style.color = '#000'; banner.style.padding = '10px'; banner.style.position = 'fixed'; banner.style.top = '0'; banner.style.left = '0'; banner.style.right = '0'; banner.style.zIndex = '100000'; banner.style.textAlign = 'center';
                    banner.innerHTML = 'Warning: overlays were detected and temporarily hidden to restore the UI. <button id="restoreOverlaysBtn" style="margin-left:12px;padding:6px 8px;border-radius:8px;">Restore overlays</button> <button id="dismissOverlayWarning" style="margin-left:8px;padding:6px 8px;border-radius:8px;">Dismiss</button>';
                    document.body.appendChild(banner);
                    banner.querySelector('#restoreOverlaysBtn')?.addEventListener('click', () => { window.restoreHiddenOverlays(); });
                    banner.querySelector('#dismissOverlayWarning')?.addEventListener('click', () => { banner.remove(); });
                    // try to retry loading projects once
                    try {
                        const retry = await apiGet('projects_get');
                        projects = retry.projects || [];
                    } catch (err2) {
                        console.error('Retry projects_get failed', err2);
                    }
                } else {
                    alert('Failed to load projects: ' + (err.message || String(err)) + '. Check your network/session.');
                }
            }

            const projectSelect = document.getElementById('projectSelect');
            const projectSearch = document.getElementById('projectSearch');
            const openProjectPopup = document.getElementById('openProjectPopup');
            const projectPopup = document.getElementById('projectPopup');
            const projectPopupClose = document.getElementById('projectPopupClose');
            const projectList = document.getElementById('projectList');
            const projectLoadingModal = document.getElementById('projectLoadingModal');
            // avoid duplicate project names in the dropdown
            const seenNames = new Set();
            projects.forEach(p => {
                const name = String(p.name || '').trim();
                if (seenNames.has(name)) return;
                seenNames.add(name);
                const opt = document.createElement('option');
                opt.value = p.id;
                opt.textContent = name || p.id;
                projectSelect.appendChild(opt);
            });

            // render project list in popup
            function renderProjectList() {
                if (!projectList) return;
                projectList.innerHTML = '';
                const toShow = projects.slice(0, currentProjectLimit);
                toShow.forEach(p => {
                    const name = String(p.name || '').trim() || String(p.id);
                    const card = document.createElement('button');
                    card.className = 'action-btn';
                    card.style.justifyContent = 'space-between';
                    card.style.width = '100%';
                    card.style.padding = '12px';
                    card.textContent = name;
                    card.addEventListener('click', async () => {
                        // close selector, show loading, switch project (use modal helpers for transitions)
                        let _lt;
                        try {
                            closeModal(projectPopup);
                            _lt = showLoadingToast(`Loading project "${name}"...`);
                            // Extra forced-fallback close in case timer was lost or JS errored
                            setTimeout(() => { try{ _lt && _lt.close(); } catch(e){ console.warn('Fallback close failed', e); } }, 2600);
                            currentProjectId = Number(p.id);
                            projectSelect.value = String(currentProjectId);
                            await refreshProjectContent();
                            try{ _lt && _lt.close(); } catch(e){}
                            showToast(`Project switched to "${name}"`, 'project-switched', 3000);
                        } catch (e) {
                            try{ _lt && _lt.close(); } catch(err){}
                            console.error('Project switch failed', e);
                        }
                    });
                    projectList.appendChild(card);
                });
                const loadMoreBtn = document.getElementById('loadMoreProjects');
                if (loadMoreBtn) {
                    loadMoreBtn.style.display = currentProjectLimit < projects.length ? 'block' : 'none';
                }
            }

            openProjectPopup?.addEventListener('click', () => { currentProjectLimit = 10; projectSearch.value = ''; renderProjectList(); openModal(projectPopup); });
            projectPopupClose?.addEventListener('click', () => { closeModal(projectPopup); });

            document.getElementById('loadMoreProjects')?.addEventListener('click', () => {
                currentProjectLimit += 10;
                renderProjectList();
            });

            // Shortcut palette wiring: Ctrl+K to open Choose Project; '?' to open shortcuts
            const shortcutPalette = document.getElementById('shortcutPalette');
            const closeShortcutBtn = document.getElementById('closeShortcut');
            const openChooseProjectShortcut = document.getElementById('openChooseProjectShortcut');

            // Global keybindings (use capture to catch events even when inputs are focused)
            const __shortcutHandler = (e) => {
                try {
                    // Cmd/Ctrl + K -> open project chooser
                    if ((e.ctrlKey || e.metaKey) && e.key && e.key.toLowerCase() === 'k') {
                        e.preventDefault();
                        renderProjectList();
                        openModal(projectPopup);
                        requestAnimationFrame(() => { try{ projectSearch && projectSearch.focus(); } catch(e){} });
                        return;
                    }

                    // '?' or Shift + '/' -> show shortcuts (ignore if typing in an input/textarea unless shift+/? used)
                    const active = document.activeElement;
                    const inEditable = active && (active.tagName === 'INPUT' || active.tagName === 'TEXTAREA' || active.isContentEditable);
                    const isQuestion = e.key === '?' || (e.key === '/' && e.shiftKey);
                    if (isQuestion && !inEditable) {
                        e.preventDefault();
                        openModal(shortcutPalette);
                        return;
                    }
                } catch (err) { console.warn('shortcut handler failed', err); }
            };
            document.addEventListener('keydown', __shortcutHandler, true);

            closeShortcutBtn?.addEventListener('click', () => closeModal(shortcutPalette));
            openChooseProjectShortcut?.addEventListener('click', () => { closeModal(shortcutPalette); currentProjectLimit = 10; projectSearch.value = ''; renderProjectList(); openModal(projectPopup); requestAnimationFrame(()=> projectSearch && projectSearch.focus()); });

            // project search/filter (debounced)
            projectSearch?.addEventListener('input', debounce(() => {
                const q = (projectSearch.value || '').toLowerCase().trim();
                const buttons = projectList.querySelectorAll('button');
                buttons.forEach(btn => {
                    const txt = (btn.textContent || '').toLowerCase();
                    btn.style.display = (!q || txt.includes(q)) ? '' : 'none';
                });
            }, 250));

            // Search button click (optional, since input is debounced)
            document.getElementById('searchButton')?.addEventListener('click', () => {
                const q = (projectSearch.value || '').toLowerCase().trim();
                const buttons = projectList.querySelectorAll('button');
                buttons.forEach(btn => {
                    const txt = (btn.textContent || '').toLowerCase();
                    btn.style.display = (!q || txt.includes(q)) ? '' : 'none';
                });
            });

            let currentProjectId = projects[0].id;
            projectSelect.value = String(currentProjectId);
            applyProjectToUI(projects.find(p => p.id === currentProjectId));

            async function refreshProjectContent() {
                const project = projects.find(p => p.id === currentProjectId);
                if (project) applyProjectToUI(project);
                const sections = await loadSections(currentProjectId);
                    if (sections) {
                        await renderReview(sections);
                        renderConstruction(sections);
                        renderSecurity(sections);
                    }
                        await loadComments(currentProjectId, 'review', 'commentsReview');
            }

            projectSelect.addEventListener('change', async () => {
                currentProjectId = Number(projectSelect.value);
                await refreshProjectContent();
                try {
                    const proj = projects.find(p => p.id === currentProjectId);
                    const name = proj ? (proj.name || String(proj.id)) : String(currentProjectId);
                    showToast(`Project Chosen switched to "${name}"`, 'project-switched', 3000);
                } catch (e) { console.warn('show project switch toast failed', e); }
            });

            // If an overlay is blocking the select dropdown, temporarily lower them on interaction
            projectSelect.addEventListener('mousedown', (e) => {
                try {
                    const rect = projectSelect.getBoundingClientRect();
                    const candidates = Array.from(document.querySelectorAll('body *')).filter(el => el instanceof HTMLElement).filter(el => {
                        try {
                            const st = getComputedStyle(el);
                            const pos = st.position;
                            const z = parseInt(st.zIndex || '0') || 0;
                            if ((pos === 'fixed' || pos === 'absolute' || pos === 'sticky') && z >= 100) return true;
                        } catch (err) { }
                        return false;
                    });
                    const lowered = [];
                    candidates.forEach(el => {
                        const s = getComputedStyle(el);
                        const z = parseInt(s.zIndex || '0') || 0;
                        const r = el.getBoundingClientRect();
                        const overlap = !(r.right < rect.left || r.left > rect.right || r.bottom < rect.top || r.top > rect.bottom);
                        if (overlap || z > (parseInt(getComputedStyle(projectSelect).zIndex||'0')||0)) {
                            el.setAttribute('data-orig-z', String(z));
                            el.style.zIndex = '1';
                            lowered.push(el);
                        }
                    });
                    const restore = () => {
                        lowered.forEach(el => {
                            const orig = el.getAttribute('data-orig-z');
                            if (orig !== null) { el.style.zIndex = orig || ''; el.removeAttribute('data-orig-z'); }
                        });
                        projectSelect.removeEventListener('blur', restore);
                    };
                    projectSelect.addEventListener('blur', restore);
                } catch (err) { console.error('overlay adjust failed', err); }
            });

            // Fullscreen Preview
            const previewContainer = document.querySelector('.preview-container');
            const fullscreenPreviewModal = document.getElementById('fullscreenPreviewModal');
            const fullscreenPreviewImg = document.getElementById('fullscreenPreviewImg');
            const fullscreenPreviewClose = document.getElementById('fullscreenPreviewClose');

            if (previewContainer) {
                previewContainer.addEventListener('click', () => {
                    const triangleImg = document.getElementById('trianglePreviewImg');
                    if (triangleImg && triangleImg.style.display !== 'none' && triangleImg.src) {
                        fullscreenPreviewImg.src = triangleImg.src;
                        fullscreenPreviewModal.classList.add('active');
                    }
                });

                previewContainer.addEventListener('mouseenter', () => {
                    const triangleImg = document.getElementById('trianglePreviewImg');
                    const previewTooltip = document.getElementById('previewTooltip');
                    if (triangleImg && triangleImg.style.display !== 'none') {
                        if (previewTooltip) previewTooltip.style.display = 'block';
                    }
                });

                previewContainer.addEventListener('mouseleave', () => {
                    const previewTooltip = document.getElementById('previewTooltip');
                    if (previewTooltip) previewTooltip.style.display = 'none';
                });
            }

            fullscreenPreviewClose.addEventListener('click', () => {
                fullscreenPreviewModal.classList.remove('active');
            });

            fullscreenPreviewModal.addEventListener('click', (e) => {
                if (e.target === fullscreenPreviewModal) {
                    fullscreenPreviewModal.classList.remove('active');
                }
            });

            // wire pending comments buttons (if present) — review only
            document.getElementById('pendingCommentsReviewBtn')?.addEventListener('click', () => showPendingComments('review'));

            // modal close
            document.getElementById('pendingCommentsModalClose')?.addEventListener('click', () => {
                const m = document.getElementById('pendingCommentsModal'); if (m) closeModal(m);
            });
            document.getElementById('pendingCommentsModal')?.addEventListener('click', (e) => { if (e.target.id === 'pendingCommentsModal') { const m = document.getElementById('pendingCommentsModal'); if (m) closeModal(m); } });

            // hide any useless top 'Edit' buttons inside page headers
            document.querySelectorAll('.page-header .action-btn').forEach(b => {
                try { if ((b.textContent || '').trim().toLowerCase().includes('edit')) b.remove(); } catch(e){}
            });

            // Insert global loader and toasts container
            if (!document.getElementById('globalLoader')) {
                const g = document.createElement('div'); g.id = 'globalLoader'; g.style.display = 'none'; g.innerHTML = '<div class="spinner"></div>'; document.body.appendChild(g);
            }
            if (!document.getElementById('toasts')) {
                const t = document.createElement('div'); t.id = 'toasts'; document.body.appendChild(t);
            }

            // Comment submit handlers
            document.getElementById('submitCommentReview')?.addEventListener('click', async () => {
                const text = (document.getElementById('commentTextReview').value || '').trim();
                if (!text) return;
                await apiPost('comment_add', { project_id: currentProjectId, section: 'review', comment_text: text });
                document.getElementById('commentTextReview').value = '';
                await loadComments(currentProjectId, 'review', 'commentsReview');
            });

            // construction/security comment handlers intentionally removed to keep UI disabled for users

            await refreshProjectContent();

            // Overlay debug tool (hidden by default) - enable with ?debug_overlays=1
            (function(){
                try {
                    const params = new URLSearchParams(location.search);
                    if (!params.get('debug_overlays')) return;
                    const dbg = document.createElement('div');
                    dbg.id = 'overlayDebugTool';
                    dbg.style.cssText = 'position:fixed;left:12px;bottom:12px;z-index:20000;background:rgba(0,0,0,0.6);color:#fff;padding:8px;border-radius:8px;font-size:13px;max-width:360px;backdrop-filter: blur(4px);';
                    dbg.innerHTML = `<div style="display:flex;align-items:center;gap:8px;margin-bottom:6px"><strong>Overlay Debug</strong><button id="overlayRefreshBtn" style="margin-left:auto;padding:6px 8px;border-radius:8px;">Refresh</button></div><div id="overlayList" style="max-height:280px;overflow:auto"></div>`;
                    document.body.appendChild(dbg);
                    const list = dbg.querySelector('#overlayList');
                    const refresh = () => {
                        list.innerHTML = '';
                        const els = Array.from(document.querySelectorAll('body *'))
                            .filter(e => e instanceof HTMLElement)
                            .filter(e => {
                                const s = getComputedStyle(e);
                                if (!s) return false;
                                const pos = s.position;
                                if (pos !== 'fixed' && pos !== 'absolute' && pos !== 'sticky') return false;
                                const z = parseInt(s.zIndex || '0') || 0;
                                if (z < 100) return false;
                                if (s.display === 'none' || s.visibility === 'hidden' || (e.offsetWidth===0 && e.offsetHeight===0)) return false;
                                return true;
                            });
                        if (!els.length) { list.innerHTML = '<div style="color:#9bb">No high-z overlays found.</div>'; return; }
                        els.forEach((el) => {
                            const rect = el.getBoundingClientRect();
                            const s = getComputedStyle(el);
                            const row = document.createElement('div');
                            row.style.cssText = 'display:flex;align-items:center;gap:8px;padding:6px;border-radius:6px;border:1px solid rgba(255,255,255,0.06);margin-bottom:6px;background:rgba(255,255,255,0.02)';
                            row.innerHTML = `<div style="flex:1;min-width:0"><div style="font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${el.tagName.toLowerCase()}${el.id?('#'+el.id):''}${el.className?(' .' + el.className.split(' ').join('.')):''}</div><div style="font-size:12px;color:#9bb">pos:${s.position} z:${s.zIndex} ${Math.round(rect.width)}x${Math.round(rect.height)} @${Math.round(rect.left)},${Math.round(rect.top)}</div></div>`;
                            const hideBtn = document.createElement('button'); hideBtn.textContent = 'Hide'; hideBtn.className='action-btn'; hideBtn.style.padding='6px 8px';
                            const showBtn = document.createElement('button'); showBtn.textContent = 'Show'; showBtn.className='action-btn'; showBtn.style.padding='6px 8px'; showBtn.style.display='none';
                            hideBtn.addEventListener('click', () => { el.dataset._prev_display = el.style.display || ''; el.style.display = 'none'; hideBtn.style.display='none'; showBtn.style.display='inline-flex'; });
                            showBtn.addEventListener('click', () => { el.style.display = el.dataset._prev_display || ''; hideBtn.style.display='inline-flex'; showBtn.style.display='none'; });
                            row.appendChild(hideBtn); row.appendChild(showBtn);
                            list.appendChild(row);
                        });
                    };
                    dbg.querySelector('#overlayRefreshBtn').addEventListener('click', refresh);
                    setTimeout(refresh, 60);
                } catch(e){ console.error('overlay debug init failed', e); }
            })();

            // Load correct section on refresh
            const hash = (location.hash || '#dashboard').replace('#', '');
            const matchingNav = document.querySelector(`.nav-menu .nav-item[href=\"#${hash}\"]`);
            if (matchingNav) {
                navItems.forEach(n => n.classList.remove('active'));
                matchingNav.classList.add('active');
                showPage(hash);
            } else {
                showPage('dashboard');
            }
        });
    </script>
</body>
</html>
