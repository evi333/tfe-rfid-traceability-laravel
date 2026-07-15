let rfidInput = document.getElementById("rfidInput");
let buttonbarcode = document.getElementById("buttonbarcode");
let body = document.body;

function refreshBarcode() {
    JsBarcode("#barcode", rfidInput.value);
    body.style.backgroundColor = "#F46D75"
    setTimeout (function(){
      body.style.backgroundColor = "transparent"
    }
    ,10000)
};

buttonbarcode.addEventListener("click", refreshBarcode);

rfidInput.addEventListener('keypress', function (e) {
    if (e.key === 'Enter') { 
      refreshBarcode();
    }
});