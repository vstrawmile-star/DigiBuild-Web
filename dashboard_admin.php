<?php
// Ensure consistent session configuration
$sessionPath = __DIR__ . '/sessions';
if (is_dir($sessionPath) && is_writable($sessionPath)) {
    session_save_path($sessionPath);
}
// Configure session for better persistence
ini_set('session.cookie_lifetime', 86400); // 24 hours
ini_set('session.gc_maxlifetime', 86400); // 24 hours
session_start();
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: admin_login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigiBuild - Executive VR-BIM Platform (Admin)</title>
    <link rel="icon" type="image/png" href="logo1.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Load our theme LAST so it overrides Bootstrap defaults (prevents white overlays) -->
    <link rel="stylesheet" href="styles.css">
    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
    <script type="importmap">
    {
        "imports": {
            "three": "https://unpkg.com/three@0.158.0/build/three.module.js"
        }
    }
    </script>
    <script type="module">
        // Preload example helper modules (they import 'three' which is resolved by the importmap)
        try {
            import('https://unpkg.com/three@0.158.0/examples/jsm/loaders/GLTFLoader.js').then(m => { window._GLTFLoader = m.GLTFLoader || m.default || m; }).catch(() => {});
            import('https://unpkg.com/three@0.158.0/examples/jsm/controls/OrbitControls.js').then(m => { window._OrbitControls = m.OrbitControls || m.default || m; }).catch(() => {});
        } catch (e) { /* ignore preload errors; handled later */ }
    </script>
</head>
<body>
    <!-- Navigation -->
    <nav class="executive-nav">
        <div class="nav-container">
            <div class="logo-section">
                <div class="logo">
                    <img src="logo1.png" alt="DigiBuild" class="nav-logo-img">
                    <span>DigiBuild</span>
                </div>
                <div class="user-section">
                    <div class="user-info">
                        <img src="https://picsum.photos/seed/admin/40/40.jpg" alt="Admin User" class="user-avatar">
                        <div style="display:flex;flex-direction:column;line-height:1.1">
                            <span class="user-name"><?php echo htmlspecialchars($_SESSION['name'] ?? 'Admin'); ?></span>
                            <span class="user-title">VR Consultant</span>
                        </div>
                    </div>

                    
                </div>
            </div>

            <div class="nav-menu">
                <a href="#dashboard" class="nav-item active" data-page="dashboard"><span>Dashboard</span></a>
                <a href="#overview" class="nav-item" data-page="overview"><span>VR Section</span></a>
                <a href="#vr" class="nav-item" data-page="vr"><span>VR Walkthrough</span></a>
                <a href="#review" class="nav-item" data-page="review"><span>Design Review</span></a>
                <a href="#construction" class="nav-item" data-page="construction"><span>Construction & Safety</span></a>
                <a href="#security" class="nav-item" data-page="security"><span>Access & Security</span></a>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="main-content">
        <!-- Dashboard -->
        <div id="dashboard" class="page active">
            <div class="page-header">
                <h1>Executive Dashboard</h1>
                <p>Progress overview</p>
            </div>

            <!-- Project Preview + Progress (landscape preview, right-aligned header + compact progress rectangles) -->
            <div class="preview-and-progress" style="display:flex;gap:18px;align-items:center;margin-top:6px;flex-wrap:wrap;">
                <div class="triangle-preview" style="flex:1;min-width:320px;max-width:calc(100% - 300px);">
                    <div class="triangle-container preview-container" style="cursor:pointer;position:relative;aspect-ratio:16/9;min-height:320px;border-radius:12px;overflow:hidden;width:100%;">
                        <img id="trianglePreviewImg" class="triangle-image" src="" alt="Project Preview" style="display:none;width:100%;height:100%;object-fit:cover;">
                        <div id="trianglePreviewPlaceholder" class="triangle-image-placeholder" style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                            <div>
                                <div style="font-size:16px;color:var(--muted);margin-bottom:8px;">📐 Project Preview</div>
                                <div style="font-size:15px;">Select or upload a project</div>
                            </div>
                        </div>
                        <div id="previewTooltip" class="preview-tooltip" style="display:none;"></div>
                    </div>
                </div>

                <div class="preview-progress" style="flex:0 0 300px;display:flex;flex-direction:column;gap:10px;justify-content:flex-start;height:auto;max-height:540px;overflow:hidden;">
                    <div style="width:100%;text-align:right;padding-right:4px;">
                        <div id="previewTitle" style="font-size:16px;font-weight:800;line-height:1;">—</div>
                        <div id="previewSubtitle" style="font-size:12px;color:var(--muted);margin-top:6px;">Project progress so far:</div>
                    </div>
                    <hr style="width:100%;border:0;border-top:1px solid rgba(255,255,255,0.06);margin:8px 0;">
                    <div class="bars-column" style="display:flex;flex-direction:column;gap:10px;width:100%;">
                        <div class="progress-rect" style="background:var(--card);padding:10px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.22);width:100%;display:flex;flex-direction:column;justify-content:center;">
                            <div style="font-weight:700;text-align:right;">Overall</div>
                            <div style="margin-top:8px;display:flex;align-items:center;gap:8px;justify-content:flex-end;">
                                <div style="flex:1;background:rgba(255,255,255,0.06);height:12px;border-radius:8px;overflow:hidden;margin-left:6px;margin-right:6px;">
                                    <div id="rectOverallFill" style="height:100%;width:87%;background:linear-gradient(90deg,#00d1b2,#0066ff);"></div>
                                </div>
                                <div style="width:40px;text-align:right;font-weight:700;color:var(--muted);">87%</div>
                            </div>
                        </div>

                        <div class="progress-rect" style="background:var(--card);padding:10px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.18);width:100%;display:flex;flex-direction:column;justify-content:center;">
                            <div style="font-weight:700;text-align:right;">Structure</div>
                            <div style="margin-top:8px;display:flex;align-items:center;gap:8px;justify-content:flex-end;">
                                <div style="flex:1;background:rgba(255,255,255,0.04);height:10px;border-radius:8px;overflow:hidden;margin-left:6px;margin-right:6px;">
                                    <div style="height:100%;width:92%;background:#4caf50;"></div>
                                </div>
                                <div style="width:40px;text-align:right;color:var(--muted);">92%</div>
                            </div>
                        </div>

                        <div class="progress-rect" style="background:var(--card);padding:10px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.16);width:100%;display:flex;flex-direction:column;justify-content:center;">
                            <div style="font-weight:700;text-align:right;">MEP</div>
                            <div style="margin-top:8px;display:flex;align-items:center;gap:8px;justify-content:flex-end;">
                                <div style="flex:1;background:rgba(255,255,255,0.04);height:10px;border-radius:8px;overflow:hidden;margin-left:6px;margin-right:6px;">
                                    <div style="height:100%;width:64%;background:#ff9800;"></div>
                                </div>
                                <div style="width:40px;text-align:right;color:var(--muted);">64%</div>
                            </div>
                        </div>

                        <div class="progress-rect" style="background:var(--card);padding:10px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.14);width:100%;display:flex;flex-direction:column;justify-content:center;">
                            <div style="font-weight:700;text-align:right;">Finishes</div>
                            <div style="margin-top:8px;display:flex;align-items:center;gap:8px;justify-content:flex-end;">
                                <div style="flex:1;background:rgba(255,255,255,0.04);height:10px;border-radius:8px;overflow:hidden;margin-left:6px;margin-right:6px;">
                                    <div style="height:100%;width:38%;background:#d32f2f;"></div>
                                </div>
                                <div style="width:40px;text-align:right;color:var(--muted);">38%</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="status-card primary">
                    <div class="card-header">
                        <i class="fas fa-building"></i>
                        <h2 id="projectName">Tech Tower Project</h2>
                        <button id="editProgressBtn" class="action-btn" title="Edit project progress" style="margin-left:12px"><i class="fas fa-edit"></i></button>
                    </div>
                    <div class="status-indicator">
                        <span class="status-text">Project Status</span>
                        <span class="status-value" id="projectProgressValue">87% Complete</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" id="projectProgressFill" style="width: 87%"></div>
                    </div>
                    <div class="quick-actions">
                        <button class="action-btn vr-btn">
                            <i class="fas fa-vr-cardboard"></i>
                            <span>Quick VR View</span>
                        </button>
                        <button class="action-btn review-btn">
                            <i class="fas fa-clipboard-check"></i>
                            <span>Approve Phase</span>
                        </button>
                        <!-- Admin customization now available via the section button below -->
                    </div>
                </div>

                <div class="status-card secondary">
                    <div class="card-header">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h2>Risk Management</h2>
                        <button id="editRisksBtn" class="action-btn" title="Edit risks" style="margin-left:12px"><i class="fas fa-edit"></i></button>
                    </div>
                    <div id="riskList" class="risk-list"></div>
                </div>

                <div class="status-card tertiary">
                    <div class="card-header">
                        <i class="fas fa-calendar-check"></i>
                        <h2>Milestone Progress</h2>
                        <button id="editMilestonesBtn" class="action-btn" title="Edit milestones" style="margin-left:12px"><i class="fas fa-edit"></i></button>
                    </div>
                    <div class="milestone-list" id="milestoneList"></div>
                </div>
            </div> 

            <div class="stats-container">
                <div class="stat-item">
                    <div class="stat-icon"><i class="fas fa-tasks"></i></div>
                    <div class="stat-content">
                        <div id="statBudgetValue" class="stat-value">72%</div>
                        <div class="stat-label">Deliverables Completed</div>
                        <div class="stat-progress"><div id="statBudgetBar" class="stat-bar" style="width: 72%"></div></div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-content">
                        <div id="statTeamValue" class="stat-value">142</div>
                        <div class="stat-label">Team Members</div>
                        <div class="stat-progress"><div id="statTeamBar" class="stat-bar" style="width: 89%"></div></div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                    <div class="stat-content">
                        <div id="statDaysValue" class="stat-value">45</div>
                        <div class="stat-label">Days Remaining</div>
                        <div class="stat-progress"><div id="statDaysBar" class="stat-bar" style="width: 62%"></div></div>
                    </div>
                </div>
            </div>
            <div style="display:flex;justify-content:flex-end;margin-top:8px;gap:8px;">
                <button id="editStatsBtn" class="action-btn" title="Edit stats"><i class="fas fa-edit"></i><span style="margin-left:6px">Edit Stats</span></button>
                <button id="editProgressBtnSide" class="action-btn" title="Edit progress"><i class="fas fa-tachometer-alt"></i><span style="margin-left:6px">Edit Progress</span></button>
            </div>

                        <!-- Generic floating edit modal -->
                        <div id="editFieldModal" style="position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:10000;background:rgba(0,0,0,0.55);backdrop-filter: blur(4px);">
                            <div style="background:var(--card);border:1px solid rgba(255,255,255,0.12);border-radius:12px;max-width:720px;width:96%;padding:18px;box-shadow:0 10px 30px rgba(0,0,0,0.4);">
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                                    <h3 id="editFieldTitle" style="margin:0">Edit</h3>
                                    <button id="editFieldClose" class="action-btn" style="padding:6px 10px;"><i class="fas fa-times"></i></button>
                                </div>
                                <div id="editFieldBody" style="margin-top:12px;max-height:60vh;overflow:auto"></div>
                                <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:14px;">
                                    <button id="editFieldSave" class="action-btn primary"><i class="fas fa-save"></i><span style="margin-left:6px">Save</span></button>
                                </div>
                            </div>
                        </div>

                        <!-- Rename Project Modal -->
                        <div id="renameProjectModal" style="position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:10000;background:rgba(0,0,0,0.55);backdrop-filter: blur(4px);">
                            <div style="background:var(--card);border:1px solid rgba(255,255,255,0.12);border-radius:12px;max-width:500px;width:96%;padding:18px;box-shadow:0 10px 30px rgba(0,0,0,0.4);">
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                                    <h3 style="margin:0">Rename Project</h3>
                                    <button id="renameProjectClose" class="action-btn" style="padding:6px 10px;"><i class="fas fa-times"></i></button>
                                </div>
                                <div style="margin-top:18px;">
                                    <label class="hint-text" for="renameProjectInput">New project name</label>
                                    <input id="renameProjectInput" type="text" placeholder="e.g., Tech Tower Project" style="width:100%;padding:10px 12px;margin-top:8px;border-radius:12px;border:1px solid rgba(255,255,255,0.10);background:rgba(5,32,51,0.75);color:var(--text);outline:none">
                                </div>
                                <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
                                    <button id="renameProjectCancel" class="action-btn">Cancel</button>
                                    <button id="renameProjectConfirm" class="action-btn primary"><i class="fas fa-check"></i><span style="margin-left:6px">Confirm</span></button>
                                </div>
                            </div>
                        </div>

                        <!-- Switch Project Confirmation Modal -->
                        <div id="switchProjectModal" style="position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:20000;background:rgba(0,0,0,0.75);backdrop-filter: blur(6px);">
                            <div style="background:var(--card);border:1px solid rgba(255,255,255,0.12);border-radius:12px;max-width:450px;width:96%;padding:18px;box-shadow:0 10px 30px rgba(0,0,0,0.4);position:relative;z-index:20001;">
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                                    <h3 style="margin:0">Switch Project</h3>
                                    <button id="switchProjectClose" class="action-btn" style="padding:6px 10px;"><i class="fas fa-times"></i></button>
                                </div>
                                <div style="margin-top:18px;">
                                    <p id="switchProjectMessage" style="margin:0;color:var(--text);line-height:1.5;">Are you sure you want to switch to this project?</p>
                                </div>
                                <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
                                    <button id="switchProjectCancel" class="action-btn">Cancel</button>
                                    <button id="switchProjectConfirm" class="action-btn primary"><i class="fas fa-arrow-right"></i><span style="margin-left:6px">Proceed</span></button>
                                </div>
                            </div>
                        </div>

            <!-- Projects/Building Models & Admin Customization -->
            <div class="status-card" style="margin-top:28px;">
                <div class="card-header">
                    <i class="fas fa-sliders-h"></i>
                    <h2>Projects/Building Models</h2>
                </div>
                <div class="hint-text" style="margin-top:10px;">
                    Configure display info + manage multiple building models.
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                    <div>
                        <div class="hint-text">Switch which building model the dashboard shows.</div>
                    </div>
                    <div class="project-select-wrapper" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
                        <select id="projectSelect" class="project-select" style="min-width:260px;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,0.10);background:rgba(5,32,51,0.9);color:var(--text);outline:none">
                            <option value="">Select project…</option>
                        </select>
                        <button id="addProjectBtn" class="action-btn"><i class="fas fa-plus"></i><span>New Project</span></button>
                        <button id="refreshProjectsBtn" class="action-btn" title="Refresh projects from database"><i class="fas fa-sync"></i><span>Refresh</span></button>
                        <button id="removeProjectBtn" class="action-btn"><i class="fas fa-trash"></i><span>Remove</span></button>
                        <button id="deleteModelFilesBtn" class="action-btn"><i class="fas fa-file-circle-xmark"></i><span>Clear Models</span></button>
                        <button id="saveAdminCustomize" class="action-btn primary"><i class="fas fa-save"></i><span>Save</span></button>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:12px;">
                    <div>
                        <label class="hint-text">Project name</label>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div id="projectNameDisplay" style="width:100%;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,0.10);background:rgba(5,32,51,0.75);color:var(--text);display:flex;align-items:center;min-height:40px;">—</div>
                            <button id="renameProjectBtn" class="action-btn" title="Rename project" style="padding:10px 12px;white-space:nowrap;"><i class="fas fa-edit"></i><span>Rename</span></button>
                        </div>
                    </div>
                    <div>
                        <label class="hint-text" for="projectProgressInput">Progress (%)</label>
                        <input id="projectProgressInput" type="number" min="0" max="100" placeholder="87" style="width:100%;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,0.10);background:rgba(5,32,51,0.75);color:var(--text);outline:none">
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">
                        <div>
                            <label class="hint-text">Preview Image</label>
                            <div style="display:flex;gap:8px;align-items:center">
                                <input id="uploadPreviewInput" type="file" accept=".jpg,.jpeg,.png,.webp" style="display:none">
                                <button id="uploadPreviewBtn" class="action-btn"><i class="fas fa-image"></i><span>Upload Picture</span></button>
                                <span id="uploadPreviewStatus" class="hint-text" style="margin-left:8px;"></span>
                            </div>
                        </div>
                        <div>
                            <label class="hint-text">3D Model</label>
                            <div style="display:flex;gap:8px;align-items:center">
                                <input id="uploadModelInput" type="file" accept=".glb,.gltf" style="display:none">
                                <button id="uploadModelBtn" class="action-btn"><i class="fas fa-upload"></i><span>Upload 3D Model</span></button>
                                <span id="uploadModelStatus" class="hint-text" style="margin-left:8px;"></span>
                            </div>
                        </div>
                        <div>
                            <label class="hint-text">VR Walkthrough</label>
                            <div style="display:flex;gap:8px;align-items:center">
                                <input id="uploadWalkInput" type="file" accept=".glb,.gltf" style="display:none">
                                <button id="uploadWalkBtn" class="action-btn"><i class="fas fa-upload"></i><span>Upload VR Model</span></button>
                                <span id="uploadWalkStatus" class="hint-text" style="margin-left:8px;"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <hr style="border:0;border-top:1px solid rgba(255,255,255,0.08);margin:14px 0">
                <div class="card-header">
                    <i class="fas fa-sliders-h"></i>
                    <h2>Admin Customization</h2>
                </div>

                <div style="display:flex;justify-content:flex-start;margin-top:12px;gap:10px;flex-wrap:wrap;">
                    <button id="openAdminCustomizeInline" class="action-btn"><i class="fas fa-user-cog"></i><span style="margin-left:8px">Admin Customization</span></button>
                    <a class="logout-btn" href="logout.php" style="display:inline-flex;align-items:center;text-decoration:none">Logout</a>
                </div>
            </div>
        </div>

        <!-- Project Overview -->
        <div id="overview" class="page" style="margin-top:28px;">
            <div class="page-header">
                <h1>VR Section</h1>
                <p>Goals, milestones, and visual model preview</p>
            </div>
            <div class="status-card" style="margin-top:16px;">
                <div class="card-header">
                    <i class="fas fa-cube"></i>
                    <h2>3D Model Preview</h2>
                </div>
                <div style="margin-top:12px;">
                    <model-viewer
                        id="modelViewer"
                        src="model.glb"
                        alt="Project 3D model"
                        camera-controls
                        auto-rotate
                        exposure="1"
                        style="width:100%; height:420px; background-color:#0b1922; border-radius:12px; border:1px solid rgba(255,255,255,0.06);">
                    </model-viewer>
                    <div class="model-actions">
                        <button id="fullscreenBtn" class="view-3d-btn">
                            <i class="fas fa-expand"></i>
                            <span>Full Screen View</span>
                        </button>
                        <button id="showQrBtnOverview" class="action-btn"><i class="fas fa-qrcode"></i><span>Show QR</span></button>
                    </div>
                    <div class="hint-text" style="margin-top:10px;">
                        Put your model file as <code>model.glb</code> in the project folder (optional).
                    </div>
                    <div class="vr-instructions" style="margin-top:12px;padding:12px;border-radius:8px;background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.03);">
                        <strong>Connecting Oculus Quest — Quick Guide</strong>
                        <ol style="margin-top:8px;margin-left:18px;color:var(--muted);">
                            <li>Prepare your model: export from Revit/Autodesk as glTF/GLB (or upload to Autodesk Forge/BIM 360 and translate via Model Derivative).</li>
                            <li>Browser-based VR (fast): host the <code>.glb</code> on a web page with a WebXR viewer (or use Forge Viewer with its WebXR extension). Open that page in the Oculus Browser on the Quest and enter immersive VR.</li>
                            <li>Native app (advanced): import FBX/GLB into Unity, add the Oculus Integration, build and sideload the APK to Quest (or use Oculus Link/Air Link to run from PC).</li>
                            <li>Tips: prefer glTF for web viewing, optimize geometry/textures, and test in the Oculus Browser's WebXR mode for the simplest workflow.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fullscreen Image Preview Modal -->
        <div id="fullscreenPreviewModal" class="crop-modal-overlay">
            <div style="position:relative;max-width:98vw;max-height:98vh;display:flex;flex-direction:column;">
                <button id="fullscreenPreviewClose" style="position:absolute;top:-40px;right:0;background:none;border:none;color:var(--accent);font-size:28px;cursor:pointer;z-index:10001;width:40px;height:40px;display:flex;align-items:center;justify-content:center;" title="Close"><i class="fas fa-times"></i></button>
                <img id="fullscreenPreviewImg" src="" alt="Project Preview" style="max-width:100%;max-height:95vh;object-fit:contain;border-radius:12px;">
            </div>
        </div>

        <!-- Image Cropper Modal -->
        <div id="imageCropperModal" class="crop-modal-overlay">
            <div class="crop-modal-box">
                <div class="crop-modal-header">
                    <h3>Crop Preview Image</h3>
                    <button class="crop-modal-close" id="cropModalClose">&times;</button>
                </div>
                <div class="crop-controls">
                    <span class="hint-text">Aspect Ratio:</span>
                    <button class="crop-ratio-btn active" data-ratio="16/9">16:9</button>
                    <button class="crop-ratio-btn" data-ratio="4/3">4:3</button>
                    <button class="crop-ratio-btn" data-ratio="1/1">1:1</button>
                    <button class="crop-ratio-btn" data-ratio="free">Free</button>
                </div>
                <div class="crop-slider-group">
                    <label for="cropZoomSlider">Zoom:</label>
                    <input type="range" id="cropZoomSlider" min="1" max="3" step="0.1" value="1">
                    <span id="cropZoomValue" style="min-width:40px;text-align:right;font-size:12px;color:var(--muted)\">100%</span>
                </div>
                <div class="crop-container">
                    <img id="cropImage" class="crop-image" src="" alt="Crop preview">
                </div>
                <div style="margin-top:14px;padding:14px;background:rgba(0,255,102,0.05);border-radius:10px;border:1px solid rgba(0,255,102,0.15);">
                    <div class="hint-text">Preview below confirms your final image:</div>
                    <div id="cropPreviewContainer" style="margin-top:10px;display:none;">
                        <canvas id="cropPreviewCanvas" style="max-width:100%;border-radius:8px;border:1px solid rgba(255,255,255,0.10);"></canvas>
                    </div>
                </div>
                <div class="crop-actions">
                    <button id="cropCancel" class="action-btn">Cancel</button>
                    <button id="cropApply" class="action-btn primary"><i class="fas fa-check"></i><span>Looks Good</span></button>
                    <button id="cropSave" class="action-btn primary" style="display:none;"><i class="fas fa-save"></i><span>Save Image</span></button>
                    <button id="cropTryAgain" class="action-btn" style="display:none;">Try Again</button>
                </div>
            </div>
        </div>

        <!-- Project Overview -->
        <div id="overview" class="page" style="margin-top:28px;">
            <div class="page-header">
                <h1>VR Section</h1>
                <p>Goals, milestones, and visual model preview</p>
            </div>
            <div class="status-card" style="margin-top:16px;">
                <div class="card-header">
                    <i class="fas fa-cube"></i>
                    <h2>3D Model Preview</h2>
                </div>
                <div style="margin-top:12px;">
                    <model-viewer
                        id="modelViewer"
                        src="model.glb"
                        alt="Project 3D model"
                        camera-controls
                        auto-rotate
                        exposure="1"
                        style="width:100%; height:420px; background-color:#0b1922; border-radius:12px; border:1px solid rgba(255,255,255,0.06);">
                    </model-viewer>
                    <div class="model-actions">
                        <button id="fullscreenBtn" class="view-3d-btn">
                            <i class="fas fa-expand"></i>
                            <span>Full Screen View</span>
                        </button>
                    </div>
                    <div class="hint-text" style="margin-top:10px;">
                        Put your model file as <code>model.glb</code> in the project folder (optional).
                    </div>
                    <div class="vr-instructions" style="margin-top:12px;padding:12px;border-radius:8px;background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.03);">
                        <strong>Connecting Oculus Quest — Quick Guide</strong>
                        <ol style="margin-top:8px;margin-left:18px;color:var(--muted);">
                            <li>Prepare your model: export from Revit/Autodesk as glTF/GLB (or upload to Autodesk Forge/BIM 360 and translate via Model Derivative).</li>
                            <li>Browser-based VR (fast): host the <code>.glb</code> on a web page with a WebXR viewer (or use Forge Viewer with its WebXR extension). Open that page in the Oculus Browser on the Quest and enter immersive VR.</li>
                            <li>Native app (advanced): import FBX/GLB into Unity, add the Oculus Integration, build and sideload the APK to Quest (or use Oculus Link/Air Link to run from PC).</li>
                            <li>Tips: prefer glTF for web viewing, optimize geometry/textures, and test in the Oculus Browser's WebXR mode for the simplest workflow.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- VR Walkthrough -->
        <div id="vr" class="page" style="margin-top:28px;">
            <div class="page-header">
                <h1>VR Walkthrough</h1>
                <p>Guided immersive review with layer controls and annotations</p>
            </div>
            <div class="status-card" style="margin-top:16px;">
                <div class="card-header">
                    <i class="fas fa-vr-cardboard"></i>
                    <h2>Walkthrough Viewer</h2>
                </div>
                <div style="margin-top:12px;">
                    <div style="display:grid;grid-template-columns:1fr 220px;gap:12px;align-items:start;">
                        <div>
                            <div id="threeMapContainer" style="width:100%; height:560px; background-color:#081316; border-radius:12px; border:1px solid rgba(255,255,255,0.06); overflow:hidden;">
                                <!-- Three.js renderer will be mounted here -->
                            </div>
                            <div style="margin-top:8px;display:flex;gap:8px;align-items:center;">
                                <button id="mapZoomIn" class="action-btn"><i class="fas fa-search-plus"></i></button>
                                <button id="mapZoomOut" class="action-btn"><i class="fas fa-search-minus"></i></button>
                                <button id="mapResetView" class="action-btn"><i class="fas fa-undo"></i><span style="margin-left:6px">Reset View</span></button>
                                <button id="walkthroughFullscreenBtn" class="view-3d-btn" style="margin-left:auto;"><i class="fas fa-expand"></i><span>Full Screen</span></button>
                            </div>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:12px;">
                            <div style="font-weight:800">Mini Map</div>
                            <canvas id="miniMapCanvas" width="220" height="220" style="width:220px;height:220px;border-radius:8px;border:1px solid rgba(255,255,255,0.06);background:#071014;display:block;"></canvas>
                            <div style="font-weight:700">Points of Interest</div>
                            <div id="mapHotspotsList" style="display:flex;flex-direction:column;gap:8px;">
                                <!-- Hotspots injected by JS -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Design Review -->
        <div id="review" class="page" style="margin-top:28px;">
            <div class="page-header">
                <h1>Design Review</h1>
                <p>Clash summary and approval status</p>
            </div>
            <div class="status-card" style="margin-top:16px;">
                <div class="card-header" style="justify-content:space-between; align-items:center;">
                    <div style="display:flex;align-items:center;gap:10px">
                        <i class="fas fa-clipboard-check"></i>
                        <h2 style="margin:0">Review</h2>
                    </div>
                    <div style="display:flex;gap:10px;align-items:center">
                        <button id="reviewEditBtn" class="action-btn"><i class="fas fa-pen"></i><span>Edit</span></button>
                        <button id="reviewSaveBtn" class="action-btn primary" style="display:none"><i class="fas fa-save"></i><span>Save</span></button>
                    </div>
                </div>
                                <div class="hint-text" style="margin-top:8px;">Use the editor to update the Design Review content.</div>
                                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:8px;">
                                        <button id="reviewOpenEdit" class="action-btn"><i class="fas fa-pen"></i><span style="margin-left:6px">Edit Review</span></button>
                                </div>
                                <div id="reviewRender" style="margin-top:14px;"></div>
                                <div style="margin-top:12px;"><button id="adminPendingCommentsBtn" class="action-btn" style="background:#ffb400;color:#000;padding:8px 10px;border-radius:8px;">View Pending Comments</button></div>
                                <div id="reviewPendingContainer" style="margin-top:8px;"></div>
                                <div id="adminComments" style="margin-top:18px;"></div>
            </div>
        </div>

                <!-- Review edit modal -->
                <div id="reviewEditModal" style="position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:10000;background:rgba(0,0,0,0.55);backdrop-filter: blur(4px);">
                    <div style="background:var(--card);border:1px solid rgba(255,255,255,0.12);border-radius:12px;max-width:900px;width:96%;padding:18px;box-shadow:0 10px 30px rgba(0,0,0,0.4);max-height:80vh;overflow:auto;">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                            <h3 style="margin:0">Edit Design Review</h3>
                            <button id="reviewEditClose" class="action-btn" style="padding:6px 10px;"><i class="fas fa-times"></i></button>
                        </div>
                        <div style="margin-top:12px;display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                            <div>
                                <label class="hint-text">Approval Label</label>
                                <input id="reviewApprovalLabel" type="text" style="width:100%;padding:8px;border-radius:8px" />
                            </div>
                            <div>
                                <label class="hint-text">Resolution Rate</label>
                                <input id="reviewResolutionRate" type="text" style="width:100%;padding:8px;border-radius:8px" />
                            </div>
                            <div>
                                <label class="hint-text">Critical Clashes</label>
                                <input id="reviewCritical" type="number" min="0" style="width:100%;padding:8px;border-radius:8px" />
                            </div>
                            <div>
                                <label class="hint-text">Minor Clashes</label>
                                <input id="reviewMinor" type="number" min="0" style="width:100%;padding:8px;border-radius:8px" />
                            </div>
                        </div>
                        <div style="margin-top:12px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <div style="font-weight:900">Issues</div>
                                <button id="reviewAddIssue" class="action-btn"><i class="fas fa-plus"></i><span style="margin-left:6px">Add Issue</span></button>
                            </div>
                            <div id="reviewIssuesList" style="margin-top:10px;"></div>
                        </div>
                        <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:12px;">
                            <button id="reviewEditSave" class="action-btn primary"><i class="fas fa-save"></i><span style="margin-left:6px">Save Review</span></button>
                        </div>
                    </div>
                </div>

                <!-- Issue editor modal -->
                <div id="issueEditModal" style="position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:11000;background:rgba(0,0,0,0.55);backdrop-filter: blur(4px);">
                    <div style="background:var(--card);border:1px solid rgba(255,255,255,0.12);border-radius:12px;max-width:700px;width:94%;padding:14px;box-shadow:0 10px 30px rgba(0,0,0,0.4);">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                            <h3 style="margin:0">Edit Issue</h3>
                            <button id="issueEditClose" class="action-btn"><i class="fas fa-times"></i></button>
                        </div>
                        <div style="margin-top:12px;display:grid;grid-template-columns:1fr 160px;gap:8px;">
                            <div>
                                <label class="hint-text">Title</label>
                                <input id="issueTitle" type="text" style="width:100%;padding:8px;border-radius:8px" />
                            </div>
                            <div>
                                <label class="hint-text">Severity</label>
                                <select id="issueSeverity" style="width:100%;padding:8px;border-radius:8px"><option>Minor</option><option>Major</option><option>Critical</option></select>
                            </div>
                            <div style="grid-column:1 / -1">
                                <label class="hint-text">Description</label>
                                <textarea id="issueDescription" style="width:100%;height:160px;padding:8px;border-radius:8px"></textarea>
                            </div>
                            <div>
                                <label class="hint-text">Status</label>
                                <select id="issueStatus" style="width:100%;padding:8px;border-radius:8px"><option>Open</option><option>In Progress</option><option>Resolved</option></select>
                            </div>
                        </div>
                        <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px;">
                            <button id="issueEditSave" class="action-btn primary">Save Issue</button>
                        </div>
                    </div>
                </div>

                <!-- Pending comments modal for admin -->
                <div id="adminPendingModal" style="position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:10000;background:rgba(0,0,0,0.55);backdrop-filter: blur(4px);">
                    <div style="background:var(--card);border:1px solid rgba(255,255,255,0.12);border-radius:12px;max-width:900px;width:96%;padding:18px;box-shadow:0 10px 30px rgba(0,0,0,0.4);max-height:80vh;overflow:auto;">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                            <h3 style="margin:0">Pending Design Review Comments</h3>
                            <button id="adminPendingClose" class="action-btn"><i class="fas fa-times"></i></button>
                        </div>
                        <div id="adminPendingContent" style="margin-top:12px;"></div>
                    </div>
                </div>
                    <!-- Construction & Safety editor modal -->
                    <div id="constructionEditModal" style="position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:10000;background:rgba(0,0,0,0.55);backdrop-filter: blur(4px);">
                        <div style="background:var(--card);border:1px solid rgba(255,255,255,0.12);border-radius:12px;max-width:900px;width:96%;padding:18px;box-shadow:0 10px 30px rgba(0,0,0,0.4);max-height:80vh;overflow:auto;">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                                <h3 style="margin:0">Edit Construction & Safety</h3>
                                <button id="constructionEditClose" class="action-btn" style="padding:6px 10px;"><i class="fas fa-times"></i></button>
                            </div>
                            <div style="margin-top:12px;display:grid;grid-template-columns:1fr;gap:12px;">
                                <div>
                                    <div style="display:flex;justify-content:space-between;align-items:center">
                                        <div style="font-weight:900">Phases</div>
                                        <button id="constructionAddPhase" class="action-btn small"><i class="fas fa-plus"></i><span style="margin-left:6px">Add Phase</span></button>
                                    </div>
                                    <div id="constructionPhasesList" style="margin-top:8px"></div>
                                </div>
                                <div>
                                    <div style="display:flex;justify-content:space-between;align-items:center">
                                        <div style="font-weight:900">Critical Safety Areas</div>
                                        <button id="constructionAddCritical" class="action-btn small"><i class="fas fa-plus"></i><span style="margin-left:6px">Add Area</span></button>
                                    </div>
                                    <div id="constructionCriticalList" style="margin-top:8px"></div>
                                </div>
                                <div>
                                    <div style="display:flex;justify-content:space-between;align-items:center">
                                        <div style="font-weight:900">Personnel</div>
                                        <button id="constructionAddPersonnel" class="action-btn small"><i class="fas fa-plus"></i><span style="margin-left:6px">Add Person</span></button>
                                    </div>
                                    <div id="constructionPersonnelList" style="margin-top:8px"></div>
                                </div>
                            </div>
                            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:12px;">
                                <button id="constructionEditSave" class="action-btn primary"><i class="fas fa-save"></i><span style="margin-left:6px">Save Construction</span></button>
                            </div>
                        </div>
                    </div>
                <!-- Reusable confirmation modal -->
                <div id="confirmModal" style="position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:12000;background:rgba(0,0,0,0.45);">
                    <div style="background:var(--card);color:var(--text);padding:16px;border-radius:10px;max-width:480px;width:92%;box-shadow:0 8px 24px rgba(0,0,0,0.4);">
                        <div id="confirmModalMessage" style="font-weight:700;font-size:15px;margin-bottom:12px">Confirm action</div>
                        <div style="display:flex;justify-content:flex-end;gap:8px;">
                            <button id="confirmCancel" class="action-btn">Cancel</button>
                            <button id="confirmOk" class="action-btn primary">Confirm</button>
                        </div>
                    </div>
                </div>
                <!-- Access & Security editor modal -->
                <div id="securityEditModal" style="position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:10000;background:rgba(0,0,0,0.55);backdrop-filter: blur(4px);">
                    <div style="background:var(--card);border:1px solid rgba(255,255,255,0.12);border-radius:12px;max-width:900px;width:96%;padding:18px;box-shadow:0 10px 30px rgba(0,0,0,0.4);max-height:80vh;overflow:auto;">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                            <h3 style="margin:0">Edit Access & Security</h3>
                            <button id="securityEditClose" class="action-btn" style="padding:6px 10px;"><i class="fas fa-times"></i></button>
                        </div>
                        <div style="margin-top:12px;display:grid;grid-template-columns:1fr;gap:12px;">
                            <div>
                                <div style="display:flex;justify-content:space-between;align-items:center">
                                    <div style="font-weight:900">Access Cards</div>
                                    <button id="securityAddAccess" class="action-btn small"><i class="fas fa-plus"></i><span style="margin-left:6px">Add Card</span></button>
                                </div>
                                <div id="securityAccessList" style="margin-top:8px"></div>
                            </div>
                            <div>
                                <div style="display:flex;justify-content:space-between;align-items:center">
                                    <div style="font-weight:900">Certifications</div>
                                    <button id="securityAddCert" class="action-btn small"><i class="fas fa-plus"></i><span style="margin-left:6px">Add Cert</span></button>
                                </div>
                                <div id="securityCertList" style="margin-top:8px"></div>
                            </div>
                            <div>
                                <div style="display:flex;justify-content:space-between;align-items:center">
                                    <div style="font-weight:900">Metrics</div>
                                    <button id="securityAddMetric" class="action-btn small"><i class="fas fa-plus"></i><span style="margin-left:6px">Add Metric</span></button>
                                </div>
                                <div id="securityMetricsList" style="margin-top:8px"></div>
                            </div>
                            <div>
                                <div style="display:flex;justify-content:space-between;align-items:center">
                                    <div style="font-weight:900">Active Sessions</div>
                                    <button id="securityAddSession" class="action-btn small"><i class="fas fa-plus"></i><span style="margin-left:6px">Add Session</span></button>
                                </div>
                                <div id="securitySessionsList" style="margin-top:8px"></div>
                            </div>
                        </div>
                        <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:12px;">
                            <button id="securityEditSave" class="action-btn primary"><i class="fas fa-save"></i><span style="margin-left:6px">Save Security</span></button>
                        </div>
                    </div>
                </div>

        <!-- Construction & Safety -->
        <div id="construction" class="page" style="margin-top:28px;">
            <div class="page-header">
                <h1>Construction & Safety</h1>
                <p>Sequencing visualization and risk highlights</p>
            </div>
            <div class="status-card" style="margin-top:16px;">
                <div class="card-header" style="justify-content:space-between; align-items:center;">
                    <div style="display:flex;align-items:center;gap:10px">
                        <i class="fas fa-hard-hat"></i>
                        <h2 style="margin:0">Construction & Safety</h2>
                    </div>
                    <div style="display:flex;gap:10px;align-items:center">
                        <button id="constructionEditBtn" class="action-btn"><i class="fas fa-pen"></i><span>Edit</span></button>
                        <button id="constructionSaveBtn" class="action-btn primary" style="display:none"><i class="fas fa-save"></i><span>Save</span></button>
                    </div>
                </div>
                <div class="hint-text" style="margin-top:8px;">Edit construction phases and safety details via the editor.</div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;">
                    <div class="hint-text">Manage construction phases and safety cards.</div>
                    <div>
                        <button id="constructionOpenEdit" class="action-btn"><i class="fas fa-pen"></i><span style="margin-left:6px">Edit Construction</span></button>
                    </div>
                </div>
                <div id="constructionRender" style="margin-top:14px;"></div>
                <textarea id="constructionEditor" class="json-editor" spellcheck="false" style="display:none"></textarea>
            </div>
        </div>

        <!-- Access & Security -->
        <div id="security" class="page" style="margin-top:28px;">
            <div class="page-header">
                <h1>Access & Security</h1>
                <p>Role-based access and compliance indicators</p>
            </div>
            <div class="status-card" style="margin-top:16px;">
                <div class="card-header" style="justify-content:space-between; align-items:center;">
                    <div style="display:flex;align-items:center;gap:10px">
                        <i class="fas fa-user-shield"></i>
                        <h2 style="margin:0">Access & Security</h2>
                    </div>
                    <div style="display:flex;gap:10px;align-items:center">
                        <button id="securityEditBtn" class="action-btn"><i class="fas fa-pen"></i><span>Edit</span></button>
                        <button id="securitySaveBtn" class="action-btn primary" style="display:none"><i class="fas fa-save"></i><span>Save</span></button>
                    </div>
                </div>
                <div class="hint-text" style="margin-top:8px;">Edit the JSON below to update access roles, certifications, metrics, and sessions.</div>
                <!-- inline JSON editor removed; use modal editor instead -->
                <div id="securityRender" style="margin-top:14px;"></div>
            </div>
        </div>

  </main>

    <!-- Floating project modal -->
    <div id="projectModal" style="position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:9999;background:rgba(0,0,0,0.55);backdrop-filter: blur(4px);">
      <div style="background:var(--card);border:1px solid rgba(255,255,255,0.12);border-radius:14px;max-width:520px;width:92%;padding:18px;box-shadow:0 10px 30px rgba(0,0,0,0.4);">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
          <h2 style="margin:0;">New Project</h2>
          <button id="projectModalClose" class="action-btn" style="padding:6px 10px;"><i class="fas fa-times"></i><span>Close</span></button>
        </div>
                <div style="margin-top:14px;display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label class="hint-text" for="modalProjectName">Project name</label>
                        <input id="modalProjectName" type="text" placeholder="e.g., New Building" style="width:100%;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,0.10);background:rgba(5,32,51,0.75);color:var(--text);outline:none">
                    </div>
                    <div>
                        <label class="hint-text" for="modalProjectProgress">Progress (%)</label>
                        <input id="modalProjectProgress" type="number" min="0" max="100" value="0" style="width:100%;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,0.10);background:rgba(5,32,51,0.75);color:var(--text);outline:none">
                    </div>
                </div>
        <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;">
          <button id="projectModalSave" class="action-btn primary"><i class="fas fa-save"></i><span>Create</span></button>
        </div>
      </div>
    </div>

        <!-- Admin customization modal -->
        <div id="adminCustomizeModal" style="position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:10001;background:rgba(0,0,0,0.55);backdrop-filter: blur(4px);">
            <div style="background:var(--card);border:1px solid rgba(255,255,255,0.12);border-radius:14px;max-width:560px;width:94%;padding:18px;box-shadow:0 10px 30px rgba(0,0,0,0.4);">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                    <h2 style="margin:0">Admin Customization</h2>
                    <button id="adminCustomizeClose" class="action-btn" style="padding:6px 10px;"><i class="fas fa-times"></i></button>
                </div>
                <div style="margin-top:12px;display:grid;grid-template-columns:1fr;gap:10px;">
                    <div>
                        <label class="hint-text" for="adminModalDisplayName">Display name</label>
                        <input id="adminModalDisplayName" type="text" placeholder="e.g., Strawmile Villanueva" style="width:100%;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,0.10);background:rgba(5,32,51,0.75);color:var(--text);outline:none">
                    </div>
                    <div>
                        <label class="hint-text" for="adminModalTitle">Title</label>
                        <input id="adminModalTitle" type="text" placeholder="e.g., VR Consultant" style="width:100%;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,0.10);background:rgba(5,32,51,0.75);color:var(--text);outline:none">
                    </div>
                    <div>
                        <label class="hint-text" for="adminModalAvatarFile">Avatar (PNG/JPEG, max 2MB)</label>
                        <div style="display:flex;gap:12px;align-items:center">
                            <input id="adminModalAvatarFile" type="file" accept="image/png,image/jpeg" style="padding:6px;border-radius:8px;background:transparent;color:var(--text)">
                            <img id="adminModalAvatarPreview" src="" alt="avatar preview" style="width:56px;height:56px;border-radius:8px;object-fit:cover;border:1px solid rgba(255,255,255,0.06)">
                        </div>
                        <div class="hint-text" style="margin-top:6px;">Upload a small photo (max 2MB). Existing avatar will be kept if no file is chosen.</div>
                    </div>
                    <div>
                        <label class="hint-text" for="adminModalQrFile">QR Code (PNG/JPEG/WEBP, max 2MB)</label>
                        <div style="display:flex;gap:12px;align-items:center">
                            <input id="adminModalQrFile" type="file" accept="image/png,image/jpeg,image/webp" style="padding:6px;border-radius:8px;background:transparent;color:var(--text)">
                            <img id="adminModalQrPreview" src="" alt="QR preview" style="width:120px;height:120px;object-fit:contain;border-radius:8px;border:1px solid rgba(255,255,255,0.06)">
                        </div>
                        <div class="hint-text" style="margin-top:6px;">Upload a QR image to be shown to viewers in the VR section.</div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:14px;">
                    <button id="adminCustomizeSave" class="action-btn primary"><i class="fas fa-save"></i><span style="margin-left:6px">Save</span></button>
                </div>
                </div>
        </div>

    <!-- QR Modal (root-level, responsive) -->
    <div id="qrModal" style="position:fixed;top:0;left:0;width:100vw;height:100vh;display:none;align-items:center;justify-content:center;z-index:99999;background:rgba(0,0,0,0.65);">
        <div id="qrModalBox" style="background:var(--card);border:1px solid rgba(255,255,255,0.12);border-radius:12px;max-width:92vw;width:420px;padding:18px;box-shadow:0 10px 40px rgba(0,0,0,0.5);max-height:92vh;overflow:auto;display:flex;flex-direction:column;align-items:center;gap:12px;">
            <div style="width:100%;display:flex;align-items:center;justify-content:space-between;gap:10px;">
                <h3 style="margin:0">Project QR Code</h3>
                <button id="qrModalClose" class="action-btn" style="padding:6px 10px;"><i class="fas fa-times"></i></button>
            </div>
            <div id="qrPlaceholder" style="width:min(70vw,320px);height:min(70vw,320px);border-radius:8px;border:2px dashed rgba(255,255,255,0.08);display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,0.01);color:var(--muted);">
                <div style="text-align:center;">No QR uploaded<br><small style="color:var(--muted)">Upload via Admin → Admin Customization</small></div>
            </div>
            <img id="qrModalImage" src="" alt="QR code" style="width:min(70vw,320px);height:min(70vw,320px);object-fit:contain;border-radius:8px;display:none;border:1px solid rgba(255,255,255,0.04)">
            <div style="width:100%;display:flex;justify-content:center;gap:10px;">
                <a id="qrDownloadLink" class="action-btn" href="#" download style="display:none"><i class="fas fa-download"></i><span style="margin-left:6px">Download</span></a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navItems = document.querySelectorAll('.nav-menu .nav-item');
            const pages = document.querySelectorAll('.page');

            function showPage(id) {
                pages.forEach(p => p.classList.remove('active'));
                const el = document.getElementById(id);
                if (el) el.classList.add('active');
            }

            navItems.forEach(item => {
                item.addEventListener('click', (e) => {
                    e.preventDefault();
                    navItems.forEach(n => n.classList.remove('active'));
                    item.classList.add('active');
                    const target = item.getAttribute('href');
                    if (target && target.startsWith('#')) {
                        const id = target.slice(1);
                        showPage(id);
                        history.replaceState(null, '', target);
                    }
                });
            });

            // Fullscreen helpers (Overview + VR)
            function toggleFullscreen(el) {
                if (!el) return;
                const doc = document;
                const isFs = doc.fullscreenElement || doc.webkitFullscreenElement;
                if (isFs) {
                    if (doc.exitFullscreen) doc.exitFullscreen();
                    else if (doc.webkitExitFullscreen) doc.webkitExitFullscreen();
                    return;
                }
                if (el.requestFullscreen) el.requestFullscreen();
                else if (el.webkitRequestFullscreen) el.webkitRequestFullscreen();
                else alert('Fullscreen not supported in this browser');
            }

            const fsBtn = document.getElementById('fullscreenBtn');
            const mv = document.getElementById('modelViewer');
            if (fsBtn && mv) fsBtn.addEventListener('click', () => toggleFullscreen(mv));

            const wfsBtn = document.getElementById('walkthroughFullscreenBtn');
            const threeContainer = document.getElementById('threeMapContainer');
            if (wfsBtn && threeContainer) wfsBtn.addEventListener('click', () => toggleFullscreen(threeContainer));

            const startBtn = document.getElementById('btnStartWalkthrough');
            const vrBtn = document.getElementById('btnEnterVr');
            if (startBtn) startBtn?.addEventListener('click', () => alert('Walkthrough controls are a placeholder for now.'));
            if (vrBtn) vrBtn?.addEventListener('click', () => alert('Enter VR is a placeholder (requires full VR integration).'));

            // Three.js interactive map
            const miniMapCanvas = document.getElementById('miniMapCanvas');
            const zoomInBtn = document.getElementById('mapZoomIn');
            const zoomOutBtn = document.getElementById('mapZoomOut');
            const resetBtn = document.getElementById('mapResetView');
            const hotspotsList = document.getElementById('mapHotspotsList');

            // Hotspots array (will be generated from model analysis when a GLB loads)
            let HOTSPOTS = [
                { id: 'h1', title: 'Point 1', pos: { x: 0, y: 0, z: 0 } },
            ];

            function renderHotspots() {
                if (!hotspotsList) return;
                hotspotsList.innerHTML = '';
                HOTSPOTS.forEach(h => {
                    const b = document.createElement('button');
                    b.className = 'action-btn';
                    b.style.justifyContent = 'flex-start';
                    b.textContent = h.title;
                    b.addEventListener('click', () => {
                        if (!threeState.initialized) return;
                        if (typeof threeState.moveCameraToPoint === 'function') threeState.moveCameraToPoint(h.pos);
                    });
                    hotspotsList.appendChild(b);
                });
            }

            // Minimal three.js state
            const threeState = { scene: null, camera: null, renderer: null, controls: null, raycaster: null, initialized: false, defaultCamPos: null, defaultTarget: null };

            (async function initThreeMap() {
                console.log('initThreeMap: starting');
                if (!threeContainer) {
                    console.error('initThreeMap: missing threeMapContainer element');
                    return;
                }
                let THREE, GLTFLoader, OrbitControls;
                if (window._THREE && window._GLTFLoader && window._OrbitControls) {
                    THREE = window._THREE;
                    GLTFLoader = window._GLTFLoader;
                    OrbitControls = window._OrbitControls;
                } else {
                    try {
                        THREE = await import('https://unpkg.com/three@0.158.0/build/three.module.js');
                        ({ GLTFLoader } = await import('https://unpkg.com/three@0.158.0/examples/jsm/loaders/GLTFLoader.js'));
                        ({ OrbitControls } = await import('https://unpkg.com/three@0.158.0/examples/jsm/controls/OrbitControls.js'));
                    } catch (impErr) {
                        console.error('initThreeMap: dynamic import failed', impErr);
                        threeContainer.innerHTML = '<div style="color:#fff;padding:20px;font-weight:700;">Three.js failed to load. Check console for errors.</div>';
                        return;
                    }
                }
                const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
                renderer.setSize(threeContainer.clientWidth, threeContainer.clientHeight);
                renderer.setPixelRatio(window.devicePixelRatio || 1);
                threeContainer.appendChild(renderer.domElement);

                const scene = new THREE.Scene();
                scene.background = new THREE.Color(0x081316);

                const camera = new THREE.PerspectiveCamera(60, threeContainer.clientWidth / threeContainer.clientHeight, 0.1, 2000);
                camera.position.set(0, 10, 20);

                const controls = new OrbitControls(camera, renderer.domElement);
                controls.enableDamping = true;
                controls.dampingFactor = 0.08;
                controls.minDistance = 1;
                controls.maxDistance = 200;

                // invisible ground plane (for raycasting clicks)
                const planeMat = new THREE.MeshBasicMaterial({ visible: false });
                const ground = new THREE.Mesh(new THREE.PlaneGeometry(2000, 2000), planeMat);
                ground.rotateX(-Math.PI / 2);
                scene.add(ground);

                // lights
                const hemi = new THREE.HemisphereLight(0xffffff, 0x444444, 0.8);
                scene.add(hemi);
                const dir = new THREE.DirectionalLight(0xffffff, 0.6);
                dir.position.set(10, 20, 10);
                scene.add(dir);

                const loader = new GLTFLoader();
                let _lastLoadedModel = null;
                threeState.loadModel = async function(src) {
                    return new Promise((resolve, reject) => {
                        try {
                            console.log('threeState.loadModel: requested src=', src, 'last=', threeState.lastLoadedSrc);
                            if (!src) return resolve();
                            if (threeState.lastLoadedSrc && String(threeState.lastLoadedSrc) === String(src)) {
                                console.log('threeState.loadModel: src matches last loaded, skipping reload');
                                return resolve();
                            }
                            loader.load(src, (gltf) => {
                                if (_lastLoadedModel) scene.remove(_lastLoadedModel);
                                _lastLoadedModel = gltf.scene;
                                scene.add(gltf.scene);
                                threeState.lastLoadedSrc = src;
                                // center and compute default camera/target
                                controls.target.set(0, 0, 0);
                                controls.update();
                                threeState.defaultCamPos = camera.position.clone();
                                threeState.defaultTarget = controls.target.clone();
                                threeState.initialized = true;
                                try {
                                    const generated = analyzeModelForHotspots(gltf, THREE);
                                    if (generated && generated.length) {
                                        HOTSPOTS = generated.map((p, i) => ({ id: 'auto' + i, title: p.title || ('Point ' + (i+1)), pos: p.pos }));
                                        renderHotspots();
                                    }
                                } catch (e) {
                                    console.warn('Hotspot analysis failed', e);
                                }
                                try {
                                    // build collision boxes from scene meshes to prevent camera phasing through geometry
                                    threeState.collisionBoxes = [];
                                    gltf.scene.traverse((node) => {
                                        if (!node.isMesh) return;
                                        try {
                                            const box = new THREE.Box3().setFromObject(node);
                                            const size = new THREE.Vector3();
                                            box.getSize(size);
                                            const volume = Math.abs(size.x * size.y * size.z);
                                            if (volume > 0.0001) {
                                                // small margin to avoid getting stuck
                                                box.expandByScalar(0.02);
                                                                threeState.collisionBoxes.push(box);
                                            }
                                        } catch (e2) {
                                            // ignore individual mesh failures
                                        }
                                    });
                                    // compute overall bounds
                                    if (threeState.collisionBoxes.length) {
                                        const overall = new THREE.Box3();
                                        threeState.collisionBoxes.forEach(b => overall.union(b));
                                        threeState.bounds = overall;
                                                    // configure orbit control distance limits from bounds
                                                    try {
                                                        const size = new THREE.Vector3();
                                                        overall.getSize(size);
                                                        const maxDist = Math.max(10, size.length() * 1.5);
                                                        controls.maxDistance = Math.max(controls.maxDistance || 50, maxDist);
                                                        controls.minDistance = Math.min(controls.minDistance || 0.5, Math.max(0.2, Math.min(controls.maxDistance, 0.5)));
                                                    } catch(e) {}
                                                }
                                                threeState.colliderRadius = 0.6; // meters
                                } catch (e) {
                                    console.warn('Failed building collision boxes', e);
                                }
                                resolve(gltf);
                            }, undefined, (err) => {
                                console.error('Three.js GLB load error', err);
                                reject(err);
                            });
                        } catch (err) {
                            console.error('threeState.loadModel unexpected error', err);
                            reject(err);
                        }
                    });
                };
                // load default example.glb
                threeState.loadModel('example.glb').catch((e) => {
                    console.error('initThreeMap: loadModel failed', e);
                    // show user-visible message in container
                    threeContainer.innerHTML = '<div style="color:#fff;padding:20px;font-weight:700;">Failed to load map model (example.glb). See console for details.</div>';
                });

                // if initialization doesn't complete within a few seconds, show diagnostic
                setTimeout(() => {
                    if (!threeState.initialized) {
                        console.warn('initThreeMap: not initialized after timeout');
                        if (threeContainer && threeContainer.children.length === 0) {
                            threeContainer.innerHTML = '<div style="color:#fff;padding:20px;font-weight:700;">Map initialization taking too long — check console and network for model files.</div>';
                        }
                    }
                }, 3500);

                const raycaster = new THREE.Raycaster();
                const mouse = new THREE.Vector2();
                const clock = new THREE.Clock();
                // movement state for WASD (enabled only when fullscreen and movement toggled)
                threeState.keys = { KeyW:false, KeyA:false, KeyS:false, KeyD:false };
                threeState.moveEnabled = false; // toggled with 'M' while fullscreen
                threeState.isFullscreen = false;
                threeState.bounds = null; // set after model load

                function onResize() {
                    const w = threeContainer.clientWidth, h = threeContainer.clientHeight;
                    camera.aspect = w / h;
                    camera.updateProjectionMatrix();
                    renderer.setSize(w, h);
                }
                window.addEventListener('resize', onResize);

                function clampCameraToBounds() {
                    if (!threeState.bounds) return;
                    try {
                        const b = threeState.bounds;
                        camera.position.x = Math.max(b.min.x, Math.min(b.max.x, camera.position.x));
                        camera.position.y = Math.max(b.min.y, Math.min(b.max.y, camera.position.y));
                        camera.position.z = Math.max(b.min.z, Math.min(b.max.z, camera.position.z));
                        controls.target.x = Math.max(b.min.x, Math.min(b.max.x, controls.target.x));
                        controls.target.y = Math.max(b.min.y, Math.min(b.max.y, controls.target.y));
                        controls.target.z = Math.max(b.min.z, Math.min(b.max.z, controls.target.z));
                    } catch (e) {}
                }

                function animate() {
                    requestAnimationFrame(animate);
                    const dt = clock.getDelta();

                    // apply WASD movement when allowed (fullscreen + movement toggled)
                    if (threeState.isFullscreen && threeState.moveEnabled) {
                        const moveSpeed = 8.0; // meters per second
                        const forward = camera.position.clone().sub(controls.target).normalize().negate();
                        const right = new THREE.Vector3().crossVectors(forward, camera.up).normalize();
                        const move = new THREE.Vector3();
                        if (threeState.keys.KeyW) move.add(forward);
                        if (threeState.keys.KeyS) move.add(forward.clone().negate());
                        if (threeState.keys.KeyA) move.add(right.clone().negate());
                        if (threeState.keys.KeyD) move.add(right);
                        if (move.lengthSq() > 0) {
                            move.normalize().multiplyScalar(moveSpeed * dt);
                            // check collisions using a sphere at the proposed camera position
                            const nextCamPos = camera.position.clone().add(move);
                            const nextTarget = controls.target.clone().add(move);
                            let blocked = false;
                            try {
                                const radius = threeState.colliderRadius || 0.6;
                                const s = new THREE.Sphere(nextCamPos.clone(), radius);
                                if (threeState.collisionBoxes && threeState.collisionBoxes.length) {
                                    for (let i = 0; i < threeState.collisionBoxes.length; i++) {
                                        const box = threeState.collisionBoxes[i];
                                        if (box.intersectsSphere(s)) {
                                            blocked = true;
                                            break;
                                        }
                                    }
                                }
                            } catch (e) {
                                // if collision check fails, fall back to allowing movement
                                console.warn('collision check error', e);
                                blocked = false;
                            }
                            if (!blocked) {
                                camera.position.copy(nextCamPos);
                                controls.target.copy(nextTarget);
                                // clamp to overall bounds if available
                                if (threeState.bounds) {
                                    const b = threeState.bounds;
                                    camera.position.x = Math.max(b.min.x, Math.min(b.max.x, camera.position.x));
                                    camera.position.y = Math.max(b.min.y, Math.min(b.max.y, camera.position.y));
                                    camera.position.z = Math.max(b.min.z, Math.min(b.max.z, camera.position.z));
                                    controls.target.x = Math.max(b.min.x, Math.min(b.max.x, controls.target.x));
                                    controls.target.y = Math.max(b.min.y, Math.min(b.max.y, controls.target.y));
                                    controls.target.z = Math.max(b.min.z, Math.min(b.max.z, controls.target.z));
                                }
                                controls.update();
                            } else {
                                // blocked: optional feedback (small camera jitter prevention)
                            }
                        }
                    }

                    controls.update();
                    // ensure camera stays within bounds (also prevents backing away)
                    clampCameraToBounds();
                    renderer.render(scene, camera);
                    // render mini map if present
                    if (miniMapCanvas && miniMapCanvas._renderer) miniMapCanvas._renderer.render(scene, miniMapCanvas._cam);
                }
                animate();

                function moveCameraToPoint(worldPoint) {
                    const startPos = camera.position.clone();
                    const startTarget = controls.target.clone();
                    const offset = startPos.clone().sub(startTarget);
                    const targetPos = worldPoint.clone();
                    const endCamPos = targetPos.clone().add(offset);
                    const duration = 350; // ms
                    const t0 = performance.now();
                    function step() {
                        const t = (performance.now() - t0) / duration;
                        const tt = Math.min(1, t);
                        camera.position.lerpVectors(startPos, endCamPos, tt);
                        controls.target.lerpVectors(startTarget, targetPos, tt);
                        controls.update();
                        if (tt < 1) requestAnimationFrame(step);
                    }
                    step();
                }
                // expose move function that accepts plain {x,y,z}
                threeState.moveCameraToPoint = (p) => {
                    if (!p) return;
                    const v = new THREE.Vector3(p.x || 0, p.y || 0, p.z || 0);
                    moveCameraToPoint(v);
                };

                // Analyze loaded glTF scene to propose hotspot points.
                function analyzeModelForHotspots(gltf, THREElib) {
                    try {
                        const sceneRoot = gltf.scene || gltf.scenes?.[0];
                        if (!sceneRoot) return [];
                        // collect candidate meshes with bounding boxes and volumes
                        const candidates = [];
                        sceneRoot.traverse((node) => {
                            if (!node.isMesh) return;
                            // ensure geometry has bounding box
                            const geom = node.geometry;
                            if (!geom) return;
                            geom.computeBoundingBox && geom.computeBoundingBox();
                            const box = new THREElib.Box3().setFromObject(node);
                            const size = new THREElib.Vector3();
                            box.getSize(size);
                            const volume = Math.abs(size.x * size.y * size.z);
                            // ignore extremely small pieces
                            if (volume < 0.001) return;
                            const center = new THREElib.Vector3();
                            box.getCenter(center);
                            candidates.push({ node, center: center.clone(), volume });
                        });

                        if (candidates.length === 0) return [];

                        // sort by volume desc and take top N candidates
                        candidates.sort((a,b) => b.volume - a.volume);
                        const top = candidates.slice(0, Math.min(20, candidates.length));

                        // cluster nearby centers (simple agglomerative merging)
                        const clusters = [];
                        const mergeDist = 4; // meters threshold, adjust as needed
                        top.forEach(c => {
                            let placed = false;
                            for (const cl of clusters) {
                                if (cl.center.distanceTo(c.center) <= mergeDist) {
                                    // merge: weighted average by volume
                                    const totalV = cl.volume + c.volume;
                                    cl.center.multiplyScalar(cl.volume / totalV).add(c.center.clone().multiplyScalar(c.volume / totalV));
                                    cl.volume = totalV;
                                    placed = true;
                                    break;
                                }
                            }
                            if (!placed) clusters.push({ center: c.center.clone(), volume: c.volume });
                        });

                        // take top clusters and convert to hotspot objects
                        clusters.sort((a,b) => b.volume - a.volume);
                        const HOT_LIMIT = Math.min(10, clusters.length);
                        const out = [];
                        for (let i=0;i<HOT_LIMIT;i++) {
                            const c = clusters[i];
                            out.push({ title: 'POI ' + (i+1), pos: { x: +c.center.x.toFixed(3), y: +c.center.y.toFixed(3), z: +c.center.z.toFixed(3) } });
                        }
                        return out;
                    } catch (err) {
                        console.error('analyzeModelForHotspots error', err);
                        return [];
                    }
                }

                // click to move on main renderer
                // Use double-click for point-to-click navigation to avoid triggering on drags/single clicks
                threeContainer.addEventListener('dblclick', (ev) => {
                    ev.preventDefault();
                    if (!threeState.initialized) return;
                    const r = threeContainer.getBoundingClientRect();
                    mouse.x = ((ev.clientX - r.left) / r.width) * 2 - 1;
                    mouse.y = -((ev.clientY - r.top) / r.height) * 2 + 1;
                    raycaster.setFromCamera(mouse, camera);
                    const intersects = raycaster.intersectObject(ground, false);
                    if (intersects.length) moveCameraToPoint(intersects[0].point);
                });

                // keyboard handlers: enable WASD movement only when container is fullscreen and Space held
                function updateFullscreenState() {
                    const fsEl = document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || null;
                    threeState.isFullscreen = (fsEl === threeContainer);
                    console.log('threeState: fullscreen change ->', threeState.isFullscreen, 'fullscreenElement=', fsEl);
                }
                document.addEventListener('fullscreenchange', updateFullscreenState);
                document.addEventListener('webkitfullscreenchange', updateFullscreenState);
                document.addEventListener('mozfullscreenchange', updateFullscreenState);
                document.addEventListener('keydown', (ev) => {
                    // always capture Space to enable movement while held
                    if (ev.code === 'KeyM') {
                        // toggle movement mode when fullscreen
                        if (!threeState.isFullscreen) return;
                        threeState.moveEnabled = !threeState.moveEnabled;
                        console.log('threeState: moveEnabled ->', threeState.moveEnabled);
                        if (threeState.controls) {
                            threeState.controls.enabled = !threeState.moveEnabled;
                        }
                        try { threeState.renderer.domElement.style.cursor = threeState.moveEnabled ? 'move' : ''; } catch(e) {}
                        ev.preventDefault();
                        return;
                    }
                    // only accept movement keys when in fullscreen and movement enabled
                    if (!threeState.isFullscreen || !threeState.moveEnabled) return;
                    if (ev.code in threeState.keys) {
                        threeState.keys[ev.code] = true;
                        console.log('threeState: keydown', ev.code);
                        ev.preventDefault();
                    }
                });
                document.addEventListener('keyup', (ev) => {
                    if (ev.code in threeState.keys) {
                        threeState.keys[ev.code] = false;
                        console.log('threeState: keyup', ev.code);
                        ev.preventDefault();
                    }
                });

                // mini map: small top-down renderer
                if (miniMapCanvas) {
                    const miniR = new THREE.WebGLRenderer({ antialias: true, alpha: true, canvas: miniMapCanvas });
                    miniR.setSize(miniMapCanvas.clientWidth, miniMapCanvas.clientHeight);
                    const miniCam = new THREE.OrthographicCamera(-50, 50, 50, -50, 0.1, 2000);
                    miniCam.position.set(0, 100, 0);
                    miniCam.up.set(0, 0, -1);
                    miniCam.lookAt(0, 0, 0);
                    miniMapCanvas._renderer = miniR;
                    miniMapCanvas._cam = miniCam;
                    miniMapCanvas.addEventListener('click', (ev) => {
                        if (!threeState.initialized) return;
                        const r = miniMapCanvas.getBoundingClientRect();
                        const nx = (ev.clientX - r.left) / r.width;
                        const nz = (ev.clientY - r.top) / r.height;
                        // map to world coordinates roughly centered
                        const worldX = (nx - 0.5) * 100;
                        const worldZ = (nz - 0.5) * 100;
                        moveCameraToPoint(new THREE.Vector3(worldX, 0, worldZ));
                    });
                }

                // exposed for controls
                threeState.scene = scene; threeState.camera = camera; threeState.renderer = renderer; threeState.controls = controls; threeState.raycaster = raycaster;
            })();

            if (zoomInBtn) zoomInBtn.addEventListener('click', () => {
                if (!threeState.initialized) return;
                const cam = threeState.camera, ctl = threeState.controls;
                const dir = cam.position.clone().sub(ctl.target).normalize();
                const newPos = ctl.target.clone().add(dir.multiplyScalar(Math.max(0.5, cam.position.distanceTo(ctl.target) - 1)));
                cam.position.copy(newPos);
            });
            if (zoomOutBtn) zoomOutBtn.addEventListener('click', () => {
                if (!threeState.initialized) return;
                const cam = threeState.camera, ctl = threeState.controls;
                const dir = cam.position.clone().sub(ctl.target).normalize();
                const newPos = ctl.target.clone().add(dir.multiplyScalar(cam.position.distanceTo(ctl.target) + 1));
                cam.position.copy(newPos);
            });
            if (resetBtn) resetBtn.addEventListener('click', () => {
                if (!threeState.initialized) return;
                const cam = threeState.camera, ctl = threeState.controls;
                if (threeState.defaultCamPos && threeState.defaultTarget) {
                    cam.position.copy(threeState.defaultCamPos);
                    ctl.target.copy(threeState.defaultTarget);
                    ctl.update();
                }
            });

            renderHotspots();

            // Admin customization + multi-project models (localStorage)
            const LS_KEY = 'digibuild_admin_customization_v1';
            // DB-backed storage (so users see admin updates)
            const API_BASE = 'api.php';

            async function apiGet(action, params = {}) {
                const url = new URL(API_BASE, window.location.href);
                url.searchParams.set('action', action);
                Object.entries(params).forEach(([k, v]) => url.searchParams.set(k, String(v)));
                console.log('DEBUG: Making API request to:', url.toString());
                const res = await fetch(url.toString(), { credentials: 'same-origin' });
                console.log('DEBUG: API response status:', res.status, res.statusText);
                const data = await res.json().catch(() => ({}));
                console.log('DEBUG: API response data:', data);
                if (!res.ok) {
                    console.error('DEBUG: API request failed with status', res.status, 'data:', data);
                    throw new Error(data.error || `HTTP ${res.status}`);
                }
                return data;
            }

            async function apiPost(action, body = {}, params = {}) {
                const url = new URL(API_BASE, window.location.href);
                url.searchParams.set('action', action);
                Object.entries(params).forEach(([k, v]) => url.searchParams.set(k, String(v)));
                const res = await fetch(url.toString(), {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(body),
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) throw new Error(data.error || `HTTP ${res.status}`);
                return data;
            }

            const adminNameEl = document.querySelector('.user-name');
            const adminTitleEl = document.querySelector('.user-title');
            const adminAvatarEl = document.querySelector('.user-avatar');

            const adminDisplayNameInput = document.getElementById('adminDisplayName');
            const adminTitleInput = document.getElementById('adminTitle');

            const projectSelect = document.getElementById('projectSelect');
            const refreshProjectsBtn = document.getElementById('refreshProjectsBtn');
            const removeProjectBtn = document.getElementById('removeProjectBtn');
            const saveBtn = document.getElementById('saveAdminCustomize');
            // inline customization button opens modal directly
            document.getElementById('openAdminCustomizeInline')?.addEventListener('click', () => {
                const modal = document.getElementById('adminCustomizeModal');
                if (!modal) return;
                const prefs = loadAdminPrefs() || {};
                document.getElementById('adminModalDisplayName').value = prefs.displayName || adminNameEl?.textContent || '';
                document.getElementById('adminModalTitle').value = prefs.title || adminTitleEl?.textContent || '';
                const preview = document.getElementById('adminModalAvatarPreview'); if (preview) preview.src = prefs.avatarUrl || adminAvatarEl?.getAttribute('src') || '';
                const fileInput = document.getElementById('adminModalAvatarFile'); if (fileInput) fileInput.value = '';
                const qrPreview = document.getElementById('adminModalQrPreview'); if (qrPreview) qrPreview.src = prefs.qrUrl || '';
                const qrFileInput = document.getElementById('adminModalQrFile'); if (qrFileInput) qrFileInput.value = '';
                modal.style.display = 'flex';
                setTimeout(() => document.getElementById('adminModalDisplayName').focus(), 50);
            });

            // QR upload handler (admin modal)
            const adminModalQrFile = document.getElementById('adminModalQrFile');
            const adminModalQrPreview = document.getElementById('adminModalQrPreview');
            if (adminModalQrFile) {
                adminModalQrFile.addEventListener('change', async (e) => {
                    const f = adminModalQrFile.files && adminModalQrFile.files[0];
                    if (!f) return;
                    try {
                        const fd = new FormData();
                        fd.append('qr', f);
                        const url = new URL(API_BASE, window.location.href);
                        url.searchParams.set('action', 'upload_qr');
                        const res = await fetch(url.toString(), { method: 'POST', credentials: 'same-origin', body: fd });
                        const data = await res.json().catch(() => ({}));
                        if (!res.ok) throw new Error(data.error || 'Upload failed');
                        if (data.url) {
                            adminModalQrPreview.src = data.url;
                            adminModalQrPreview.style.display = 'block';
                            // persist small client-side reference for preview
                            try { const p = loadAdminPrefs() || {}; p.qrUrl = data.url; saveAdminPrefs(p); } catch(e){}
                            alert('QR uploaded successfully. It will be shown to viewers in the VR section.');
                        }
                    } catch (err) {
                        console.error('QR upload failed', err);
                        alert('Failed to upload QR: ' + (err.message || err));
                    }
                });
            }

            // Show QR popup from the VR Walkthrough section
            const showQrBtnOverview = document.getElementById('showQrBtnOverview');
            const qrModal = document.getElementById('qrModal');
            const qrModalBox = document.getElementById('qrModalBox');
            const qrModalImage = document.getElementById('qrModalImage');
            const qrPlaceholder = document.getElementById('qrPlaceholder');
            const qrModalClose = document.getElementById('qrModalClose');
            const qrDownloadLink = document.getElementById('qrDownloadLink');

            async function loadAndShowQr() {
                try {
                    const data = await apiGet('qr_get');
                    if (data && data.ok && data.url) {
                        qrModalImage.src = data.url;
                        qrModalImage.style.display = 'block';
                        qrPlaceholder.style.display = 'none';
                        qrDownloadLink.setAttribute('href', data.url);
                        qrDownloadLink.style.display = 'inline-flex';
                    } else {
                        qrModalImage.style.display = 'none';
                        qrPlaceholder.style.display = 'flex';
                        qrDownloadLink.style.display = 'none';
                    }
                    qrModal.style.display = 'flex';
                    // highlight modal box briefly and focus close button for accessibility
                    try {
                        if (qrModalBox) {
                            qrModalBox.style.boxShadow = '0 30px 60px rgba(0,213,178,0.18)';
                            qrModalBox.style.transform = 'scale(1.02)';
                            setTimeout(() => { if (qrModalBox) qrModalBox.style.transform = 'scale(1)'; }, 260);
                            setTimeout(() => { if (qrModalBox) qrModalBox.style.boxShadow = '0 10px 30px rgba(0,0,0,0.4)'; }, 700);
                        }
                        if (qrModalClose) qrModalClose.focus();
                    } catch (e) { /* ignore */ }
                } catch (err) {
                    console.error('Failed to load QR', err);
                    alert('Failed to load QR: ' + (err.message || err));
                }
            }

            if (showQrBtnOverview) showQrBtnOverview.addEventListener('click', (e) => { e.preventDefault(); loadAndShowQr(); });
            if (qrModalClose) qrModalClose.addEventListener('click', (e) => { e.preventDefault(); qrModal.style.display = 'none'; });
            // close modal when clicking backdrop
            if (qrModal) qrModal.addEventListener('click', (e) => { if (e.target === qrModal) qrModal.style.display = 'none'; });
            // close on Escape key
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && qrModal && qrModal.style.display === 'flex') qrModal.style.display = 'none'; });

            const projectNameDisplay = document.getElementById('projectNameDisplay');
            const renameProjectBtn = document.getElementById('renameProjectBtn');
            const renameProjectModal = document.getElementById('renameProjectModal');
            const renameProjectInput = document.getElementById('renameProjectInput');
            const renameProjectClose = document.getElementById('renameProjectClose');
            const renameProjectCancel = document.getElementById('renameProjectCancel');
            const renameProjectConfirm = document.getElementById('renameProjectConfirm');

            const switchProjectModal = document.getElementById('switchProjectModal');
            const switchProjectMessage = document.getElementById('switchProjectMessage');
            const switchProjectClose = document.getElementById('switchProjectClose');
            const switchProjectCancel = document.getElementById('switchProjectCancel');
            const switchProjectConfirm = document.getElementById('switchProjectConfirm');

            const projectProgressInput = document.getElementById('projectProgressInput');

            const projectNameEl = document.getElementById('projectName');
            const projectProgressValueEl = document.getElementById('projectProgressValue');
            const projectProgressFillEl = document.getElementById('projectProgressFill');
            const modelViewerEl = document.getElementById('modelViewer');

            function clampPct(n) {
                const x = Number(n);
                if (!Number.isFinite(x)) return 0;
                return Math.max(0, Math.min(100, Math.round(x)));
            }

            function loadAdminPrefs() {
                try { return JSON.parse(localStorage.getItem(LS_KEY) || '{}'); } catch { return {}; }
            }
            function saveAdminPrefs(prefs) {
                localStorage.setItem(LS_KEY, JSON.stringify(prefs || {}));
            }

            function defaultProjects() {
                return [
                    {
                        id: -1,
                        name: 'Tech Tower Project',
                        progress: 87,
                        modelSrc: 'model.glb',
                        walkthroughSrc: 'walkthrough.glb',
                        previewImage: null,
                        risks: [
                            { level: 'low', text: 'Structural timeline alignment' },
                            { level: 'medium', text: 'Material procurement delays' },
                            { level: 'high', text: 'Environmental compliance review' },
                        ],
                        milestones: [
                            { title: 'Foundation inspection', date: 'Sep 15, 2025', completed: true },
                            { title: 'Core structural frame', date: 'Nov 20, 2025', completed: true },
                            { title: 'Facade installation', date: 'Feb 10, 2026', completed: false },
                        ],
                        stats: { budget: '$2.4M', budgetPct: 72, team: 142, teamPct: 89, days: 45, daysPct: 62 },
                    },
                    {
                        id: -2,
                        name: 'Innovation Hub',
                        progress: 42,
                        modelSrc: 'model2.glb',
                        walkthroughSrc: 'walkthrough2.glb',
                        previewImage: null,
                        risks: [
                            { level: 'medium', text: 'Subcontractor scheduling risk' },
                            { level: 'high', text: 'Permit dependencies' },
                            { level: 'low', text: 'Weather delays' },
                        ],
                        milestones: [
                            { title: 'Site prep', date: 'Aug 12, 2025', completed: true },
                            { title: 'Steel delivery', date: 'Dec 5, 2025', completed: false },
                            { title: 'Envelope mock-up', date: 'Jan 18, 2026', completed: false },
                        ],
                        stats: { budget: '$1.1M', budgetPct: 48, team: 88, teamPct: 64, days: 90, daysPct: 30 },
                    },
                ];
            }
            async function loadProjects() {
                try {
                    console.log('DEBUG: Attempting to load projects from database...');
                    const data = await apiGet('projects_get');
                    console.log('DEBUG: Raw API response received');
                    const result = Array.isArray(data.projects) ? data.projects : [];
                    console.log('DEBUG: Processed projects array with length:', result.length);
                    if (result.length > 0) {
                        console.log('DEBUG: Sample project data:', result[0]);
                    } else {
                        console.log('DEBUG: No projects returned from API');
                    }
                    return result;
                } catch (error) {
                    console.error('DEBUG: Failed to load projects from database:', error);
                    console.error('DEBUG: Error details:', {
                        message: error.message,
                        stack: error.stack,
                        name: error.name
                    });
                    alert('ERROR: Failed to load projects: ' + error.message);
                    throw error; // Re-throw so caller can handle it
                }
            }
            async function saveProjects(projects) {
                await apiPost('projects_save', { projects });
            }

            let projects = [];
            let currentProjectId = null;
            let initializationComplete = false;
            let initializationInProgress = false; // Prevent concurrent initialization
            let hasLoadedRealProjects = false;
            let lastRenderedProjects = null;

            function renderProjectSelect() {
                if (!projectSelect) return;

                // If we have loaded real projects before, don't show defaults
                if (hasLoadedRealProjects && projects.length > 0 && projects[0].name === 'Tech Tower') {
                    console.log('DEBUG: renderProjectSelect prevented from showing defaults - we have loaded real projects before');
                    return;
                }

                // Check if projects have actually changed
                const currentProjectsKey = JSON.stringify(projects.map(p => ({id: p.id, name: p.name})));
                if (lastRenderedProjects === currentProjectsKey) {
                    console.log('DEBUG: renderProjectSelect skipped - projects unchanged');
                    return;
                }
                lastRenderedProjects = currentProjectsKey;

                console.log('DEBUG: renderProjectSelect called, projects array length:', projects.length);
                console.log('DEBUG: projects array:', projects.map(p => ({id: p.id, name: p.name})));
                projectSelect.innerHTML = '';
                // avoid showing duplicate project names repeatedly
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
                projectSelect.value = String(currentProjectId ?? '');
                console.log('DEBUG: renderProjectSelect completed, options added:', projectSelect.options.length);
            }

            // Validate file is GLB or GLTF only (no Navisworks or other unsupported formats)
            function isValidModel3DFile(filename) {
                if (!filename || typeof filename !== 'string') return false;
                const lower = filename.toLowerCase();
                return lower.endsWith('.glb') || lower.endsWith('.gltf');
            }

            function getCurrentProject() {
                return projects.find(p => p.id === currentProjectId) || projects[0];
            }

            function applyProjectToUI(p) {
                if (!p) return;
                const pct = clampPct(p.progress);
                if (projectNameEl) projectNameEl.textContent = p.name || 'Project';
                if (projectNameDisplay) projectNameDisplay.textContent = p.name || 'Project';
                const previewTitleEl = document.getElementById('previewTitle');
                const previewSubtitleEl = document.getElementById('previewSubtitle');
                if (previewTitleEl) previewTitleEl.textContent = p.name || 'Project';
                if (previewSubtitleEl) previewSubtitleEl.textContent = `${p.name || 'Project'}'s project progress so far:`;
                if (projectProgressValueEl) projectProgressValueEl.textContent = `${pct}% Complete`;
                if (projectProgressFillEl) projectProgressFillEl.style.width = `${pct}%`;
                
                // Validate model file before loading
                if (modelViewerEl && p.modelSrc && isValidModel3DFile(p.modelSrc)) {
                    modelViewerEl.setAttribute('src', p.modelSrc);
                } else if (modelViewerEl) {
                    modelViewerEl.removeAttribute('src');
                    console.warn('Skipping invalid model file:', p.modelSrc);
                }
                
                // Validate walkthrough / map file before loading (only GLB/GLTF allowed)
                if (typeof threeState !== 'undefined' && threeState && typeof threeState.loadModel === 'function') {
                        // Force use of example.glb for walkthrough/map regardless of project setting
                        const srcToLoad = 'example.glb';
                        console.log('applyProjectToUI: forcing walkthrough to', srcToLoad);
                        threeState.loadModel(srcToLoad).catch(err => console.warn('Failed to load forced walkthrough/map model:', err));
                }

                // Update triangle preview image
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

                // Keep inputs in sync
                if (projectProgressInput) projectProgressInput.value = String(pct);

                // Dashboard: risks, milestones, stats per project
                const riskList = document.getElementById('riskList');
                if (riskList) {
                    const risks = Array.isArray(p.risks) ? p.risks : [];
                    riskList.innerHTML = risks.map(r => { 
                        const cls = r.level === 'high' ? 'risk-high' : r.level === 'medium' ? 'risk-medium' : 'risk-low';
                        return `<div class="risk-item"><i class="fas fa-circle ${cls}"></i><span>${r.text || ''}</span></div>`;
                    }).join('') || '<div class="hint-text">No risks.</div>';
                }

                const milestoneList = document.getElementById('milestoneList');
                if (milestoneList) {
                    const ms = Array.isArray(p.milestones) ? p.milestones : [];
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
                }

                const stats = p.stats || {};
                const budgetVal = document.getElementById('statBudgetValue');
                const budgetBar = document.getElementById('statBudgetBar');
                const teamVal = document.getElementById('statTeamValue');
                const teamBar = document.getElementById('statTeamBar');
                const daysVal = document.getElementById('statDaysValue');
                const daysBar = document.getElementById('statDaysBar');
                if (budgetVal) budgetVal.textContent = (stats.budgetPct ?? 0) + '%';
                if (budgetBar) budgetBar.style.width = `${clampPct(stats.budgetPct ?? 0)}%`;
                if (teamVal) teamVal.textContent = stats.team != null ? stats.team : '0';
                if (teamBar) teamBar.style.width = `${clampPct(stats.teamPct ?? 0)}%`;
                if (daysVal) daysVal.textContent = stats.days != null ? stats.days : '0';
                if (daysBar) daysBar.style.width = `${clampPct(stats.daysPct ?? 0)}%`;
            }

            function applyAdminPrefsToUI(prefs) {
                if (!prefs) return;
                if (adminNameEl && prefs.displayName) adminNameEl.textContent = prefs.displayName;
                if (adminTitleEl && prefs.title) adminTitleEl.textContent = prefs.title;
                if (adminAvatarEl && prefs.avatarUrl) adminAvatarEl.setAttribute('src', prefs.avatarUrl);
                if (adminDisplayNameInput) adminDisplayNameInput.value = prefs.displayName || '';
                if (adminTitleInput) adminTitleInput.value = prefs.title || '';
                // avatar preview updated from prefs via applyAdminPrefsToUI
            }

            // Initialize (DB)
            (async () => {
                if (initializationComplete) {
                    console.log('DEBUG: Initialization already complete, skipping');
                    return;
                }
                console.log('DEBUG: Starting project initialization...');

                // Check if we have a session first
                try {
                    const sessionCheck = await apiGet('ping');
                    console.log('DEBUG: Session check result:', sessionCheck);
                    if (!sessionCheck.session || !sessionCheck.session.user_id) {
                        alert('ERROR: Not logged in! Please log in again.');
                        window.location.href = 'admin_login.php';
                        return;
                    }
                    if (sessionCheck.session.role !== 'admin') {
                        alert('ERROR: Not authorized as admin!');
                        window.location.href = 'admin_login.php';
                        return;
                    }
                } catch (e) {
                    console.error('DEBUG: Session check failed:', e);
                    alert('ERROR: Session check failed: ' + e.message + '. Redirecting to login.');
                    window.location.href = 'admin_login.php';
                    return;
                }

                // Wait a bit for page to fully load and session to be established
                await new Promise(resolve => setTimeout(resolve, 500));

                // Check if already initialized or in progress - prevent re-initialization
                if (initializationComplete || initializationInProgress) {
                    console.log('DEBUG: Already initialized or in progress, skipping...', {complete: initializationComplete, inProgress: initializationInProgress});
                    return;
                }

                // Mark as in progress immediately
                initializationInProgress = true;

                let retryCount = 0;
                const maxRetries = 2; // Reduced from 5 to 2 - less aggressive retries
                const retryDelay = 1000; // Reduced from 2000ms to 1000ms

                while (retryCount < maxRetries) {
                    try {
                        console.log(`DEBUG: Starting project initialization (attempt ${retryCount + 1}/${maxRetries})...`);

                        // Now try to load projects directly - skip ping/db_check if we already have projects
                        if (projects.length > 0 && retryCount > 0) {
                            console.log('DEBUG: Projects already loaded, skipping API checks');
                            return; // Don't retry if we already have projects
                        }

                        // Test basic API connectivity first
                        console.log('DEBUG: Testing basic API connectivity with ping...');
                        const pingResult = await apiGet('ping');
                        console.log('DEBUG: Ping successful, session info:', pingResult.session);

                        // Check if user is properly authenticated
                        if (!pingResult.session || !pingResult.session.user_id) {
                            throw new Error('User not authenticated - session missing user_id');
                        }

                        if (pingResult.session.role !== 'admin') {
                            throw new Error('User not authorized - not an admin');
                        }

                        console.log('DEBUG: User authentication confirmed');

                        // Now try to load projects
                        console.log('DEBUG: Attempting to load projects from database...');
                        projects = await loadProjects();
                        console.log('DEBUG: Projects loaded successfully, count:', projects.length);
                        console.log('DEBUG: Loaded projects:', projects.map(p => ({id: p.id, name: p.name})));

                        // If we have projects, great! Use them.
                        if (projects.length > 0) {
                            console.log('DEBUG: Found existing projects, using them');
                            console.log('SUCCESS: Loaded ' + projects.length + ' projects from database!');
                            hasLoadedRealProjects = true;
                            currentProjectId = projects[0]?.id ?? null;
                            renderProjectSelect();
                            applyProjectToUI(getCurrentProject());
                            applyAdminPrefsToUI(loadAdminPrefs());
                            renderAllSections();
                            console.log('DEBUG: Project initialization completed successfully');
                            initializationComplete = true;
                            initializationInProgress = false;
                            return; // Success, exit the retry loop
                        }

                        // If no projects found, this might be first run - seed defaults
                        if (retryCount === 0) { // Only seed defaults on first attempt
                            console.log('DEBUG: No projects found, seeding defaults into database...');
                            const defaults = defaultProjects();
                            await saveProjects(defaults);
                            projects = await loadProjects();
                            console.log('DEBUG: Defaults seeded, reloaded projects count:', projects.length);

                            if (projects.length > 0) {
                                currentProjectId = projects[0]?.id ?? null;
                                renderProjectSelect();
                                applyProjectToUI(getCurrentProject());
                                applyAdminPrefsToUI(loadAdminPrefs());
                                renderAllSections();
                                console.log('DEBUG: Project initialization completed with defaults');
                                initializationComplete = true;
                                initializationInProgress = false;
                                return;
                            }
                        }

                        // If we get here, something is wrong
                        throw new Error('Failed to load or seed projects');

                    } catch (e) {
                        retryCount++;
                        console.error(`DEBUG: Project initialization attempt ${retryCount} failed:`, e);

                        // If we already have projects loaded, don't overwrite them with defaults
                        if (projects.length > 0 && hasLoadedRealProjects) {
                            console.log('DEBUG: Projects already loaded from DB, not overwriting with defaults');
                            initializationComplete = true;
                            initializationInProgress = false;
                            return;
                        }

                        if (retryCount < maxRetries) {
                            console.log(`DEBUG: Retrying in ${retryDelay}ms...`);
                            await new Promise(resolve => setTimeout(resolve, retryDelay));
                        } else {
                            console.error('DEBUG: All retry attempts exhausted, error:', e.message);
                            // Only show defaults if we truly have no projects
                            if (projects.length === 0) {
                                console.log('DEBUG: CRITICAL ERROR - Falling back to client-side defaults (not saved to DB)');
                                projects = defaultProjects();
                                currentProjectId = projects[0]?.id ?? null;
                                renderProjectSelect();
                                applyProjectToUI(getCurrentProject());
                                applyAdminPrefsToUI(loadAdminPrefs());
                                renderAllSections();
                                alert('CRITICAL: Failed to load projects from database after ' + maxRetries + ' attempts. Error: ' + e.message + '. Showing default projects. Check browser console for details.');
                            } else {
                                console.log('DEBUG: Keeping existing projects despite error');
                            }
                            initializationComplete = true;
                            initializationInProgress = false;
                        }
                    }
                }
                initializationInProgress = false; // Ensure flag is cleared even if we exit the loop
            })();

            if (projectSelect) {
                projectSelect.addEventListener('change', (event) => {
                    event.preventDefault();
                    const selectedValue = projectSelect.value;
                    const selectedProject = projects.find(p => p.id == selectedValue);
                    
                    // Only show modal if selecting a different project
                    if (selectedProject && selectedProject.id != currentProjectId) {
                        // Store the pending switch
                        pendingProjectSwitch = selectedProject;
                        
                        // Immediately revert dropdown to current project (will change on confirm)
                        projectSelect.value = String(currentProjectId ?? '');
                        
                        // Update modal message
                        if (switchProjectMessage) {
                            switchProjectMessage.textContent = `Switch to project "${selectedProject.name}"?`;
                        }
                        
                        // Hide project management section when modal opens
                        const projectSection = document.querySelector('.status-card');
                        if (projectSection) {
                            projectSection.setAttribute('data-original-visibility', projectSection.style.visibility || '');
                            projectSection.setAttribute('data-original-opacity', projectSection.style.opacity || '');
                            projectSection.style.visibility = 'hidden';
                            projectSection.style.opacity = '0';
                        }
                        
                        // Show confirmation modal
                        if (switchProjectModal) {
                            switchProjectModal.style.display = 'flex';
                        }
                    } else if (selectedProject && selectedProject.id == currentProjectId) {
                        // Same project selected, do nothing (might happen on dropdown open)
                        return;
                    }
                });

                // Debug: log when dropdown is focused or clicked
                projectSelect.addEventListener('focus', () => {
                    console.log('DEBUG: projectSelect focused');
                });

                projectSelect.addEventListener('click', () => {
                    console.log('DEBUG: projectSelect clicked');
                });

                // If a fixed/high-z overlay is blocking the select dropdown, temporarily lower them on interaction
                projectSelect.addEventListener('mousedown', (e) => {
                    console.log('DEBUG: projectSelect mousedown');
                    try {
                        const rect = projectSelect.getBoundingClientRect();
                        const candidates = Array.from(document.querySelectorAll('body *')).filter(el => el instanceof HTMLElement).filter(el => {
                            try {
                                const st = getComputedStyle(el);
                                const pos = st.position;
                                const z = parseInt(st.zIndex || '0') || 0;
                                if ((pos === 'fixed' || pos === 'absolute' || pos === 'sticky') && z >= 100) return true;
                            } catch (err) { /* ignore */ }
                            return false;
                        });
                        const lowered = [];
                        candidates.forEach(el => {
                            const s = getComputedStyle(el);
                            const z = parseInt(s.zIndex || '0') || 0;
                            // only lower those that overlap the select area or sit above it
                            const r = el.getBoundingClientRect();
                            const overlap = !(r.right < rect.left || r.left > rect.right || r.bottom < rect.top || r.top > rect.bottom);
                            if (overlap || z > (parseInt(getComputedStyle(projectSelect).zIndex||'0')||0)) {
                                el.setAttribute('data-orig-z', String(z));
                                el.style.zIndex = '1';
                                lowered.push(el);
                            }
                        });
                        // restore on blur
                        const restore = () => {
                            lowered.forEach(el => {
                                const orig = el.getAttribute('data-orig-z');
                                if (orig !== null) {
                                    el.style.zIndex = orig || '';
                                    el.removeAttribute('data-orig-z');
                                }
                            });
                            projectSelect.removeEventListener('blur', restore);
                        };
                        projectSelect.addEventListener('blur', restore);
                    } catch (err) { console.error('overlay adjust failed', err); }
                });
            }

            const projectModal = document.getElementById('projectModal');
            const projectModalClose = document.getElementById('projectModalClose');
            const projectModalSave = document.getElementById('projectModalSave');
            const modalProjectName = document.getElementById('modalProjectName');
            const modalProjectProgress = document.getElementById('modalProjectProgress');

            function showProjectModal() {
                if (modalProjectName) modalProjectName.value = 'New Building';
                if (modalProjectProgress) modalProjectProgress.value = '0';
                projectModal.style.display = 'flex';
            }
            function hideProjectModal() {
                projectModal.style.display = 'none';
            }

            if (addProjectBtn) addProjectBtn.addEventListener('click', showProjectModal);
            if (refreshProjectsBtn) {
                refreshProjectsBtn.addEventListener('click', async () => {
                    try {
                        console.log('DEBUG: Manual refresh triggered');
                        // Test connectivity first
                        await apiGet('ping');
                        const dbCheck = await apiGet('db_check');
                        if (dbCheck.status !== 'ok') {
                            throw new Error('Database connectivity failed');
                        }

                        const loadedProjects = await loadProjects();
                        if (loadedProjects.length > 0) {
                            projects = loadedProjects;
                            hasLoadedRealProjects = true;
                            console.log('DEBUG: Refresh loaded projects:', projects.map(p => ({id: p.id, name: p.name})));
                            currentProjectId = projects[0]?.id ?? null;
                            renderProjectSelect();
                            applyProjectToUI(getCurrentProject());
                            renderAllSections();
                            console.log('DEBUG: Manual refresh successful, loaded', projects.length, 'projects');
                        } else {
                            alert('No projects found in database. If you have projects, check the database connection.');
                        }
                    } catch (error) {
                        console.error('DEBUG: Manual refresh failed:', error);
                        alert('Failed to refresh projects. Check the browser console for details.');
                    }
                });
            }
            if (projectModalClose) projectModalClose.addEventListener('click', hideProjectModal);
            if (projectModal) {
                projectModal.addEventListener('click', (e) => {
                    if (e.target === projectModal) hideProjectModal();
                });
            }
            if (projectModalSave) {
                projectModalSave.addEventListener('click', async () => {
                    const name = (modalProjectName?.value || '').trim() || 'New Building';
                    const progress = clampPct(modalProjectProgress?.value || 0);
                    projects.push({
                        id: 0,
                        name,
                        progress,
                        risks: [
                            { level: 'low', text: 'General site risk' },
                            { level: 'medium', text: 'Logistics schedule' },
                        ],
                        milestones: [
                            { title: 'Kickoff', date: 'TBD', completed: false },
                        ],
                        stats: { budget: '$0', budgetPct: 0, team: 0, teamPct: 0, days: 0, daysPct: 0 },
                    });
                    await saveProjects(projects);
                    projects = await loadProjects();
                    hasLoadedRealProjects = true;
                    currentProjectId = projects[projects.length - 1]?.id ?? projects[0]?.id ?? null;
                    renderProjectSelect();
                    applyProjectToUI(getCurrentProject());
                    await renderAllSections();
                    hideProjectModal();
                });
            }

            if (removeProjectBtn) {
                removeProjectBtn.addEventListener('click', async () => {
                    if (projects.length <= 1) {
                        alert('You need at least one project.');
                        return;
                    }
                        const p = getCurrentProject();
                        const ok = await showConfirm(`Delete project "${p?.name || 'Project'}"? This will remove the project and its sections (irreversible).`);
                        if (!ok) return;
                        try {
                            await apiPost('project_delete', { project_id: p.id });
                            // reload projects from server
                            projects = await loadProjects();
                            currentProjectId = projects[0]?.id ?? null;
                            renderProjectSelect();
                            applyProjectToUI(getCurrentProject());
                            await renderAllSections();
                        } catch (e) {
                            console.error('Project delete failed', e);
                            alert('Failed to delete project: ' + (e.message || e));
                        }
                });
            }

            const deleteModelFilesBtn = document.getElementById('deleteModelFilesBtn');
            if (deleteModelFilesBtn) {
                deleteModelFilesBtn.addEventListener('click', async () => {
                    const p = getCurrentProject();
                    if (!p) return;
                    const ok = await showConfirm(`Delete model files from server and clear references for "${p.name || 'Project'}"? This is irreversible.`);
                    if (!ok) return;
                    try {
                        const res = await apiPost('project_clear_models', { project_id: p.id });
                        const summary = (res.files || []).map(f => `${f.path || '(empty)'}:${f.status}${f.reason?(' ('+f.reason+')'):''}`).join('\n');
                        alert('Model clear result:\n' + summary);
                        projects = await loadProjects();
                        renderProjectSelect();
                        applyProjectToUI(getCurrentProject());
                        await renderAllSections();
                    } catch (e) {
                        console.error('Clear models failed', e);
                        alert('Failed to clear model files');
                    }
                });
            }

            if (saveBtn) {
                saveBtn.addEventListener('click', async () => {
                    // Save project meta only; admin prefs handled via modal

                    const p = getCurrentProject();
                    if (p) {
                        p.progress = clampPct(projectProgressInput?.value);
                        await saveProjects(projects);
                        projects = await loadProjects();
                        currentProjectId = p.id;
                        renderProjectSelect();
                        applyProjectToUI(getCurrentProject());
                        renderAllSections();
                    }
                });
            }

            // Keep session alive with periodic pings
            setInterval(async () => {
                try {
                    await apiGet('ping');
                } catch (e) {
                    console.warn('Session keep-alive ping failed:', e);
                }
            }, 5 * 60 * 1000); // Ping every 5 minutes
            if (renameProjectBtn) {
                renameProjectBtn.addEventListener('click', () => {
                    const p = getCurrentProject();
                    if (p) {
                        renameProjectInput.value = p.name || '';
                        renameProjectModal.style.display = 'flex';
                        setTimeout(() => renameProjectInput.focus(), 100);
                    }
                });
            }

            if (renameProjectClose) {
                renameProjectClose.addEventListener('click', () => {
                    renameProjectModal.style.display = 'none';
                });
            }

            if (renameProjectCancel) {
                renameProjectCancel.addEventListener('click', () => {
                    renameProjectModal.style.display = 'none';
                });
            }

            if (renameProjectConfirm) {
                renameProjectConfirm.addEventListener('click', async () => {
                    const newName = (renameProjectInput.value || '').trim();
                    if (!newName) {
                        alert('Project name cannot be empty.');
                        return;
                    }
                    
                    // Close modal immediately for better UX
                    renameProjectModal.style.display = 'none';
                    
                    const p = getCurrentProject();
                    if (p) {
                        p.name = newName;
                        await saveProjects(projects);
                        projects = await loadProjects();
                        currentProjectId = p.id;
                        renderProjectSelect();
                        applyProjectToUI(getCurrentProject());
                        renderAllSections();
                    }
                });
            }

            // Allow Enter key to confirm rename
            if (renameProjectInput) {
                renameProjectInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        renameProjectConfirm.click();
                    }
                });
            }

            // Switch Project Modal Event Handlers
            let pendingProjectSwitch = null;

            function restoreProjectSectionVisibility() {
                const projectSection = document.querySelector('.status-card');
                if (projectSection) {
                    const originalVisibility = projectSection.getAttribute('data-original-visibility');
                    const originalOpacity = projectSection.getAttribute('data-original-opacity');
                    if (originalVisibility !== null) {
                        projectSection.style.visibility = originalVisibility || '';
                        projectSection.removeAttribute('data-original-visibility');
                    }
                    if (originalOpacity !== null) {
                        projectSection.style.opacity = originalOpacity || '';
                        projectSection.removeAttribute('data-original-opacity');
                    }
                }
            }

            if (switchProjectClose) {
                switchProjectClose.addEventListener('click', () => {
                    // Close modal
                    switchProjectModal.style.display = 'none';
                    // Restore project section visibility
                    restoreProjectSectionVisibility();
                    // Clear pending switch (dropdown already reverted in change handler)
                    pendingProjectSwitch = null;
                });
            }

            if (switchProjectCancel) {
                switchProjectCancel.addEventListener('click', () => {
                    // Close modal
                    switchProjectModal.style.display = 'none';
                    // Restore project section visibility
                    restoreProjectSectionVisibility();
                    // Clear pending switch (dropdown already reverted in change handler)
                    pendingProjectSwitch = null;
                });
            }

            // Close modal when clicking outside (on backdrop)
            if (switchProjectModal) {
                switchProjectModal.addEventListener('click', (e) => {
                    // If clicking directly on the modal backdrop (not the inner content)
                    if (e.target === switchProjectModal) {
                        switchProjectModal.style.display = 'none';
                        // Restore project section visibility
                        restoreProjectSectionVisibility();
                        pendingProjectSwitch = null;
                    }
                });
            }

            if (switchProjectConfirm) {
                switchProjectConfirm.addEventListener('click', async () => {
                    console.log('DEBUG: Switch project confirm clicked');
                    console.log('DEBUG: Current projects before switch:', projects.map(p => ({id: p.id, name: p.name})));
                    console.log('DEBUG: pendingProjectSwitch:', pendingProjectSwitch);
                    
                    // Close modal first
                    switchProjectModal.style.display = 'none';
                    // Restore project section visibility
                    restoreProjectSectionVisibility();
                    
                    if (pendingProjectSwitch) {
                        console.log('DEBUG: project switch confirmed, switching to project:', pendingProjectSwitch.name);
                        currentProjectId = Number(pendingProjectSwitch.id);
                        console.log('DEBUG: Set currentProjectId to:', currentProjectId);
                        
                        // Update dropdown to show the new selection
                        projectSelect.value = String(currentProjectId);
                        
                        const currentProj = getCurrentProject();
                        console.log('DEBUG: getCurrentProject() returned:', currentProj ? {id: currentProj.id, name: currentProj.name} : 'null');
                        
                        applyProjectToUI(getCurrentProject());
                        await renderAllSections();
                        pendingProjectSwitch = null;
                        
                        console.log('DEBUG: Projects after switch:', projects.map(p => ({id: p.id, name: p.name})));
                    }
                });
            }
            const reviewEditBtn = document.getElementById('reviewEditBtn');
            const reviewSaveBtn = document.getElementById('reviewSaveBtn');
            const reviewRender = document.getElementById('reviewRender');

            const constructionEditBtn = document.getElementById('constructionEditBtn');
            const constructionSaveBtn = document.getElementById('constructionSaveBtn');
            const constructionEditor = document.getElementById('constructionEditor');
            const constructionOpenEdit = document.getElementById('constructionOpenEdit');
            // construction modal elements (will be wired below)
            const constructionEditModal = document.getElementById('constructionEditModal');
            const constructionEditClose = document.getElementById('constructionEditClose');
            const constructionEditSave = document.getElementById('constructionEditSave');
            const constructionPhasesList = document.getElementById('constructionPhasesList');
            const constructionAddPhase = document.getElementById('constructionAddPhase');
            const constructionCriticalList = document.getElementById('constructionCriticalList');
            const constructionAddCritical = document.getElementById('constructionAddCritical');
            const constructionPersonnelList = document.getElementById('constructionPersonnelList');
            const constructionAddPersonnel = document.getElementById('constructionAddPersonnel');
            const constructionRender = document.getElementById('constructionRender');

            const securityEditBtn = document.getElementById('securityEditBtn');
            const securitySaveBtn = document.getElementById('securitySaveBtn');
            const securityRender = document.getElementById('securityRender');

            function defaultSectionsForProject(projectName) {
                // Derived from your reference layout (editable)
                return {
                    review: {
                        approvalStatus: { label: 'Pending Review', type: 'approval-pending' },
                        clashSummary: { critical: 12, minor: 38, resolutionRate: '89%' },
                        issues: [
                            { severity: 'Critical', status: 'Requires Immediate Action', title: 'Stairwell A - Mechanical Conflict', description: 'HVAC ductwork conflicts with emergency exit stairwell structural elements. Requires redesign before proceeding.' },
                            { severity: 'Minor', status: 'Scheduled for Next Review', title: 'Parking Level B - Lighting Optimization', description: 'Lighting fixture placement conflicts with ceiling access panels. Minor adjustment recommended.' },
                            { severity: 'Resolved', status: 'Completed', title: 'Roof Level - HVAC Equipment Access', description: 'Maintenance clearance requirements addressed. Design updated and approved.' },
                        ],
                    },
                    construction: {
                        timeline: {
                            current: 'Phase 3: Structural Framework',
                            phases: [
                                { number: 1, title: 'Foundation', note: 'Excavation & Pouring Complete', state: 'completed' },
                                { number: 2, title: 'Substructure', note: 'Base Framework Complete', state: 'completed' },
                                { number: 3, title: 'Structural Framework', note: '68% Complete', state: 'active' },
                                { number: 4, title: 'Envelope', note: 'Not Started', state: 'upcoming' },
                            ],
                        },
                        safety: {
                            criticalAreas: ['High-rise crane operation zone', 'Active excavation zones', 'Material staging areas'],
                            compliance: { rate: '98%', openIssues: 3, incidents: 0 },
                            personnel: [
                                { role: 'Site Supervisor', status: 'On Site', state: 'active' },
                                { role: 'Safety Officer', status: 'On Site', state: 'active' },
                                { role: 'Quality Inspector', status: 'Off Site', state: 'off-site' },
                            ],
                        },
                    },
                    security: {
                        accessCards: [
                            { title: 'Executive Access', badge: 'EXECUTIVE', features: ['Full project access', 'VR walkthrough permission', 'Approval authority', 'Full data export'] },
                            { title: 'Management Access', badge: 'MANAGEMENT', features: ['Department-specific access', 'Limited VR access', 'Review permissions', 'Standard data export'] },
                            { title: 'Team Access', badge: 'TEAM', features: ['Task-specific access', 'No VR access', 'Read-only permissions', 'Basic data view'] },
                        ],
                        certifications: [
                            { name: 'ISO 27001:2022', note: 'Valid until 2027' },
                            { name: 'SOC 2 Type II', note: 'Valid until 2026' },
                            { name: 'GDPR Compliant', note: 'Active' },
                        ],
                        metrics: [
                            { label: 'Uptime', value: '99.8%' },
                            { label: 'Security Incidents', value: '0' },
                            { label: 'Authentication', value: '2FA' },
                        ],
                        sessions: [
                            { name: 'John Anderson', location: 'CEO Office', device: 'Desktop', time: '2h 15m' },
                            { name: 'Sarah Johnson', location: 'Mobile', device: 'iPhone', time: '45m' },
                        ],
                    },
                };
            }

            async function ensureProjectSections() {
                const p = getCurrentProject();
                if (!p || !p.id) return defaultSectionsForProject(p?.name);
                const res = await apiGet('sections_get', { project_id: p.id });
                if (res.sections) return res.sections;
                // Seed defaults if missing
                const defaults = defaultSectionsForProject(p.name);
                await apiPost('sections_save', { sections: defaults }, { project_id: p.id });
                return defaults;
            }

            async function setProjectSections(next) {
                let p = getCurrentProject();
                // If project is not persisted yet (no numeric id), persist projects first so we can save sections per-project
                if (!p || !p.id) {
                    try {
                        // persist current projects list (this will insert new projects and assign ids)
                        await saveProjects(projects);
                        projects = await loadProjects();
                        // try to find the project by name; fall back to last project
                        const name = (p && p.name) ? p.name : null;
                        currentProjectId = name ? (projects.find(x => x.name === name)?.id ?? projects[projects.length - 1]?.id) : (projects[projects.length - 1]?.id ?? null);
                        p = getCurrentProject();
                    } catch (e) {
                        console.error('Failed to persist project before saving sections', e);
                        return;
                    }
                }
                await apiPost('sections_save', { sections: next }, { project_id: p.id });
            }

            function safeJsonParse(text) {
                try { return { ok: true, value: JSON.parse(text) }; } catch (e) { return { ok: false, error: e }; }
            }

            async function renderReview(data) {
                if (!reviewRender) return;
                const r = data?.review;
                if (!r) { reviewRender.textContent = 'No review data.'; return; }
                // merge approved comments into issues at render-time
                try {
                    const p = getCurrentProject();
                    if (p && p.id) {
                        const commentsRes = await apiGet('comments_list', { project_id: p.id, section: 'review' });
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
                        if (approved.length) {
                            r.issues = (r.issues || []).concat(approved);
                        }
                    }
                } catch (err) { console.warn('Failed to merge approved comments into issues', err); }

                const issuesHtml = (r.issues || []).map(i => `
                    <div class="status-card" style="margin-top:10px;">
                        <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap">
                            <div style="font-weight:900">${i.title || ''}</div>
                            <div class="hint-text">${i.severity || ''} — ${i.status || ''}</div>
                        </div>
                        <div class="hint-text" style="margin-top:8px;">${i.description || ''}</div>
                    </div>
                `).join('');

                reviewRender.innerHTML = `
                    <div class="status-card">
                        <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;align-items:center">
                            <div style="font-weight:900">Overall Approval Status</div>
                            <div class="action-btn" style="pointer-events:none">
                                <i class="fas fa-hourglass-half"></i>
                                <span>${r.approvalStatus?.label || 'Pending'}</span>
                            </div>
                        </div>
                        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:12px;">
                            <div class="stat-item"><div class="stat-content"><div class="stat-value">${r.clashSummary?.critical ?? 0}</div><div class="stat-label">Critical Clashes</div></div></div>
                            <div class="stat-item"><div class="stat-content"><div class="stat-value">${r.clashSummary?.minor ?? 0}</div><div class="stat-label">Minor Clashes</div></div></div>
                            <div class="stat-item"><div class="stat-content"><div class="stat-value">${r.clashSummary?.resolutionRate ?? '0%'}</div><div class="stat-label">Resolution Rate</div></div></div>
                        </div>
                    </div>
                    <div style="margin-top:12px;">
                        <div style="font-weight:900;margin-bottom:8px;">Issues</div>
                        ${issuesHtml || '<div class="hint-text">No issues.</div>'}
                    </div>
                `;
            }

            function renderConstruction(data) {
                if (!constructionRender) return;
                const c = data?.construction;
                if (!c) { constructionRender.textContent = 'No construction data.'; return; }
                const phases = (c.timeline?.phases || []).map(p => `
                    <div class="status-card" style="margin-top:10px;">
                        <div style="display:flex;justify-content:space-between;gap:10px;align-items:center">
                            <div style="font-weight:900">Phase ${p.number}: ${p.title}</div>
                            <div class="hint-text">${p.state || ''}</div>
                        </div>
                        <div class="hint-text" style="margin-top:6px;">${p.note || ''}</div>
                    </div>
                `).join('');

                const critical = (c.safety?.criticalAreas || []).map(x => `<li>${x}</li>`).join('');
                const personnel = (c.safety?.personnel || []).map(x => `<li>${x.role} — ${x.status}</li>`).join('');

                constructionRender.innerHTML = `
                    <div style="display:grid;grid-template-columns:1.2fr 0.8fr;gap:14px;">
                        <div class="status-card">
                            <div style="font-weight:900;margin-bottom:6px;">Construction Sequence</div>
                            <div class="hint-text">${c.timeline?.current || ''}</div>
                            ${phases || ''}
                        </div>
                        <div style="display:flex;flex-direction:column;gap:14px">
                            <div class="status-card">
                                <div style="font-weight:900;margin-bottom:6px;">Critical Risk Areas</div>
                                <ul style="margin:0;padding-left:18px;color:var(--muted)">${critical}</ul>
                            </div>
                            <div class="status-card">
                                <div style="font-weight:900;margin-bottom:6px;">Safety Compliance</div>
                                <div class="hint-text">Compliance Rate: <strong style="color:var(--text)">${c.safety?.compliance?.rate || ''}</strong></div>
                                <div class="hint-text">Open Issues: <strong style="color:var(--text)">${c.safety?.compliance?.openIssues ?? 0}</strong></div>
                                <div class="hint-text">Incidents: <strong style="color:var(--text)">${c.safety?.compliance?.incidents ?? 0}</strong></div>
                            </div>
                            <div class="status-card">
                                <div style="font-weight:900;margin-bottom:6px;">Personnel Status</div>
                                <ul style="margin:0;padding-left:18px;color:var(--muted)">${personnel}</ul>
                            </div>
                        </div>
                    </div>
                `;
            }

            function renderSecurity(data) {
                if (!securityRender) return;
                const s = data?.security;
                if (!s) { securityRender.textContent = 'No security data.'; return; }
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
                const certs = (s.certifications || []).map(c => `<div class="hint-text">• <strong style="color:var(--text)">${c.name}</strong> — ${c.note}</div>`).join('');
                const metrics = (s.metrics || []).map(m => `<div class="stat-item"><div class="stat-content"><div class="stat-value">${m.value}</div><div class="stat-label">${m.label}</div></div></div>`).join('');
                const sessions = (s.sessions || []).map(x => `<div class="hint-text">• <strong style="color:var(--text)">${x.name}</strong> — ${x.location} — ${x.device} — ${x.time}</div>`).join('');

                securityRender.innerHTML = `
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;">
                        ${access}
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:14px;">
                        <div class="status-card">
                            <div style="font-weight:900;margin-bottom:8px;">Certifications</div>
                            ${certs || '<div class="hint-text">No certifications.</div>'}
                        </div>
                        <div class="status-card">
                            <div style="font-weight:900;margin-bottom:8px;">Security Metrics</div>
                            <div class="stats-container" style="grid-template-columns:repeat(3,1fr)">${metrics}</div>
                        </div>
                    </div>
                    <div class="status-card" style="margin-top:14px;">
                        <div style="font-weight:900;margin-bottom:8px;">Active Sessions</div>
                        ${sessions || '<div class="hint-text">No sessions.</div>'}
  </div>
                `;
            }

            function syncEditorsFromData(data) {
                // populate review modal fields if present
                const revLabel = document.getElementById('reviewApprovalLabel');
                const revRes = document.getElementById('reviewResolutionRate');
                const revCrit = document.getElementById('reviewCritical');
                const revMinor = document.getElementById('reviewMinor');
                if (revLabel) revLabel.value = data.review?.approvalStatus?.label || '';
                if (revRes) revRes.value = data.review?.clashSummary?.resolutionRate || '';
                if (revCrit) revCrit.value = Number(data.review?.clashSummary?.critical || 0);
                if (revMinor) revMinor.value = Number(data.review?.clashSummary?.minor || 0);
                if (constructionEditor) constructionEditor.value = JSON.stringify(data.construction, null, 2);
                // security editor uses modal; no inline JSON textarea to sync
            }

            async function renderAllSections() {
                try {
                    const data = await ensureProjectSections();
                    syncEditorsFromData(data);
                    await renderReview(data);
                    renderConstruction(data);
                    renderSecurity(data);
                } catch (e) {
                    console.error('Render sections failed', e);
                }
            }

            function setEditorMode(editor, isEditing) {
                if (!editor) return;
                editor.readOnly = !isEditing;
                editor.style.opacity = isEditing ? '1' : '0.65';
            }

            function wireEditor(editBtn, saveBtn, editor, sectionName) {
                if (!editBtn || !saveBtn || !editor) return;
                setEditorMode(editor, false);
                editBtn.addEventListener('click', () => {
                    editBtn.style.display = 'none';
                    saveBtn.style.display = 'inline-flex';
                    setEditorMode(editor, true);
                    editor.focus();
                });
                saveBtn.addEventListener('click', () => {
                    const parsed = safeJsonParse(editor.value || '{}');
                    if (!parsed.ok) {
                        alert(`Invalid JSON in ${sectionName}: ` + parsed.error.message);
                        return;
                    }
                    (async () => {
                        const all = await ensureProjectSections();
                        all[sectionName] = parsed.value;
                        await setProjectSections(all);
                        await renderAllSections();
                    })();
                    saveBtn.style.display = 'none';
                    editBtn.style.display = 'inline-flex';
                    setEditorMode(editor, false);
                });
            }

            // wire review editing via modal (instead of inline editor)
            const reviewOpenEdit = document.getElementById('reviewOpenEdit');
            const reviewEditModal = document.getElementById('reviewEditModal');
            const reviewEditClose = document.getElementById('reviewEditClose');
            const reviewEditSave = document.getElementById('reviewEditSave');
            const reviewApprovalLabel = document.getElementById('reviewApprovalLabel');
            const reviewResolutionRate = document.getElementById('reviewResolutionRate');
            const reviewCritical = document.getElementById('reviewCritical');
            const reviewMinor = document.getElementById('reviewMinor');
            const reviewIssuesList = document.getElementById('reviewIssuesList');
            const reviewAddIssue = document.getElementById('reviewAddIssue');
            const issueEditModal = document.getElementById('issueEditModal');
            const issueEditClose = document.getElementById('issueEditClose');
            const issueEditSave = document.getElementById('issueEditSave');
            const issueTitle = document.getElementById('issueTitle');
            const issueSeverity = document.getElementById('issueSeverity');
            const issueDescription = document.getElementById('issueDescription');
            const issueStatus = document.getElementById('issueStatus');

            let currentReviewIssues = [];
            let editingIssueIndex = -1;
            let currentConstruction = {};

            function renderConstructionEditor() {
                if (!constructionPhasesList || !constructionCriticalList || !constructionPersonnelList) return;
                const c = currentConstruction || {};
                const phases = (c.timeline && Array.isArray(c.timeline.phases)) ? c.timeline.phases : [];
                constructionPhasesList.innerHTML = phases.map((ph, idx) => `
                    <div class="status-card phase-item" data-idx="${idx}" style="margin-top:8px;">
                        <div style="display:grid;grid-template-columns:1fr 120px;gap:8px;align-items:center">
                            <div>
                                <label class="hint-text">Title</label>
                                <input class="phase-title" value="${escapeHtml(ph.title||'')}" style="width:100%;padding:8px;border-radius:8px">
                            </div>
                            <div>
                                <label class="hint-text">State</label>
                                <input class="phase-state" value="${escapeHtml(ph.state||'')}" style="width:100%;padding:8px;border-radius:8px">
                            </div>
                            <div style="grid-column:1 / -1">
                                <label class="hint-text">Note</label>
                                <input class="phase-note" value="${escapeHtml(ph.note||'')}" style="width:100%;padding:8px;border-radius:8px">
                            </div>
                        </div>
                        <div style="display:flex;justify-content:flex-end;margin-top:8px;gap:8px"><button class="phase-delete action-btn small" data-idx="${idx}">Delete</button></div>
                    </div>
                `).join('') || '<div class="hint-text">No phases defined.</div>';

                // critical areas
                const critical = Array.isArray(c.safety?.criticalAreas) ? c.safety.criticalAreas : [];
                constructionCriticalList.innerHTML = critical.map((a, idx) => `
                    <div style="display:flex;gap:8px;align-items:center;margin-top:8px">
                        <input class="critical-text" value="${escapeHtml(a||'')}" style="flex:1;padding:8px;border-radius:8px">
                        <button class="critical-delete action-btn small" data-idx="${idx}">Delete</button>
                    </div>
                `).join('') || '<div class="hint-text">No critical areas.</div>';

                // personnel
                const personnel = Array.isArray(c.safety?.personnel) ? c.safety.personnel : [];
                constructionPersonnelList.innerHTML = personnel.map((p, idx) => `
                    <div style="display:grid;grid-template-columns:1fr 160px;gap:8px;align-items:center;margin-top:8px">
                        <input class="person-role" value="${escapeHtml(p.role||'')}" style="padding:8px;border-radius:8px">
                        <input class="person-status" value="${escapeHtml(p.status||'')}" style="padding:8px;border-radius:8px">
                        <div style="grid-column:1 / -1;display:flex;justify-content:flex-end"><button class="person-delete action-btn small" data-idx="${idx}">Delete</button></div>
                    </div>
                `).join('') || '<div class="hint-text">No personnel entries.</div>';

                // attach handlers for deletes
                constructionPhasesList.querySelectorAll('.phase-delete').forEach(b => b.addEventListener('click', (e) => {
                    const idx = Number(b.getAttribute('data-idx'));
                    currentConstruction.timeline.phases.splice(idx,1);
                    renderConstructionEditor();
                }));
                constructionCriticalList.querySelectorAll('.critical-delete').forEach(b => b.addEventListener('click', (e) => {
                    const idx = Number(b.getAttribute('data-idx'));
                    currentConstruction.safety.criticalAreas.splice(idx,1);
                    renderConstructionEditor();
                }));
                constructionPersonnelList.querySelectorAll('.person-delete').forEach(b => b.addEventListener('click', (e) => {
                    const idx = Number(b.getAttribute('data-idx'));
                    currentConstruction.safety.personnel.splice(idx,1);
                    renderConstructionEditor();
                }));
            }

            function renderReviewIssuesEditor() {
                if (!reviewIssuesList) return;
                if (!Array.isArray(currentReviewIssues)) currentReviewIssues = [];
                reviewIssuesList.innerHTML = currentReviewIssues.map((it, idx) => `
                    <div class="status-card" style="margin-top:8px;">
                        <div style="display:flex;justify-content:space-between;align-items:center">
                            <div style="font-weight:700">${escapeHtml(it.title || '')}</div>
                            <div style="display:flex;gap:8px"><div class="hint-text">${escapeHtml(it.severity || '')}</div><button class="issue-edit action-btn small" data-idx="${idx}">Edit</button><button class="issue-delete action-btn small" data-idx="${idx}">Delete</button></div>
                        </div>
                        <div style="margin-top:8px;white-space:pre-wrap">${escapeHtml(it.description || '')}</div>
                    </div>
                `).join('');

                // attach handlers
                reviewIssuesList.querySelectorAll('.issue-edit').forEach(b => b.addEventListener('click', (e) => {
                    const idx = Number(b.getAttribute('data-idx'));
                    const it = currentReviewIssues[idx] || {};
                    editingIssueIndex = idx;
                    issueTitle.value = it.title || '';
                    issueSeverity.value = it.severity || 'Minor';
                    issueDescription.value = it.description || '';
                    issueStatus.value = it.status || 'Open';
                    issueEditModal.style.display = 'flex';
                }));
                reviewIssuesList.querySelectorAll('.issue-delete').forEach(b => b.addEventListener('click', async (e) => {
                    const idx = Number(b.getAttribute('data-idx'));
                    if (!await showConfirm('Delete this issue?')) return;
                    currentReviewIssues.splice(idx, 1);
                    renderReviewIssuesEditor();
                }));
            }

            // construction editor wiring: add-item handlers and save
            if (constructionAddPhase) constructionAddPhase.addEventListener('click', () => {
                currentConstruction.timeline = currentConstruction.timeline || {};
                currentConstruction.timeline.phases = currentConstruction.timeline.phases || [];
                currentConstruction.timeline.phases.push({ title: 'New Phase', state: 'Planned', note: '' });
                renderConstructionEditor();
            });
            if (constructionAddCritical) constructionAddCritical.addEventListener('click', () => {
                currentConstruction.safety = currentConstruction.safety || {};
                currentConstruction.safety.criticalAreas = currentConstruction.safety.criticalAreas || [];
                currentConstruction.safety.criticalAreas.push('New critical area');
                renderConstructionEditor();
            });
            if (constructionAddPersonnel) constructionAddPersonnel.addEventListener('click', () => {
                currentConstruction.safety = currentConstruction.safety || {};
                currentConstruction.safety.personnel = currentConstruction.safety.personnel || [];
                currentConstruction.safety.personnel.push({ role: 'Role', status: 'Assigned' });
                renderConstructionEditor();
            });

            if (constructionEditClose) constructionEditClose.addEventListener('click', () => { if (constructionEditModal) constructionEditModal.style.display = 'none'; });
            if (constructionEditModal) constructionEditModal.addEventListener('click', (e) => { if (e.target === constructionEditModal) constructionEditModal.style.display = 'none'; });

            if (constructionEditSave) constructionEditSave.addEventListener('click', async () => {
                try {
                    // collect data from inputs
                    const phasesEls = constructionPhasesList?.querySelectorAll('.phase-item') || [];
                    const phases = Array.from(phasesEls).map(el => ({
                        title: el.querySelector('.phase-title')?.value || '',
                        state: el.querySelector('.phase-state')?.value || '',
                        note: el.querySelector('.phase-note')?.value || ''
                    }));
                    const criticalEls = constructionCriticalList?.querySelectorAll('.critical-text') || [];
                    const critical = Array.from(criticalEls).map(i => i.value || '');
                    const personRoleEls = constructionPersonnelList?.querySelectorAll('.person-role') || [];
                    const personStatusEls = constructionPersonnelList?.querySelectorAll('.person-status') || [];
                    const personnel = [];
                    for (let i=0;i<personRoleEls.length;i++) personnel.push({ role: personRoleEls[i].value || '', status: (personStatusEls[i]?.value || '') });

                    const all = await ensureProjectSections();
                    all.construction = { timeline: { phases }, safety: { criticalAreas: critical, personnel } };
                    await setProjectSections(all);
                    if (constructionEditModal) constructionEditModal.style.display = 'none';
                    await renderAllSections();
                } catch (e) { console.error('Save construction failed', e); alert('Failed to save construction'); }
            });

            if (reviewOpenEdit) {
                reviewOpenEdit.addEventListener('click', async () => {
                    try {
                        const data = await ensureProjectSections();
                        const r = data.review || {};
                        reviewApprovalLabel.value = r.approvalStatus?.label || '';
                        reviewResolutionRate.value = r.clashSummary?.resolutionRate || '';
                        reviewCritical.value = Number(r.clashSummary?.critical || 0);
                        reviewMinor.value = Number(r.clashSummary?.minor || 0);
                        currentReviewIssues = Array.isArray(r.issues) ? JSON.parse(JSON.stringify(r.issues)) : [];
                        renderReviewIssuesEditor();
                        reviewEditModal.style.display = 'flex';
                    } catch (e) { console.error('Open review editor failed', e); alert('Failed to open editor'); }
                });
            }
            if (reviewEditClose) reviewEditClose.addEventListener('click', () => { reviewEditModal.style.display = 'none'; });
            if (reviewAddIssue) reviewAddIssue.addEventListener('click', () => { editingIssueIndex = -1; issueTitle.value = ''; issueSeverity.value = 'Minor'; issueDescription.value = ''; issueStatus.value = 'Open'; issueEditModal.style.display = 'flex'; });

            if (issueEditClose) issueEditClose.addEventListener('click', () => { issueEditModal.style.display = 'none'; });
            if (issueEditSave) issueEditSave.addEventListener('click', () => {
                const obj = { title: issueTitle.value || '', severity: issueSeverity.value || 'Minor', status: issueStatus.value || 'Open', description: issueDescription.value || '' };
                if (editingIssueIndex >= 0) currentReviewIssues[editingIssueIndex] = obj;
                else currentReviewIssues.push(obj);
                issueEditModal.style.display = 'none';
                renderReviewIssuesEditor();
            });

            if (reviewEditSave) reviewEditSave.addEventListener('click', async () => {
                try {
                    const all = await ensureProjectSections();
                    const review = {
                        approvalStatus: { label: reviewApprovalLabel.value || '' },
                        clashSummary: { critical: Number(reviewCritical.value || 0), minor: Number(reviewMinor.value || 0), resolutionRate: reviewResolutionRate.value || '' },
                        issues: currentReviewIssues || []
                    };
                    all.review = review;
                    await setProjectSections(all);
                    await renderAllSections();
                    reviewEditModal.style.display = 'none';
                    await renderAdminComments();
                } catch (e) { console.error('Save review failed', e); alert('Failed to save review'); }
            });
            // wire construction editing via modal (instead of inline editor)
            if (constructionOpenEdit) constructionOpenEdit.addEventListener('click', async () => {
                try {
                    const all = await ensureProjectSections();
                    const c = all.construction || {};
                    // populate modal lists
                    currentConstruction = JSON.parse(JSON.stringify(c));
                    renderConstructionEditor();
                    if (constructionEditModal) constructionEditModal.style.display = 'flex';
                } catch (e) { console.error('Open construction editor failed', e); alert('Failed to open editor'); }
            });
            // --- Security modal editor (structured editor similar to Construction) ---
            const securityEditModal = document.getElementById('securityEditModal');
            const securityEditClose = document.getElementById('securityEditClose');
            const securityEditSave = document.getElementById('securityEditSave');
            const securityAccessList = document.getElementById('securityAccessList');
            const securityAddAccess = document.getElementById('securityAddAccess');
            const securityCertList = document.getElementById('securityCertList');
            const securityAddCert = document.getElementById('securityAddCert');
            const securityMetricsList = document.getElementById('securityMetricsList');
            const securityAddMetric = document.getElementById('securityAddMetric');
            const securitySessionsList = document.getElementById('securitySessionsList');
            const securityAddSession = document.getElementById('securityAddSession');

            let currentSecurity = {};

            function renderSecurityEditor() {
                if (!securityAccessList || !securityCertList || !securityMetricsList || !securitySessionsList) return;
                const s = currentSecurity || {};

                const access = Array.isArray(s.accessCards) ? s.accessCards : [];
                securityAccessList.innerHTML = access.map((a, idx) => `
                    <div class="status-card" style="margin-top:8px;">
                        <div style="display:grid;grid-template-columns:1fr 120px;gap:8px;align-items:center">
                            <div>
                                <label class="hint-text">Title</label>
                                <input class="security-access-title" value="${escapeHtml(a.title||'')}" style="width:100%;padding:8px;border-radius:8px">
                            </div>
                            <div>
                                <label class="hint-text">Badge</label>
                                <input class="security-access-badge" value="${escapeHtml(a.badge||'')}" style="width:100%;padding:8px;border-radius:8px">
                            </div>
                            <div style="grid-column:1 / -1">
                                <label class="hint-text">Features (comma-separated)</label>
                                <input class="security-access-features" value="${escapeHtml((a.features||[]).join(', '))}" style="width:100%;padding:8px;border-radius:8px">
                            </div>
                        </div>
                        <div style="display:flex;justify-content:flex-end;margin-top:8px;gap:8px"><button class="security-access-delete action-btn small" data-idx="${idx}">Delete</button></div>
                    </div>
                `).join('') || '<div class="hint-text">No access cards.</div>';

                const certs = Array.isArray(s.certifications) ? s.certifications : [];
                securityCertList.innerHTML = certs.map((c, idx) => `
                    <div style="display:flex;gap:8px;align-items:center;margin-top:8px">
                        <input class="security-cert-name" value="${escapeHtml(c.name||'')}" style="flex:1;padding:8px;border-radius:8px">
                        <input class="security-cert-note" value="${escapeHtml(c.note||'')}" style="width:260px;padding:8px;border-radius:8px">
                        <button class="security-cert-delete action-btn small" data-idx="${idx}">Delete</button>
                    </div>
                `).join('') || '<div class="hint-text">No certifications.</div>';

                const metrics = Array.isArray(s.metrics) ? s.metrics : [];
                securityMetricsList.innerHTML = metrics.map((m, idx) => `
                    <div style="display:grid;grid-template-columns:1fr 120px;gap:8px;align-items:center;margin-top:8px">
                        <input class="security-metric-label" value="${escapeHtml(m.label||'')}" style="padding:8px;border-radius:8px">
                        <input class="security-metric-value" value="${escapeHtml(m.value||'')}" style="padding:8px;border-radius:8px">
                        <div style="grid-column:1 / -1;display:flex;justify-content:flex-end"><button class="security-metric-delete action-btn small" data-idx="${idx}">Delete</button></div>
                    </div>
                `).join('') || '<div class="hint-text">No metrics.</div>';

                const sessions = Array.isArray(s.sessions) ? s.sessions : [];
                securitySessionsList.innerHTML = sessions.map((ss, idx) => `
                    <div style="display:grid;grid-template-columns:1fr 160px 120px;gap:8px;align-items:center;margin-top:8px">
                        <input class="security-session-name" value="${escapeHtml(ss.name||'')}" style="padding:8px;border-radius:8px">
                        <input class="security-session-location" value="${escapeHtml(ss.location||'')}" style="padding:8px;border-radius:8px">
                        <input class="security-session-device" value="${escapeHtml(ss.device||'')}" style="padding:8px;border-radius:8px">
                        <input class="security-session-time" value="${escapeHtml(ss.time||'')}" style="grid-column:1 / -1;padding:8px;border-radius:8px">
                        <div style="grid-column:1 / -1;display:flex;justify-content:flex-end"><button class="security-session-delete action-btn small" data-idx="${idx}">Delete</button></div>
                    </div>
                `).join('') || '<div class="hint-text">No active sessions.</div>';

                // attach delete handlers
                securityAccessList.querySelectorAll('.security-access-delete').forEach(b => b.addEventListener('click', () => {
                    const idx = Number(b.getAttribute('data-idx'));
                    currentSecurity.accessCards.splice(idx,1);
                    renderSecurityEditor();
                }));
                securityCertList.querySelectorAll('.security-cert-delete').forEach(b => b.addEventListener('click', () => {
                    const idx = Number(b.getAttribute('data-idx'));
                    currentSecurity.certifications.splice(idx,1);
                    renderSecurityEditor();
                }));
                securityMetricsList.querySelectorAll('.security-metric-delete').forEach(b => b.addEventListener('click', () => {
                    const idx = Number(b.getAttribute('data-idx'));
                    currentSecurity.metrics.splice(idx,1);
                    renderSecurityEditor();
                }));
                securitySessionsList.querySelectorAll('.security-session-delete').forEach(b => b.addEventListener('click', () => {
                    const idx = Number(b.getAttribute('data-idx'));
                    currentSecurity.sessions.splice(idx,1);
                    renderSecurityEditor();
                }));
            }

            if (securityAddAccess) securityAddAccess.addEventListener('click', () => {
                currentSecurity.accessCards = currentSecurity.accessCards || [];
                currentSecurity.accessCards.push({ title: 'New Card', badge: 'BADGE', features: [] });
                renderSecurityEditor();
            });
            if (securityAddCert) securityAddCert.addEventListener('click', () => {
                currentSecurity.certifications = currentSecurity.certifications || [];
                currentSecurity.certifications.push({ name: 'New Certification', note: '' });
                renderSecurityEditor();
            });
            if (securityAddMetric) securityAddMetric.addEventListener('click', () => {
                currentSecurity.metrics = currentSecurity.metrics || [];
                currentSecurity.metrics.push({ label: 'Metric', value: '' });
                renderSecurityEditor();
            });
            if (securityAddSession) securityAddSession.addEventListener('click', () => {
                currentSecurity.sessions = currentSecurity.sessions || [];
                currentSecurity.sessions.push({ name: 'User', location: 'Location', device: 'Device', time: '0m' });
                renderSecurityEditor();
            });

            if (securityEditClose) securityEditClose.addEventListener('click', () => { if (securityEditModal) securityEditModal.style.display = 'none'; });
            if (securityEditModal) securityEditModal.addEventListener('click', (e) => { if (e.target === securityEditModal) securityEditModal.style.display = 'none'; });

            if (securityEditSave) securityEditSave.addEventListener('click', async () => {
                try {
                    // collect access cards
                    const accessEls = securityAccessList?.querySelectorAll('div.status-card') || [];
                    const access = Array.from(accessEls).map(el => ({
                        title: el.querySelector('.security-access-title')?.value || '',
                        badge: el.querySelector('.security-access-badge')?.value || '',
                        features: (el.querySelector('.security-access-features')?.value || '').split(',').map(s=>s.trim()).filter(Boolean)
                    }));
                    // certifications
                    const certNameEls = securityCertList?.querySelectorAll('.security-cert-name') || [];
                    const certNoteEls = securityCertList?.querySelectorAll('.security-cert-note') || [];
                    const certs = [];
                    for (let i=0;i<certNameEls.length;i++) certs.push({ name: certNameEls[i].value||'', note: certNoteEls[i]?.value||'' });
                    // metrics
                    const metricLabelEls = securityMetricsList?.querySelectorAll('.security-metric-label') || [];
                    const metricValueEls = securityMetricsList?.querySelectorAll('.security-metric-value') || [];
                    const metrics = [];
                    for (let i=0;i<metricLabelEls.length;i++) metrics.push({ label: metricLabelEls[i].value||'', value: metricValueEls[i]?.value||'' });
                    // sessions
                    const sessNameEls = securitySessionsList?.querySelectorAll('.security-session-name') || [];
                    const sessLocationEls = securitySessionsList?.querySelectorAll('.security-session-location') || [];
                    const sessDeviceEls = securitySessionsList?.querySelectorAll('.security-session-device') || [];
                    const sessTimeEls = securitySessionsList?.querySelectorAll('.security-session-time') || [];
                    const sessions = [];
                    for (let i=0;i<sessNameEls.length;i++) sessions.push({ name: sessNameEls[i].value||'', location: sessLocationEls[i]?.value||'', device: sessDeviceEls[i]?.value||'', time: sessTimeEls[i]?.value||'' });

                    const all = await ensureProjectSections();
                    all.security = { accessCards: access, certifications: certs, metrics: metrics, sessions: sessions };
                    await setProjectSections(all);
                    if (securityEditModal) securityEditModal.style.display = 'none';
                    await renderAllSections();
                } catch (e) { console.error('Save security failed', e); alert('Failed to save security changes'); }
            });

            // open security modal from the header edit button
            if (securityEditBtn) securityEditBtn.addEventListener('click', async () => {
                try {
                    const all = await ensureProjectSections();
                    currentSecurity = JSON.parse(JSON.stringify(all.security || {}));
                    renderSecurityEditor();
                    if (securityEditModal) securityEditModal.style.display = 'flex';
                } catch (e) { console.error('Open security editor failed', e); alert('Failed to open security editor'); }
            });
            // inline JSON editor removed; modal handles security editing now

            // Re-render editable sections when project changes
            if (projectSelect) {
                projectSelect.addEventListener('change', () => {
                    renderAllSections();
                });
            }

            // Upload handlers for model files
            const uploadModelBtn = document.getElementById('uploadModelBtn');
            const uploadModelInput = document.getElementById('uploadModelInput');
            const uploadModelStatus = document.getElementById('uploadModelStatus');
            const uploadWalkBtn = document.getElementById('uploadWalkBtn');
            const uploadWalkInput = document.getElementById('uploadWalkInput');
            const uploadWalkStatus = document.getElementById('uploadWalkStatus');

            async function uploadModelFile(file, type) {
                if (!file) throw new Error('No file selected');
                
                // Validate file type - only GLB and GLTF allowed
                const filename = file.name.toLowerCase();
                const isValidType = filename.endsWith('.glb') || filename.endsWith('.gltf');
                if (!isValidType) {
                    const ext = filename.split('.').pop().toUpperCase();
                    if (ext === 'NWD' || ext === 'NWF') {
                        throw new Error('Navisworks files (.nwd/.nwf) are not supported. Please use GLB or GLTF format instead.');
                    }
                    throw new Error(`Unsupported file format: .${ext}. Only GLB and GLTF formats are supported.`);
                }
                
                const p = getCurrentProject();
                const projectId = Number(p?.id || 0);
                if (projectId <= 0) throw new Error('Invalid project selected');
                const fd = new FormData();
                fd.append('project_id', String(projectId));
                fd.append('type', type);
                fd.append('modelFile', file);

                const res = await fetch('api.php?action=upload_model', { method: 'POST', credentials: 'same-origin', body: fd });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) throw new Error(data.error || `HTTP ${res.status}`);
                // reload projects from server to pick up new filenames
                projects = await loadProjects();
                renderProjectSelect();
                applyProjectToUI(getCurrentProject());
                await renderAllSections();
                return data;
            }

            if (uploadModelBtn && uploadModelInput) {
                uploadModelBtn.addEventListener('click', () => uploadModelInput.click());
                uploadModelInput.addEventListener('change', async () => {
                    if (!uploadModelInput.files.length) return;
                    const f = uploadModelInput.files[0];
                    try {
                        if (uploadModelStatus) uploadModelStatus.textContent = 'Uploading...';
                        await uploadModelFile(f, 'model');
                        if (uploadModelStatus) uploadModelStatus.textContent = 'Uploaded';
                    } catch (e) {
                        console.error('Upload failed', e);
                        if (uploadModelStatus) uploadModelStatus.textContent = 'Error';
                        alert('Upload failed: ' + (e.message || e));
                    } finally {
                        setTimeout(() => { if (uploadModelStatus) uploadModelStatus.textContent = ''; }, 3000);
                        uploadModelInput.value = '';
                    }
                });
            }

            if (uploadWalkBtn && uploadWalkInput) {
                uploadWalkBtn.addEventListener('click', () => uploadWalkInput.click());
                uploadWalkInput.addEventListener('change', async () => {
                    if (!uploadWalkInput.files.length) return;
                    const f = uploadWalkInput.files[0];
                    try {
                        if (uploadWalkStatus) uploadWalkStatus.textContent = 'Uploading...';
                        await uploadModelFile(f, 'walkthrough');
                        if (uploadWalkStatus) uploadWalkStatus.textContent = 'Uploaded';
                    } catch (e) {
                        console.error('Upload failed', e);
                        if (uploadWalkStatus) uploadWalkStatus.textContent = 'Error';
                        alert('Upload failed: ' + (e.message || e));
                    } finally {
                        setTimeout(() => { if (uploadWalkStatus) uploadWalkStatus.textContent = ''; }, 3000);
                        uploadWalkInput.value = '';
                    }
                });
            }

            // Image Cropper Logic
            let cropData = { blob: null, zoom: 1, ratio: '16/9', x: 0, y: 0, width: 0, height: 0, croppedCanvas: null };
            const uploadPreviewBtn = document.getElementById('uploadPreviewBtn');
            const uploadPreviewInput = document.getElementById('uploadPreviewInput');
            const uploadPreviewStatus = document.getElementById('uploadPreviewStatus');
            const imageCropperModal = document.getElementById('imageCropperModal');
            const cropImage = document.getElementById('cropImage');
            const cropModalClose = document.getElementById('cropModalClose');
            const cropCancel = document.getElementById('cropCancel');
            const cropApply = document.getElementById('cropApply');
            const cropSave = document.getElementById('cropSave');
            const cropTryAgain = document.getElementById('cropTryAgain');
            const cropZoomSlider = document.getElementById('cropZoomSlider');
            const cropZoomValue = document.getElementById('cropZoomValue');
            const cropRatioButtons = document.querySelectorAll('.crop-ratio-btn');
            const cropPreviewContainer = document.getElementById('cropPreviewContainer');
            const cropPreviewCanvas = document.getElementById('cropPreviewCanvas');

            function showCropEditor() {
                cropImage.parentElement.style.display = 'block';
                document.querySelector('.crop-controls').style.display = 'flex';
                document.querySelector('.crop-slider-group').style.display = 'flex';
                cropApply.style.display = 'inline-flex';
                cropCancel.style.display = 'inline-flex';
                cropSave.style.display = 'none';
                cropTryAgain.style.display = 'none';
                cropPreviewContainer.style.display = 'none';
            }

            function showCropPreview() {
                cropImage.parentElement.style.display = 'none';
                document.querySelector('.crop-controls').style.display = 'none';
                document.querySelector('.crop-slider-group').style.display = 'none';
                cropApply.style.display = 'none';
                cropCancel.style.display = 'inline-flex';
                cropSave.style.display = 'inline-flex';
                cropTryAgain.style.display = 'inline-flex';
                cropPreviewContainer.style.display = 'block';
                
                // Display the preview in the canvas
                if (cropData.croppedCanvas) {
                    cropPreviewCanvas.width = cropData.croppedCanvas.width;
                    cropPreviewCanvas.height = cropData.croppedCanvas.height;
                    const ctx = cropPreviewCanvas.getContext('2d');
                    ctx.drawImage(cropData.croppedCanvas, 0, 0);
                }
            }

            if (uploadPreviewBtn && uploadPreviewInput) {
                uploadPreviewBtn.addEventListener('click', () => uploadPreviewInput.click());
                uploadPreviewInput.addEventListener('change', async () => {
                    if (!uploadPreviewInput.files.length) return;
                    const file = uploadPreviewInput.files[0];
                    try {
                        if (file.size > 10 * 1024 * 1024) {
                            alert('Image must be 10MB or smaller.');
                            return;
                        }
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            cropData.blob = file;
                            cropImage.src = e.target.result;
                            cropZoomSlider.value = '1';
                            cropZoomValue.textContent = '100%';
                            imageCropperModal.classList.add('active');
                            showCropEditor();
                        };
                        reader.readAsDataURL(file);
                    } catch (err) {
                        console.error('Error reading file', err);
                        alert('Error reading image file.');
                    }
                    uploadPreviewInput.value = '';
                });
            }

            cropZoomSlider.addEventListener('input', () => {
                cropData.zoom = parseFloat(cropZoomSlider.value);
                cropZoomValue.textContent = Math.round(cropData.zoom * 100) + '%';
                updateCropPreview();
            });

            cropRatioButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    cropRatioButtons.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    cropData.ratio = btn.dataset.ratio;
                    updateCropPreview();
                });
            });

            function updateCropPreview() {
                if (!cropImage.src) return;
                if (cropData.zoom === 1) {
                    cropImage.style.transform = 'scale(1)';
                } else {
                    cropImage.style.transform = 'scale(' + cropData.zoom + ')';
                }
            }

            cropModalClose.addEventListener('click', () => imageCropperModal.classList.remove('active'));
            cropCancel.addEventListener('click', () => imageCropperModal.classList.remove('active'));
            cropTryAgain.addEventListener('click', showCropEditor);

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

            cropApply.addEventListener('click', async () => {
                if (!cropData.blob) return;
                try {
                    // Create canvas for cropping
                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');
                    const img = new Image();
                    
                    img.onload = async () => {
                        const maxWidth = 1200;
                        const maxHeight = 675;
                        let width = img.width;
                        let height = img.height;
                        
                        if (width > maxWidth || height > maxHeight) {
                            const ratio = Math.min(maxWidth / width, maxHeight / height);
                            width = width * ratio;
                            height = height * ratio;
                        }
                        
                        canvas.width = width;
                        canvas.height = height;
                        ctx.drawImage(img, 0, 0, width, height);
                        
                        // Store the canvas for preview
                        cropData.croppedCanvas = canvas;
                        showCropPreview();
                    };
                    
                    img.onerror = () => {
                        console.error('Failed to load image');
                        alert('Error: Could not process image');
                    };
                    
                    img.src = cropImage.src;
                } catch (e) {
                    console.error('Error in cropApply:', e);
                    alert('Error: ' + (e.message || e));
                }
            });

            cropSave.addEventListener('click', async () => {
                if (!cropData.croppedCanvas) return;
                try {
                    if (uploadPreviewStatus) uploadPreviewStatus.textContent = 'Uploading...';
                    imageCropperModal.classList.remove('active');

                    cropData.croppedCanvas.toBlob(async (blob) => {
                        if (!blob) {
                            console.error('Canvas toBlob returned null');
                            if (uploadPreviewStatus) uploadPreviewStatus.textContent = 'Error: Failed to process image';
                            setTimeout(() => { if (uploadPreviewStatus) uploadPreviewStatus.textContent = ''; }, 3000);
                            return;
                        }
                        
                        try {
                            const fd = new FormData();
                            fd.append('preview', blob, 'preview.jpg');
                            
                            console.log('Uploading preview image, blob size:', blob.size);
                            const res = await fetch('api.php?action=upload_preview', { 
                                method: 'POST', 
                                credentials: 'same-origin', 
                                body: fd 
                            });
                            
                            const text = await res.text();
                            console.log('API response (raw):', text);
                            
                            let data = {};
                            try {
                                data = JSON.parse(text);
                            } catch (e) {
                                console.error('Failed to parse JSON response:', e);
                            }
                            
                            if (!res.ok) {
                                console.error('API error response:', res.status, data);
                                alert(data.error || 'Upload failed: ' + res.status);
                                if (uploadPreviewStatus) uploadPreviewStatus.textContent = 'Error';
                                setTimeout(() => { if (uploadPreviewStatus) uploadPreviewStatus.textContent = ''; }, 3000);
                                return;
                            }
                            
                            if (!data.url) {
                                console.error('No URL in response:', data);
                                alert(data.error || 'Upload failed: no URL returned');
                                if (uploadPreviewStatus) uploadPreviewStatus.textContent = 'Error';
                                setTimeout(() => { if (uploadPreviewStatus) uploadPreviewStatus.textContent = ''; }, 3000);
                                return;
                            }
                            
                            // Update current project with preview image
                            const p = getCurrentProject();
                            if (p) {
                                p.previewImage = data.url;
                                await saveProjects(projects);
                                applyProjectToUI(p);
                            }
                            if (uploadPreviewStatus) uploadPreviewStatus.textContent = 'Uploaded';
                            setTimeout(() => { if (uploadPreviewStatus) uploadPreviewStatus.textContent = ''; }, 3000);
                        } catch (e) {
                            console.error('Upload error:', e);
                            if (uploadPreviewStatus) uploadPreviewStatus.textContent = 'Error';
                            alert('Upload failed: ' + (e.message || e));
                            setTimeout(() => { if (uploadPreviewStatus) uploadPreviewStatus.textContent = ''; }, 3000);
                        }
                    }, 'image/jpeg', 0.9);
                } catch (e) {
                    console.error('Error in cropSave:', e);
                    if (uploadPreviewStatus) uploadPreviewStatus.textContent = 'Error';
                    alert('Error: ' + (e.message || e));
                    setTimeout(() => { if (uploadPreviewStatus) uploadPreviewStatus.textContent = ''; }, 3000);
                }
            });

            if (addProjectBtn) {
                addProjectBtn.addEventListener('click', () => setTimeout(renderAllSections, 0));
            }
            if (removeProjectBtn) {
                removeProjectBtn.addEventListener('click', () => setTimeout(renderAllSections, 0));
            }
            if (saveBtn) {
                // Save project meta, then refresh sections (keeps defaults keyed by project id)
                saveBtn.addEventListener('click', () => setTimeout(renderAllSections, 0));
            }

            renderAllSections();

            // --- Floating edit modal: handlers for admin inline edits ---
            const editFieldModal = document.getElementById('editFieldModal');
            const editFieldTitle = document.getElementById('editFieldTitle');
            const editFieldBody = document.getElementById('editFieldBody');
            const editFieldClose = document.getElementById('editFieldClose');
            const editFieldSave = document.getElementById('editFieldSave');

            function showEditModal(title, html) {
                editFieldTitle.textContent = title;
                editFieldBody.innerHTML = html;
                editFieldModal.style.display = 'flex';
            }
            function hideEditModal() { editFieldModal.style.display = 'none'; }

            editFieldClose.addEventListener('click', hideEditModal);
            editFieldModal.addEventListener('click', (e) => { if (e.target === editFieldModal) hideEditModal(); });

            function findProjectIndex() {
                return projects.findIndex(p => p.id === currentProjectId) || 0;
            }

            // --- Admin comments moderation (review section) ---
            async function renderAdminComments() {
                const p = getCurrentProject();
                const container = document.getElementById('adminComments');
                if (!container || !p) return;
                container.innerHTML = '<div class="hint-text">Loading comments...</div>';
                try {
                    const [commentsRes, sections] = await Promise.all([apiGet('comments_list', { project_id: p.id, section: 'review' }), ensureProjectSections()]);
                    const comments = commentsRes.comments || [];
                    const mod = sections.commentsModeration || {};
                    if (!comments.length) { container.innerHTML = '<div class="hint-text">No comments yet.</div>'; return; }
                    container.innerHTML = comments.map(c => {
                        const meta = mod[c.id] || {};
                        const approved = !!meta.approved;
                        const status = meta.status || '';
                        const badge = approved ? `<span style="background:#1b8c4a;color:#fff;padding:6px 10px;border-radius:999px;font-size:12px">Approved</span>` : `<span style="background:#6c757d;color:#fff;padding:6px 10px;border-radius:999px;font-size:12px">Pending</span>`;
                        const statusLabel = status ? `<span style="margin-left:8px;color:var(--muted);font-size:13px">${escapeHtml(status)}</span>` : '';
                        return `
                            <div class="status-card" data-id="${c.id}" style="margin-top:8px;">
                                <div style="display:flex;justify-content:space-between;gap:10px;align-items:center">
                                    <div style="font-weight:700">${escapeHtml(c.user_name || '')} ${statusLabel}</div>
                                    <div style="display:flex;gap:8px;align-items:center">${badge}<div class="hint-text">${c.created_at || ''}</div></div>
                                </div>
                                <div style="margin-top:8px;white-space:pre-wrap">${escapeHtml(c.comment_text || '')}</div>
                                <div style="margin-top:10px;display:flex;gap:6px;align-items:center">
                                    <button class="btn-approve action-btn small" data-id="${c.id}">${approved ? '<i class="fas fa-check"></i>' : '<i class="fas fa-check"></i> Approve'}</button>
                                    <button class="btn-disapprove action-btn small" data-id="${c.id}"><i class="fas fa-times"></i></button>
                                    <select class="comment-status" data-id="${c.id}" style="margin-left:auto;padding:6px;border-radius:8px;">
                                        <option value="">Status</option>
                                        <option value="in-progress" ${status==='in-progress'?'selected':''}>In Progress</option>
                                        <option value="accomplished" ${status==='accomplished'?'selected':''}>Accomplished</option>
                                    </select>
                                </div>
                            </div>
                        `;
                    }).join('');

                    // attach handlers with confirmation
                    container.querySelectorAll('.btn-approve').forEach(b => b.addEventListener('click', async (e) => {
                        const id = Number(b.getAttribute('data-id'));
                        const ok = await showConfirm('Approve this comment?');
                        if (!ok) return;
                        await updateCommentModeration(p.id, id, { approved: true, status: 'in-progress' });
                        try { await apiPost('promote_comment_to_issue', { project_id: p.id, comment_id: id }); } catch (e) { console.warn('Promote failed', e); }
                        await renderAdminComments();
                    }));
                    container.querySelectorAll('.btn-disapprove').forEach(b => b.addEventListener('click', async (e) => {
                        const id = Number(b.getAttribute('data-id'));
                        const ok = await showConfirm('Disapprove this comment?');
                        if (!ok) return;
                        await updateCommentModeration(p.id, id, { approved: false, status: '' });
                        await renderAdminComments();
                    }));
                    container.querySelectorAll('.comment-status').forEach(s => s.addEventListener('change', async (e) => {
                        const id = Number(s.getAttribute('data-id'));
                        const val = s.value || '';
                        const approved = val ? true : (sections.commentsModeration?.[id]?.approved ?? false);
                        await updateCommentModeration(p.id, id, { approved: approved, status: val });
                        await renderAdminComments();
                    }));
                } catch (e) {
                    console.error('Load comments failed', e);
                    container.innerHTML = '<div class="hint-text">Failed to load comments.</div>';
                }
            }

            async function updateCommentModeration(projectId, commentId, next) {
                const all = await ensureProjectSections();
                all.commentsModeration = all.commentsModeration || {};
                all.commentsModeration[commentId] = Object.assign(all.commentsModeration[commentId] || {}, next || {});
                await setProjectSections(all);
            }

            function escapeHtml(unsafe) {
                return String(unsafe)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            // call after rendering sections
            renderAdminComments();

            // hide the redundant top Edit button in the review header
            document.getElementById('reviewEditBtn')?.style && (document.getElementById('reviewEditBtn').style.display = 'none');

            // Admin pending comments modal wiring
            document.getElementById('adminPendingCommentsBtn')?.addEventListener('click', () => showAdminPendingComments());
            document.getElementById('adminPendingClose')?.addEventListener('click', () => { const m = document.getElementById('adminPendingModal'); if (m) m.style.display = 'none'; });
            document.getElementById('adminPendingModal')?.addEventListener('click', (e) => { if (e.target.id === 'adminPendingModal') e.target.style.display = 'none'; });

            async function showAdminPendingComments() {
                const p = getCurrentProject();
                const modal = document.getElementById('adminPendingModal');
                const content = document.getElementById('adminPendingContent');
                if (!p || !content || !modal) return;
                content.innerHTML = '<div class="hint-text">Loading pending comments...</div>';
                modal.style.display = 'flex';
                try {
                    const [commentsRes, sections] = await Promise.all([apiGet('comments_list', { project_id: p.id, section: 'review' }), ensureProjectSections()]);
                    const comments = commentsRes.comments || [];
                    const mod = sections.commentsModeration || {};
                    const pending = comments.filter(c => {
                        const meta = mod[c.id] || {};
                        return meta.approved === undefined || meta.approved === null;
                    });
                    if (!pending.length) { content.innerHTML = '<div class="hint-text">No pending comments.</div>'; return; }

                    content.innerHTML = pending.map(c => `
                        <div class="status-card" data-id="${c.id}" style="margin-top:8px;">
                            <div style="display:flex;justify-content:space-between;gap:10px;align-items:center">
                                <div style="font-weight:700">${escapeHtml(c.user_name || '')}</div>
                                <div class="hint-text">${c.created_at || ''}</div>
                            </div>
                            <div style="margin-top:8px;white-space:pre-wrap">${escapeHtml(c.comment_text || '')}</div>
                            <div style="margin-top:10px;display:flex;gap:8px;">
                                <button class="admin-pend-approve action-btn small" data-id="${c.id}">Approve</button>
                                <button class="admin-pend-disapprove action-btn small" data-id="${c.id}">Disapprove</button>
                            </div>
                        </div>
                    `).join('');

                    // wire actions
                    content.querySelectorAll('.admin-pend-approve').forEach(b => b.addEventListener('click', async () => {
                        const id = Number(b.getAttribute('data-id'));
                        const ok = await showConfirm('Approve this comment?');
                        if (!ok) return;
                        await updateCommentModeration(p.id, id, { approved: true, status: 'in-progress' });
                        try { await apiPost('promote_comment_to_issue', { project_id: p.id, comment_id: id }); } catch (e) { console.warn('Promote failed', e); }
                        await renderAdminComments();
                        await showAdminPendingComments();
                    }));
                    content.querySelectorAll('.admin-pend-disapprove').forEach(b => b.addEventListener('click', async () => {
                        const id = Number(b.getAttribute('data-id'));
                        const ok = await showConfirm('Disapprove this comment?');
                        if (!ok) return;
                        await updateCommentModeration(p.id, id, { approved: false, status: '' });
                        await renderAdminComments();
                        await showAdminPendingComments();
                    }));
                } catch (e) {
                    console.error('Failed to load pending comments', e);
                    content.innerHTML = '<div class="hint-text">Failed to load pending comments.</div>';
                }
            }

            // ensure the pending button definitely wires (debug + attach)
            const _adminPendingBtn = document.getElementById('adminPendingCommentsBtn');
            if (_adminPendingBtn) {
                _adminPendingBtn.style.cursor = 'pointer';
                _adminPendingBtn.addEventListener('click', () => { try { console.log('admin pending comments clicked'); showAdminPendingComments(); } catch(e){console.error(e);} });
            }

            // reusable confirm modal helper
            function showConfirm(message) {
                return new Promise((resolve) => {
                    const modal = document.getElementById('confirmModal');
                    const msg = document.getElementById('confirmModalMessage');
                    const ok = document.getElementById('confirmOk');
                    const cancel = document.getElementById('confirmCancel');
                    if (!modal || !msg || !ok || !cancel) { resolve(window.confirm(message)); return; }
                    msg.textContent = message;
                    modal.style.display = 'flex';
                    function cleanup() { modal.style.display = 'none'; ok.removeEventListener('click', onOk); cancel.removeEventListener('click', onCancel); }
                    function onOk() { cleanup(); resolve(true); }
                    function onCancel() { cleanup(); resolve(false); }
                    ok.addEventListener('click', onOk);
                    cancel.addEventListener('click', onCancel);
                });
            }

            document.getElementById('editProgressBtn')?.addEventListener('click', () => {
                const p = getCurrentProject() || { name: '', progress: 0 };
                showEditModal('Edit Project Info', `
                    <div style="display:grid;grid-template-columns:1fr 120px;gap:10px;align-items:center">
                      <div>
                        <label class="hint-text">Project name</label>
                        <input id="ef_project_name" type="text" value="${(p.name||'').replace(/"/g,'&quot;')}" style="width:100%;padding:8px;border-radius:8px">
                      </div>
                      <div>
                        <label class="hint-text">Progress (%)</label>
                        <input id="ef_project_progress" type="number" min="0" max="100" value="${Number(p.progress||0)}" style="width:100%;padding:8px;border-radius:8px">
                      </div>
                    </div>
                `);
            });

            document.getElementById('editRisksBtn')?.addEventListener('click', () => {
                const p = getCurrentProject() || { risks: [] };
                const risks = Array.isArray(p.risks) ? p.risks : [];
                const rows = risks.map((r, i) => `
                    <div class="risk-row" data-i="${i}" style="display:flex;gap:8px;align-items:center;margin-bottom:8px">
                      <select class="ef_risk_level"><option value="low" ${r.level==='low'?'selected':''}>low</option><option value="medium" ${r.level==='medium'?'selected':''}>medium</option><option value="high" ${r.level==='high'?'selected':''}>high</option></select>
                      <input class="ef_risk_text" type="text" value="${(r.text||'').replace(/"/g,'&quot;')}" style="flex:1;padding:8px;border-radius:8px">
                      <button class="ef_risk_remove action-btn" type="button"><i class="fas fa-trash"></i></button>
                    </div>
                `).join('');
                showEditModal('Edit Risk Items', `
                    <div id="ef_risks_list">${rows}</div>
                    <div style="display:flex;justify-content:flex-end;margin-top:8px;"><button id="ef_risk_add" class="action-btn"><i class="fas fa-plus"></i><span style="margin-left:6px">Add Risk</span></button></div>
                `);
                // attach add/remove after modal created
                setTimeout(() => {
                    document.getElementById('ef_risk_add').addEventListener('click', () => {
                        const list = document.getElementById('ef_risks_list');
                        const idx = list.children.length;
                        const div = document.createElement('div');
                        div.className = 'risk-row';
                        div.style = 'display:flex;gap:8px;align-items:center;margin-bottom:8px';
                        div.innerHTML = `<select class="ef_risk_level"><option value="low">low</option><option value="medium">medium</option><option value="high">high</option></select><input class="ef_risk_text" type="text" value="" style="flex:1;padding:8px;border-radius:8px"><button class="ef_risk_remove action-btn" type="button"><i class="fas fa-trash"></i></button>`;
                        list.appendChild(div);
                        div.querySelector('.ef_risk_remove').addEventListener('click', () => div.remove());
                    });
                    document.querySelectorAll('.ef_risk_remove').forEach(b => b.addEventListener('click', (e) => e.target.closest('.risk-row').remove()));
                }, 0);
            });

            document.getElementById('editMilestonesBtn')?.addEventListener('click', () => {
                const p = getCurrentProject() || { milestones: [] };
                const ms = Array.isArray(p.milestones) ? p.milestones : [];
                const rows = ms.map((m, i) => `
                    <div class="ms-row" data-i="${i}" style="display:grid;grid-template-columns:1fr 140px 80px;gap:8px;align-items:center;margin-bottom:8px">
                      <input class="ef_ms_title" type="text" value="${(m.title||'').replace(/"/g,'&quot;')}" style="padding:8px;border-radius:8px">
                      <input class="ef_ms_date" type="text" value="${(m.date||'').replace(/"/g,'&quot;')}" style="padding:8px;border-radius:8px">
                      <div style="display:flex;gap:8px;align-items:center"><label style="font-size:12px"><input class="ef_ms_done" type="checkbox" ${m.completed?'checked':''}> Done</label><button class="ef_ms_remove action-btn" type="button"><i class="fas fa-trash"></i></button></div>
                    </div>
                `).join('');
                showEditModal('Edit Milestones', `
                    <div id="ef_ms_list">${rows}</div>
                    <div style="display:flex;justify-content:flex-end;margin-top:8px;"><button id="ef_ms_add" class="action-btn"><i class="fas fa-plus"></i><span style="margin-left:6px">Add Milestone</span></button></div>
                `);
                setTimeout(() => {
                    document.getElementById('ef_ms_add').addEventListener('click', () => {
                        const list = document.getElementById('ef_ms_list');
                        const div = document.createElement('div');
                        div.className = 'ms-row';
                        div.style = 'display:grid;grid-template-columns:1fr 140px 80px;gap:8px;align-items:center;margin-bottom:8px';
                        div.innerHTML = `<input class="ef_ms_title" type="text" value="" style="padding:8px;border-radius:8px"><input class="ef_ms_date" type="text" value="TBD" style="padding:8px;border-radius:8px"><div style="display:flex;gap:8px;align-items:center"><label style="font-size:12px"><input class="ef_ms_done" type="checkbox"> Done</label><button class="ef_ms_remove action-btn" type="button"><i class="fas fa-trash"></i></button></div>`;
                        list.appendChild(div);
                        div.querySelector('.ef_ms_remove').addEventListener('click', () => div.remove());
                    });
                    document.querySelectorAll('.ef_ms_remove').forEach(b => b.addEventListener('click', (e) => e.target.closest('.ms-row').remove()));
                }, 0);
            });

            document.getElementById('editStatsBtn')?.addEventListener('click', () => {
                const p = getCurrentProject() || { stats: {} };
                const s = p.stats || {};
                showEditModal('Edit Stats', `
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                      <div>
                        <label class="hint-text">Budget label</label>
                        <input id="ef_stat_budget" type="text" value="${(s.budget||'').replace(/"/g,'&quot;')}" style="width:100%;padding:8px;border-radius:8px">
                      </div>
                      <div>
                        <label class="hint-text">Budget %</label>
                        <input id="ef_stat_budget_pct" type="number" min="0" max="100" value="${Number(s.budgetPct||0)}" style="width:100%;padding:8px;border-radius:8px">
                      </div>
                      <div>
                        <label class="hint-text">Team members</label>
                        <input id="ef_stat_team" type="number" min="0" value="${Number(s.team||0)}" style="width:100%;padding:8px;border-radius:8px">
                      </div>
                      <div>
                        <label class="hint-text">Team %</label>
                        <input id="ef_stat_team_pct" type="number" min="0" max="100" value="${Number(s.teamPct||0)}" style="width:100%;padding:8px;border-radius:8px">
                      </div>
                      <div>
                        <label class="hint-text">Days remaining</label>
                        <input id="ef_stat_days" type="number" min="0" value="${Number(s.days||0)}" style="width:100%;padding:8px;border-radius:8px">
                      </div>
                      <div>
                        <label class="hint-text">Days %</label>
                        <input id="ef_stat_days_pct" type="number" min="0" max="100" value="${Number(s.daysPct||0)}" style="width:100%;padding:8px;border-radius:8px">
                      </div>
                    </div>
                `);
            });

            editFieldSave.addEventListener('click', async () => {
                const p = getCurrentProject();
                if (!p) return hideEditModal();
                // detect which editor is open by checking for known fields
                if (document.getElementById('ef_project_progress')) {
                    const name = (document.getElementById('ef_project_name').value || '').trim();
                    const progress = clampPct(document.getElementById('ef_project_progress').value || 0);
                    p.name = name || p.name;
                    p.progress = progress;
                } else if (document.getElementById('ef_risks_list')) {
                    const rows = Array.from(document.querySelectorAll('#ef_risks_list .risk-row'));
                    p.risks = rows.map(r => ({ level: r.querySelector('.ef_risk_level').value, text: r.querySelector('.ef_risk_text').value }));
                } else if (document.getElementById('ef_ms_list')) {
                    const rows = Array.from(document.querySelectorAll('#ef_ms_list .ms-row'));
                    p.milestones = rows.map(r => ({ title: r.querySelector('.ef_ms_title').value, date: r.querySelector('.ef_ms_date').value, completed: !!r.querySelector('.ef_ms_done').checked }));
                } else if (document.getElementById('ef_stat_budget')) {
                    const s = p.stats || {};
                    s.budget = (document.getElementById('ef_stat_budget').value || '').trim();
                    s.budgetPct = clampPct(document.getElementById('ef_stat_budget_pct').value || 0);
                    s.team = Number(document.getElementById('ef_stat_team').value || 0);
                    s.teamPct = clampPct(document.getElementById('ef_stat_team_pct').value || 0);
                    s.days = Number(document.getElementById('ef_stat_days').value || 0);
                    s.daysPct = clampPct(document.getElementById('ef_stat_days_pct').value || 0);
                    p.stats = s;
                }

                // persist change
                try {
                    const idx = projects.findIndex(x => x.id === p.id);
                    if (idx >= 0) projects[idx] = p; else projects[0] = p;
                    await saveProjects(projects);
                    projects = await loadProjects();
                    currentProjectId = p.id;
                    renderProjectSelect();
                    applyProjectToUI(getCurrentProject());
                    await renderAllSections();
                } catch (e) {
                    console.error('Save failed', e);
                    alert('Failed to save changes.');
                }
                hideEditModal();
            });

            

            // Load correct section on refresh if URL has a hash
            const hash = (location.hash || '#dashboard').replace('#', '');
            const matchingNav = document.querySelector(`.nav-menu .nav-item[href="#${hash}"]`);
            if (matchingNav) {
                navItems.forEach(n => n.classList.remove('active'));
                matchingNav.classList.add('active');
                showPage(hash);
            } else {
                showPage('dashboard');
            }

            // admin customization modal handlers
            const adminModal = document.getElementById('adminCustomizeModal');
            const adminModalClose = document.getElementById('adminCustomizeClose');
            const adminModalSave = document.getElementById('adminCustomizeSave');
            // wire file input preview once
            const adminModalFileInput = document.getElementById('adminModalAvatarFile');
            const adminModalPreview = document.getElementById('adminModalAvatarPreview');
            if (adminModalFileInput && adminModalPreview) {
                adminModalFileInput.addEventListener('change', (e) => {
                    const f = e.target.files && e.target.files[0];
                    if (!f) { adminModalPreview.src = adminAvatarEl?.getAttribute('src') || ''; return; }
                    if (f.size > 2 * 1024 * 1024) { alert('Avatar must be 2MB or smaller.'); e.target.value = ''; return; }
                    const reader = new FileReader();
                    reader.onload = () => { adminModalPreview.src = reader.result; };
                    reader.readAsDataURL(f);
                });
            }
            if (adminModalClose) adminModalClose.addEventListener('click', () => { adminModal.style.display = 'none'; });
            if (adminModal) adminModal.addEventListener('click', (e) => { if (e.target === adminModal) adminModal.style.display = 'none'; });
            if (adminModalSave) {
                adminModalSave.addEventListener('click', async () => {
                    try {
                        const d = document.getElementById('adminModalDisplayName').value.trim();
                        const t = document.getElementById('adminModalTitle').value.trim();
                        let avatarUrl = adminAvatarEl?.getAttribute('src') || '';
                        const fileInput = document.getElementById('adminModalAvatarFile');
                        if (fileInput && fileInput.files && fileInput.files.length) {
                            const file = fileInput.files[0];
                            if (file.size > 2 * 1024 * 1024) { alert('Avatar must be 2MB or smaller.'); return; }
                            const fd = new FormData();
                            fd.append('avatar', file);
                            const res = await fetch('api.php?action=upload_avatar', { method: 'POST', credentials: 'same-origin', body: fd });
                            const data = await res.json().catch(() => ({}));
                            if (!res.ok || !data.url) {
                                alert(data.error || 'Avatar upload failed');
                                return;
                            }
                            avatarUrl = data.url;
                        }
                        const prefs = { displayName: d, title: t, avatarUrl };
                        // persist to localStorage and update UI
                        saveAdminPrefs(prefs);
                        applyAdminPrefsToUI(prefs);
                        adminModal.style.display = 'none';
                    } catch (e) {
                        console.error('Admin modal save failed', e);
                        alert('Failed to save admin customization.');
                    }
                });
            }
            // Overlay debug tool (hidden by default) - enable with ?debug_overlays=1
            (function(){
                try {
                    const params = new URLSearchParams(location.search);
                    if (!params.get('debug_overlays')) return;
                    const dbg = document.createElement('div');
                    dbg.id = 'overlayDebugTool';
                    dbg.style.cssText = 'position:fixed;left:12px;bottom:12px;z-index:20000;background:rgba(0,0,0,0.6);color:#fff;padding:8px;border-radius:8px;font-size:13px;max-width:360px;backdrop-filter: blur(4px);';
                    dbg.innerHTML = `<div style="display:flex;align-items:center;gap:8px;margin-bottom:6px"><strong>Overlay Debug</strong><button id="overlayRefreshBtn" style="margin-left:auto;padding:6px 8px;border-radius:8px;">Refresh</button><button id="overlayRestoreBtn" style="margin-left:8px;padding:6px 8px;border-radius:8px;">Restore All</button></div><div id="overlayList" style="max-height:280px;overflow:auto"></div>`;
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
                    dbg.querySelector('#overlayRestoreBtn')?.addEventListener('click', () => {
                        try {
                            // restore any elements hidden by debug or by user page logic
                            const all = Array.from(document.querySelectorAll('[data-_saved-display],[data-_prev-display]'));
                            all.forEach(el => {
                                const s1 = el.getAttribute('data-_saved-display');
                                const s2 = el.getAttribute('data-_prev-display');
                                if (s1 !== null) { el.style.display = s1 || ''; el.removeAttribute('data-_saved-display'); }
                                if (s2 !== null) { el.style.display = s2 || ''; el.removeAttribute('data-_prev-display'); }
                            });
                            const b = document.getElementById('overlayHiddenBanner'); if (b) b.remove();
                            refresh();
                        } catch(e){ console.error('restore all overlays failed', e); }
                    });
                    setTimeout(refresh, 60);
                } catch(e){ console.error('overlay debug init failed', e); }
            })();
        });
    </script>
</body>
</html>
