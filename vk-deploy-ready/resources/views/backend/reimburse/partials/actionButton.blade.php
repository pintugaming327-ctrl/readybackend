<button type="button" class="approve-btn-gradient mailReimbursement" data-mailurl="{{route('admin.reimbursement.get.mail.details',['reimbursement'=>$id])}}" data-reimburse-id="{{$id}}" data-toggle="modal"
        data-target="#mailReimbursementModal">Generate Approval</button>

<style>
.approve-btn-gradient {
    background: linear-gradient(90deg, #0dcaf0, #0aa2c0);
    border: none;
    color: #fff;
    padding: 6px 18px;
    font-size: 13px;
    font-weight: 600;
    border-radius: 6px;
    transition: 0.3s;
}

.approve-btn-gradient:hover {
    background: linear-gradient(90deg, #0aa2c0, #087e96);
    transform: translateY(-1px);
}
</style>