<?php 

$request = xss($_REQUEST);

if (isset($_POST["order"])) {
    $data = array();
    $data["phone"] = $request["phone"];
    $data["date_order"] = time();
    if (addOrder($data)) redirect("/order.php");
    else $message = "Произошла ошибка при отправке формы! Повторите попытку или обратитесь к администрации.";
}

?>