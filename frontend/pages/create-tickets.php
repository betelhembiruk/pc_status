<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>
<?php include "../includes/topbar.php"; ?>

<?php
$branches = [
    "41 Eyesus Branch","Abiy Branch","Addis Ababa Branch","Afincho Ber Branch",
    "Amist Killo Branch","Arada Ghiorgis Branch","Arat Kilo Branch","Bela Branch",
    "Bela Mazoria Branch","Birhanina Selam Branch","Churchill Godana Branch",
    "Dejach Wube Branch","Diaspora Branch","Etege Menen Branch","Ferensay Legasion Branch",
    "Filwuha Branch","Finfine Branch","Gedam Sefer Branch","Genet Tsigie Branch",
    "Gurara Kidane Mihret Branch","IBS","Jan Meda Branch","Kebena Branch","Kidiste Mariam Branch",
    "Lagahar Branch","Mahteme Ghandi Branch","Mehal Ketema","Menbere Patriarch Branch",
    "Meskel Square Branch","Minilik Hospital Branch","Piassa Branch",
    "Semen Mazegaja Branch","Tayitu Bitul Branch","Theodros Square Branch",
    "Tikur Anbessa Branch","Tilahun Abay Branch","Yared Branch", "Arada District Office Condominium Loan
Monitoring and Collection",  "Arada District Office Credit", "Arada District Office Digital Banking Support",
"Arada District Office Facilities Management Support","Arada District Office HR Business Partnering",
"Arada District Office Interest Free Banking Service","Arada District Office Internal Control","Arada District Office Legal Service","Arada District Office Retail Banking",
"Arada District Office Wholesale Banking"



];
?>

<style>
.form-wrapper {
    margin-left: 260px;
    padding: 150px 30px 30px 30px; 
    background: #f3f4f6;
    min-height: 100vh;

    display: flex;
    justify-content: center;
    align-items: flex-start;
}

.form-card {
    width: 600px;
    max-width: 520px;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);

    animation: slideFade 0.6s ease-out;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.form-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 18px 40px rgba(0,0,0,0.15);
}

.row-2 {
    display: flex;
    gap: 10px;
}

.row-2 input {
    flex: 1;
}

.form-input {
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
    transition: 0.2s;
    font-size: 14px;
}

.form-input:focus {
    border-color: #95298e;
    box-shadow: 0 0 0 3px rgba(149, 41, 142, 0.15);
}

.form-btn {
    padding: 12px;
    background: #95298e;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.2s;
}

.form-btn:hover {
    background: #7a1f73;
    transform: scale(1.02);
}

@keyframes slideFade {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 768px) {
    .form-wrapper {
        margin-left: 0;
        padding: 40px 15px;
    }

    .form-card {
        padding: 18px;
        max-width: 100%;
    }

    .row-2 {
        flex-direction: column;
    }
}
</style>

<div class="form-wrapper">
    <div style="display:flex; justify-content:center;">
        <div class="form-card">

            <h2 style="text-align:center; margin-bottom:20px; color:#95298e;">
                Create New Ticket
            </h2>

            <form id="ticketForm" style="display:flex; flex-direction:column; gap:12px;">

                <input class="form-input" type="text" name="serialNumber" placeholder="Serial Number" required>

                <input class="form-input" type="text" name="tagNumber" placeholder="Tag Number">

                <input class="form-input" type="text" name="pcModel" placeholder="Model">

                <select class="form-input" name="hardwareType">
                    <option value="PC">PC</option>
                    <option value="Laptop">Laptop</option>
                    <option value="Printer">Printer</option>
                    <option value="Scanner">Scanner</option>
                    <option value="Other">Other</option>
                </select>

                <select class="form-input" name="branch" required>
                    <option value="">Select Branch</option>
                    <?php foreach ($branches as $branch): ?>
                        <option value="<?= htmlspecialchars($branch) ?>">
                            <?= htmlspecialchars($branch) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input class="form-input" type="text" name="problem" placeholder="Problem Description" required>

                <select class="form-input" name="broughtBy">
                    <option value="">Brought By</option>
                    <option value="IT Department">IT Department</option>
                    <option value="Branch Staff">Branch Staff</option>
                </select>

                <div class="row-2">
                    <input class="form-input" type="text" name="broughtByName" placeholder="Brought By Name">
                    <input class="form-input"
    type="text"
    name="broughtByPhone"
    placeholder="Brought By Phone">
                </div>

                <button type="submit" id="submitBtn" class="form-btn">
                    Create Ticket
                </button>

            </form>

            <p id="msg" style="text-align:center; margin-top:12px; font-weight:600;"></p>

        </div>
    </div>
</div>

<script>
document.getElementById("ticketForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    const btn = document.getElementById("submitBtn");
    const msg = document.getElementById("msg");

    btn.disabled = true;
    btn.textContent = "Creating...";
    msg.textContent = "Submitting...";
    msg.style.color = "black";

    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());

    try {
        const response = await fetch("/projects/PC_STATUS/backend/api/tickets/create.php", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (result.success) {
            msg.style.color = "green";
            msg.textContent = "Ticket created successfully!";
            this.reset();
        } else {
            msg.style.color = "red";
            msg.textContent = result.message || "Failed to create ticket";
        }

    } catch (err) {
        msg.style.color = "red";
        msg.textContent = "Request failed";
    }

    btn.disabled = false;
    btn.textContent = "Create Ticket";
});
</script>

<?php include "../includes/footer.php"; ?>
