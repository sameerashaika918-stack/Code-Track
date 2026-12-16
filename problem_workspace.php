<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "config/db.php";

$problemId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$problemId) {
    http_response_code(400);
    exit("Invalid problem selection.");
}

$stmt = $conn->prepare("SELECT title, description, difficulty, topic FROM problems WHERE problem_id = ?");
$stmt->bind_param("i", $problemId);
$stmt->execute();
$result = $stmt->get_result();
$problem = $result ? $result->fetch_assoc() : null;
$stmt->close();

if (!$problem) {
    http_response_code(404);
    exit("Problem not found.");
}

$title = (string) $problem["title"];
$titleLower = strtolower($title);
$challenge = null;
if (strpos($titleLower, "two sum") !== false) {
    $challenge = "two-sum";
} elseif (strpos($titleLower, "reverse") !== false && strpos($titleLower, "string") !== false) {
    $challenge = "reverse-string";
} elseif (strpos($titleLower, "palindrome") !== false) {
    $challenge = "palindrome";
}

$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $escape($title); ?> | CodeTrack Practice</title>
    <style>
        :root { color-scheme: light; --ink:#202b45; --muted:#626b7d; --blue:#3454d1; --line:#dce3f1; }
        * { box-sizing:border-box; }
        body { margin:0; padding:24px; background:#f4f7ff; color:var(--ink); font:16px/1.55 Arial,sans-serif; }
        main { max-width:1000px; margin:0 auto; }
        a { color:var(--blue); }
        .back { display:inline-block; margin-bottom:18px; }
        .card { background:#fff; border:1px solid var(--line); border-radius:14px; padding:24px; margin:14px 0; box-shadow:0 5px 18px #202b450d; }
        h1,h2 { line-height:1.2; }
        h1 { margin:4px 0 8px; font-size:clamp(26px,5vw,38px); }
        .muted { color:var(--muted); }
        .editor-head { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
        .badge { border-radius:20px; background:#edf1ff; padding:5px 12px; color:#263fa9; font-size:14px; }
        textarea { width:100%; min-height:300px; resize:vertical; padding:16px; border:1px solid #27334d; border-radius:10px; background:#111827; color:#e5edf9; font:14px/1.6 Consolas,monospace; tab-size:2; }
        button { border:0; border-radius:8px; padding:11px 17px; background:var(--blue); color:#fff; font-weight:700; cursor:pointer; }
        button:hover { background:#263fa9; }
        button.secondary { background:#e9edfa; color:#26334d; }
        .actions { display:flex; gap:10px; flex-wrap:wrap; margin-top:12px; }
        .notice { padding:12px 14px; border-radius:9px; background:#fff8df; color:#684f00; }
        .result { margin-top:16px; }
        .test { padding:10px 12px; border:1px solid var(--line); border-radius:8px; margin:8px 0; }
        .test.pass { border-color:#a8dfbe; background:#f0fff5; }
        .test.fail { border-color:#f0b2b2; background:#fff5f5; }
        code,pre { font-family:Consolas,monospace; }
        pre { white-space:pre-wrap; overflow-wrap:anywhere; background:#f5f7fb; padding:12px; border-radius:8px; }
        @media (max-width:600px) { body { padding:14px; } .card { padding:17px; } textarea { min-height:250px; } }
    </style>
</head>
<body>
<main>
    <a class="back" href="problems.php">&larr; Back to practice problems</a>
    <section class="card">
        <p class="muted">CodeTrack practice challenge</p>
        <h1><?php echo $escape($title); ?></h1>
        <p><?php echo nl2br($escape($problem["description"])); ?></p>
        <p class="muted">Difficulty: <?php echo $escape($problem["difficulty"]); ?> &nbsp; | &nbsp; Topic: <?php echo $escape($problem["topic"]); ?></p>
    </section>

    <?php if ($challenge): ?>
    <section class="card">
        <div class="editor-head">
            <h2>Write your answer</h2>
            <span class="badge">JavaScript test runner</span>
        </div>
        <p class="muted">Write a JavaScript function for this challenge, then run the checks. Your draft stays in this browser.</p>
        <p class="notice">This page runs JavaScript only. It does not execute code on the PHP server or support compiling other languages.</p>
        <label for="solution"><strong>Your JavaScript solution</strong></label>
        <textarea id="solution" spellcheck="false" autocapitalize="off" autocomplete="off"></textarea>
        <div class="actions">
            <button id="runButton" type="button">Run tests</button>
            <button id="resetButton" class="secondary" type="button">Restore starter code</button>
        </div>
        <div id="results" class="result" aria-live="polite"></div>
        <iframe id="runner" title="Isolated JavaScript test runner" sandbox="allow-scripts" hidden></iframe>
    </section>
    <?php else: ?>
    <section class="card">
        <h2>Practice workspace</h2>
        <p>This challenge is listed, but automatic sample tests are not set up for it yet. Use your editor to write and run your answer in the language you are learning.</p>
        <p class="notice">This site does not currently compile or execute other languages.</p>
    </section>
    <?php endif; ?>
</main>
<?php if ($challenge): ?>
<script>
(() => {
    const challenge = <?php echo json_encode($challenge); ?>;
    const starters = {
        "two-sum": `function twoSum(nums, target) {\n  // Return the two indices whose values add up to target.\n  // Example: twoSum([2, 7, 11, 15], 9) returns [0, 1]\n}\n`,
        "reverse-string": `function reverseString(text) {\n  // Return text with its characters in reverse order.\n  // Example: reverseString("hello") returns "olleh"\n}\n`,
        "palindrome": `function isPalindrome(text) {\n  // Return true when text reads the same forwards and backwards.\n  // Example: isPalindrome("level") returns true\n}\n`
    };
    const tests = {
        "two-sum": { fn:"twoSum", cases:[
            { input:[[2,7,11,15],9], expected:[0,1] },
            { input:[[3,2,4],6], expected:[1,2] },
            { input:[[3,3],6], expected:[0,1] }
        ]},
        "reverse-string": { fn:"reverseString", cases:[
            { input:["hello"], expected:"olleh" },
            { input:["CodeTrack"], expected:"kcarTedoC" },
            { input:[""], expected:"" }
        ]},
        "palindrome": { fn:"isPalindrome", cases:[
            { input:["racecar"], expected:true },
            { input:["hello"], expected:false },
            { input:["level"], expected:true }
        ]}
    };
    const editor = document.getElementById("solution");
    const output = document.getElementById("results");
    let runner = document.getElementById("runner");
    const key = "codetrack-practice-" + <?php echo json_encode((string) $problemId); ?>;
    const escapeHtml = (value) => String(value).replace(/[&<>"']/g, ch => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#039;"}[ch]));
    editor.value = localStorage.getItem(key) || starters[challenge];
    editor.addEventListener("input", () => localStorage.setItem(key, editor.value));
    document.getElementById("resetButton").addEventListener("click", () => {
        editor.value = starters[challenge];
        localStorage.setItem(key, editor.value);
        output.innerHTML = "";
    });

    const makeRunner = () => {
        runner.srcdoc = '<!doctype html><meta charset="utf-8"><script>window.addEventListener("message",function(event){var p=event.data;if(!p||p.kind!=="codetrack-run")return;var out=[];try{var solve=new Function("input",p.code+"\\nreturn "+p.fn+"(...input);");for(var i=0;i<p.cases.length;i++){var c=p.cases[i];try{var value=solve(c.input);var actual=typeof value==="undefined"?"__undefined__":JSON.stringify(value);var expected=JSON.stringify(c.expected);out.push({pass:actual===expected,actual:actual});}catch(err){out.push({pass:false,error:String(err.message||err)});}}}catch(err){out=p.cases.map(function(){return {pass:false,error:String(err.message||err)};});}window.parent.postMessage({kind:"codetrack-results",results:out},"*");});<\/script>';
    };
    makeRunner();
    let timer;
    document.getElementById("runButton").addEventListener("click", () => {
        output.innerHTML = "<p>Running sample tests...</p>";
        window.clearTimeout(timer);
        timer = window.setTimeout(() => {
            output.innerHTML = '<p class="test fail">Timed out. Check for an infinite loop, then try again.</p>';
            const replacement = runner.cloneNode(false);
            runner.replaceWith(replacement);
            runner = replacement;
            makeRunner();
        }, 2500);
        runner.contentWindow.postMessage({ kind:"codetrack-run", code:editor.value, fn:tests[challenge].fn, cases:tests[challenge].cases }, "*");
    });
    window.addEventListener("message", event => {
        if (event.source !== runner.contentWindow || !event.data || event.data.kind !== "codetrack-results") return;
        window.clearTimeout(timer);
        const results = event.data.results;
        const passed = results.filter(item => item.pass).length;
        output.innerHTML = `<h3>${passed}/${results.length} sample tests passed</h3>` + results.map((item,index) => {
            const detail = item.pass ? "Output matched" : (item.error ? "Error: " + item.error : "Received: " + item.actual);
            return `<div class="test ${item.pass ? "pass" : "fail"}"><strong>Test ${index + 1}: ${item.pass ? "Passed" : "Failed"}</strong><br>${escapeHtml(detail)}</div>`;
        }).join("");
    });
})();
</script>
<?php endif; ?>
</body>
</html>