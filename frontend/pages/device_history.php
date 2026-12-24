<?php
session_start();
include "../includes/header.php";
include "../includes/sidebar.php";
include "../includes/topbar.php";
?>

<style>
.dh { margin-left:240px; padding:90px 20px 30px; background:#f4f4f7; min-height:100vh; box-sizing:border-box; }
.dh * { box-sizing:border-box; }
.dh a.back { color:#95298e; font-weight:bold; text-decoration:none; }
.dh-hero { background:linear-gradient(135deg,#95298e,#4c1d95); color:white; padding:22px; border-radius:16px; margin:12px 0; box-shadow:0 10px 25px rgba(149,41,142,.3); }
.dh-hero h2 { margin:0 0 6px; color:white; }
.dh-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:12px; }
.dh-box { background:white; padding:18px; border-radius:14px; box-shadow:0 2px 10px rgba(0,0,0,.07); margin-bottom:12px; }
.dh-num { font-size:28px; font-weight:bold; color:#95298e; }
.dh-alert { padding:12px 16px; border-radius:10px; margin-bottom:12px; font-weight:bold; }
.red { background:#fee2e2; color:#991b1b; } .orange { background:#fef3c7; color:#92400e; } .green { background:#d1fae5; color:#065f46; }
.dh-bar { height:10px; background:#eee; border-radius:10px; margin:5px 0 12px; overflow:hidden; }
.dh-bar div { height:100%; background:linear-gradient(90deg,#95298e,#ec4899); }
.dh-line { border-left:3px solid #d8b4e2; padding-left:18px; margin-left:8px; }
.dh-item { position:relative; }
.dh-item:before { content:""; position:absolute; left:-27px; top:20px; width:15px; height:15px; border-radius:50%; background:#95298e; border:3px solid white; }
.dh-badge { float:right; padding:4px 10px; border-radius:20px; color:white; font-size:12px; background:#f59e0b; }
@media (max-width:768px) { .dh { margin-left:0; padding:80px 10px 20px; } }
</style>

<div class="dh">
    <?php
    $back = "tickets.php";
    foreach (["tickets.php", "ticket.php", "ticktet.php"] as $file) {
        if (file_exists(__DIR__ . "/" . $file)) { $back = $file; break; }
    }
    ?>
    <a class="back" href="<?= $back ?>" style="position:relative; z-index:10000; display:inline-block;">&larr; Back to tickets</a>
    <div id="history">Loading...</div>
</div>

<script>
const params = new URLSearchParams(location.search);
const clean = v => String(v || "").trim().toLowerCase();
const esc = v => String(v || "-").replace(/[&<>"']/g, c =>
    ({ "&":"&amp;", "<":"&lt;", ">":"&gt;", '"':"&quot;", "'":"&#39;" }[c]));

async function loadHistory() {
    const box = document.getElementById("history");
    const serial = clean(params.get("serial"));
    const tag = clean(params.get("tag"));

    try {
        const res = await fetch("/projects/PC_STATUS/backend/api/tickets/list.php");
        const tickets = await res.json();

        // BOTH serial number AND tag number must match
        const history = tickets
            .filter(t => (serial || tag) &&
                         clean(t.serialNumber) === serial &&
                         clean(t.tagNumber) === tag)
            .sort((a, b) => new Date(b.createdAt) - new Date(a.createdAt));

        if (!history.length) {
            box.innerHTML = '<div class="dh-box">No history found for this device.</div>';
            return;
        }

        const counts = new Map();
        history.forEach(t => {
            const key = clean(t.problem);
            const item = counts.get(key) || { text: t.problem, count: 0 };
            item.count++;
            counts.set(key, item);
        });
        const problems = [...counts.values()].sort((a, b) => b.count - a.count);
        const repeated = problems.filter(p => p.count >= 2);
        const open = history.filter(t => t.status !== "Closed").length;
        const d = history[0];

        let logs = [];
        let logError = "";
        try {
            const logRes = await fetch("/projects/PC_STATUS/backend/api/tickets/logs.php?ids=" + history.map(t => t.id).join(","));
            const text = await logRes.text();
            if (!logRes.ok) throw new Error("logs.php returned " + logRes.status);
            try {
                logs = JSON.parse(text);
            } catch (e) {
                throw new Error(text.replace(/<[^>]*>/g, " ").slice(0, 300));
            }
        } catch (e) {
            logError = e.message;
        }
        const logHtml = id => logs
            .filter(l => l.ticket_id == id)
            .map(l => `<div>🕒 <b>${esc(l.action)}</b>${l.assigned_name ? " to " + esc(l.assigned_name) : ""}
                by ${esc(l.done_by)} — ${esc(l.created_at)}</div>`)
            .join("");

        let alerts = "";
        if (history.length >= 3) {
            alerts += `<div class="dh-alert red">⚠️ Too many problems: ${history.length} tickets for this device.</div>`;
        }
        repeated.forEach(p => {
            alerts += `<div class="dh-alert orange">🔁 Same problem ${p.count} times: ${esc(p.text)}</div>`;
        });
        if (!alerts) {
            alerts = '<div class="dh-alert green">✅ No repeated or frequent problems.</div>';
        }

        const stat = (label, value) =>
            `<div class="dh-box"><div class="dh-num">${value}</div>${label}</div>`;

        box.innerHTML = `
            <div class="dh-hero">
                <h2>💻 ${esc(d.pcModel)} (${esc(d.hardwareType)})</h2>
                Serial: <b>${esc(d.serialNumber)}</b> &nbsp;|&nbsp; Tag: <b>${esc(d.tagNumber)}</b>
            </div>
            <div class="dh-stats">
                ${stat("Total tickets", history.length)}
                ${stat("Not closed", open)}
                ${stat("Different problems", problems.length)}
            </div>
            ${alerts}
            <div class="dh-box">
                <h3>Problems</h3>
                ${problems.map(p => `
                    ${esc(p.text)} <b>(${p.count})</b>
                    <div class="dh-bar"><div style="width:${p.count / history.length * 100}%"></div></div>
                `).join("")}
            </div>
            <h3>Timeline</h3>
            <div class="dh-line">
                ${history.map(t => `
                    <div class="dh-box dh-item">
                        <span class="dh-badge" style="${t.status === "Closed" ? "background:#10b981" : t.status === "Active" ? "background:#3b82f6" : ""}">${esc(t.status || "Pending")}</span>
                        <b>#${esc(t.id)} — ${esc(t.problem)}</b>
                        <p>📅 Created: ${esc(t.createdAt)} &nbsp; ↩️ Returned: ${esc(t.returnedAt)}</p>
                        <p>🏢 ${esc(t.branch)} &nbsp; 👤 ${esc(t.assignedToName || "Not assigned")}</p>
                        <p>🔧 ${esc(t.maintenanceStatus)}: ${esc(t.maintenanceDescription)}</p>
                        <hr>${logHtml(t.id) || (logError ? "Log error: " + esc(logError) : "No log entries")}
                    </div>
                `).join("")}
            </div>
        `;
    } catch (err) {
        console.error(err);
        box.innerHTML = '<div class="dh-box">Failed to load history.</div>';
    }
}

loadHistory();
</script>

<?php include "../includes/footer.php"; ?>
