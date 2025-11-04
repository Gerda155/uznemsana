<?php
$page = "pieteikumi";
require "header.php";
require "../files/database.php";

$results_per_page = 7;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $results_per_page;

$where_clauses = [];
$params = [];
$types = '';

if (!empty($_GET['vards'])) {
    $where_clauses[] = "a.Vards LIKE ?";
    $params[] = "%" . $_GET['vards'] . "%";
    $types .= 's';
}
if (!empty($_GET['uzvards'])) {
    $where_clauses[] = "a.Uzvards LIKE ?";
    $params[] = "%" . $_GET['uzvards'] . "%";
    $types .= 's';
}
if (!empty($_GET['specialitate'])) {
    $where_clauses[] = "sp.Nosaukums LIKE ?";
    $params[] = "%" . $_GET['specialitate'] . "%";
    $types .= 's';
}
if (!empty($_GET['statuss'])) {
    $where_clauses[] = "st.Stat_Nosaukums LIKE ?";
    $params[] = "%" . $_GET['statuss'] . "%";
    $types .= 's';
}

$where_sql = '';
if (!empty($where_clauses)) {
    $where_sql = 'WHERE ' . implode(' AND ', $where_clauses);
}

$count_stmt = $savienojums->prepare("
    SELECT COUNT(*) AS total FROM uznemsana_audziekni a
    JOIN uznemsana_specialitates sp ON a.Specialitate = sp.Specialitates_ID
    JOIN uznemsana_statuss st ON a.Statuss = st.Statuss_ID
    $where_sql
");
if (!empty($params)) $count_stmt->bind_param($types, ...$params);
$count_stmt->execute();
$total = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total / $results_per_page);

$query = "
    SELECT * FROM uznemsana_audziekni a
    JOIN uznemsana_specialitates sp ON a.Specialitate = sp.Specialitates_ID
    JOIN uznemsana_statuss st ON a.Statuss = st.Statuss_ID
    $where_sql
    ORDER BY Reg_Datums DESC
    LIMIT ? OFFSET ?
";

$piet_stmt = $savienojums->prepare($query);
$all_params = array_merge($params, [$results_per_page, $offset]);
$all_types = $types . 'ii';
$piet_stmt->bind_param($all_types, ...$all_params);
$piet_stmt->execute();
$piet = $piet_stmt->get_result();
?>

<section class="admin">
    <div class="row">
        <div class="info">
            <div class="head-info head-color">Pieteikumu pārvaldība</div>

            <form method="get" class="filter-form">
                <div class="paga">
                    <input type="text" name="vards" placeholder="Vārds" value="<?= htmlspecialchars($_GET['vards'] ?? '') ?>">
                    <input type="text" name="uzvards" placeholder="Uzvārds" value="<?= htmlspecialchars($_GET['uzvards'] ?? '') ?>">
                </div>
                <div class="paga">
                    <input type="text" name="specialitate" placeholder="Specialitāte" value="<?= htmlspecialchars($_GET['specialitate'] ?? '') ?>">
                    <input type="text" name="statuss" placeholder="Statuss" value="<?= htmlspecialchars($_GET['statuss'] ?? '') ?>">
                </div>
                <button type="submit" class="btn">Meklēt</button>
                <a href="pieteikumi.php" >Notīrīt</a>
            </form>

            <table class="adminTabula" id="MyTable">
                <tr>
                    <th>Vārds</th>
                    <th>Uzvārds</th>
                    <th>Specialitāte</th>
                    <th>Skola</th>
                    <th>Vid. atzīme</th>
                    <th>Statuss</th>
                    <th>Komentāri</th>
                    <th>Izveidots</th>
                    <th></th>
                </tr>

                <?php while ($pieteikums = $piet->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($pieteikums['Vards']) ?></td>
                        <td><?= htmlspecialchars($pieteikums['Uzvards']) ?></td>
                        <td><?= htmlspecialchars($pieteikums['Nosaukums']) ?></td>
                        <td><?= htmlspecialchars($pieteikums['Izglitiba']) ?></td>
                        <td><?= htmlspecialchars($pieteikums['Vid_Vertejums']) ?></td>
                        <td><?= htmlspecialchars($pieteikums['Stat_Nosaukums']) ?></td>
                        <td><?= empty($pieteikums['Komentars']) ? "<i class='fas fa-times'></i>" : "<i class='fas fa-check'></i>" ?></td>
                        <td><?= date("d.m.Y. H:i", strtotime($pieteikums['Reg_Datums'])) ?></td>
                        <td>
                            <a href="pieteikums.php?id=<?= $pieteikums['Audzeknis_ID'] ?>" name="apskatit" class="btn btn-sm">
                                <i class="fa-solid fa-angle-right"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>

            <div class="pagination">
                <?php
                $base_url = strtok($_SERVER["REQUEST_URI"], '?');
                $query_params = $_GET;

                if ($current_page > 1) {
                    $query_params['page'] = $current_page - 1;
                    echo '<a href="' . $base_url . '?' . http_build_query($query_params) . '">&laquo;</a>';
                }

                for ($i = 1; $i <= $total_pages; $i++) {
                    $query_params['page'] = $i;
                    $active = ($i == $current_page) ? 'class="active"' : '';
                    echo '<a href="' . $base_url . '?' . http_build_query($query_params) . "\" $active>$i</a>";
                }

                if ($current_page < $total_pages) {
                    $query_params['page'] = $current_page + 1;
                    echo '<a href="' . $base_url . '?' . http_build_query($query_params) . '">&raquo;</a>';
                }
                ?>
            </div>
        </div>
    </div>
</section>

<?php
require "footer.php";
?>