<?php
session_start();
include "../includes/header.php";
include "../includes/sidebar.php";
include "../includes/topbar.php";

require_once $_SERVER['DOCUMENT_ROOT'] . "/projects/PC_STATUS/config/db.php";

$user = $_SESSION['user'] ?? null;

if (!$user) {
    header("Location: /projects/PC_STATUS/frontend/login.php");
    exit;
}

$role = $user['role'];
$userId = $user['id'];

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM tickets WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$ticket = $stmt->get_result()->fetch_assoc();

if (!$ticket) {
    echo "Ticket not found";
    exit;
}

if ($role === "user" && $ticket['assigned_to'] != $userId) {
    echo "You are not allowed to access this ticket.";
    exit;
}

// Lock ticket if it is closed and a signed document exists
$isLocked = (
    $ticket['status'] === 'Closed' &&
    !empty($ticket['signed_document'])
);


?>

<style>
.ticket-page {
    margin-left: 220px;
    padding: 20px;
    background: #f3f4f6;
    min-height: 100vh;
}

@media (max-width: 768px) {
    .ticket-page {
        margin-left: 0;
        padding: 15px;
    }
}

.ticket-title {
    color: #95298e;
    font-size: 24px;
    margin-bottom: 20px;
}

.ticket-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 18px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

.card h3 {
    margin-bottom: 12px;
    color: #69236c;
    font-size: 18px;
}

input, select, textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    outline: none;
}

textarea {
    min-height: 120px;
}

button {
    background: #95298e;
    color: white;
    padding: 14px;
    border: none;
    border-radius: 10px;
    width: 100%;
    font-weight: bold;
    cursor: pointer;
}

.return-info {
    background: #f9fafb;
    padding: 10px;
    border-radius: 8px;
    border: 1px dashed #ccc;
    font-size: 13px;
    margin-top: 10px;
}
</style>

<div class="ticket-page">

    <h2 class="ticket-title">Ticket View / Edit</h2>
    <?php if ($isLocked): ?>
<div style="
background:#dcfce7;
border:1px solid #16a34a;
padding:15px;
margin-bottom:20px;
border-radius:10px;
color:#166534;
font-weight:bold;">
🔒 This ticket has been completed .
No further modifications are allowed.
</div>
<?php endif; ?>

   
<form id="ticketForm" enctype="multipart/form-data">

<?php if($isLocked): ?>
<fieldset disabled>
<?php endif; ?>


        <input type="hidden" name="id" value="<?= $ticket['id'] ?>">

        <div class="ticket-grid">

            <div class="card">
                <h3>Basic Information</h3>

                <input name="serialNumber" placeholder="Serial Number"
                    value="<?= htmlspecialchars($ticket['serialNumber'] ?? '') ?>">

                <input name="tagNumber" placeholder="Tag Number"
                    value="<?= htmlspecialchars($ticket['tagNumber'] ?? '') ?>">

                <input name="pcModel" placeholder="PC Model"
                    value="<?= htmlspecialchars($ticket['pcModel'] ?? '') ?>">

                <input name="branch" placeholder="Branch"
                    value="<?= htmlspecialchars($ticket['branch'] ?? '') ?>">

                <input name="problem" placeholder="Problem"
                    value="<?= htmlspecialchars($ticket['issue'] ?? '') ?>">

                <input name="broughtByPhone" placeholder="Phone"
                    value="<?= htmlspecialchars($ticket['broughtByPhone'] ?? '') ?>">

                <input name="broughtBy" placeholder="Brought By"
                    value="<?= htmlspecialchars($ticket['broughtBy'] ?? '') ?>">
            </div>

            <div class="card">
                <h3>Return Details</h3>

                <label>Status</label>
                <select name="status">
                    <option value="Pending" <?= ($ticket['status'] ?? '') === "Pending" ? "selected" : "" ?>>Pending</option>
                    <option value="Active" <?= ($ticket['status'] ?? '') === "Active" ? "selected" : "" ?>>Active</option>
                    <option value="Closed" <?= ($ticket['status'] ?? '') === "Closed" ? "selected" : "" ?>>Closed</option>
                </select>

                <label>Returned By Type</label>
                <select name="returnedByType">
                    <option value="">Select</option>
                    <option value="Car" <?= ($ticket['returnedByType'] ?? '') === "Car" ? "selected" : "" ?>>Car</option>
                    <option value="IT Department" <?= ($ticket['returnedByType'] ?? '') === "IT Department" ? "selected" : "" ?>>IT Department</option>
                    <option value="Branch" <?= ($ticket['returnedByType'] ?? '') === "Branch" ? "selected" : "" ?>>Branch</option>
                </select>

                <input name="returnedByName"
                    placeholder="Returned By Name"
                    value="<?= htmlspecialchars($ticket['returnedByName'] ?? '') ?>">

                <input name="returnedByPhone"
                    placeholder="Returned By Phone"
                    value="<?= htmlspecialchars($ticket['returnedByPhone'] ?? '') ?>">

                

                    <?php if(!$isLocked): ?>

<label>Signed Document</label>
<input type="file" name="signed_document">

<?php endif; ?>


                <?php if (!empty($ticket['signed_document'])): ?>
                    <a href="/projects/PC_STATUS/<?= htmlspecialchars($ticket['signed_document']) ?>"
                       target="_blank"
                       style="color:#2563eb;font-weight:bold;">
                        View Current Document
                    </a>
                <?php endif; ?>
            </div>

            <div class="card">
                <h3>Maintenance</h3>

                <label>Maintenance Status</label>
                <select name="maintenanceStatus">
                    <option value="">Select</option>
                    <option value="Under Maintenance" <?= ($ticket['maintenanceStatus'] ?? '') === 'Under Maintenance' ? 'selected' : '' ?>>Under Maintenance</option>
                    <option value="Maintained" <?= ($ticket['maintenanceStatus'] ?? '') === 'Maintained' ? 'selected' : '' ?>>Maintained</option>
                    <option value="Not Maintained" <?= ($ticket['maintenanceStatus'] ?? '') === 'Not Maintained' ? 'selected' : '' ?>>Not Maintained</option>
                </select>

                <textarea name="maintenanceDescription"
                    placeholder="Maintenance description..."><?= htmlspecialchars($ticket['maintenanceDescription'] ?? '') ?></textarea>
            </div>

        </div>

        <br>

        <?php if(!$isLocked): ?>
<button type="submit">Save Changes</button>
<?php endif; ?>

        <?php if($isLocked): ?>
</fieldset>
<?php endif; ?>

    </form>
</div>

<script>
document.getElementById("ticketForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch("/projects/PC_STATUS/backend/api/tickets/update-full.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert("Ticket updated successfully.");
            window.location.href = "/projects/PC_STATUS/frontend/pages/tickets.php";
        } else {
            alert(data.message || "Update failed.");
        }
    })
    .catch(() => alert("Error occurred"));
});
</script>

<?php include "../includes/footer.php"; ?>