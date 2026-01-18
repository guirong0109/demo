<!DOCTYPE html>
<html>
<head>
    <title>Employee Report</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Employee Data Report</h2>
        <p>Generated on: <?= date('Y-m-d H:i:s'); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">No</th>
                <th width="25%">Name</th>
                <th width="25%">Department</th>
                <th width="25%">Position</th>
                <th width="15%">Age</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($pdf_peoples as $row): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['name']; ?></td>
                <td><?= $row['department']; ?></td>
                <td><?= $row['position']; ?></td>
                <td><?= $row['age']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>