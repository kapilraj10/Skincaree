<form action="update_status.php" method="post" style="display:inline;">
    <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
    <input type="hidden" name="status" value="Accepted">
    <button type="submit">Accept</button>
</form>

<form action="update_status.php" method="post" style="display:inline;">
    <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
    <input type="hidden" name="status" value="Cancelled">
    <button type="submit">Cancel</button>
</form>
