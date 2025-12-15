@extends('layouts.master')

@section('content')
<div class="container my-5" style="max-width: 800px;">
    <h1 class="text-center mb-4 fw-bold">Câu Hỏi Thường Gặp (FAQ)</h1>
    <p class="text-center text-muted mb-5">Giải đáp những thắc mắc phổ biến nhất của bạn.</p>

    <div class="accordion" id="faqAccordion">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                    <strong>1. Tôi cần đặt tour trước bao lâu?</strong>
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Để đảm bảo còn chỗ và có giá tốt nhất, bạn nên đặt trước ít nhất <strong>2 tuần</strong> đối với tour trong nước và <strong>1-2 tháng</strong> đối với tour quốc tế (do thủ tục Visa).
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                    <strong>2. Chính sách hoàn tiền nếu tôi hủy tour?</strong>
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Chúng tôi hoàn tiền 100% nếu bạn hủy trước 30 ngày. Hủy trước 15 ngày hoàn 50%. Hủy sát ngày đi sẽ áp dụng các chính sách riêng của từng hãng hàng không và khách sạn.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                    <strong>3. Tour có bao gồm vé máy bay không?</strong>
                </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Hầu hết các tour trọn gói (Package) của Wanderlust đều <strong>đã bao gồm</strong> vé máy bay khứ hồi, khách sạn, ăn uống và vé tham quan. Các chi phí cá nhân (mua sắm, giặt ủi) sẽ tự túc.
                </div>
            </div>
        </div>
        
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingFour">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                    <strong>4. Trẻ em đi cùng tính giá thế nào?</strong>
                </button>
            </h2>
            <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Trẻ em dưới 2 tuổi: Miễn phí (bố mẹ tự lo). Trẻ từ 2-10 tuổi: 75% giá vé người lớn. Trẻ trên 10 tuổi: Tính như người lớn.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection