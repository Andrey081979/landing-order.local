<?php 
    require_once "../lib/start.php";
    require_once "top.php";
?>
<div id="statistics">
    <h1>Статистика</h1>
    <form name="statistics" action="statistics.php" method="post" >
        <div>
            <label>От:</label> <input type="text" name="from" />
        </div>
        <div>
            <label>До:</label> <input type="text" name="to" />
        </div>
        <div>
            <label>UTM-Source:</label> <input type="text" name="utm_source" />
        </div>
        <div>
            <label>UTM-Campain:</label> <input type="text" name="utm_campain" />
        </div>
        <div>
            <label>UTM-Content:</label> <input type="text" name="utm_content" />
        </div>
        <div>
            <label>UTM-Term:</label> <input type="text" name="utm_term" />
        </div>
        <div>
            <label>Split:</label> <input type="text" name="split" />
        </div>
        <div>
            <label>И:</label> <input type="radio" name="log" value="AND" />
        </div>
        <div>
            <label>ИЛИ:</label> <input type="radio" name="log" value="OR" />
        </div>
        <div>
            <input type="submit" name="statistics" value="Вывести" />
        </div>
    </form>
</div>
<?php
    require_once "data.php";
    require_once "footer.php";
?>