<?php

$stmt = $conn->query("
SELECT
    p.id,
    p.first_name,
    p.last_name,
    p.gender,
    p.birth_date,
    p.weight,
    p.blood_type,
    p.diagnosis,
    p.status,
    i.incubator_name
FROM patients p
LEFT JOIN incubators i
ON p.incubator_id = i.id
ORDER BY p.id ASC
");

$patients = $stmt->fetchAll();

?>

<div class="page-header">

    <h1>Patients</h1>

    <p>Neonatal patients management</p>

</div>

<div class="table-container">

<table class="patients-table">

<thead>

<tr>

<th>ID</th>
<th>Name</th>
<th>Gender</th>
<th>Birth Date</th>
<th>Weight</th>
<th>Blood</th>
<th>Diagnosis</th>
<th>Incubator</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php foreach($patients as $patient): ?>

<tr>

<td><?= $patient['id']; ?></td>

<td>
<?= $patient['first_name']; ?>
<?= $patient['last_name']; ?>
</td>

<td><?= $patient['gender']; ?></td>

<td><?= $patient['birth_date']; ?></td>

<td><?= $patient['weight']; ?> kg</td>

<td><?= $patient['blood_type']; ?></td>

<td><?= $patient['diagnosis']; ?></td>

<td><?= $patient['incubator_name']; ?></td>

<td><?= $patient['status']; ?></td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>