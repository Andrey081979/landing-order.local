<?php 

    $request = xss($_REQUEST);

    if (isset($request["order"])) {
        $data = array();
        $data["phone"] = $request["phone"];
        $data["date_order"] = time();
        $data["camp_id"] = (isset($_SESSION["camp_id"]) && $_SESSION["camp_id"])? $_SESSION["camp_id"] : null;
        $data["split"] = (isset($_SESSION["split"]) && $_SESSION["split"])? $_SESSION["split"] : null;
        if (addOrder($data)) redirect("/order.php");
        else $message = "Произошла ошибка при отправке формы! Повторите попытку или обратитесь к администрации.";
    }
    elseif (isset($request["auth"])) {
        if (login($request["login"], $request["password"])) redirect("/admin");
        else $message = "Неверные имя пользователя и/или пароль!";
    }
    elseif (isset($request["logout"])) {
        logout();
        redirect("/admin");
    }

?>