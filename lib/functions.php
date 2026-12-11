<?php 

    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    $mysqli->set_charset("utf8");

    //  3

    function addOrder($data) {
        return addRow("lan_orders", $data);
    }

    //  4

    function getCampID ($data) {
        global $mysqli;
        $query = "SELECT * FROM `lang_camps` WHERE ";
        foreach ($data as $key => $value) {
            if ($value == null) $query .= "`$key` IS NULL AND ";
            else $query .= "`$key` = '".$mysqli->real_escape_string($value)."' AND ";
        }
        $query = substr($query, 0, -5);
        return getCell($query);
    }
    
    function addCamp($data) {
        return addRow("lan_camp", $data);
    }

    //  5   4-2 Авторизация администратора

    function isAdmin($login = false, $password = false) {
        if (!$login) $login = isset($_SESSION["login"])? $_SESSION["login"] : false;
        if (!$password) $password = isset($_SESSION["password"])? $_SESSION["password"] : false;
        return mb_strtolower($login) === mb_strtolower(ADM_LOGIN) && $password === ADM_PASSWORD;
    }

    function login($login, $password) {
        // echo $login.'<br />';
        // echo $password.'<br />';
        $password = hashSecret($password);
        if (isAdmin($login, $password)) {
            $_SESSION["login"] = $login;
            $_SESSION["password"] = $password;
            return true;
        }
        return false;
    }

    function hashSecret($str) {
        return md5($str.SECRET);
    }

    function logout() {
        unset($_SESSION["login"]);
        unset($_SESSION["password"]);
    }

    // 8    4-6 Редактирование заказов

    function getOrder($id) {
        if(!is_numeric($id)) exit;
        global $mysqli;
        $query = "SELECT * FROM `lan_orders` WHERE `id` = '".$mysqli->real_escape_string($id)."'";
        return getRow($query);
    }

    function setOrder($id, $data) {
        return setRow("lan_orders", $id, $data);
    }

    //  9   4-7 Удаление заказов

    function deleteOrder($id) {
        return deleteRow("lan_orders", $id);
    }

    //  6   4-3 Вывод статистики

    function getDataForOrders($data_st, $count = true, $field = false) {
        if ($count) $count = "COUNT(`id`)";
        else $count = "SUM(`price`)";
        $query = "SELECT $count FROM `lan_orders`";
        $where = getWhereForOrders($data_st);
        if ($field) {
            $temp = "`$field` IS NOT NULL";
            if ($where) $where .= " AND $temp";
            else $where = $temp;                      
        }
        if ($where) $query .= " WHERE $where";
        // echo $query;
        $result = getCell($query);
        if (!$result) return 0;
        return $result;
    }

    function getCountOrders($data_st = false) {
        return getDataForOrders($data_st);
    }

    function getCountConfirmOrders($data_st = false) {
        return getDataForOrders($data_st, true, "date_confirm");
    }

    function getCountPayOrders($data_st = false) {
        return getDataForOrders($data_st, true, "date_pay");
    }

    function getCountCancelOrders($data_st = false) {
        return getDataForOrders($data_st, true, "date_cancel");
    }

    function getSummaOrders($data_st = false) {
        return getDataForOrders($data_st, false);
    }

    function getSummaConfirmOrders($data_st = false) {
        return getDataForOrders($data_st, false, "date_confirm");
    }

    function getSummaPayOrders($data_st = false) {
        return getDataForOrders($data_st, false, "date_pay");
    }

    function getSummaCancelOrders($data_st = false) {
        return getDataForOrders($data_st, false, "date_cancel");
    }

    //  7   4-4 Вывод заказов

    function getOrders() {
        // $query = "SELECT * FROM `lan_orders` ORDER BY `date_order` DESC";
        $query = "SELECT *, `lan_orders`.`id` as `order_id` FROM `lan_orders` INNER JOIN `lan_camps` ON `lan_camps`.`id` = `lan_orders`.`camp_id` ORDER BY `date_order` DESC";
        $result = getTable($query);
        // print_r($result);
        if (!$result) return array();
        return $result;
    }

    //  11  4-9 Статистика по рекламным кампаниям

    function getTS($date) {         //  "getTimeStamp"
        $regex = "/(\d{4})\.(\d{2}).(\d{2}) (\d{2}):(\d{2}):(\d{2})/";
        preg_match($regex, $date, $matches);        
        //  print_r($matches);          //  Array ( [0] => 2026.11.09 12:55:42 [1] => 2026 [2] => 11 [3] => 09 [4] => 12 [5] => 55 [6] => 42 )
		return mktime($matches[4], $matches[5], $matches[6], $matches[2], $matches[3], $matches[1]);        
    }

    //  10  4-8 Формирование WHERE для статистики

    function getWhereForOrders($data_st) {
        if (!count($data_st)) return "";
        global $mysqli;
        foreach ($data_st as $key => $value) $data[$key] = $mysqli->real_escape_string($value);
        $log = $data_st["log"];

        $where = "";

        //  "FROM - TO"
        $ft = "";
        // print_r($data_st);
        // exit; 
        if ($data_st["from"] || $data_st["to"]) {
            if ($data_st["from"]) {
                $ft = "`date_order` > '".$data_st["from"]."'";
            }
            if ($data_st["to"]) {
                $temp = "`date_order` < '".$data_st["to"]."'";
                if ($ft) $ft .= "AND $temp";
                else $ft = $temp;
            }
        }

        $where_camps = "";
        $utms = array();
        $utms["utm_source"] = $data_st["utm_source"];
        $utms["utm_campaign"] = $data_st["utm_campaign"];
        $utms["utm_content"] = $data_st["utm_content"];
        $utms["utm_term"] = $data_st["utm_term"];
        foreach ($utms as $key => $value) {
            if ($value) {
                if ($where_camps) $where_camps .= " $log `$key` = '$value'";
                else $where_camps = "`$key` = '$value'";
            }
        }

        //  "Split and Campaigns"
        $sc = "";           
        if ($data_st["split"] || $where_camps) {
            if ($data_st["split"]) {
                $sc = "`split` = '".$data_st["split"]."'";
            }
            if ($where_camps) {
                $temp = "`camp_id` IN (SELECT `id` FROM `lan_camps` WHERE $where_camps)";
                if ($sc) $sc .= " $log $temp";
                else $sc = $temp;
            }
        }
        // `camp_id` IN (SELECT FROM `lan_camps` WHERE $where_camps)

        /// WHERE
        if ($ft) $where .= "($ft)";
        if ($sc) {
            if ($where) $where .= " AND ($sc)";
            else $where = $sc;
        }

        return $where;
    }

    //  1    Функции для работы с Базой Данных

    function getCell($query) {
        global $mysqli;
        $result_set = $mysqli->query($query);
        // echo $query;
        if (!$result_set || $result_set->num_rows === 0) return false;
        $arr = array_values($result_set->fetch_assoc());
        $result_set->close();
        return $arr[0];
    }

    function getRow($query) {
        global $mysqli;
        $result_set = $mysqli->query($query);
        if (is_null($result_set)) return false;
        $row = $result_set->fetch_assoc();
        $result_set->close();
        return $row;
    }

    function getCol($query) {
        global $mysqli;
        $result_set = $mysqli->query($query);
        if (is_null($result_set)) return false;
        $row = $result_set->fetch_assoc();
        $result_set->close();
        if ($row) return array_values($row);
        return false;
    }

    function getTable($query) {
        global $mysqli;
        $result_set = $mysqli->query($query);
        if (is_null($result_set)) return false;
        $result = array();
        while (($row = $result_set->fetch_assoc()) != false) {
            $result[] = $row;
        }
        $result_set->close();
        return $result;
    }

    function addRow($table, $data) {
        global $mysqli;
        $query = "INSERT INTO `$table` (";
        foreach ($data as $key => $value) $query .= "`$key`,";
        $query = substr($query, 0, -1);
        $query .= ") VALUES (";
        foreach ($data as $value) {
            if (is_null($value)) $query .= "null,";
            else $query .= "'".$mysqli->real_escape_string($value)."',";
        }
        $query = substr($query, 0, -1);
        $query .= ")";
        $result_set = $mysqli->query($query);
        if (!$result_set) return false;
        return $mysqli->insert_id;
    }

    function setRow($table, $id, $data) {
        if (!is_numeric($id)) exit;
        global $mysqli;
        $query = "UPDATE `$table` SET ";
        foreach ($data as $key => $value) {
            $query .= "`$key` = ";
            if (is_null($value)) $query .= "null,";
            else $query .= "'".$mysqli->real_escape_string($value)."',";
        }
        $query = substr($query, 0, -1);
        $query .= " WHERE `id` = '$id'";
        // echo $query;
        return $mysqli->query($query);
    }

    function deleteRow($table, $id) {
        if (!is_numeric($id)) exit;
        global $mysqli;
        $query = "DELETE FROM `$table` WHERE `id` = '$id'";
        return $mysqli->query($query);
    }

    //  2

    function xss($data) {
        if (is_array($data)) {
            $escaped = array();
            foreach ($data as $key => $value) {
                $escaped[$key] = xss($value);
            }
            return $escaped;
        }
        return trim(htmlspecialchars($data));
    }

    function redirect($link) {
        header("Location: $link");
        exit;
    }


?>