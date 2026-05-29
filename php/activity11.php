<?php
// ============================================================
//  Activity 11 — MySQL Database Integration
//  CRUD on the "Customer" table
// ============================================================
session_start();
$pageTitle  = 'Activity 11 — MySQL Integration';
$activePage = 'act11';
$rootPath   = '../';

require_once '../config.php';

$flash = '';

// ── DELETE ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id   = (int) $_POST['id'];
    $stmt = $conn->prepare("DELETE FROM Customer WHERE CustomerID = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();

    // Re-sequence CustomerIDs so numbering stays 1, 2, 3 … with no gaps
    $conn->query("SET @row = 0");
    $conn->query("UPDATE Customer SET CustomerID = (@row := @row + 1) ORDER BY CustomerID ASC");
    $conn->query("ALTER TABLE Customer AUTO_INCREMENT = 1"); // MySQL raises it to MAX+1 automatically

    $flash = ['type' => 'danger', 'msg' => 'Customer record deleted and IDs re-sequenced.'];
}

// ── ADD ─────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $name    = trim($conn->real_escape_string($_POST['CustomerName']));
    $email   = trim($conn->real_escape_string($_POST['Email']));
    $phone   = trim($conn->real_escape_string($_POST['Phone']));
    $address = trim($conn->real_escape_string($_POST['Address']));

    if ($name && $email && $phone && $address) {
        $stmt = $conn->prepare(
            "INSERT INTO Customer (CustomerName, Email, Phone, Address) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param('ssss', $name, $email, $phone, $address);
        if ($stmt->execute()) {
            $flash = ['type' => 'success', 'msg' => "Customer <strong>$name</strong> added successfully!"];
        } else {
            $flash = ['type' => 'danger',  'msg' => 'Error: ' . $conn->error];
        }
        $stmt->close();
    } else {
        $flash = ['type' => 'warning', 'msg' => 'Please fill in all fields.'];
    }
}

// ── EDIT / UPDATE ────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit') {
    $id      = (int) $_POST['id'];
    $name    = trim($conn->real_escape_string($_POST['CustomerName']));
    $email   = trim($conn->real_escape_string($_POST['Email']));
    $phone   = trim($conn->real_escape_string($_POST['Phone']));
    $address = trim($conn->real_escape_string($_POST['Address']));

    if ($name && $email && $phone && $address) {
        $stmt = $conn->prepare(
            "UPDATE Customer SET CustomerName=?, Email=?, Phone=?, Address=? WHERE CustomerID=?"
        );
        $stmt->bind_param('ssssi', $name, $email, $phone, $address, $id);
        if ($stmt->execute()) {
            $flash = ['type' => 'success', 'msg' => 'Record updated successfully!'];
        } else {
            $flash = ['type' => 'danger',  'msg' => 'Update error: ' . $conn->error];
        }
        $stmt->close();
    } else {
        $flash = ['type' => 'warning', 'msg' => 'Please fill in all fields.'];
    }
}

// ── Fetch record for editing ──────────────────────────────────
$editRecord = null;
if (isset($_GET['edit_id'])) {
    $eid = (int) $_GET['edit_id'];
    $res = $conn->query("SELECT * FROM Customer WHERE CustomerID = $eid");
    $editRecord = $res ? $res->fetch_assoc() : null;
}

// ── Fetch all customers ───────────────────────────────────────
$result    = $conn->query("SELECT * FROM Customer ORDER BY CustomerID ASC");
$customers = [];
if ($result) {
    while ($row = $result->fetch_assoc()) $customers[] = $row;
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<style>
/* ── Customer Records Card ───────────────────────────── */
.ct-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: .75rem;
  margin-bottom: 1.25rem;
  padding-bottom: .75rem;
  border-bottom: 1px solid rgba(255,255,255,.11);
}
.ct-title {
  font-family: 'Poppins', system-ui, sans-serif;
  font-size: .95rem;
  font-weight: 700;
  color: #fff;
}
.ct-search-group {
  display: flex;
  align-items: center;
  gap: .65rem;
}
/* Search input wrapper */
.search-bar-inner {
  position: relative;
  display: flex;
  align-items: center;
}
.search-bar-icon {
  position: absolute;
  left: .65rem;
  top: 50%;
  transform: translateY(-50%);
  width: 14px;
  height: 14px;
  color: rgba(255,255,255,.32);
  pointer-events: none;
  flex-shrink: 0;
}
.search-bar-input {
  width: 215px;
  padding: .42rem 1.9rem .42rem 2.1rem;
  border: 1.5px solid rgba(255,255,255,.11);
  border-radius: 6px;
  font-size: .82rem;
  background: rgba(0,0,0,.35);
  color: #fff;
  outline: none;
  font-family: 'Inter', system-ui, sans-serif;
  transition: border-color .2s ease, box-shadow .2s ease, width .25s ease;
}
.search-bar-input::placeholder { color: rgba(255,255,255,.28); }
.search-bar-input:focus {
  border-color: #38bdf8;
  box-shadow: 0 0 0 3px rgba(56,189,248,.12);
  width: 265px;
}
.search-bar-clear {
  position: absolute;
  right: .4rem;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  color: rgba(255,255,255,.38);
  font-size: .85rem;
  cursor: pointer;
  padding: .15rem .32rem;
  line-height: 1;
  border-radius: 4px;
  opacity: 0;
  pointer-events: none;
  transition: color .15s, opacity .15s;
}
.search-bar-clear:hover { color: #fff; }
/* Live record counter badge */
.search-badge {
  font-size: .72rem;
  font-weight: 600;
  color: rgba(255,255,255,.38);
  white-space: nowrap;
  font-family: 'Inter', system-ui, sans-serif;
  transition: color .2s ease;
}
.search-badge.active { color: #38bdf8; }

/* ── Table column proportions ────────────────────────── */
#customerTable th:nth-child(1),
#customerTable td:nth-child(1) { width: 88px; text-align: center; }
#customerTable th:nth-child(3),
#customerTable td:nth-child(3) { min-width: 175px; }
#customerTable th:nth-child(4),
#customerTable td:nth-child(4) { width: 130px; white-space: nowrap; }
#customerTable th:nth-child(6),
#customerTable td:nth-child(6) { width: 150px; text-align: center; }
#customerTable td:nth-child(6) .flex {
  justify-content: center;
  align-items: center;
}
/* Remove the form block from the flex flow so Edit & Delete sit on the same baseline */
#customerTable td:nth-child(6) form {
  display: contents;
}
</style>

<div class="page-wrapper">

  <div class="page-header">
    <span class="badge-tag">Activity 11 · PHP + MySQL</span>
    <h1>MySQL Database Integration</h1>
    <p>Live CRUD — view, add, edit, and delete <strong>Customer</strong> records from the MySQL database in real time.</p>
  </div>

  <?php if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?>"><?= $flash['msg'] ?></div>
  <?php endif; ?>

  <!-- ── ADD / EDIT FORM ────────────────────────────────── -->
  <div class="card">
    <div class="card-title">
      <?= $editRecord ? 'Edit Customer Record' : 'Add New Customer' ?>
    </div>

    <form method="POST" action="">
      <input type="hidden" name="action" value="<?= $editRecord ? 'edit' : 'add' ?>">
      <?php if ($editRecord): ?>
        <input type="hidden" name="id" value="<?= $editRecord['CustomerID'] ?>">
      <?php endif; ?>

      <div class="form-row">
        <div class="form-group">
          <label for="CustomerName">Customer Name</label>
          <input type="text" id="CustomerName" name="CustomerName" class="form-control" required
                 value="<?= htmlspecialchars($editRecord['CustomerName'] ?? '') ?>"
                 placeholder="e.g. Alice Johnson">
        </div>
        <div class="form-group">
          <label for="Email">Email Address</label>
          <input type="email" id="Email" name="Email" class="form-control" required
                 value="<?= htmlspecialchars($editRecord['Email'] ?? '') ?>"
                 placeholder="e.g. alice@example.com">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="Phone">Phone Number</label>
          <input type="text" id="Phone" name="Phone" class="form-control" required
                 value="<?= htmlspecialchars($editRecord['Phone'] ?? '') ?>"
                 placeholder="e.g. 09171234567">
        </div>
        <div class="form-group">
          <label for="Address">Address</label>
          <input type="text" id="Address" name="Address" class="form-control" required
                 value="<?= htmlspecialchars($editRecord['Address'] ?? '') ?>"
                 placeholder="e.g. 123 Maple Street">
        </div>
      </div>

      <div class="flex gap-1">
        <button type="submit" class="btn btn-<?= $editRecord ? 'warning' : 'success' ?>">
          <?= $editRecord ? 'Update Record' : 'Add Customer' ?>
        </button>
        <?php if ($editRecord): ?>
          <a href="activity11.php" class="btn btn-outline">Cancel</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- ── CUSTOMER TABLE ────────────────────────────────── -->
  <div class="card">
    <!-- ── Title + Inline Search ─────────────────────────── -->
    <div class="ct-header">
      <span class="ct-title">Customer Records</span>
      <div class="ct-search-group">
        <div class="search-bar-inner">
          <svg class="search-bar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
               fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
          <input type="text" id="customerSearch" class="search-bar-input"
                 placeholder="Search…" autocomplete="off">
          <button type="button" id="searchClear" class="search-bar-clear" title="Clear">&#x2715;</button>
        </div>
        <span id="searchCount" class="search-badge">
          <?= count($customers) ?> record<?= count($customers) !== 1 ? 's' : '' ?>
        </span>
      </div>
    </div>

    <div class="table-wrap">
      <table class="data-table" id="customerTable">
        <thead>
          <tr>
            <th>CustomerID</th>
            <th>CustomerName</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($customers)): ?>
          <tr>
            <td colspan="6" class="text-center" style="color:rgba(255,255,255,.5); padding:2rem;">
              No records found. Add a customer above.
            </td>
          </tr>
          <?php else: ?>
          <?php foreach ($customers as $c): ?>
          <tr class="customer-row">
            <td><?= $c['CustomerID'] ?></td>
            <td><strong><?= htmlspecialchars($c['CustomerName']) ?></strong></td>
            <td><?= htmlspecialchars($c['Email']) ?></td>
            <td><?= htmlspecialchars($c['Phone']) ?></td>
            <td><?= htmlspecialchars($c['Address']) ?></td>
            <td>
              <div class="flex gap-1">
                <a href="?edit_id=<?= $c['CustomerID'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <form method="POST"
                      onsubmit="return confirm('Delete <?= htmlspecialchars($c['CustomerName']) ?>?');">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= $c['CustomerID'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <tr id="noSearchResults" style="display:none;">
            <td colspan="6" class="text-center" style="color:rgba(255,255,255,.5); padding:2rem;">
              No customers match your search.
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Show the raw SQL for presentation purposes -->
    <details style="margin-top:1.5rem;">
      <summary style="cursor:pointer; font-size:.82rem; color:rgba(255,255,255,.45); padding:.5rem 0; letter-spacing:.2px;">
        View SQL used for this activity
      </summary>
      <pre style="background:#0f172a; color:#e2e8f0; padding:1.25rem; border-radius:6px; font-size:.8rem; margin-top:.75rem; overflow-x:auto;">INSERT INTO Customer (CustomerID, CustomerName, Email, Phone, Address)
VALUES
(1, 'Alice Johnson', 'alice.johnson@example.com', '09171234567', '123 Maple Street'),
(2, 'Brian Cruz',    'brian.cruz@example.com',    '09987654321', '456 Oak Avenue'),
(3, 'Sakura Tanaka', 'sakura.tanaka@example.com', '09175551234', '789 Cherry Lane');</pre>
    </details>
  </div>

  <div class="flex gap-1 flex-wrap mt-2">
    <a href="../css-activities/activity10.php" class="btn btn-primary">← Previous</a>
    <a href="../portfolio.php" class="btn btn-outline">Home</a>
    <a href="../members.php" class="btn btn-danger">Next: Members Only →</a>
  </div>

</div>

<script>
(function () {
  var input = document.getElementById('customerSearch');
  var clear = document.getElementById('searchClear');
  var badge = document.getElementById('searchCount');
  var noRes = document.getElementById('noSearchResults');
  var rows  = document.querySelectorAll('#customerTable .customer-row');
  var total = rows.length;

  if (!input || !total) return;

  function doSearch() {
    var q       = input.value.trim().toLowerCase();
    var visible = 0;

    rows.forEach(function (row) {
      var match = !q || row.textContent.toLowerCase().indexOf(q) !== -1;
      row.style.display = match ? '' : 'none';
      if (match) visible++;
    });

    // Clear button
    clear.style.opacity       = q ? '1' : '0';
    clear.style.pointerEvents = q ? 'auto' : 'none';

    // Badge: shows "X of Y" when searching, "N records" at rest
    if (q) {
      badge.textContent = visible + ' of ' + total;
      badge.classList.add('active');
    } else {
      badge.textContent = total + ' record' + (total === 1 ? '' : 's');
      badge.classList.remove('active');
    }

    // No-match message row
    if (noRes) noRes.style.display = (visible === 0 && q) ? '' : 'none';
  }

  input.addEventListener('input', doSearch);

  clear.addEventListener('click', function () {
    input.value = '';
    doSearch();
    input.focus();
  });

  // "/" to focus, Escape to clear
  document.addEventListener('keydown', function (e) {
    if (e.key === '/' && document.activeElement !== input) {
      e.preventDefault();
      input.focus();
      input.select();
    }
    if (e.key === 'Escape' && document.activeElement === input) {
      input.value = '';
      doSearch();
      input.blur();
    }
  });
})();
</script>

<?php
$conn->close();
include '../includes/footer.php';
?>
