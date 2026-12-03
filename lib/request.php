<?php 

    $request = xss($_REQUEST);

    if (isset($request["message"])) $message = $request["message"];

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
    
    if (isAdmin()) {
        if (isset($request["logout"])) {
            logout();
            redirect("/admin");
        }
        elseif (isset($request["add"])) {
            $date = array();
            $data["price"] = ($request["price"])? $request["price"] : null;
            $data["phone"] = $request["phone"];
            $data["date_order"] = time();
            if (isset($request["confirm"])) $data["date_confirm"] = time();
            if (isset($request["pay"])) $data["date_pay"] = time();
            if (isset($request["cancel"])) $data["date_cancel"] = time();
            if ($data["phone"]) {
                if (addOrder($data)) { 
                    $message = "Заказ успешно добавлен!";
                    redirect("/admin/orders.php?message=".urlencode($message));
                }
                else $message = "Ошибка при добавлении заказа!";
            }
            else $message = "Вы не указали телефон!";
        }
    }

    

?>