<?php
$result = "";
$task = $_POST['task'] ?? "";
?>

<form method="post">
    <button name="task" value="echo">1. Эхо</button>
    <button name="task" value="sum">2. Сложение</button>
    <button name="task" value="form">3. Анкета</button>
    <button name="task" value="currency">4. Валюта</button>
    <button name="task" value="color">5. Цвет</button>
    <button name="task" value="secret">6. Секрет</button>
</form>

<hr>

<?php
$currentYear = date("Y");

if ($task == "echo") {
    ?>
    <form method="post">
        <input type="hidden" name="task" value="echo">
        <input name="text">
        <button>Отправить</button>
    </form>
    <?php
    if (!empty($_POST['text'])) {
        echo "Вы написали: " . htmlspecialchars($_POST['text']);
    }
}

if ($task == "sum") {
    ?>
    <form method="post">
        <input type="hidden" name="task" value="sum">
        <input type="number" name="a">
        <input type="number" name="b">
        <button>Сложить</button>
    </form>
    <?php
    if (isset($_POST['a'], $_POST['b'])) {
        echo "Сумма равна: " . ($_POST['a'] + $_POST['b']);
    }
}

if ($task == "form") {
    ?>
    <form method="post">
        <input type="hidden" name="task" value="form">

        <input name="name" placeholder="Имя">
        <input name="year" type="number" placeholder="Год">

        <label><input type="radio" name="gender" value="male">М</label>
        <label><input type="radio" name="gender" value="female">Ж</label>

        <button>OK</button>
    </form>
    <?php
    if (!empty($_POST['name'])) {
        $age = $currentYear - $_POST['year'];
        $title = ($_POST['gender'] == "male") ? "Уважаемый" : "Уважаемая";

        echo "$title " . htmlspecialchars($_POST['name']) . "<br>";
        echo "Возраст: $age";
    }
}

if ($task == "currency") {
    $rates = ["USD"=>0.011, "EUR"=>0.010, "CNY"=>0.080];
    ?>
    <form method="post">
        <input type="hidden" name="task" value="currency">

        <input type="number" name="rub">
        <select name="cur">
            <option value="USD">USD</option>
            <option value="EUR">EUR</option>
            <option value="CNY">CNY</option>
        </select>

        <button>OK</button>
    </form>
    <?php
    if (!empty($_POST['rub'])) {
        $r = $_POST['rub'];
        $c = $_POST['cur'];
        echo $r . " руб = " . ($r * $rates[$c]) . " " . $c;
    }
}

if ($task == "color") {
    $color = $_POST['color'] ?? "white";
    ?>
    <form method="post">
        <input type="hidden" name="task" value="color">

        <select name="color">
            <option value="red">Красный</option>
            <option value="green">Зелёный</option>
            <option value="blue">Синий</option>
        </select>

        <button>OK</button>
    </form>

    <style>
        body { background: <?php echo $color; ?>; }
    </style>
    <?php
}

if ($task == "secret") {
    ?>
    <form method="post">
        <input type="hidden" name="task" value="secret">
        <input name="secret">
        <button>OK</button>
    </form>
    <?php

    if (isset($_POST['secret'])) {
        if ($_POST['secret'] == "Админ") {
            echo "Добро пожаловать в систему!";
        } else {
            echo "Доступ запрещен";
        }
    }
}
?>