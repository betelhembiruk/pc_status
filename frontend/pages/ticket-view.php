<?php
session_start();
include "../includes/header.php";
include "../includes/sidebar.php";

require_once $_SERVER['DOCUMENT_ROOT'] . "/projects/PC_STATUS/config/db.php";

/* ================= USER CHECK ================= */
$user = $_SESSION['user'] ?? null;

if (!$user) {
    header("Location: /projects/PC_STATUS/frontend/login.php");
    exit;
}

$role = $user['role'];
$userId = $user['id'];

$id = $_GET['id'] ?? 0;

/* ================= GET TICKET ================= */
$stmt = $conn->prepare("SELECT * FROM tickets WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$ticket = $stmt->get_result()->fetch_assoc();

if (!$ticket) {
    echo "Ticket not found";
    exit;
}

/* ================= SECURITY ================= */
if ($role === "user" && $ticket['assigned_to'] != $userId) {
    echo "You are not allowed to access this ticket.";
    exit;
}
?>

<div style="margin-left:220px; padding:20px; background:#f3f4f6; min-height:100vh;">
    <h2 style="color:#95298e;">Ticket View / Edit</h2>

    <form id="ticketForm" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $ticket['id'] ?>">

        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(320px,1fr)); gap:20px;">

            <!-- BASIC INFORMATION -->
            <div style="background:white;padding:20px;border-radius:10px;">
                <h3>Basic Information</h3>

                <input name="serialNumber" placeholder="Serial Number"
                    value="<?= htmlspecialchars($ticket['serialNumber'] ?? '') ?>"
                    style="width:100%;padding:8px;margin-bottom:10px;">

                <input name="tagNumber" placeholder="Tag Number"
                    value="<?= htmlspecialchars($ticket['tagNumber'] ?? '') ?>"
                    style="width:100%;padding:8px;margin-bottom:10px;">

                <input name="pcModel" placeholder="PC Model"
                    value="<?= htmlspecialchars($ticket['pcModel'] ?? '') ?>"
                    style="width:100%;padding:8px;margin-bottom:10px;">

                <input name="branch" placeholder="Branch"
                    value="<?= htmlspecialchars($ticket['branch'] ?? '') ?>"
                    style="width:100%;padding:8px;margin-bottom:10px;">

                <input name="problem" placeholder="Problem"
                    value="<?= htmlspecialchars($ticket['issue'] ?? '') ?>"
                    style="width:100%;padding:8px;margin-bottom:10px;">

                <input name="phone" placeholder="Phone"
                    value="<?= htmlspecialchars($ticket['phone'] ?? '') ?>"
                    style="width:100%;padding:8px;margin-bottom:10px;">

                <input name="broughtBy" placeholder="Brought By"
                    value="<?= htmlspecialchars($ticket['broughtBy'] ?? '') ?>"
                    style="width:100%;padding:8px;">
            </div>

            <!-- RETURN DETAILS -->
            <div style="background:white;padding:20px;border-radius:10px;">
                <h3>Return Details</h3>

                <label>Status</label>
                <select name="status" style="width:100%;padding:8px;margin-bottom:10px;">
                    <option value="Pending" <?= ($ticket['status'] ?? '') === "Pending" ? "selected" : "" ?>>Pending</option>
                    <option value="Active" <?= ($ticket['status'] ?? '') === "Active" ? "selected" : "" ?>>Active</option>
                    <option value="Closed" <?= ($ticket['status'] ?? '') === "Closed" ? "selected" : "" ?>>Closed</option>
                </select>

                <label>Returned By</label>
                <select name="returnedByType" style="width:100%;padding:8px;margin-bottom:10px;">
                    <option value="">Select Returned By</option>
                    <option value="Car" <?= ($ticket['returnedByType'] ?? '') === "Car" ? "selected" : "" ?>>Car</option>
                    <option value="IT Department" <?= ($ticket['returnedByType'] ?? '') === "IT Department" ? "selected" : "" ?>>IT Department</option>
                    <option value="Branch" <?= ($ticket['returnedByType'] ?? '') === "Branch" ? "selected" : "" ?>>Branch</option>
                </select>

                <input name="returnedByName"
                    placeholder="Person Name"
                    value="<?= htmlspecialchars($ticket['returnedByName'] ?? '') ?>"
                    style="width:100%;padding:8px;margin-bottom:10px;">

                <input name="returnedByPhone"
                    placeholder="Phone Number"
                    value="<?= htmlspecialchars($ticket['returnedByPhone'] ?? '') ?>"
                    style="width:100%;padding:8px;margin-bottom:10px;">

                <label>Signed Return Document</label>
                <input type="file"
                    name="signed_document"
                    accept=".pdf,.jpg,.jpeg,.png"
                    style="width:100%;padding:8px;margin-bottom:10px;">

                <?php if (!empty($ticket['signed_document'])): ?>
                    <a href="/projects/PC_STATUS/<?= htmlspecialchars($ticket['signed_document']) ?>"
                       target="_blank"
                       style="color:#2563eb;font-weight:bold;text-decoration:none;">
                        View Current Signed Document
                    </a>
                <?php else: ?>
                    <span style="color:gray;">No document uploaded.</span>
                <?php endif; ?>
            </div>

            <!-- MAINTENANCE -->
            <!-- MAINTENANCE -->
<div style="background:white;padding:15px;border-radius:10px;">
    <h3>Maintenance</h3>

    <label><strong>Maintenance Status</strong></label><br><br>

    <select name="maintenanceStatus" style="width:100%;padding:8px;">
        <option value="">-- Select Maintenance Status --</option>

        <option value="Under Maintenance"
            <?= ($ticket['maintenanceStatus'] ?? '') === 'Under Maintenance' ? 'selected' : '' ?>>
            Under Maintenance
        </option>

        <option value="Maintained"
            <?= ($ticket['maintenanceStatus'] ?? '') === 'Maintained' ? 'selected' : '' ?>>
            Maintained
        </option>

        <option value="Not Maintained"
            <?= ($ticket['maintenanceStatus'] ?? '') === 'Not Maintained' ? 'selected' : '' ?>>
            Not Maintained
        </option>
    </select>

    <br><br>

    <label><strong>Description</strong></label><br><br>

    <textarea
        name="maintenanceDescription"
        placeholder="Enter maintenance details, work performed, or reason why maintenance was not done"
        style="width:100%;padding:8px;min-height:120px;"
    ><?= htmlspecialchars($ticket['maintenanceDescription'] ?? '') ?></textarea>
</div>
        </div>

        <br>

        <button type="submit"
            style="background:#95298e;color:white;padding:12px;border:none;border-radius:8px;width:100%;font-weight:bold;cursor:pointer;">
            Save Changes
        </button>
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
    .catch(error => {
        console.error(error);
        alert("An error occurred.");
    });
});
</script>

<?php include "../includes/footer.php"; ?>