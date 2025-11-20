
<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $date = $_POST['date'];
        $item = $_POST['item'];
        $amount = $_POST['amount'];
        $added_expense = ['date' => $date, 'item' => $item, 'amount' => $amount];
        // print_r($added_expense);

        if (!file_exists('expenses.txt')) {
            $file = fopen('expenses.txt', 'w');
            if ($file){
                fwrite($file, "Date, Item, Amount Spent". PHP_EOL);
            }
            fclose($file);
        }

        if (file_exists('expenses.txt')) {
            $file = fopen('expenses.txt', 'a');
            if ($file) {
                $row_value = implode(', ', array_values($added_expense));
                fwrite($file, $row_value . PHP_EOL);
            }
            fclose($file);
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Expense Entry Form</title>
</head>
<body>
    <h2>Expense Entry</h2>
    <form method="post">
        <!-- Date -->
        <label for="date">Date:</label><br />
        <input type="date" id="date" name="date" required />
        <br /><br />

        <!-- Item Name -->
        <label for="item">Item Name:</label><br />
        <input type="text" id="item" name="item" required />
        <br /><br />

        <!-- Amount Spent -->
        <label for="amount">Amount Spent:</label><br />
        <input type="number" id="amount" name="amount" min="0" step="0.01" required />
        <br /><br />

        <button type="submit">Add Expense</button>
    </form>
</body>
</html>
