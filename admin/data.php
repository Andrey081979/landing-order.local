<table>
    <tr>
        <td>Общее количество заявок</td>
        <td>Число обработанных заявок</td>
        <td>Число оплаченных заявок</td>
        <td>Число аннулированных заявок</td>
        <td>Общая сумма заявок</td>
        <td>Общая сумма обработанных заявок</td>
        <td>Общая сумма оплаченных заявок</td>
        <td>Общая сумма аннулированных заявок</td>
    </tr>
    <tr>
        <td><?= getCountOrders() ?></td>
        <td><?= getCountConfirmOrders() ?></td>
        <td><?= getCountPayOrders() ?></td>
        <td><?= getCountCancelOrders() ?></td>
        <td><?= getSummaOrders() ?> рублей</td>
        <td><?= getSummaConfirmOrders() ?> рублей</td>
        <td><?= getSummaPayOrders() ?> рублей</td>
        <td><?= getSummaCancelOrders() ?> рублей</td>
    </tr>
</table>
