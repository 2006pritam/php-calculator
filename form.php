<?php
$result = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = $_POST['operation'] ?? '';
    $a = isset($_POST['a']) && $_POST['a'] !== '' ? (float)$_POST['a'] : null;
    $b = isset($_POST['b']) && $_POST['b'] !== '' ? (float)$_POST['b'] : null;

    if ($a === null || $b === null) {
        $error = 'Please enter both numbers.';
    } else {
        switch ($op) {
            case 'add': $result = $a + $b; break;
            case 'sub': $result = $a - $b; break;
            case 'mul': $result = $a * $b; break;
            case 'div':
                if ($b == 0) $error = 'Division by zero.';
                else $result = $a / $b;
                break;
            default: $error = 'Unknown operation.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>PHP Calculator</title>
    <style>
        :root{--bg:#0f1724;--card:#0b1220;--glass:rgba(255,255,255,0.04);--accent:#00d4ff;--accent2:#6c63ff}
        *{box-sizing:border-box}
        body{font-family:Inter,Segoe UI,Arial;margin:0;background:linear-gradient(135deg,#071029 0%,#0a2236 100%);display:flex;align-items:center;justify-content:center;min-height:100vh;padding:1rem}
        .card{width:100%;max-width:520px;background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));border-radius:16px;padding:1.25rem;border:1px solid rgba(255,255,255,0.04);backdrop-filter: blur(6px);box-shadow: 0 6px 30px rgba(2,6,23,0.6)}
        header{display:flex;align-items:center;gap:.75rem;margin-bottom:1rem}
        .logo{width:56px;height:56px;border-radius:12px;background:linear-gradient(135deg,var(--accent),var(--accent2));display:flex;align-items:center;justify-content:center;color:#021029;font-weight:700}
        h1{color:#e6f3ff;font-size:1.1rem;margin:0}
        p.lead{color:#9fb7c9;margin:0;font-size:.95rem}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-top:1rem}
        input[type=number]{width:100%;padding:.75rem;border-radius:10px;border:1px solid rgba(255,255,255,0.04);background:var(--card);color:#e6f3ff;font-size:1rem}
        .ops{display:flex;gap:.5rem;margin-top:.75rem}
        .opbtn{flex:1;padding:.7rem;border-radius:10px;border:0;background:transparent;color:#e6f3ff;border:1px solid rgba(255,255,255,0.04);cursor:pointer;font-weight:600}
        .opbtn.active{background:linear-gradient(90deg,var(--accent),var(--accent2));color:#021029}
        .compute{margin-top:1rem;padding:.85rem;border-radius:10px;border:0;background:linear-gradient(90deg,var(--accent2),var(--accent));color:#021029;font-weight:700;width:100%;cursor:pointer}
        .result{margin-top:1rem;padding:.75rem;border-radius:10px;background:rgba(255,255,255,0.02);color:#dff7ff;text-align:center;font-weight:700}
        .error{margin-top:1rem;padding:.6rem;border-radius:8px;background:rgba(255,20,20,0.04);border:1px solid rgba(255,20,20,0.08);color:#ffb3b3;text-align:center}
        @media(max-width:520px){.grid{grid-template-columns:1fr;margin-top:.5rem}.logo{width:48px;height:48px}}
    </style>
</head>
<body>
<form class="card" method="post" id="calcForm">
    <h1>PHP Calculator</h1>
    <div style="display:flex;align-items:center;justify-content:space-between;gap:.75rem">
        <p class="lead">Quick calculator — addition, subtraction, multiply, divide.</p>
        <div style="text-align:right;color:#8fb8cc;font-size:.9rem">Responsive • Minimal • Fast</div>
    </div>
    <div class="grid">
        <input type="number" step="any" name="a" id="a" placeholder="First number" value="<?php echo isset($_POST['a'])?htmlspecialchars($_POST['a']):''; ?>">
        <input type="number" step="any" name="b" id="b" placeholder="Second number" value="<?php echo isset($_POST['b'])?htmlspecialchars($_POST['b']):''; ?>">
    </div>
    <div class="ops" role="tablist" aria-label="Operations">
        <button type="button" class="opbtn active" data-op="add">+</button>
        <button type="button" class="opbtn" data-op="sub">−</button>
        <button type="button" class="opbtn" data-op="mul">×</button>
        <button type="button" class="opbtn" data-op="div">÷</button>
    </div>
    <input type="hidden" name="operation" id="operation" value="add">
    <!-- compute button with icon and dynamic label -->
    <button type="submit" class="compute" id="computeBtn" aria-live="polite">
        <svg id="computeIcon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" style="vertical-align:middle;margin-right:.5rem;">
            <path d="M12 5v14M5 12h14" stroke="#021029" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span id="computeLabel">Compute: +</span>
    </button>

    <?php if ($result !== ''): ?>
        <div class="result">Result: <?php echo htmlspecialchars((string)$result); ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
</form>
<script>
    // operation buttons: set operation and active state, update compute button label/icon
    const opBtns = document.querySelectorAll('.opbtn');
    const computeLabel = document.getElementById('computeLabel');
    const computeIcon = document.getElementById('computeIcon');
    function setOperation(op, btn){
        document.getElementById('operation').value = op;
        opBtns.forEach(x=>x.classList.remove('active'));
        if(btn) btn.classList.add('active');
        // update label and icon
        const opMap = {
            add: ['+', 'M12 5v14 M5 12h14'],
            sub: ['−', 'M5 12h14'],
            mul: ['×', 'M5 5l14 14 M19 5L5 19'],
            div: ['÷', 'M5 12h14 M12 7h0 M12 17h0']
        };
        const data = opMap[op] || ['?', 'M12 5v14'];
        computeLabel.textContent = `Compute: ${data[0]}`;
        // update svg path
        computeIcon.innerHTML = `<path d="${data[1]}" stroke='#021029' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/>`;
    }
    opBtns.forEach(b=>{
        b.addEventListener('click',()=> setOperation(b.dataset.op, b));
    });
    // set initial UI
    setOperation(document.getElementById('operation').value, document.querySelector('.opbtn.active'));
</script>
</body>
</html>
