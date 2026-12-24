<?php

session_start();



if (!isset($_SESSION["user"])) {

    header("Location: /projects/PC_STATUS/frontend/login.php");

    exit;

}



include "../includes/header.php";

include "../includes/sidebar.php";

include "../includes/topbar.php";



$role   = $_SESSION['user']['role'] ?? 'user';

$userId = $_SESSION['user']['id'] ?? null;



if ($role !== "admin" && $role !== "super_admin") {

    echo "<h2 style='color:red;text-align:center;margin-top:50px;'>Access Denied</h2>";

    exit;

}

?>



<style>

.dashboard-page {

    margin-left: 230px;

    padding: 110px 25px 30px;

    background: #f4f6fb;

    min-height: 100vh;

    box-sizing: border-box;

    animation: fadeIn 0.4s ease;

}



@media (max-width: 768px) {

    .dashboard-page {

        margin-left: 0;

        padding: 100px 15px 20px;

    }

}



@keyframes fadeIn {

    from {

        opacity: 0;

        transform: translateY(12px);

    }

    to {

        opacity: 1;

        transform: translateY(0);

    }

}



.page-title {

    margin: 0 0 25px;

    font-size: 28px;

    font-weight: 700;

    color: #69236c;

}



.stats-grid {

    display: grid;

    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));

    gap: 20px;

    margin-bottom: 30px;

}



.stat-card {

    background: #fff;

    border-radius: 18px;

    padding: 24px;

    box-shadow: 0 8px 25px rgba(15, 23, 42, 0.08);

    border-left: 6px solid;

    transition: all 0.3s ease;

}



.stat-card:hover {

    transform: translateY(-4px);

    box-shadow: 0 15px 35px rgba(15, 23, 42, 0.12);

}



.stat-card.pending-card {

    border-left: 6px solid #f59e0b; /* Orange */

}



.stat-card.active-card {

    border-left: 6px solid #3b82f6; /* Blue */

}



.stat-card.closed-card {

    border-left: 6px solid #10b981; /* Green */

}



.stat-card.overdue-card {

    border-left: 6px solid #ef4444; /* Red */

}

.stat-label {

    font-size: 13px;

    color: #64748b;

    font-weight: 600;

    text-transform: uppercase;

    letter-spacing: 0.5px;

    margin-bottom: 8px;

}



.stat-value {

    font-size: 34px;

    font-weight: 700;

    color: #0f172a;

}



.dashboard-card {

    background: #fff;

    border-radius: 18px;

    padding: 22px;

    margin-bottom: 25px;

    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);

    border: 1px solid #eef2f7;

}



.dashboard-card h3 {

    margin: 0 0 18px;

    color: #69236c;

    font-size: 20px;

    font-weight: 700;

}



.table-wrapper {

    overflow-x: auto;

    border-radius: 12px;

}



.data-table {

    width: 100%;

    border-collapse: collapse;

    min-width: 850px;

}



.data-table th {

    background: #f8fafc;

    color: #475569;

    font-size: 13px;

    font-weight: 600;

    text-align: left;

    padding: 12px 14px;

    border-bottom: 1px solid #e5e7eb;

}



.data-table td {

    padding: 12px 14px;

    border-bottom: 1px solid #f1f5f9;

    font-size: 14px;

    color: #334155;

}



.data-table tbody tr:hover {

    background: #fafbff;

}



.status-badge {

    display: inline-block;

    padding: 5px 10px;

    border-radius: 999px;

    font-size: 12px;

    font-weight: 600;

    color: #fff;

}



.status-pending {

    background: #f59e0b;

}



.status-active {

    background: #3b82f6;

}



.status-closed {

    background: #10b981;

}



.btn-view {

    display: inline-block;

    background: #69236c;

    color: #fff;

    padding: 7px 12px;

    border-radius: 8px;

    text-decoration: none;

    font-size: 12px;

    font-weight: 600;

    transition: 0.2s ease;

}



.btn-view:hover {

    background: #4d1950;

}



.overdue-item {

    padding: 12px 0;

    border-bottom: 1px solid #eef2f7;

    font-size: 14px;

}



.overdue-item:last-child {

    border-bottom: none;

}



.overdue-status {

    color: #ef4444;

    font-weight: 600;

}



.empty-state {

    text-align: center;

    color: #94a3b8;

    padding: 25px 10px;

    font-size: 14px;

}



@media (max-width: 768px) {

    .page-title {

        font-size: 22px;

    }



    .dashboard-card {

        padding: 16px;

    }



    .dashboard-card h3 {

        font-size: 18px;

    }



    .stat-card {

        padding: 20px;

    }



    .stat-card h2 {

        font-size: 30px;

    }

}

</style>



<div class="dashboard-page">



    <h2 class="page-title">Dashboard Overview</h2>



    <div class="stats-grid">

        <div class="stat-card pending-card">

            <h2 id="pending">0</h2>

            <p>Assigned Tickets</p>

        </div>



        <div class="stat-card active-card">

            <h2 id="active">0</h2>

            <p>Unassigned Tickets</p>

        </div>



        <div class="stat-card closed-card">

            <h2 id="closed">0</h2>

            <p>Closed Tickets</p>

        </div>

    </div>



    <div class="dashboard-card">

        <h3>📌 My Assigned Tickets</h3>



        <div class="table-wrapper">

            <table class="data-table">

                <thead>

                    <tr>

                        <th>Model</th>

                        <th>Branch</th>

                        <th>Problem</th>

                        <th>Status</th>

                        <th>Created</th>

                        <th>Returned</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody id="myAssigned"></tbody>

            </table>

        </div>

    </div>



   <div class="dashboard-card">

    <h3>⚠ Overdue Tickets (2+ Days)</h3>



    <div class="table-wrapper">

        <table class="data-table">

            <thead>

                <tr>

                    <th>Model</th>

                    <th>Serial Number</th>

                    <th>Branch</th>

                    <th>Issue</th>

                    <th>Status</th>

                    <th>Assigned To</th>

                    <th>Created</th>

                    <th>Days Open</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody id="overdue"></tbody>

        </table>

    </div>

</div>



    <div class="dashboard-card">

        <h3>🕒 Recent Tickets</h3>



        <div class="table-wrapper">

            <table class="data-table">

                <thead>

                    <tr>

                        <th>Serial</th>

                        <th>Branch</th>

                        <th>Status</th>

                        <th>Hardware</th>

                        <th>Assigned To</th>

                        <th>Date</th>

                    </tr>

                </thead>

                <tbody id="recent"></tbody>

            </table>

        </div>

    </div>



</div>



<script>

let tickets = [];



function loadDashboard() {

    fetch("/projects/PC_STATUS/backend/api/tickets/list.php")

        .then(res => res.json())

        .then(data => {

            tickets = Array.isArray(data) ? data : [];



            renderStats(tickets);

            renderAssigned(tickets);

            renderOverdue(tickets);

            renderRecent(tickets);

        })

        .catch(err => {

            console.error("Dashboard load error:", err);

        });

}



function getStatusClass(status) {

    if (status === "Closed") return "status-closed";

    if (status === "Active") return "status-active";

    return "status-pending";

}



function renderStats(data) {

    let pending = 0, active = 0, closed = 0;



    data.forEach(t => {

        if (t.status === "Pending") pending++;

        else if (t.status === "Active") active++;

        else if (t.status === "Closed") closed++;

    });



    document.getElementById("pending").innerText = pending;

    document.getElementById("active").innerText = active;

    document.getElementById("closed").innerText = closed;

}



function renderAssigned(data) {

    const userId = Number(<?= (int)$userId ?>);



    const myTickets = data.filter(t =>

        Number(t.assigned_to) === userId

    );



    let html = "";



    if (!myTickets.length) {

        html = `

            <tr>

                <td colspan="7" class="empty-state">

                    No tickets assigned to you.

                </td>

            </tr>

        `;

    } else {

        myTickets.forEach(t => {

            const createdRaw = t.created_at || t.createdAt;

            const returnedRaw = t.returned_at || t.returnedAt;



            const created = createdRaw ? new Date(createdRaw) : null;

            const returned = returnedRaw ? new Date(returnedRaw) : null;



            const diffDays = created

                ? (new Date() - created) / (1000 * 60 * 60 * 24)

                : 0;



const isOverdue = diffDays > 2 && t.status !== "Closed";

            html += `

                <tr ${isOverdue ? 'style="background:#fff7ed;"' : ''}>

                    <td>${t.pcModel || '-'}</td>

                    <td>${t.branch || '-'}</td>

                    <td>${t.issue || t.problem || '-'}</td>

                    <td>

                        <span class="status-badge ${getStatusClass(t.status)}">

                            ${t.status || 'Pending'}

                        </span>

                    </td>

                    <td>${created ? created.toLocaleString() : '-'}</td>

                    <td>${returned ? returned.toLocaleString() : 'Not returned yet'}</td>

                    <td>

                        <a class="btn-view"

                           href="/projects/PC_STATUS/frontend/pages/ticket-view.php?id=${t.id}">

                           View / Edit

                        </a>

                    </td>

                </tr>

            `;

        });

    }



    document.getElementById("myAssigned").innerHTML = html;

}





function renderOverdue(data) {

    const overdue = data.filter(t => {

        const createdAt = t.createdAt || t.created_at;

        if (!createdAt) return false;



        const diff =

            (new Date() - new Date(createdAt)) / (1000 * 60 * 60 * 24);



        return diff > 2 && t.status !== "Closed";

    });



    let html = "";



    if (!overdue.length) {

        html = `

            <tr>

                <td colspan="9" class="empty-state">

                    No overdue tickets 🎉

                </td>

            </tr>

        `;

    } else {

        overdue.forEach(t => {

            const createdAt = t.createdAt || t.created_at;

            const createdDate = createdAt ? new Date(createdAt) : null;



            const daysOpen = createdDate

                ? Math.floor(

                    (new Date() - createdDate) / (1000 * 60 * 60 * 24)

                )

                : 0;



            html += `

                <tr style="background:#fff7ed;">

                    <!-- MODEL -->

                    <td>

                        ${t.pcModel || t.pc_model || t.model || '-'}

                    </td>



                    <!-- SERIAL NUMBER -->

                    <td>

                        ${t.serialNumber || t.serial_number || '-'}

                    </td>



                    <!-- BRANCH -->

                    <td>

                        ${t.branch || t.branch_name || '-'}

                    </td>



                    <!-- ISSUE -->

                    <td>

                        ${t.problem || t.issue || t.description || '-'}

                    </td>



                    <!-- STATUS -->

                    <td>

                        <span class="status-badge ${getStatusClass(t.status)}">

                            ${t.status || 'Pending'}

                        </span>

                    </td>



                    <!-- ASSIGNED TO -->

                    <td>

                        ${t.assignedToName || t.assigned_to_name || '<span style="color:#94a3b8;">Not assigned</span>'}

                    </td>



                    <!-- CREATED -->

                    <td>

                        ${createdDate

                            ? createdDate.toLocaleString()

                            : '-'}

                    </td>



                    <!-- DAYS OPEN -->

                    <td>

                        <span style="font-weight:600;color:#ef4444;">

                            ${daysOpen} days

                        </span>

                    </td>



                    <!-- ACTION -->

                    <td>

                        <button

                            class="btn-view"

                            onclick="openModal(${t.id})"

                            style="border:none; cursor:pointer;">

                            View

                        </button>

                    </td>

                </tr>

            `;

        });

    }



    document.getElementById("overdue").innerHTML = html;

}



function renderRecent(data) {

    let html = "";



    if (!data.length) {

        html = `

            <tr>

                <td colspan="6" class="empty-state">

                    No recent tickets found.

                </td>

            </tr>

        `;

    } else {

        data.slice(0, 5).forEach(t => {

            html += `

                <tr>

                    <td>${t.serialNumber || '-'}</td>

                    <td>${t.branch || '-'}</td>

                    <td>

                        <span class="status-badge ${getStatusClass(t.status)}">

                            ${t.status || 'Pending'}

                        </span>

                    </td>

                    <td>${t.hardwareType || 'PC'}</td>

                    <td>

                        ${t.assignedToName || '<span style="color:#94a3b8;">Not assigned</span>'}

                    </td>

                    <td>

                        ${t.createdAt

                            ? new Date(t.createdAt).toLocaleDateString()

                            : '-'}

                    </td>

                </tr>

            `;

        });

    }



    document.getElementById("recent").innerHTML = html;

}





loadDashboard();

</script>

<?php include "../includes/footer.php"; ?>





<div id="modal" style="

    display:none;

    position:fixed;

    inset:0;

    background:rgba(0,0,0,0.55);

    z-index:99999;

    justify-content:center;

    align-items:center;

    padding:20px;

">

    <div style="

        background:#fff;

        width:100%;

        max-width:900px;

        max-height:90vh;

        overflow-y:auto;

        border-radius:16px;

        box-shadow:0 25px 60px rgba(0,0,0,0.25);

        animation:fadeInModal .25s ease;

    ">

       

        <div style="

            display:flex;

            justify-content:space-between;

            align-items:center;

            padding:20px 24px;

            border-bottom:1px solid #e5e7eb;

            position:sticky;

            top:0;

            background:#fff;

            z-index:2;

        ">

            <h3 style="

                margin:0;

                color:#69236c;

                font-size:22px;

                font-weight:700;

            ">

                Ticket Details

            </h3>



            <button onclick="closeModal()" style="

                background:#ef4444;

                color:white;

                border:none;

                width:36px;

                height:36px;

                border-radius:50%;

                cursor:pointer;

                font-size:20px;

                font-weight:bold;

            ">

                ×

            </button>

        </div>



        <div id="modalContent" style="padding:24px;">

        </div>

    </div>

</div>



<style>

@keyframes fadeInModal {

    from {

        opacity: 0;

        transform: translateY(-20px) scale(.98);

    }

    to {

        opacity: 1;

        transform: translateY(0) scale(1);

    }

}

</style>



<script>

function openModal(id) {

    const t = tickets.find(ticket => Number(ticket.id) === Number(id));



    if (!t) {

        alert("Ticket not found.");

        return;

    }



    let signedDocumentHtml = `

        <p><strong>Signed Document:</strong> Not uploaded</p>

    `;



    if (t.signed_document) {

        signedDocumentHtml = `

            <div>

                <p><strong>Signed Document:</strong></p>

                <a href="/projects/PC_STATUS/${t.signed_document}"

                   target="_blank"

                   download

                   class="btn-view"

                   style="margin-top:8px;">

                   Download File

                </a>

            </div>

        `;

    }



    document.getElementById("modalContent").innerHTML = `

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">



            <div class="dashboard-card" style="margin:0;">

                <h3>Basic Information</h3>

                <p><strong>Serial Number:</strong> ${t.serialNumber || '-'}</p>

                <p><strong>Tag Number:</strong> ${t.tagNumber || '-'}</p>

                <p><strong>PC Model:</strong> ${t.pcModel || '-'}</p>

                <p><strong>Hardware Type:</strong> ${t.hardwareType || '-'}</p>

                <p><strong>Branch:</strong> ${t.branch || '-'}</p>

                <p><strong>Problem:</strong> ${t.problem || t.issue || '-'}</p>

            </div>



            <div class="dashboard-card" style="margin:0;">

                <h3>Status Information</h3>

                <p><strong>Status:</strong> ${t.status || '-'}</p>

                <p><strong>Assigned To:</strong> ${t.assignedToName || 'Not assigned'}</p>

                <p><strong>Created At:</strong> ${t.created_at || t.createdAt || '-'}</p>

                <p><strong>Returned At:</strong> ${t.returned_at || t.returnedAt || 'Not returned yet'}</p>

                <p><strong>Maintenance Status:</strong> ${t.maintenanceStatus || '-'}</p>

            </div>



            <div class="dashboard-card" style="margin:0;">

                <h3>Brought By</h3>

                <p><strong>Type:</strong> ${t.broughtBy || '-'}</p>

                <p><strong>Name:</strong> ${t.broughtByName || '-'}</p>

                <p><strong>Phone:</strong> ${t.broughtByPhone || '-'}</p>

            </div>



            <div class="dashboard-card" style="margin:0;">

                <h3>Returned By</h3>

                <p><strong>Type:</strong> ${t.returnedByType || '-'}</p>

                <p><strong>Name:</strong> ${t.returnedByName || '-'}</p>

                <p><strong>Phone:</strong> ${t.returnedByPhone || '-'}</p>

            </div>



            <div class="dashboard-card" style="margin:0; grid-column:1 / -1;">

                <h3>Maintenance Description</h3>

                <p>${t.maintenanceDescription || 'No description provided.'}</p>

            </div>



            <div class="dashboard-card" style="margin:0; grid-column:1 / -1;">

                <h3>Attachments</h3>

                ${signedDocumentHtml}

            </div>

        </div>

    `;



    document.getElementById("modal").style.display = "flex";

}



function closeModal() {

    document.getElementById("modal").style.display = "none";

}



document.addEventListener("click", function(e) {

    const modal = document.getElementById("modal");

    if (e.target === modal) {

        closeModal();

    }

});



document.addEventListener("keydown", function(e) {

    if (e.key === "Escape") {

        closeModal();

    }

});

</script>
