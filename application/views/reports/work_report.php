<style>
    body {
        font-family: Arial, sans-serif;
        color: #333;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
    }
    th, td {
        border: 1px solid #cccccc;
        padding: 8px;
        font-size: 12px;
    }
    th {
        background-color: #f2f2f2;
        font-weight: bold;
        text-align: left;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    h1 {
        color: #2c3e50;
        font-size: 24px;
        text-align: center;
        margin-bottom: 5px;
    }
    h2 {
        color: #7f8c8d;
        font-size: 16px;
        text-align: center;
        margin-top: 0;
        margin-bottom: 20px;
    }
    .footer {
        margin-top: 20px;
        text-align: center;
        font-size: 12px;
        color: #7f8c8d;
    }
</style>

<h1>Company Employee Work Report</h1>
<h2>Generated on <?php echo date('Y-m-d H:i:s'); ?></h2>

<table>
    <thead>
        <tr>
            <th width="25%">Employee</th>
            <th width="20%">Start Time</th>
            <th width="20%">End Time</th>
            <th width="20%">Duration</th>
            <th width="15%">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($sessions)): ?>
            <?php foreach ($sessions as $session): ?>
            <tr>
                <td><?php echo htmlspecialchars($session->full_name ?? 'N/A'); ?></td>
                <td>
                    <?php echo isset($session->start_time) ? date('Y-m-d H:i:s', strtotime($session->start_time)) : 'N/A'; ?>
                </td>
                <td>
                    <?php echo isset($session->end_time) ? date('Y-m-d H:i:s', strtotime($session->end_time)) : 'N/A'; ?>
                </td>
                <td>
                    <?php 
                    if (isset($session->start_time) && isset($session->end_time)) {
                        $start = new DateTime($session->start_time);
                        $end = new DateTime($session->end_time);
                        $interval = $start->diff($end);
                        echo $interval->format('%h hours, %i minutes');
                    } else {
                        echo 'N/A';
                    }
                    ?>
                </td>
                <td><?php echo ucfirst(htmlspecialchars($session->status)); ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" style="text-align: center;">No work sessions found</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<div class="footer">
    <p>© <?php echo date('Y'); ?> Company Dashboard. All rights reserved.</p>
</div> 