<?php
    $first_name = "Noel";
    $age = "21"; 
    $favorite_color = "rice bunnies";
    
    $a = 6;
    $b = 7;
    $sum = $a + $b;
    $difference = $a - $b;
    $product = $a * $b;
    $quotient = $a / $b;

    $length = 6;
    $width = 7;
    $area = $length * $width;
    $perimeter = 2 * ($length + $width);

    $celsius = 67;
    $fahrenheit = ($celsius * 9/5) + 32;

    // Swapping a and b
    $temp = $a;
    $a = $b;
    $b = $temp;

    $basic_salary = 150000;
    $allowance = 20000;
    $deduction = 5000;
    $net_salary = $basic_salary + $allowance - $deduction;

    $height = 167/100;
    $weight = 70;
    $BMI = $weight / ($height ** 2);

    $first_sentence = "This is the first sentence.";
    $char_count = strlen($first_sentence);
    $word_count = str_word_count($first_sentence);
    $upper_case = strtoupper($first_sentence);
    $lower_case = strtolower($first_sentence);

    $balance = 1000000;
    $deposit = 100000;
    $withdraw = 50000;
    $balance += $deposit;

    $math = 75;
    $english = 75;
    $science = 75;
    $average = ($math + $english + $science) / 3;

    $PHP_money = 100;
    $USD_money = $PHP_money * 0.017;
    $EUR_money = $PHP_money * 0.015;
    $JPY_money = $PHP_money * 2.59;

    $distance = 6;
    $fuel_consumption = 7;
    $fuel_price = 67;
    $travel_cost = ($distance/$fuel_consumption) * $fuel_price;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="styles.css"> -->
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
            color: #333;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }
        .grid-item {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .item-info {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            padding: 20px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .item-info:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h3 {
            margin-top: 0;
            color: #2c3e50;
        }
        p {
            margin: 5px 0;
            line-height: 1.5;
        }
    </style>
    <title>BioData</title>
</head>
<body>
<div id="hero-page">
    <div class="container">
        <div class="grid-item">

            <div class="item-info">
                <h3>1. Introduce Yourself</h3>
                <p><?php echo "Hi, I'm " . $first_name . ". I am " . $age . " years old, and my favorite color is " . $favorite_color . "."; ?></p>
            </div>

            <div class="item-info">
                <h3>2. Simple Math</h3>
                <p><?php echo "Sum = " . number_format($sum, 2); ?></p>
                <p><?php echo "Difference = " . number_format($difference, 2); ?></p>
                <p><?php echo "Product = " . number_format($product, 2); ?></p>
                <p><?php echo "Quotient = " . number_format($quotient, 2); ?></p>
            </div>

            <div class="item-info">
                <h3>3. Area and Perimeter of a Rectangle</h3>
                <p><?php echo "Area = " . $area; ?></p>
                <p><?php echo "Perimeter = " . $perimeter; ?></p>
            </div>

            <div class="item-info">
                <h3>4. Temperature Converter</h3>
                <p><?php echo $celsius . "°C is equal to " . $fahrenheit . "°F"; ?></p>
            </div>

            <div class="item-info">
                <h3>5. Swapping Variables</h3>
                <h5><?php echo "unswapped"?></h5>
                <p><?php echo "a = 6"?></p>
                <p><?php echo "b = 7"?></p>
                <h5><?php echo "swapped"?></h5>
                <p><?php echo "a = $a"; ?></p>
                <p><?php echo "b = $b"; ?></p>
            </div>

            <div class="item-info">
                <h3>6. Salary Calculator</h3>
                <p><?php echo "Basic Salary: ₱" . number_format($basic_salary); ?></p>
                <p><?php echo "Allowance: ₱" . number_format($allowance); ?></p>
                <p><?php echo "Deduction: ₱" . number_format($deduction); ?></p>
                <p><?php echo "Net Salary: ₱" . number_format($net_salary); ?></p>
            </div>

            <div class="item-info">
                <h3>7. BMI Calculator</h3>
                <p><?php echo "Height: 167cm"?></p>
                <p><?php echo "Weight: 70kg"?></p>
                <p><?php echo "BMI: " . number_format($BMI, 2); ?></p>
            </div>

            <div class="item-info">
                <h3>8. String Manipulation</h3>
                <p><?php echo "Sentence: $first_sentence"; ?></p>
                <p><?php echo "Character Count: $char_count"; ?></p>
                <p><?php echo "Word Count: $word_count"; ?></p>
                <p><?php echo "Uppercase: $upper_case"; ?></p>
                <p><?php echo "Lowercase: $lower_case"; ?></p>
            </div>

            <div class="item-info">
                <h3>9. Bank Account Simulation</h3>
                <p><?php
                    if ($balance >= $withdraw) {
                        $balance -= $withdraw;
                        echo "Withdrawal successful.<br>";
                    } else {
                        echo "Insufficient funds to withdraw.<br>";
                    }
                    echo "Current Balance: ₱" . number_format($balance);
                ?></p>
            </div>

            <div class="item-info">
                <h3>10. Simple Grading System</h3>
                <p><?php echo "Math: $math"; ?></p>
                <p><?php echo "English: $english"; ?></p>
                <p><?php echo "Science: $science"; ?></p>
                <p><?php echo "Average: " . number_format($average, 2); ?></p>
                <p>
                    <?php
                        if ($average >= 90) {
                            echo "You on top gng!!";
                        } else if ($average >= 80) {
                            echo "You on the middle fam!";
                        } else {
                            echo "lmfao gng u gotta man up";
                        }
                    ?>
                </p>
            </div>

            <div class="item-info">
                <h3>11. Currency Converter</h3>
                <p><?php echo "Your Money: ₱" . number_format($PHP_money, 2); ?></p>
                <p><?php echo "PHP to USD: $" . number_format($USD_money, 2); ?></p>
                <p><?php echo "PHP to EUR: €" . number_format($EUR_money, 2); ?></p>
                <p><?php echo "PHP to JPY: ¥" . number_format($JPY_money, 2); ?></p>
            </div>

            <div class="item-info">
                <h3>12. Travel Cost Estimator</h3>
                <p><?php echo "Estimated travel cost: ₱" . number_format($travel_cost, 2); ?></p>
            </div>

        </div>
    </div>
</div>
</body>
</html>
