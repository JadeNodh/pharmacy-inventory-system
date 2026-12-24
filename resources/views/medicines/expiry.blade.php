@if ($medicine->isExpired())
    <span class="badge text-bg-danger">Expired</span>
@elseif ($medicine->isExpiringSoon())
    <span class="badge text-bg-warning">Expiring soon</span>
@endif
