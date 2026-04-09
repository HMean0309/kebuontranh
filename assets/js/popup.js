
document.addEventListener('DOMContentLoaded', function() {
    // Event listener for "Place Order" button
    // const placeOrderBtn = document.querySelector('.place-order-btn');
    // if (placeOrderBtn) {
    //     placeOrderBtn.addEventListener('click', function(event) {
    //         event.preventDefault();
    //         alert("đặt hàng thành công!");
    //         window.location.href = 'order_history.html';
    //     });
    // }

    // Event listeners for "Add to Cart" buttons
    const addToCartButtons = document.querySelectorAll('.product-card .btn');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault();
            alert("Hãy đăng nhập để có thể mua hàng tại kẻ buôn tranh.");
            // Uncomment the next line if you want to redirect to the cart page
            // window.location.href = 'cart.html';
        });
    });

});



console.log("popup.js loaded"); // Add this line for debugging

// Giả định bạn có các phần tử với ID tương ứng

const searchButton = document.querySelector('.search-button'); // Chọn thẻ a bằng class

function search(){
    const inputElement = document.getElementById('tenTranhInput');
    if(inputElement.value==''){}else{
    const tenTranh = inputElement.value; // Lấy giá trị từ input

    // Xây dựng URL với tham số truy vấn
    const searchURL = 'search.php?name=' + encodeURIComponent(tenTranh);

    // Chuyển hướng đến URL mới
    window.location.href = searchURL;}
};

function searchac(){
    const inputElement = document.getElementById('tenTranhInput');
    if(inputElement.value==''){}else{
    const tenTranh = inputElement.value; // Lấy giá trị từ input

    // Xây dựng URL với tham số truy vấn
    const searchURL = 'search_account.php?name=' + encodeURIComponent(tenTranh);

    // Chuyển hướng đến URL mới
    window.location.href = searchURL;}
};


  // Ví dụ cách sử dụng (không đổi):
  // themVaoGioHang('SP001', 1);
  // themVaoGioHang('SP003', 2);

  function minus(){
    if(document.getElementById('number').value>1){
    document.getElementById('number').value=Math.floor(+document.getElementById('number').value)-1;}
  }

  
  function plus(){
    if(document.getElementById('number').value<100){
    document.getElementById('number').value=Math.floor(+document.getElementById('number').value)+1;}
  }

  
function checkold(){
    if( document.getElementById('address-select').value!==''){
        document.getElementById('newdc').value=''
    }
}

function checknew(){
    if( document.getElementById('newdc').value!==''){
        document.getElementById('address-select').value=''
    }
}

function checkcheckout(){
    let xacNhanXoa = confirm("Bạn có chắc chắn xác nhận đặt hàng không?");
    if (xacNhanXoa) {
    var check=0;
    document.getElementById('errordiachi').innerText=''
    document.getElementById('errorsdt').innerText=''
    if(!isValidVietnamesePhoneNumber(document.getElementById('phone').value)){
        document.getElementById('errorsdt').innerText='*số điện thoại không hợp lệ';
        document.getElementById('phone').style.border="2px solid red";
        check=1;
    };
    if(document.getElementById('address-select').value==''&&document.getElementById('newdc').value==''){
        document.getElementById('errordiachi').innerText='*bạn chưa chọn địa chỉ giao hàng';
        document.getElementById('address-select').style.border="2px solid red";
        document.getElementById('newdc').style.border="2px solid red";
        check=1;
    }
    if(check==1){
        window.scrollTo(0, 200);}
    else{
        document.getElementById('dathang').submit();
    }}
}

function checkedituser(){
    var check=0;
    document.getElementById('editdiachi').innerText=''
    document.getElementById('editsdt').innerText=''
    if(!isValidVietnamesePhoneNumber(document.getElementById('sdt').value)){
        document.getElementById('editsdt').innerText='*số điện thoại không hợp lệ';
        document.getElementById('sdt').style.border="2px solid red";
        check=1;
    };
    if(document.getElementById('diachi').value==''){
        document.getElementById('editdiachi').innerText='*bạn chưa nhập địa chỉ';
        document.getElementById('diachi').style.border="2px solid red";
        check=1;
    }
    if(document.getElementById('edit-name').value==''){
        document.getElementById('editname').innerText='*bạn chưa nhập tên';
        document.getElementById('edit-name').style.border="2px solid red";
        check=1;
    }
    if(check==1){
        window.scrollTo(0, 200);}
    else{
        document.getElementById('user-form').submit();
    }
}
function isValidVietnamesePhoneNumber(phoneNumber) {
    // 1. Loại bỏ các ký tự không phải số hoặc dấu '+' để làm sạch đầu vào.
    // Điều này giúp xử lý các trường hợp người dùng nhập có khoảng trắng, dấu gạch ngang, ngoặc đơn.
    if (typeof phoneNumber !== 'string') {
        return false; // Nếu không phải chuỗi thì không hợp lệ
    }
    const cleanedPhoneNumber = phoneNumber.replace(/[\s\-().]/g, '');

    // 2. Biểu thức chính quy (Regular Expression) để kiểm tra SĐT Việt Nam:
    //   - Bắt đầu bằng số 0, theo sau là một trong các đầu số di động (3, 5, 7, 8, 9)
    //     và sau đó là 8 chữ số. (Tổng cộng 10 chữ số)
    //   HOẶC
    //   - Bắt đầu bằng +84 (mã quốc gia Việt Nam), theo sau là đầu số di động
    //     (đã bỏ số 0 ở đầu) và sau đó là 8 chữ số. (Tổng cộng +84 và 9 chữ số)

    const vietnamesePhoneNumberRegex = /^(0[35789]\d{8}|\+84[35789]\d{8})$/;

    // 3. Kiểm tra chuỗi đã làm sạch với biểu thức chính quy
    return vietnamesePhoneNumberRegex.test(cleanedPhoneNumber);
}

// --- Ví dụ sử dụng ---

function fildate(){
    if(document.getElementById('datefrom').value!==''&&document.getElementById('dateto').value!==''){
    if(soSanhNgay(document.getElementById('datefrom').value, document.getElementById('dateto').value)==1){
        alert('lỗi: Ngày bắt đầu trễ hơn ngày kết thúc');
    }else{
    document.getElementById('fildate').submit();}
}else{
    document.getElementById('fildate').submit();
}
}

function soSanhNgay(ngayStr1, ngayStr2) {
    // Chuyển đổi chuỗi ngày thành đối tượng Date
    // Định dạng YYYY-MM-DD được đối tượng Date hiểu trực tiếp
    const date1 = new Date(ngayStr1);
    const date2 = new Date(ngayStr2);

    if (date1.getTime() > date2.getTime()) {
        // getTime() trả về số mili giây từ 1/1/1970 UTC
        // Nếu date1 có số mili giây lớn hơn, nghĩa là date1 trễ hơn
        return 1;
    } else if (date1.getTime() < date2.getTime()) {
        return 2;
    } else {
        return 3;
    }
}

function cancelconfirm(){
    result = confirm("Bạn có chắc chắn muốn hủy đơn hàng này?");
    if(result){
    document.getElementById('cancel').submit();
    }
}

let img=document.getElementById('img')
var input= document.getElementById('productImage');

input.onchange=(e)=>{
    if(input.files[0])
        img.src=URL.createObjectURL(input.files[0]);
};

function removepd(id){
    let xacNhanXoa = confirm("Bạn có chắc chắn muốn xóa không?");
                          if (xacNhanXoa) {
                            window.location.href ="remove-product.php?pid="+id;
                          }
  }



