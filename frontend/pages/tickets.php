<?php
session_start();

include "../includes/header.php";
include "../includes/sidebar.php";
include "../includes/topbar.php";

$role = $_SESSION['user']['role'] ?? 'user';
?>

<script>
    const CURRENT_ROLE = "<?= $role ?>";
</script>



<script src="/projects/PC_STATUS/frontend/assets/js/xlsx.full.min.js"></script>
<script src="/projects/PC_STATUS/frontend/assets/js/jspdf.umd.min.js"></script>
<script src="/projects/PC_STATUS/frontend/assets/js/jspdf.plugin.autotable.min.js"></script>

<div class="main-wrapper">  
<div class="top-controls" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; flex-wrap:wrap; gap:10px;">        <h2 style="color:#95298e; margin:0;">
            <?= $role === 'user' ? 'My Tickets' : 'All Tickets' ?>
        </h2>

        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">

            <input
                type="date"
                id="fromDate"
                style="padding:8px 12px; border-radius:6px; border:1px solid #ccc;"
            >

            <input
                type="date"
                id="toDate"
                style="padding:8px 12px; border-radius:6px; border:1px solid #ccc;"
            >

            <button onclick="filterByDate()"
                style="background:#95298e; color:white; border:none; padding:9px 14px; border-radius:6px; cursor:pointer;">
                Filter
            </button>

            <button onclick="resetFilter()"
                style="background:#6b7280; color:white; border:none; padding:9px 14px; border-radius:6px; cursor:pointer;">
                Reset
            </button>

            <button onclick="exportExcel()"
                style="background:#10b981; color:white; border:none; padding:9px 14px; border-radius:6px; cursor:pointer;">
                Export Excel
            </button>

            <button onclick="exportPDF()"
                style="background:#ef4444; color:white; border:none; padding:9px 14px; border-radius:6px; cursor:pointer;">
                Export PDF
            </button>

            <input
                id="search"
                placeholder="Search..."
                style="padding:8px 12px; width:220px; border-radius:6px; border:1px solid #ccc;"
            >
        </div>
    </div>

   
    <div style="background:white; padding:15px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.08); overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:1300px;">
            <thead>
                <tr style="text-align:left; border-bottom:1px solid #ddd; background:#fafafa;">
                    <th style="padding:10px;">S/N</th>
                    <th style="padding:10px;">Tag</th>
                    <th style="padding:10px;">Model</th>
                    <th style="padding:10px;">Hardware</th>
                    <th style="padding:10px;">Branch</th>
                    <th style="padding:10px;">Problem</th>
                    <th style="padding:10px;">Status</th>
                    <th style="padding:10px;">Created</th>
                    <th style="padding:10px;">Returned</th>
                    <th style="padding:10px;">Assigned To</th>
                    <th style="padding:10px;">Actions</th>
                </tr>
            </thead>
            <tbody id="ticketsBody"></tbody>
        </table>
    </div>
</div>


<div id="modal"
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999;
            justify-content:center; align-items:center;">
    <div style="background:white; width:650px; max-width:95%; max-height:90vh; overflow-y:auto;
                border-radius:12px; padding:20px; box-shadow:0 10px 30px rgba(0,0,0,0.2);">
        <h2 style="margin-top:0; color:#95298e;">Ticket Details</h2>
        <div id="modalContent"></div>

        <button onclick="closeModal()"
                style="margin-top:15px; width:100%; background:#95298e; color:white;
                       padding:10px; border:none; border-radius:6px; cursor:pointer;">
            Close
        </button>
    </div>
</div>

<script>

let tickets = [];
let filteredTickets = [];

function loadTickets() {
    fetch("/projects/PC_STATUS/backend/api/tickets/list.php")
        .then(res => res.json())
        .then(data => {
            console.log("Tickets:", data);

            tickets = Array.isArray(data) ? data : [];
            filteredTickets = [...tickets];

            render(filteredTickets);
        })
        .catch(err => {
            console.error("LOAD ERROR:", err);

            document.getElementById("ticketsBody").innerHTML =
                `<tr>
                    <td colspan="11" style="padding:20px; text-align:center; color:red;">
                        Failed to load tickets.
                    </td>
                </tr>`;
        });
}

function render(data) {

    let html = "";

    if (!data.length) {

        html = `
            <tr>
                <td colspan="11" style="padding:20px; text-align:center; color:#666;">
                    No tickets found.
                </td>
            </tr>
        `;

        document.getElementById("ticketsBody").innerHTML = html;

        return;
    }

    data.forEach(t => {

        const id = t.id;

        const statusColor =
            t.status === "Closed" ? "#10b981" :
            t.status === "Active" ? "#3b82f6" :
            "#f59e0b";

        const assignedTo = t.assignedToName || "Not assigned";

        const historyUrl = `device_history.php?serial=${encodeURIComponent(t.serialNumber || '')}&tag=${encodeURIComponent(t.tagNumber || '')}`;

        let actions = `
            <button onclick="openModal(${id})"
                style="background:#3b82f6;color:white;border:none;padding:6px 10px;border-radius:5px;cursor:pointer;">
                View
            </button>

            <button onclick="printTicket(${id})"
                style="background:#111827;color:white;border:none;padding:6px 10px;border-radius:5px;cursor:pointer;">
                🖨️
            </button>
        `;

        if (CURRENT_ROLE !== "user") {

            actions += `
                <button onclick="setStatus(${id}, 'Active')"
                    style="background:#2563eb;color:white;border:none;padding:6px 10px;border-radius:5px;cursor:pointer;">
                    Active
                </button>

                <button onclick="setStatus(${id}, 'Pending')"
                    style="background:#f59e0b;color:white;border:none;padding:6px 10px;border-radius:5px;cursor:pointer;">
                    Pending
                </button>

                <button onclick="setStatus(${id}, 'Closed')"
                    style="background:#10b981;color:white;border:none;padding:6px 10px;border-radius:5px;cursor:pointer;">
                    Close
                </button>

                <button onclick="assignTicket(${id})"
                    style="background:#6b7280;color:white;border:none;padding:6px 10px;border-radius:5px;cursor:pointer;">
                    Assign
                </button>
            `;
        }

        html += `
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:10px;"><a href="${historyUrl}" style="color:#95298e; font-weight:bold;">${t.serialNumber || '-'}</a></td>
                <td style="padding:10px;"><a href="${historyUrl}" style="color:#95298e; font-weight:bold;">${t.tagNumber || '-'}</a></td>
                <td style="padding:10px;">${t.pcModel || '-'}</td>
                <td style="padding:10px;">${t.hardwareType || '-'}</td>
                <td style="padding:10px;">${t.branch || '-'}</td>
                <td style="padding:10px;">${t.problem || '-'}</td>
                <td style="padding:10px;">
                    <span style="
                        background:${statusColor};
                        color:white;
                        padding:4px 10px;
                        border-radius:20px;
                        font-size:12px;
                        font-weight:bold;
                    ">
                        ${t.status || 'Pending'}
                    </span>
                </td>
                <td style="padding:10px;">${t.createdAt || '-'}</td>
                <td style="padding:10px;">${t.returnedAt || '-'}</td>
                <td style="padding:10px;">${assignedTo}</td>
                <td style="padding:10px;">
                    <div style="display:flex; gap:5px; flex-wrap:wrap;">
                        ${actions}
                    </div>
                </td>
            </tr>
        `;
    });

    document.getElementById("ticketsBody").innerHTML = html;
}

document.getElementById("search").addEventListener("input", function () {

    const value = this.value.toLowerCase();

    const filtered = filteredTickets.filter(t =>
        Object.values(t).join(" ").toLowerCase().includes(value)
    );

    render(filtered);
});

function filterByDate() {

    const from = document.getElementById("fromDate").value;
    const to = document.getElementById("toDate").value;

    filteredTickets = tickets.filter(t => {

        if (!t.createdAt) return false;

        const created = new Date(t.createdAt);

        if (from && created < new Date(from)) {
            return false;
        }

        if (to) {

            const toDate = new Date(to);

            toDate.setHours(23,59,59,999);

            if (created > toDate) {
                return false;
            }
        }

        return true;
    });

    render(filteredTickets);
}

function resetFilter() {

    document.getElementById("fromDate").value = "";
    document.getElementById("toDate").value = "";

    filteredTickets = [...tickets];

    render(filteredTickets);
}

function exportExcel() {

    if (!filteredTickets.length) {
        alert("No tickets to export.");
        return;
    }

    const excelData = filteredTickets.map(t => ({
        ID: t.id,
        "Serial Number": t.serialNumber,
        "Tag Number": t.tagNumber,
        "PC Model": t.pcModel,
        "Hardware Type": t.hardwareType,
        Branch: t.branch,
        Problem: t.problem,
        Status: t.status,
        "Created At": t.createdAt,
        "Returned At": t.returnedAt,
        "Brought By": t.broughtBy,
        "Returned By Type": t.returnedByType,
        "Returned By Name": t.returnedByName,
        "Returned By Phone": t.returnedByPhone,
        "Maintenance Status": t.maintenanceStatus,
        "Maintenance Description": t.maintenanceDescription,
        "Assigned To": t.assignedToName,
        "Signed Document": t.signed_document
    }));

    const worksheet = XLSX.utils.json_to_sheet(excelData);

    const workbook = XLSX.utils.book_new();

    XLSX.utils.book_append_sheet(workbook, worksheet, "Tickets");

    XLSX.writeFile(workbook, "tickets.xlsx");
}

async function exportPDF() {

    if (!filteredTickets.length) {
        alert("No tickets to export.");
        return;
    }

    const { jsPDF } = window.jspdf;

    const doc = new jsPDF('l', 'mm', 'a4');

    const rows = filteredTickets.map(t => ([
        t.id || '-',
        t.serialNumber || '-',
        t.tagNumber || '-',
        t.pcModel || '-',
        t.hardwareType || '-',
        t.branch || '-',
        t.problem || '-',
        t.status || '-',
        t.createdAt || '-',
        t.returnedAt || '-',
        t.broughtBy || '-',
        t.returnedByType || '-',
        t.returnedByName || '-',
        t.returnedByPhone || '-',
        t.maintenanceStatus || '-',
        t.maintenanceDescription || '-',
        t.assignedToName || '-'
    ]));

    doc.text("Tickets Report", 14, 15);

    doc.autoTable({
        startY: 20,
        head: [[
            "ID",
            "Serial",
            "Tag",
            "Model",
            "Hardware",
            "Branch",
            "Problem",
            "Status",
            "Created",
            "Returned",
            "Brought By",
            "Return Type",
            "Return Name",
            "Return Phone",
            "Maintenance Status",
            "Maintenance Desc",
            "Assigned"
        ]],
        body: rows,
        styles: {
            fontSize: 7
        },
        headStyles: {
            fillColor: [149, 41, 142]
        }
    });

    doc.save("tickets.pdf");
}

function setStatus(id, status) {

    if (!confirm(`Set ticket status to ${status}?`)) return;

    const formData = new FormData();

    formData.append("id", id);
    formData.append("status", status);

    fetch("/projects/PC_STATUS/backend/api/tickets/update-full.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {

        if (data.success) {
            loadTickets();
        } else {
            alert(data.message || "Failed to update status.");
        }
    })
    .catch(err => {

        console.error(err);

        alert("Error updating ticket.");
    });
}

function assignTicket(ticketId) {

    fetch("/projects/PC_STATUS/backend/api/users/options.php")
        .then(res => res.json())
        .then(data => {

            if (!data.data || !data.data.length) {
                alert("No users found.");
                return;
            }

            let options = data.data.map(u => `
                <option value="${u.id}">
                    ${u.full_name} (${u.role})
                </option>
            `).join("");

            const modalHtml = `
                <div id="assignBox"
                    style="position:fixed; inset:0; background:rgba(0,0,0,0.5);
                           display:flex; justify-content:center; align-items:center; z-index:99999;">
                    <div style="background:white; padding:20px; width:400px; border-radius:10px;">
                        <h3 style="margin-top:0;">Assign Ticket</h3>

                        <select id="userSelect"
                            style="width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:6px;">
                            ${options}
                        </select>

                        <button onclick="confirmAssign(${ticketId})"
                            style="width:100%; background:#95298e; color:white;
                                   padding:10px; border:none; border-radius:6px;">
                            Assign
                        </button>

                        <button onclick="document.getElementById('assignBox').remove()"
                            style="width:100%; margin-top:10px; background:#9ca3af; color:white;
                                   padding:10px; border:none; border-radius:6px;">
                            Cancel
                        </button>
                    </div>
                </div>
            `;

            document.body.insertAdjacentHTML("beforeend", modalHtml);
        });
}

function confirmAssign(ticketId) {

    const userId = document.getElementById("userSelect").value;

    const formData = new FormData();

    formData.append("id", ticketId);
    formData.append("assignedTo", userId);
    formData.append("status", "Pending");

    fetch("/projects/PC_STATUS/backend/api/tickets/update-full.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {

        if (data.success) {

            document.getElementById("assignBox").remove();

            loadTickets();

        } else {

            alert(data.message || "Assignment failed.");
        }
    });
}

function printTicket(id) {
    const t = tickets.find(x => x.id == id);
    if (!t) return;

    const w = window.open("", "_blank");

    const logoPath = "/projects/PC_STATUS/frontend/assets/images/CBE.webp";

    w.document.write(`
        <html>
        <head>
            <title>Ticket #${t.id}</title>
            <style>
                @page {
                    size: A4;
                    margin: 10mm;
                }

                body {
                    font-family: Arial, sans-serif;
                    font-size: 12px;
                    margin: 0;
                    padding: 0;
                    color: #000;
                }

                .container {
                    width: 100%;
                    max-width: 190mm;
                    margin: 0 auto;
                }
.header {
    text-align: center;
    margin: 0;
    padding: 0;
    line-height: 1;
}

.header img {
    width: 400px;
    height: 100px;
    display: block;
    margin: 0 auto 50px auto; /* adds 10px space below image */
    padding: 0;
}

.header h1 {
    margin: 0;
    padding: 0;
    font-size: 14px;
    text-transform: uppercase;
    line-height: 1.2;
}


                .header h2 {
                    margin: 4px 0 0;
                    font-size: 12px;
                    font-weight: normal;
                    color: #444;
                }

                .ticket-title {
                    text-align: center;
                    color: Black;
                    padding: 6px;
                    font-size: 25px;
                    font-weight: bold;
                    margin-bottom: 10px;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 10px;
                }

                td {
                    border: 1px solid #ccc;
                    padding: 5px 8px;
                    vertical-align: top;
                    font-size: 15px;
                }

                td.label {
                    width: 25%;
                    background: #f7f7f7;
                    font-weight: bold;
                    font-size: 15px;

                }

                .section-title {
                    margin: 8px 0 4px;
                    font-size: 20px;
                    font-weight: bold;
                    color: black;
                    border-bottom: 1px solid black;
                    padding-bottom: 2px;
                }

                .confirmation {
                    margin-top: 60px;
                    border: 1px solid #000;
                    padding: 15px;
                    min-height: 150px;
                }

                .confirmation h3 {
                    margin: 0 0 20px;
                    text-align: center;
                    font-size: 14px;
                    text-transform: uppercase;
                }

                .signature-grid {
                    display: grid;
                    grid-template-columns: 1fr 1fr 1fr;
                    gap: 20px;
                    margin-top: 50px;
                }

                .signature-box {
                    text-align: center;
                }

                .signature-line {
                    border-top: 1px solid #000;
                    margin-bottom: 5px;
                    height: 1px;
                }

                .footer {
                    margin-top: 10px;
                    text-align: center;
                    font-size: 10px;
                    color: #666;
                }
 
                .tr des{
                height:200px
}

                @media print {
                    button {
                        display: none;
                    }
                }
            </style>
        </head>

        <body>
            <div class="container">

                <div class="header">
                    <img src="${logoPath}" alt="Logo">
                    <h1>Arada District Hardware Maintenance <br>  Managment and Tracking System</h1>
                </div>

                <div class="ticket-title">
Dispatch Form                </div>

                <div class="section-title">Device Information</div>
                <table>
                    <tr>
                        <td class="label">Serial Number</td>
                        <td>${t.serialNumber || '-'}</td>
                        <td class="label">Tag Number</td>
                        <td>${t.tagNumber || '-'}</td>
                    </tr>
                    <tr>
                        <td class="label">PC Model</td>
                        <td>${t.pcModel || '-'}</td>
                        <td class="label">Hardware Type</td>
                        <td>${t.hardwareType || '-'}</td>
                    </tr>
                    <tr>
                        <td class="label">Branch</td>
                        <td>${t.branch || '-'}</td>
                       
                    </tr>
                    <tr>
                        <td class="label">Brought By</td>
                        <td>${t.broughtBy || '-'}</td>
                        <td class="label">Assigned To</td>
                        <td>${t.assignedToName || 'Not assigned'}</td>
                    </tr>
                </table>

                <div class="section-title">Issue Details</div>
                <table>
                    <tr>
                        <td class="label">Problem</td>
                        <td colspan="3">${t.problem || '-'}</td>
                    </tr>
                    <tr>
                        <td class="label">Returned By</td>
                        <td>${t.returnedByType  || '-'}</td>
                         <td class="label">Returned By</td>
                        <td>${t.returnedByName  || '-'}</td>
                    </tr>
                    <tr>
                       
                      <td class="label">Created At</td>
                        <td>${t.createdAt || '-'}</td>
                       <td class="label">Returned At</td>
                        <td>${t.returnedAt || '-'}</td>
                    </tr>
                </table>

                <div class="section-title">Maintenance Information</div>
                <table>
                    <tr>
                        <td class="label">Maintenance Status</td>
                        <td>${t.maintenanceStatus || '-'}</td>
                    </tr>
                    <tr>
                        <td class="label">Description</td>
                        <td class = "des">${t.maintenanceDescription || '-'}</td>
                    </tr>
                </table>

                <div class="confirmation">
                    <h3>Confirmation of Receipt</h3>

                    <div class="signature-grid">
                        <div class="signature-box">
                            <div class="signature-line"></div>
                            <strong>Received By Name</strong>
                        </div>

                        <div class="signature-box">
                            <div class="signature-line"></div>
                            <strong>Signature</strong>
                        </div>

                        <div class="signature-box">
                            <div class="signature-line"></div>
                            <strong>Official Stamp</strong>
                        </div>
                    </div>
                </div>

           

            </div>
        </body>
        </html>
    `);

    w.document.close();

    w.onload = function () {
        w.print();
    };
}
function openModal(id) {

    const t = tickets.find(x => x.id == id);

    if (!t) return;

    let signedDocumentHtml = `
        <p><strong>Signed Document:</strong> Not uploaded</p>
    `;

    if (t.signed_document) {

        signedDocumentHtml = `
            <div style="margin-top:8px;">

                <p><strong>Signed Document:</strong></p>

                <a href="/projects/PC_STATUS/${t.signed_document}"
                   target="_blank"
                   download
                   style="
                        display:inline-block;
                        background:#2563eb;
                        color:white;
                        padding:8px 12px;
                        border-radius:6px;
                        text-decoration:none;
                        font-weight:bold;
                        margin-top:5px;
                   ">
                   ⬇ Download File
                </a>

            </div> 
        `;
    }

    document.getElementById("modalContent").innerHTML = `
        <div style="display:grid; gap:8px; font-size:14px;">

            <p><strong>Serial Number:</strong> ${t.serialNumber || '-'}</p>
            <p><strong>Tag Number:</strong> ${t.tagNumber || '-'}</p>
            <p><strong>PC Model:</strong> ${t.pcModel || '-'}</p>
            <p><strong>Hardware Type:</strong> ${t.hardwareType || '-'}</p>
            <p><strong>Branch:</strong> ${t.branch || '-'}</p>
            <p><strong>Problem:</strong> ${t.problem || '-'}</p>
           <p><strong>Brought By:</strong> ${t.broughtBy || '-'}</p>
<p><strong>Brought By Name:</strong> ${t.broughtByName || '-'}</p>
<p><strong>Brought By Phone:</strong> ${t.broughtByPhone || '-'}</p>

            <hr>

            <p><strong>Status:</strong> ${t.status || '-'}</p>
            <p><strong>Returned At:</strong> ${t.returnedAt || '-'}</p>
            <p><strong>Returned By Type:</strong> ${t.returnedByType || '-'}</p>
            <p><strong>Returned By Name:</strong> ${t.returnedByName || '-'}</p>
            <p><strong>Returned By Phone:</strong> ${t.returnedByPhone || '-'}</p>

            <hr>

            <p><strong>Maintenance Status:</strong> ${t.maintenanceStatus || '-'}</p>
            <p><strong>Maintenance Description:</strong> ${t.maintenanceDescription || '-'}</p>

            <hr>

            <p><strong>Assigned To:</strong> ${t.assignedToName || 'Not assigned'}</p>

            <hr>

            ${signedDocumentHtml}

        </div>
    `;

    const modal = document.getElementById("modal");

    modal.style.display = "flex";

    modal.style.alignItems = "center";
    modal.style.justifyContent = "center";
}

loadTickets();

function closeModal() {
    document.getElementById("modal").style.display = "none";
}

</script>
<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 0;
}

.main-wrapper {
    margin-left: 240px;
    padding: 90px 20px 20px 20px;
    background: #f4f4f7;
    min-height: 100vh;
}


@media (max-width: 1024px) {
    .main-wrapper {
        margin-left: 200px;
        padding: 80px 15px 15px 15px;
    }

    table {
        min-width: 1000px;
    }
}


@media (max-width: 768px) {

    .main-wrapper {
        margin-left: 0;
        padding: 80px 10px 10px 10px;
    }

    h2 {
        font-size: 18px;
        text-align: center;
        width: 100%;
    }

  
    .top-controls {
        flex-direction: column !important;
        align-items: stretch !important;
    }

    .top-controls input,
    .top-controls button {
        width: 100% !important;
    }


    #search {
        width: 100% !important;
    }

   
    .table-wrapper {
        overflow-x: auto;
    }

    table {
        min-width: 900px;
    }

   
    #modal > div {
        width: 95% !important;
    }
}


@media (max-width: 480px) {

    h2 {
        font-size: 16px;
    }

    table {
        min-width: 800px;
    }

    td, th {
        font-size: 12px !important;
        padding: 6px !important;
    }
}
</style>
<?php include "../includes/footer.php"; ?>
