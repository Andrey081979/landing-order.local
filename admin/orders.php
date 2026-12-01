<?php 
    require_once "../lib/start.php";
    require_once "top.php";
?>

<div id="form_order">
    <h1>Добавить заказ</h1>
    <form name="form_order" action="orders.php" method="post">
        <div>
            <label>Цена:</label> <input type="text" name="price" />
        </div>
        <div>
            <label>Телефон:</label> <input type="text" name="phone" />
        </div>
        <div>
            <label>Подтверждён:</label><input type="checkbox" name="confirm" />
        </div>
        <div>
            <label>Оплачен:</label><input type="checkbox" name="pay" />
        </div>
        <div>
            <label>Аннулирован:</label><input type="checkbox" name="cancel" />
        </div>
        <div>
            <input type="hidden" name="id" value="0" />
            <input type="submit" name="add" value="Добавить" />
        </div>
    </form>
</div>
<h1>Заказы</h1>
<table>
    <tr>
        <td>ID</td>
        <td>Цена</td>
        <td>Телефон</td>
        <td>Дата заказа</td>
        <td>Дата подтверждения</td>
        <td>Дата оплаты</td>
        <td>Дата аннулирования</td>
        <td>Функции</td>
    </tr>
</table>

<?php 
    require_once "footer.php";
?>
