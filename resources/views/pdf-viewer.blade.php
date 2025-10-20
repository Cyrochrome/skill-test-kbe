<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $ebook->title }} - PDF Viewer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .pdf-wrapper {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 1000px;
            margin: 0 auto;
        }

        .pdf-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            text-align: center;
        }

        .pdf-header h2 {
            margin: 0;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pdf-header h2 i {
            margin-right: 10px;
        }

        .fullscreen-prompt {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }

        .fullscreen-prompt p {
            margin: 0 0 15px 0;
            font-size: 1.1rem;
        }

        .btn-enter-fullscreen {
            background: white;
            color: #28a745;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .btn-enter-fullscreen:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }

        .fullscreen-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: white;
            z-index: 1000;
            display: none;
            flex-direction: column;
        }

        .fullscreen-container.active {
            display: flex;
        }

        .fullscreen-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .fullscreen-title {
            margin: 0;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
        }

        .fullscreen-title i {
            margin-right: 10px;
        }

        .fullscreen-controls {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .security-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-exit-fullscreen {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-exit-fullscreen:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
        }

        .pdf-viewer-container {
            flex: 1;
            position: relative;
            background: #2c3e50;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pdf-frame {
            width: 95%;
            height: 95%;
            border: none;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .normal-viewer {
            width: 100%;
            height: 600px;
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .warning-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.9);
            display: none;
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .warning-modal {
            background: white;
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            max-width: 500px;
            margin: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        .warning-modal i {
            font-size: 4rem;
            color: #dc3545;
            margin-bottom: 20px;
        }

        .warning-modal h3 {
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .warning-modal p {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .warning-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .btn-stay {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-stay:hover {
            background: linear-gradient(135deg, #218838 0%, #1dd1a1 100%);
            color: white;
            transform: translateY(-2px);
        }

        .btn-dashboard {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-dashboard:hover {
            background: linear-gradient(135deg, #c82333 0%, #a71e2a 100%);
            color: white;
            transform: translateY(-2px);
        }

        .security-footer {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
        }

        .security-footer i {
            margin-right: 8px;
            color: #28a745;
        }

        .security-footer.blink {
            animation: blink 1.5s infinite;
        }

        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0.7; }
        }

        .browser-support {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .browser-support i {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <!-- Warning Overlay -->
    <div id="warningOverlay" class="warning-overlay">
        <div class="warning-modal">
            <i class="fas fa-exclamation-triangle"></i>
            <h3>⚠️ Security Alert!</h3>
            <p>You've attempted to exit fullscreen mode or switch tabs. This violates the eBook security policy. Please choose how you'd like to proceed:</p>
            <div class="warning-buttons">
                <button class="btn-stay" onclick="stayAndContinue()">
                    <i class="fas fa-expand me-2"></i>Stay & Continue
                </button>
                <a href="{{ route('dashboard') }}" class="btn-dashboard">
                    <i class="fas fa-home me-2"></i>Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="pdf-wrapper">
            <!-- PDF Header -->
            <div class="pdf-header">
                <h2><i class="fas fa-file-pdf"></i>{{ $ebook->title }}</h2>
            </div>

            <!-- Fullscreen Prompt -->
            <div class="fullscreen-prompt">
                <p><i class="fas fa-expand-arrows-alt me-2"></i>For better security and viewing experience, please enter fullscreen mode:</p>
                <button class="btn-enter-fullscreen" onclick="enterFullscreen()">
                    <i class="fas fa-expand me-2"></i>Enter Fullscreen Mode
                </button>
            </div>

            <!-- Browser Support Notice -->
            <div class="browser-support">
                <i class="fas fa-info-circle"></i>
                <strong>Security Notice:</strong> Fullscreen mode provides enhanced protection against copying and unauthorized access.
            </div>

            <!-- Normal PDF Viewer (Fallback) -->
            <div id="normalViewer" style="padding: 20px; text-align: center; position: relative;">
                <div style="position: relative; display: inline-block; width: 100%; height: 600px; border: 2px solid #667eea; border-radius: 10px;">
                    <iframe
                        class="normal-viewer"
                        src="{{ route('pdf.show', $ebook->id) }}"
                        title="{{ $ebook->title }}"
                        style="pointer-events: auto; user-select: none; width: 100%; height: 100%; border: none;">
                    </iframe>
                    <!-- Subtle security indicator (top-right corner) -->
                    <div style="
                        position: absolute;
                        top: 10px;
                        right: 10px;
                        background: rgba(220, 53, 69, 0.9);
                        color: white;
                        padding: 5px 10px;
                        border-radius: 15px;
                        font-size: 0.8rem;
                        z-index: 100;
                        display: flex;
                        align-items: center;
                    ">
                        <i class="fas fa-lock me-1"></i>Protected
                    </div>
                </div>
                <p style="margin-top: 10px; color: #666; font-size: 0.9rem;">
                    <i class="fas fa-info-circle me-1"></i>
                    This document is protected. Download and copy operations are disabled.
                </p>
            </div>
        </div>
    </div>

    <!-- Fullscreen PDF Container -->
    <div id="fullscreenContainer" class="fullscreen-container">
        <div class="fullscreen-header">
            <div class="fullscreen-title">
                <i class="fas fa-file-pdf"></i>{{ $ebook->title }}
            </div>
            <div class="fullscreen-controls">
                <span class="security-badge">
                    <i class="fas fa-shield-alt"></i> Protected Document
                </span>
                <a href="{{ route('dashboard') }}" class="btn-exit-fullscreen" onclick="exitFullscreen()">
                    <i class="fas fa-times me-2"></i>Exit Fullscreen
                </a>
            </div>
        </div>

        <div class="pdf-viewer-container">
            <div style="position: relative; display: inline-block; width: 95%; height: 95%; border: 2px solid #667eea; border-radius: 10px;">
                <iframe
                    class="pdf-frame"
                    src="{{ route('pdf.show', $ebook->id) }}"
                    title="{{ $ebook->title }}"
                    style="pointer-events: auto; user-select: none; width: 100%; height: 100%; border: none;">
                </iframe>
                <!-- Subtle security indicator (top-right corner) -->
                <div style="
                    position: absolute;
                    top: 10px;
                    right: 10px;
                    background: rgba(220, 53, 69, 0.9);
                    color: white;
                    padding: 5px 10px;
                    border-radius: 15px;
                    font-size: 0.8rem;
                    z-index: 100;
                    display: flex;
                    align-items: center;
                ">
                    <i class="fas fa-lock me-1"></i>Protected
                </div>
            </div>

            <div class="security-footer" id="securityFooter">
                <i class="fas fa-lock"></i>
                <span>🔒 This document is protected. Downloading and copying are disabled.</span>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let warningShown = false;
        let isFullscreen = false;

        // Check browser support
        function checkFullscreenSupport() {
            return !!(document.documentElement.requestFullscreen ||
                     document.documentElement.webkitRequestFullscreen ||
                     document.documentElement.msRequestFullscreen);
        }

        // Enter fullscreen with user interaction
        function enterFullscreen() {
            if (!checkFullscreenSupport()) {
                alert('Fullscreen is not supported in your browser. The document will still be protected.');
                return;
            }

            const container = document.getElementById('fullscreenContainer');
            const normalViewer = document.getElementById('normalViewer');

            try {
                if (container.requestFullscreen) {
                    container.requestFullscreen();
                } else if (container.webkitRequestFullscreen) {
                    container.webkitRequestFullscreen();
                } else if (container.msRequestFullscreen) {
                    container.msRequestFullscreen();
                }

                isFullscreen = true;
                container.classList.add('active');
                normalViewer.style.display = 'none';

            } catch (error) {
                console.error('Fullscreen error:', error);
                alert('Unable to enter fullscreen mode. Please try again or use a different browser.');
            }
        }

        // Exit fullscreen
        function exitFullscreen() {
            try {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                } else if (document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                } else if (document.msExitFullscreen) {
                    document.msExitFullscreen();
                }

                isFullscreen = false;
                document.getElementById('fullscreenContainer').classList.remove('active');
                document.getElementById('normalViewer').style.display = 'block';

            } catch (error) {
                console.error('Exit fullscreen error:', error);
            }
        }

        // Fullscreen change detection
        document.addEventListener('fullscreenchange', function() {
            const isCurrentlyFullscreen = !!(document.fullscreenElement ||
                                           document.webkitFullscreenElement ||
                                           document.msFullscreenElement);

            if (!isCurrentlyFullscreen && isFullscreen && !warningShown) {
                showWarning();
            }
        });

        // Visibility change detection (tab switching)
        document.addEventListener('visibilitychange', function() {
            if (document.hidden && !warningShown) {
                showWarning();
            }
        });

        // Show warning overlay
        function showWarning() {
            const overlay = document.getElementById('warningOverlay');
            overlay.style.display = 'flex';
            warningShown = true;
        }

        // Stay and continue (re-enter fullscreen)
        function stayAndContinue() {
            const overlay = document.getElementById('warningOverlay');
            overlay.style.display = 'none';
            warningShown = false;

            if (isFullscreen) {
                enterFullscreen();
            }
        }

        // Prevent right-click context menu
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            showWarning();
            return false;
        });

        // Prevent common keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // F11 (fullscreen toggle)
            if (e.key === 'F11') {
                e.preventDefault();
                if (isFullscreen) {
                    showWarning();
                } else {
                    enterFullscreen();
                }
                return false;
            }

            // Ctrl+S (Save)
            if (e.ctrlKey && e.key === 's') {
                e.preventDefault();
                showWarning();
                return false;
            }

            // Ctrl+P (Print)
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                showWarning();
                return false;
            }

            // Ctrl+A (Select All)
            if (e.ctrlKey && e.key === 'a') {
                e.preventDefault();
                showWarning();
                return false;
            }

            // Ctrl+C (Copy)
            if (e.ctrlKey && e.key === 'c') {
                e.preventDefault();
                showWarning();
                return false;
            }

            // Escape key (exit fullscreen)
            if (e.key === 'Escape' && isFullscreen) {
                e.preventDefault();
                showWarning();
                return false;
            }
        });

        // Disable text selection
        document.addEventListener('selectstart', function(e) {
            e.preventDefault();
            showWarning();
            return false;
        });

        // Disable drag and drop
        document.addEventListener('dragstart', function(e) {
            e.preventDefault();
            showWarning();
            return false;
        });

        // Security footer animation (only in fullscreen)
        setInterval(function() {
            const footer = document.getElementById('securityFooter');
            if (footer && isFullscreen && !warningShown) {
                footer.classList.add('blink');
                setTimeout(() => {
                    footer.classList.remove('blink');
                }, 1500);
            }
        }, 10000);

        // Show browser support message if needed
        if (!checkFullscreenSupport()) {
            document.querySelector('.browser-support').innerHTML =
                '<i class="fas fa-exclamation-triangle"></i>' +
                '<strong>Browser Notice:</strong> Fullscreen is not supported in your browser. Security features are still active.';
        }
    </script>
</body>
</html>
