<style>
        
:root {
    --accent: #82E02D;
    --bg-glass: rgba(15, 15, 15, 0.75);
    --border: rgba(255, 255, 255, 0.1);
}

.header-wrapper {
    position: fixed;
    top: 15px; /* Floats away from the top edge */
    left: 0;
    width: 100%;
    display: flex;
    justify-content: center;
    z-index: 9999;
    padding: 0 15px;
    box-sizing: border-box;
}

.glass-pill {
    width: 100%;
    max-width: 800px;
    background: var(--bg-glass);
    backdrop-filter: blur(15px) saturate(180%);
    -webkit-backdrop-filter: blur(15px) saturate(180%);
    border: 1px solid var(--border);
    border-radius: 50px; /* Fully rounded pill shape */
    padding: 8px 12px 8px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

/* Logo Section with Pulsing Status Dot */
.logo-area {
    display: flex;
    align-items: center;
    gap: 10px;
}

.dot {
    height: 8px;
    width: 8px;
    background-color: var(--accent);
    border-radius: 50%;
    box-shadow: 0 0 10px var(--accent);
    animation: pulse 2s infinite;
}

.logo-text {
    font-size: 18px;
    font-weight: 800;
    color: #fff;
    letter-spacing: -0.5px;
}

/* Action Group */
.action-group {
    display: flex;
    align-items: center;
    gap: 15px;
}

.icon-link {
    color: #fff;
    font-size: 20px;
    transition: 0.3s;
    opacity: 0.8;
}

.icon-link:hover {
    color: var(--accent);
    opacity: 1;
}

/* 2026 Download Button Concept */
.download-btn {
    background: var(--accent);
    color: #000;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 30px;
    font-weight: 700;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.download-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(130, 224, 45, 0.4);
}

/* Animations */
@keyframes pulse {
    0% { transform: scale(0.95); opacity: 0.7; }
    70% { transform: scale(1); opacity: 1; }
    100% { transform: scale(0.95); opacity: 0.7; }
}

/* Body adjustment */
body {
    padding-top: 80px;
    background-color: #0a0a0a; /* Dark theme looks best with this */
}
    </style>


<!-- Header -->
    <header class="header-wrapper">
    <div class="glass-pill">
        <div class="logo-area">
            <span class="dot"></span>
            <div class="logo-text">{{ gs('site_name') }}</div>
        </div>
        
        <div class="action-group">
            <a href="https://t.me/webdeveloper_sun" class="icon-link telegram" target="_blank">
                <i class="fa-brands fa-telegram"></i>
            </a>
            <a href="{{ route('user.app.download') }}" class="download-btn">
                <span>Download</span>
                <i class="fa-solid fa-arrow-down"></i>
            </a>
        </div>
    </div>
</header>