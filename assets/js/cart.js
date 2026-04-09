function parsePositiveInt(value) {
  const n = Number.parseInt(String(value).trim(), 10);
  return Number.isInteger(n) && n > 0 ? n : null;
}

function getInputMax(input) {
  const max = parsePositiveInt(input.max);
  return max === null ? 100 : max;
}

function themVaoGioHangcheck(maSanPham, tenSanPham) {
  const input = document.getElementById("number");
  if (!input) return;
  const soLuong = parsePositiveInt(input.value);
  const max = getInputMax(input);

  if (soLuong === null) {
    alert("So luong khong hop le.");
    return;
  }
  if (soLuong > max) {
    alert("So luong vuot qua ton kho hien tai.");
    input.value = String(max);
    return;
  }

  themVaoGioHang(maSanPham, String(soLuong), tenSanPham);
}

function themVaoGioHang(maSanPham, soLuong, tenSanPham) {
  const soNguyen = parsePositiveInt(soLuong);
  if (soNguyen === null) {
    alert("So luong khong hop le.");
    return;
  }

  $.ajax({
    url: "addtocart.php",
    type: "POST",
    data: {
      ma_san_pham: maSanPham,
      so_luong: soNguyen,
      ten_san_pham: tenSanPham
    },
    dataType: "json",
    success: function (response) {
      if (response && response.success) {
        alert(response.message || "Da them vao gio hang.");
        return;
      }

      if (response && response.max_stock !== undefined) {
        const numberInput = document.getElementById("number");
        if (numberInput) {
          const max = parsePositiveInt(response.max_stock) || 0;
          numberInput.max = String(max);
          if (max > 0 && parsePositiveInt(numberInput.value) > max) {
            numberInput.value = String(max);
          }
        }
      }

      alert("Loi: " + ((response && response.message) || "Khong the them vao gio hang."));
    },
    error: function () {
      alert("Da xay ra loi khi them vao gio hang. Vui long thu lai.");
    }
  });
}

function searchac() {
  const inputElement = document.getElementById("tenTranhInput");
  if (!inputElement || inputElement.value.trim() === "") return;
  const tenTranh = inputElement.value.trim();
  window.location.href = "search_account.php?name=" + encodeURIComponent(tenTranh);
}

function minus() {
  const input = document.getElementById("number");
  if (!input) return;
  const current = parsePositiveInt(input.value) || 1;
  if (current > 1) input.value = String(current - 1);
}

function plus() {
  const input = document.getElementById("number");
  if (!input) return;
  const current = parsePositiveInt(input.value) || 1;
  const max = getInputMax(input);
  if (current < max) {
    input.value = String(current + 1);
  } else {
    alert("Da dat toi da ton kho hien tai.");
  }
}

function minuss(id) {
  const input = document.getElementById(id);
  if (!input) return;
  const current = parsePositiveInt(input.value) || 1;
  if (current > 1) {
    const newValue = current - 1;
    input.value = String(newValue);
    capNhatGioHang(id, newValue).then(function () {
      const price = document.getElementById("price" + id);
      const total = document.getElementById("totalprice" + id);
      if (price && total) {
        total.textContent = chuyenSoThanhTienViet(chuyenDoiTienVietThanhSo(price.textContent) * newValue);
      }
    });
  }
}

function pluss(id) {
  const input = document.getElementById(id);
  if (!input) return;
  const current = parsePositiveInt(input.value) || 1;
  const max = getInputMax(input);
  if (current < max) {
    const newValue = current + 1;
    input.value = String(newValue);
    capNhatGioHang(id, newValue).then(function () {
      const price = document.getElementById("price" + id);
      const total = document.getElementById("totalprice" + id);
      if (price && total) {
        total.textContent = chuyenSoThanhTienViet(chuyenDoiTienVietThanhSo(price.textContent) * newValue);
      }
    });
  } else {
    alert("So luong toi da theo ton kho: " + max);
  }
}

async function capNhatGioHang(maSanPham, soLuong) {
  const duLieu = new FormData();
  duLieu.append("maSanPham", maSanPham);
  duLieu.append("soLuong", soLuong);

  try {
    const phanHoi = await fetch("changequantity.php", {
      method: "POST",
      body: duLieu
    });

    if (!phanHoi.ok) {
      throw new Error("HTTP " + phanHoi.status);
    }

    const ketQua = await phanHoi.json();
    const input = document.getElementById(maSanPham);

    if (input && ketQua && ketQua.soLuongHopLe !== undefined) {
      const soLuongHopLe = Number.parseInt(ketQua.soLuongHopLe, 10);
      const tonKho = Number.parseInt(ketQua.tonKho, 10);
      if (Number.isInteger(soLuongHopLe) && soLuongHopLe >= 0) {
        if (soLuongHopLe === 0) {
          window.location.reload();
          return;
        }
        input.value = String(soLuongHopLe);
        if (Number.isInteger(tonKho) && tonKho > 0) {
          input.max = String(tonKho);
        }
      }
    }

    if (!ketQua.thanhCong) {
      alert(ketQua.thongBao || "Cap nhat gio hang that bai.");
    }
  } catch (loi) {
    alert("Loi cap nhat gio hang: " + loi.message);
  }
}

function chuyenDoiTienVietThanhSo(chuoiTienTe) {
  if (typeof chuoiTienTe !== "string") return NaN;
  const chuoiDaLoaiBoTienTe = chuoiTienTe.replace(/\s*(VND|VNĐ|ĐỒNG|Đ|₫)\s*/gi, "");
  const chuoiChiConSo = chuoiDaLoaiBoTienTe.replace(/\D/g, "");
  if (chuoiChiConSo === "") return 0;
  return parseInt(chuoiChiConSo, 10);
}

function chuyenSoThanhTienViet(soTien) {
  if (typeof soTien !== "number" || !Number.isFinite(soTien)) return "";
  const formatter = new Intl.NumberFormat("vi-VN", {
    style: "decimal",
    minimumFractionDigits: 0,
    maximumFractionDigits: 0
  });
  return formatter.format(soTien) + " VNĐ";
}

function removecart(id) {
  const userConfirmed = confirm("Ban co chac chan muon xoa tac pham nay khoi gio hang khong?");
  if (userConfirmed) {
    window.location.href = "removecart.php?remove=" + id;
  }
}

function submitMyForm() {
  const form = document.getElementById("checkout");
  if (form) form.submit();
}

