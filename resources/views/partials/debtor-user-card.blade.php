@php
    $dcName = isset($debtor) && !empty($debtor->full_name)
        ? $debtor->full_name
        : (session('debtor_name') ?: 'Debtor');
    $dcSub = isset($debtor) && !empty($debtor->contact_number) ? $debtor->contact_number : 'Debtor';
    $dcInitial = strtoupper(mb_substr(trim($dcName), 0, 1));
@endphp
<div class="user-info" style="display:flex;align-items:center;gap:10px;margin:0 0 12px;padding:10px;min-width:0;background:rgba(255,255,255,.06);border-radius:12px;">
    <div style="width:37px;height:37px;border-radius:12px;background:#D9A928;color:#172B4D;display:grid;place-items:center;font-weight:900;flex-shrink:0;">{{ $dcInitial }}</div>
    <div style="min-width:0;">
        <div style="color:#fff;font-size:12px;font-weight:700;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $dcName }}</div>
        <div style="color:#AAB6C8;font-size:10px;margin-top:3px;">{{ $dcSub }}</div>
    </div>
</div>
