<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ROBO-COP // DEFENSE SYSTEM</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Rajdhani:wght@400;600;700&display=swap');
        
        /* --- CORE VISUALS --- */
        :root {
            --primary: #ff0040; /* Red for "Defense/Block" theme */
            --secondary: #00ff41;
            --bg-dark: #050505;
            --grid-color: rgba(255, 0, 64, 0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Rajdhani', sans-serif;
            background-color: var(--bg-dark);
            color: #fff;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Animated Grid */
        body::before {
            content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
            background: 
                linear-gradient(var(--grid-color) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid-color) 1px, transparent 1px);
            background-size: 40px 40px;
            transform: perspective(500px) rotateX(60deg);
            animation: gridScroll 20s linear infinite;
            z-index: -1;
        }

        @keyframes gridScroll { 0% { transform: perspective(500px) rotateX(60deg) translateY(0); } 100% { transform: perspective(500px) rotateX(60deg) translateY(40px); } }

        /* CRT Scanline */
        body::after {
            content: " "; display: block; position: absolute; top: 0; left: 0; bottom: 0; right: 0;
            background: linear-gradient(rgba(18, 16, 16, 0) 50%, rgba(0, 0, 0, 0.25) 50%), linear-gradient(90deg, rgba(255, 0, 0, 0.06), rgba(0, 255, 0, 0.02), rgba(0, 0, 255, 0.06));
            z-index: 2; background-size: 100% 2px, 3px 100%; pointer-events: none;
        }

        .container {
            width: 800px;
            border: 1px solid var(--primary);
            background: rgba(10, 10, 10, 0.9);
            padding: 40px;
            position: relative;
            box-shadow: 0 0 30px rgba(255, 0, 64, 0.2);
            backdrop-filter: blur(5px);
        }

        /* --- TYPOGRAPHY & ELEMENTS --- */
        h1 {
            font-family: 'Share Tech Mono', monospace;
            color: var(--primary);
            font-size: 3rem;
            letter-spacing: 5px;
            margin-bottom: 10px;
            text-shadow: 0 0 10px var(--primary);
        }

        .subtitle {
            font-family: 'Share Tech Mono', monospace;
            color: rgba(255, 255, 255, 0.7);
            border-bottom: 2px solid var(--primary);
            padding-bottom: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
        }

        .status-box {
            border: 1px solid var(--primary);
            background: rgba(255, 0, 64, 0.05);
            padding: 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .icon-shield {
            font-size: 3rem;
            animation: pulse 2s infinite;
        }

        .message {
            font-size: 1.2rem;
            line-height: 1.6;
        }

        .code-snippet {
            font-family: 'Share Tech Mono', monospace;
            background: #000;
            color: var(--secondary);
            padding: 15px;
            border-left: 3px solid var(--secondary);
            font-size: 0.9rem;
            margin-top: 20px;
        }

        /* Corners */
        .corner { position: absolute; width: 15px; height: 15px; border: 2px solid var(--primary); transition: all 0.3s; }
        .tl { top: -2px; left: -2px; border-right: 0; border-bottom: 0; }
        .tr { top: -2px; right: -2px; border-left: 0; border-bottom: 0; }
        .bl { bottom: -2px; left: -2px; border-right: 0; border-top: 0; }
        .br { bottom: -2px; right: -2px; border-left: 0; border-top: 0; }

        @keyframes pulse { 0% { opacity: 1; transform: scale(1); } 50% { opacity: 0.7; transform: scale(0.95); } 100% { opacity: 1; transform: scale(1); } }

    </style>
</head>
<body>
    <div class="container">
        <div class="corner tl"></div><div class="corner tr"></div>
        <div class="corner bl"></div><div class="corner br"></div>

        <h1>ROBO-COP PROTOCOL</h1>
        <div class="subtitle">
            <span>SYS.ADMIN: ACTIVE</span>
            <span>SEC_LEVEL: 5</span>
        </div>

        <div class="status-box">
            <div class="icon-shield">🛡️</div>
            <div class="message">
                <strong>AUTOMATED DEFENSE ENGAGED.</strong><br>
                All automated search engine bots and crawlers have been blocked from indexing our sensitive directories.
            </div>
        </div>

        <p class="message">
            We have explicitly defined our exclusion rules. Any bot attempting to access the restricted archives will be terminated immediately.
        </p>

        <div class="code-snippet">
            > SCANNING SYSTEM FILES...<br>
            > PROTOCOL: HTTP/1.1<br>
            > STATUS: ENFORCED
        </div>
    </div>
</body>
</html>
