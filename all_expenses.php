<?php
    $all_expenses = [];
    if (file_exists('expenses.txt')) {
        $file = fopen('expenses.txt', 'r');
        if ($file) {
            fgets($file); // Skip header line
            while(($line = fgets($file)) !== false) {
                $parts = explode(', ', trim($line));
                if (count($parts) == 3) {
                    $expense = [
                        'date' => $parts[0],
                        'item' => $parts[1],
                        'amount' => $parts[2]
                    ];
                    array_push($all_expenses, $expense);
                }
            }
        }
    }

    function totalExpense(array $expenses): float {
        $total = 0;
        foreach ($expenses as $expense) {
            $total += (float)$expense['amount'];
        }

        return $total;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>All Expenses</title> 
    <h2>Total Expense: <?php echo totalExpense($all_expenses); ?></h2>
</head>
<body>
    <h2>All Expenses</h2>
    <table border = '1'>
        <tr>
            <th>Date</th>
            <th>Item</th>
            <th>Amount Spent</th>
        </tr>
        <?php foreach($all_expenses as $expense): ?>
        <tr>
            <td><?php echo ($expense['date']); ?></td>
            <td><?php echo ($expense['item']); ?></td>
            <td><?php echo ($expense['amount']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
