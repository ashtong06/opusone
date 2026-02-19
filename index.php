<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>OpusOne — AI Banner Studio</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    
:root {
    --gold: #ffb800;
    --red: #ff3b3b;
    --dark: #0b0f14;
    --card: #111827;
}

* { box-sizing: border-box; margin:0; padding:0; }
body { font-family:'Inter',sans-serif; color:#e5e7eb; overflow-x:hidden; }

/* ===== PIXELATED BACKGROUND ===== */
#pixel-bg {
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    z-index:-1;
}

/* ===== HERO ===== */
.hero-section {
    height:100vh;
    display:flex;
    flex-direction: column;
    align-items:center;
    justify-content:center;
    padding:40px;
    text-align:center;
    position:relative;
    z-index:1;
}
.hero-logo {
    width:160px;
    margin-bottom:30px;
    filter: drop-shadow(0 0 30px rgba(255,184,0,0.4));
    animation: float 5s ease-in-out infinite;
}
@keyframes float {0%,100%{transform:translateY(0);}50%{transform:translateY(-12px);}}
.hero-title {
    font-size: 42px;
    font-weight:700;
    background:linear-gradient(135deg,var(--red),var(--gold));
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}
.hero-sub { color:#9ca3af; margin-top:15px; max-width:600px; margin-left:auto; margin-right:auto; }
.hero-btn {
    margin-top:30px; padding:14px 40px; border:none; border-radius:50px; font-weight:600;
    background:linear-gradient(135deg,var(--red),var(--gold)); color:#fff; cursor:pointer; transition:0.3s;
}
.hero-btn:hover { transform:translateY(-3px); box-shadow:0 12px 30px rgba(255,184,0,0.35); }

/* ===== GENERATOR SECTION ===== */
.generator-section {
    display:flex; flex-direction:column; align-items:center; padding:60px 20px; gap:30px;
    background:var(--dark);
}

/* Columns for inputs */
.generator-row {
    display:flex; flex-wrap:wrap; gap:20px; width:100%; max-width:1200px;
}
.generator-column { flex:1 1 48%; min-width:300px; }

/* Input Cards */
.card-custom {
    background:var(--card); border-radius:20px; padding:25px;
    box-shadow:0 20px 60px rgba(0,0,0,0.5); display:flex; flex-direction:column; gap:12px;
}
.card-custom label {
    display:block; font-size:12px; text-transform:uppercase; letter-spacing:2px; color:#6b7280; margin-bottom:8px;
}
.card-custom input, .card-custom textarea {
    width:100%; background:#1f2937; border:1px solid #374151; color:#fff; border-radius:14px;
    padding:10px 12px; margin-bottom:12px; font-size:14px;
}
.card-custom input:focus, .card-custom textarea:focus {
    border-color:var(--gold); outline:none; box-shadow:0 0 0 0.2rem rgba(255,184,0,0.25);
}

/* Generate Button Row */
.generate-row {
    width:100%; display:flex; justify-content:center; margin-top:0;
}
.btn-generate {
    padding:14px 50px; font-weight:600; background:linear-gradient(135deg,var(--red),var(--gold));
    border:none; border-radius:14px; color:#fff; cursor:pointer; transition:0.3s;
}
.btn-generate:hover { transform:translateY(-2px); box-shadow:0 12px 30px rgba(255,184,0,0.35); }

/* ===== PREVIEW ===== */
.preview-card {
    width:100%; max-width:1200px; height:400px; background:var(--card); border-radius:20px;
    overflow:hidden; position:relative; box-shadow:0 25px 70px rgba(0,0,0,0.6);
}

.download-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(255,184,0,0.35);
}
.preview-label {
    padding:12px 18px; font-size:12px; text-transform:uppercase; letter-spacing:2px; color:#6b7280;
    background:#161b22; border-bottom:1px solid #1f2937;
}
.preview-wrapper {
    width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:#0f141b;
}
.preview-wrapper canvas { width:100%; height:100%; display:block; }
.loading-overlay {
    position:absolute; top:0; left:0; width:100%; height:100%;
    background:rgba(0,0,0,0.5); display:none; align-items:center; justify-content:center; z-index:10;
}
.spinner-border {
    width:3rem; height:3rem; border:0.3em solid #f3f3f3; border-top:0.3em solid var(--gold);
    border-radius:50%; animation:spin 1s linear infinite;
}
@keyframes spin {0%{transform:rotate(0deg);}100%{transform:rotate(360deg);}}
.download-btn { margin-top:15px; padding:12px 30px; border-radius:12px; font-weight:600; background:var(--gold); color:#000; text-decoration:none; display:inline-block; }

/* Responsive scaling */
@media(max-width:1024px){.preview-card{height:300px;}}
@media(max-width:768px){.generator-row{flex-direction:column;}.preview-card{height:250px;}}
.how-it-works {
    padding: 80px 20px; /* adds side breathing room */
    background: linear-gradient(180deg, #0e0e12 0%, #14141a 100%);
    border-top: 1px solid rgba(255,215,0,0.08);
}

/* NEW WRAPPER CONTROL */
.how-it-works .container {
    max-width: 1100px;   /* controls width */
    margin: 0 auto;      /* centers section */
}

.section-title {
    text-align: center;
    font-size: 2rem;
    font-weight: 700;
    color: #fff;
}

.section-subtitle {
    text-align: center;
    color: #aaa;
    margin-bottom: 50px;
}

.steps-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.step-card {
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,215,0,0.1);
    padding: 30px;
    border-radius: 20px;
    text-align: center;
    transition: 0.3s ease;
}

.step-card:hover {
    transform: translateY(-6px);
    border-color: rgba(255,215,0,0.4);
    box-shadow: 0 10px 30px rgba(255,215,0,0.1);
}

.step-number {
    width: 50px;
    height: 50px;
    margin: 0 auto 20px auto;
    border-radius: 50%;
    background: linear-gradient(135deg, #FFD700, #ff9900);
    color: #000;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.step-card h4 {
    color: #fff;
    margin-bottom: 10px;
}

.step-card p {
    color: #bbb;
    font-size: 0.95rem;
}

</style>
</head>
<body>

<!-- PIXELATED BACKGROUND -->
<canvas id="pixel-bg"></canvas>
<!-- HEADER / NAVIGATION -->
<header style="
width:100%;
background: rgba(11,15,20,0.85);
backdrop-filter: blur(10px);
padding: 18px 50px;
display:flex;
align-items:center;
justify-content:space-between;
position:fixed;
top:0;
left:0;
z-index:1000;
border-bottom:1px solid rgba(255,184,0,0.15);
box-shadow:0 10px 30px rgba(0,0,0,0.6);
font-family: 'Inter', sans-serif;
">
    
    <!-- LEFT: Logo + Project Name -->
    <div style="display:flex; align-items:center; gap:14px;">
        <img src="logo.png" alt="OpusOne Logo" style="height:42px; filter:drop-shadow(0 0 12px rgba(255,184,0,0.6));">
        
        <span style="
        font-weight:800;
        font-size:22px;
        letter-spacing:1px;
        text-transform:uppercase;
        background: linear-gradient(135deg,#ff3b3b,#ffb800);
        -webkit-background-clip:text;
        -webkit-text-fill-color:transparent;
        text-shadow:0 0 20px rgba(255,184,0,0.4);
        ">
            OPUSONE
        </span>
    </div>

    <!-- CENTER: Contract Address -->
    <div style="
    display:flex;
    align-items:center;
    gap:12px;
    font-size:14px;
    font-family: monospace;
    letter-spacing:1px;
    color:#e5e7eb;
    background: rgba(255,255,255,0.03);
    padding:8px 15px;
    border-radius:12px;
    border:1px solid rgba(255,184,0,0.15);
    ">
        <span id="contractAddress" style="opacity:0.9;">
            SAMPLE123i1houdahsduoashd2SAMPLE
        </span>
        <button onclick="copyContract()" style="
        padding:6px 14px;
        border:none;
        border-radius:8px;
        background:linear-gradient(135deg,#ff3b3b,#ffb800);
        color:#000;
        font-weight:700;
        cursor:pointer;
        letter-spacing:0.5px;
        transition:0.3s;
        box-shadow:0 0 15px rgba(255,184,0,0.4);
        ">
            Copy
        </button>
    </div>

    <!-- RIGHT: Socials + Buy Now -->
    <div style="display:flex; align-items:center; gap:25px; font-weight:500; letter-spacing:0.5px;">
        
        <a href="https://t.me/yourproject" target="_blank" style="
        color:#e5e7eb;
        text-decoration:none;
        transition:0.3s;
        position:relative;
        ">
           
        </a>

        <a href="https://x.com/yourproject" target="_blank" style="
        color:#e5e7eb;
        text-decoration:none;
        transition:0.3s;
        ">
            X
        </a>

        <a href="https://dexscreener.com/yourproject" target="_blank" style="
        color:#e5e7eb;
        text-decoration:none;
        transition:0.3s;
        ">
            Dexscreener
        </a>

        <a href="https://pumpfun.com" target="_blank" style="
        padding:10px 26px;
        border-radius:40px;
        font-weight:700;
        letter-spacing:1px;
        background:linear-gradient(135deg,#ff3b3b,#ffb800);
        color:#000;
        text-decoration:none;
        box-shadow:0 0 25px rgba(255,184,0,0.5);
        transition:all 0.3s ease;
        ">
            BUY NOW
        </a>
        
    </div>

</header>


<script>
// Copy contract address function
function copyContract() {
    const address = document.getElementById("contractAddress").innerText;
    navigator.clipboard.writeText(address).then(() => {
        alert("Contract address copied to clipboard!");
    }).catch(() => {
        alert("Failed to copy.");
    });
}

// Push page content down so header doesn't overlap hero
document.body.style.paddingTop = '70px';
</script>

<!-- HERO -->
<section class="hero-section">
    <img src="logo.png" class="hero-logo" alt="OpusOne Logo">
    <div class="hero-title">OpusOne AI Banner Gen</div>
    <div class="hero-sub">Generate professional 1500x500 Web3, Crypto & Brand banners instantly.</div>
    <button class="hero-btn" id="scrollBtn">Generate Banner</button>
</section>
<section class="how-it-works">
    <div class="container">
        <h2 class="section-title">How to Generate Your Banner</h2>
        <p class="section-subtitle">Create a professional crypto/Web3 banner in 3 simple steps</p>

        <div class="steps-grid">

            <div class="step-card">
                <div class="step-number">1</div>
                <h4>Enter Project Details</h4>
                <p>
                    Add your project name, ticker, description, colors, and theme.
                    The more details you provide, the better the result.
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">2</div>
                <h4>Generate AI Banner</h4>
                <p>
                    Click <strong>Generate Banner</strong> and let AI create a
                    high-quality 1500x500 hero design in seconds.
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">3</div>
                <h4>Download & Use</h4>
                <p>
                    Preview your banner instantly and download it
                    ready for websites, landing pages, or social media.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- GENERATOR -->
<section class="generator-section" id="generator">
    <div class="generator-row">
        <div class="generator-column">
            <div class="card-custom">
                <label>Project Name</label>
                <input type="text" id="projectName" placeholder="Project Name">
                <label>Ticker</label>
                <input type="text" id="ticker" placeholder="Ticker">
                <label>Banner Description</label>
                <textarea id="description" placeholder="Describe your banner..." rows="4"></textarea>
            </div>
        </div>
        <div class="generator-column">
            <div class="card-custom">
                <label>Primary Color</label>
                <input type="text" id="primaryColor" placeholder="Primary Color (hex or name)">
                <label>Secondary Color</label>
                <input type="text" id="secondaryColor" placeholder="Secondary Color (hex or name)">
                <label>Theme</label>
                <input type="text" id="theme" placeholder="Theme (Anime, Cyber, Minimal, etc.)">
                <label>Tech / Style References</label>
                <input type="text" id="techStack" placeholder="Tech / Style References">
            </div>
        </div>
    </div>
    <div class="generate-row">
     <button id="generateBtn" class="btn-generate">Generate 1500x500 Banner</button>
    </div>
   <div class="preview-card">
    <div class="preview-label">1500x500 Preview</div>
    <div class="preview-wrapper">
        <canvas id="previewCanvas" width="1500" height="500"></canvas>
        <div class="loading-overlay" id="loadingSpinner">
            <div class="spinner-border"></div>
        </div>
    </div>
</div>

<!-- MOVE DOWNLOAD BUTTON HERE -->
<div style="display:flex; justify-content:center; margin-top:25px;">
    <a id="downloadBtn"
       class="download-btn"
       download="opusone-banner.png"
       style="display:none;">
       Download Banner
    </a>
</div>

</section>
<script>
// ===== CINEMATIC RETRO CYBER GRID WITH PARTICLES =====
const pixelCanvas = document.getElementById('pixel-bg');
const pixelCtx = pixelCanvas.getContext('2d');

let w = pixelCanvas.width = window.innerWidth;
let h = pixelCanvas.height = window.innerHeight;

const cols = 30;
const rows = 20;
const cellW = w / cols;
const cellH = h / rows;

let gridPoints = [];
for (let i = 0; i <= cols; i++) {
    gridPoints[i] = [];
    for (let j = 0; j <= rows; j++) {
        gridPoints[i][j] = { x: i * cellW, y: j * cellH, offsetX: 0, offsetY: 0 };
    }
}

const particleRadius = 2;
let angle = 0;

function drawGrid() {
    pixelCtx.clearRect(0, 0, w, h);
    pixelCtx.fillStyle = '#000000';
    pixelCtx.fillRect(0, 0, w, h);

    angle += 0.002;

    pixelCtx.strokeStyle = 'rgba(255,184,0,0.25)';
    pixelCtx.lineWidth = 1;
    pixelCtx.shadowBlur = 8;
    pixelCtx.shadowColor = 'rgba(255,184,0,0.5)';

    for (let i = 0; i <= cols; i++) {
        for (let j = 0; j <= rows; j++) {
            let p = gridPoints[i][j];
            p.offsetX = Math.sin(angle + i + j) * 4;
            p.offsetY = Math.cos(angle + i + j) * 4;
            p.x = i * cellW + p.offsetX;
            p.y = j * cellH + p.offsetY;
        }
    }

    // Horizontal lines
    for (let j = 0; j <= rows; j++) {
        pixelCtx.beginPath();
        for (let i = 0; i <= cols; i++) {
            let p = gridPoints[i][j];
            if (i === 0) pixelCtx.moveTo(p.x, p.y);
            else pixelCtx.lineTo(p.x, p.y);
        }
        pixelCtx.stroke();
    }

    // Vertical lines
    for (let i = 0; i <= cols; i++) {
        pixelCtx.beginPath();
        for (let j = 0; j <= rows; j++) {
            let p = gridPoints[i][j];
            if (j === 0) pixelCtx.moveTo(p.x, p.y);
            else pixelCtx.lineTo(p.x, p.y);
        }
        pixelCtx.stroke();
    }

    // Particles
    for (let i = 0; i <= cols; i++) {
        for (let j = 0; j <= rows; j++) {
            let p = gridPoints[i][j];
            pixelCtx.beginPath();
            pixelCtx.fillStyle = `rgba(255,184,0,${0.3 + Math.random() * 0.2})`;
            pixelCtx.shadowBlur = 6;
            pixelCtx.shadowColor = 'rgba(255,184,0,0.6)';
            pixelCtx.arc(p.x, p.y, particleRadius, 0, Math.PI * 2);
            pixelCtx.fill();
        }
    }

    requestAnimationFrame(drawGrid);
}
drawGrid();

window.addEventListener('resize', () => {
    w = pixelCanvas.width = window.innerWidth;
    h = pixelCanvas.height = window.innerHeight;
});

// ===== SCROLL HERO BUTTON =====
document.getElementById('scrollBtn').addEventListener('click', () => {
    document.getElementById('generator').scrollIntoView({ behavior: 'smooth' });
});

// ===== BANNER GENERATOR =====
const generateBtn = document.getElementById("generateBtn");
const previewCanvas = document.getElementById("previewCanvas");
const previewCtx = previewCanvas.getContext("2d");
const downloadBtn = document.getElementById("downloadBtn");
const spinner = document.getElementById("loadingSpinner");

generateBtn.addEventListener("click", async () => {
    const name = document.getElementById("projectName").value.trim();
    const ticker = document.getElementById("ticker").value.trim();
    const desc = document.getElementById("description").value.trim();
    const primaryColor = document.getElementById("primaryColor").value.trim();
    const secondaryColor = document.getElementById("secondaryColor").value.trim();
    const theme = document.getElementById("theme").value.trim();
    const techStack = document.getElementById("techStack").value.trim();

    if (!desc) { alert("Banner description is required."); return; }

    generateBtn.disabled = true;
    generateBtn.innerText = "Generating...";
    spinner.style.display = "flex";
    downloadBtn.style.display = "none";

    // Clear preview canvas
    previewCtx.fillStyle = "#0f141b";
    previewCtx.fillRect(0, 0, previewCanvas.width, previewCanvas.height);

    try {
        const response = await fetch("generate-banner.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ projectName: name, ticker, description: desc, primaryColor, secondaryColor, theme, techStack })
        });

        const raw = await response.text();
        let data;
        try { data = JSON.parse(raw); } catch (e) { alert("Invalid JSON:\n" + raw); throw e; }
        if (data.error) throw new Error(data.error);

        const img = new Image();
        img.src = data.image;
        img.onload = () => {
            previewCtx.drawImage(img, 0, 0, previewCanvas.width, previewCanvas.height);
            spinner.style.display = "none";
            generateBtn.disabled = false;
            generateBtn.innerText = "Generate Banner";

            downloadBtn.href = previewCanvas.toDataURL("image/png");
            downloadBtn.style.display = "inline-block";
downloadBtn.style.opacity = "0";
downloadBtn.style.transform = "translateY(10px)";

setTimeout(() => {
    downloadBtn.style.transition = "all 0.4s ease";
    downloadBtn.style.opacity = "1";
    downloadBtn.style.transform = "translateY(0)";
}, 50);


            // Scroll preview into view
            previewCanvas.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

    } catch (err) {
        alert("Error: " + err.message);
        spinner.style.display = "none";
        generateBtn.disabled = false;
        generateBtn.innerText = "Generate 1500x500 Banner";
    }
});
</script>


</body>
</html>
