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



$userId = $user['id'];



/* --------------------------------------------------------------------------

   FETCH ONLY TICKETS ASSIGNED TO LOGGED-IN USER

-------------------------------------------------------------------------- */

$stmt = $conn->prepare("\n    SELECT *\n    FROM tickets\n    WHERE assigned_to = ?\n    ORDER BY id DESC\n");

$stmt->bind_param("i", $userId);

$stmt->execute();

$result = $stmt->get_result();



$tickets = [];

while ($row = $result->fetch_assoc()) {

    $tickets[] = $row;

}



/* --------------------------------------------------------------------------

   DASHBOARD COUNTS

-------------------------------------------------------------------------- */

$total = count($tickets);



$pending = 0;

$closed = 0;

$overdue = 0;



foreach ($tickets as $ticket) {

    $status = strtolower(trim($ticket['status'] ?? ''));



    if ($status === 'active') {

        $active++;

    }



    if ($status === 'pending') {

        $pending++;

    }



    if ($status === 'closed') {

        $closed++;

    }



    $created = strtotime($ticket['created_at']);

    $days = (time() - $created) / (60 * 60 * 24);



    if ($days > 7 && $status !== 'closed') {

        $overdue++;

    }

}

?>



<style>

body {

    background: #f8fafc;

    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

}



.dashboard-container {

    margin-left: 220px;
margin-top: 40px;
    padding: 30px;

    min-height: 100vh;

}



.dashboard-header {

    margin-bottom: 30px;

}



.dashboard-title {

    font-size: 32px;

    font-weight: 700;

    color: #7c3aed;

    margin: 0;

}



.dashboard-subtitle {

    color: #64748b;

    margin-top: 8px;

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



.stat-card.total { border-color: #6366f1; }



.stat-card.pending { border-color: #f59e0b; }

.stat-card.closed { border-color: #10b981; }

.stat-card.overdue { border-color: #ef4444; }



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



.table-card {

    background: #fff;

    border-radius: 18px;

    box-shadow: 0 8px 25px rgba(15, 23, 42, 0.08);

    overflow: hidden;

}



.table-header {

    padding: 20px 25px;

    border-bottom: 1px solid #e2e8f0;

}



.table-title {

    font-size: 20px;

    font-weight: 700;

    color: #0f172a;

    margin: 0;

}



.table-wrapper {

    overflow-x: auto;

}



.ticket-table {

    width: 100%;

    border-collapse: collapse;

}



.ticket-table th {

    background: #f8fafc;

    padding: 14px 18px;

    text-align: left;

    font-size: 12px;

    font-weight: 700;

    color: #475569;

    text-transform: uppercase;

}



.ticket-table td {

    padding: 16px 18px;

    border-top: 1px solid #f1f5f9;

    color: #334155;

}



.ticket-table tbody tr:hover {

    background: #f8fafc;

}



.overdue-row {

    background: #fef2f2;

}



.status-badge {

    display: inline-block;

    padding: 6px 12px;

    border-radius: 999px;

    font-size: 12px;

    font-weight: 700;

    color: white;

}





.status-pending { background: #f59e0b; }

.status-closed { background: #10b981; }

.status-default { background: #64748b; }



.action-btn {

    display: inline-block;

    padding: 8px 14px;

    background: linear-gradient(135deg, #7c3aed, #a855f7);

    color: white;

    text-decoration: none;

    border-radius: 8px;

    font-size: 13px;

    font-weight: 600;

    transition: 0.3s ease;

}



.action-btn:hover {

    opacity: 0.9;

    transform: translateY(-1px);

}



.empty-state {

    text-align: center;

    padding: 40px;

    color: #64748b;

}



@media (max-width: 768px) {

    .dashboard-container {

        margin-left: 0;

        padding: 20px;

    }



    .dashboard-title {

        font-size: 26px;

    }

}

</style>



<div class="dashboard-container">



    <div class="dashboard-header">


        <p class="dashboard-subtitle">

            Welcome Back, <?= htmlspecialchars($user['full_name'] ?? $user['username'] ?? 'User') ?>.

            Here are the tickets assigned specifically to you.

        </p>

    </div>



    <!-- Summary Cards -->

    <div class="stats-grid">

        <div class="stat-card total">

            <div class="stat-label">Total Assigned</div>

            <div class="stat-value"><?= $total ?></div>

        </div>



    



        <div class="stat-card pending">

            <div class="stat-label">Pending</div>

            <div class="stat-value"><?= $pending ?></div>

        </div>



        <div class="stat-card closed">

            <div class="stat-label">Closed</div>

            <div class="stat-value"><?= $closed ?></div>

        </div>



        <div class="stat-card overdue">

            <div class="stat-label">Overdue</div>

            <div class="stat-value"><?= $overdue ?></div>

        </div>

    </div>



    <!-- Tickets Table -->

    <div class="table-card">

        <div class="table-header">

            <h2 class="table-title">My Assigned Tickets</h2>

        </div>



        <div class="table-wrapper">

            <table class="ticket-table">

                <thead>

                    <tr>

                        <th>Tag Number</th>

                        <th>PC Model</th>

                        <th>Branch</th>

                        <th>Status</th>

                        <th>Created</th>

                        <th>Returned At</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>



                <?php if (count($tickets) > 0): ?>



                    <?php foreach ($tickets as $t): ?>



                        <?php

                        $status = strtolower(trim($t['status'] ?? ''));



                        $created = strtotime($t['created_at']);

                        $days = (time() - $created) / (60 * 60 * 24);

                        $isOverdue = ($days > 7 && $status !== 'closed');



                        if ($status === 'active') {

                            $statusClass = 'status-active';

                        } elseif ($status === 'pending') {

                            $statusClass = 'status-pending';

                        } elseif ($status === 'closed') {

                            $statusClass = 'status-closed';

                        } else {

                            $statusClass = 'status-default';

                        }

                        ?>



                        <tr class="<?= $isOverdue ? 'overdue-row' : '' ?>">

                            <td><?= htmlspecialchars($t['tagNumber'] ?? '') ?></td>

                            <td><?= htmlspecialchars($t['pcModel'] ?? '') ?></td>

                            <td><?= htmlspecialchars($t['branch'] ?? '') ?></td>



                            <td>

                                <span class="status-badge <?= $statusClass ?>">

                                    <?= ucfirst($status ?: 'unknown') ?>

                                </span>

                            </td>



                            <td>

                                <?= !empty($t['created_at'])

                                    ? date('Y-m-d', strtotime($t['created_at']))

                                    : '-' ?>

                            </td>



                            <td>

                                <?= !empty($t['returned_at'])

                                    ? date('Y-m-d', strtotime($t['returned_at']))

                                    : 'Not returned yet' ?>

                            </td>



                            <td>

                                <a

                                    href="/projects/PC_STATUS/frontend/pages/ticket-view.php?id=<?= $t['id'] ?>"

                                    class="action-btn"

                                >

                                    View / Edit

                                </a>

                            </td>

                        </tr>



                    <?php endforeach; ?>



                <?php else: ?>



                    <tr>

                        <td colspan="7">

                            <div class="empty-state">

                                No tickets have been assigned to you yet.

                            </div>

                        </td>

                    </tr>



                <?php endif; ?>



                </tbody>

            </table>

        </div>

    </div>



</div>



<?php include "../includes/footer.php"; ?>