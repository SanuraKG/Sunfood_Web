




function signup() {
    var fname = document.getElementById("first_name");
    var lname = document.getElementById("last_name");
    var email = document.getElementById("register_email");
    var pword = document.getElementById("register_password");
    var gender = document.getElementById("gender");
    var phone = document.getElementById("phone");
    // var typeUser = document.getElementById("typeUser");



    var form = new FormData();
    form.append("f", fname.value);
    form.append("l", lname.value);
    form.append("e", email.value);
    form.append("p", pword.value);
    form.append("g", gender.value);
    form.append("m", phone.value);
    // form.append("ut", typeUser.value);

    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {
            var response = request.responseText.trim();
            if (response == "success") {
                Swal.fire({
                    icon: 'success',
                    title: 'Registration Successful!',
                    text: 'Welcome to Sun Foods!',
                    confirmButtonColor: '#667eea',
                    confirmButtonText: 'Let\'s Go!'
                }).then((result) => {

                    window.location.href = "home.php";
                });

            } else {

                Swal.fire({
                    icon: 'error',
                    title: 'Registration Failed!',
                    text: response,
                    confirmButtonColor: '#667eea',
                    confirmButtonText: 'Try Again'
                });

            }
        }
    }

    request.open("POST", "signUpProcess.php", true);
    request.send(form);
}



function signIn() {
    var email = document.getElementById("lemail");
    var password = document.getElementById("lpassword");
    var rememberme = document.getElementById("rememberme");

    var form = new FormData();
    form.append("e", email.value);
    form.append("p", password.value);
    form.append("r", rememberme.checked);

    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {

            var response = request.responseText.trim();
            if (response == "success") {
                const Toast = Swal.mixin({
                    toast: true,
                    position: "top-end",
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    }
                });
                Toast.fire({
                    toast: true,
                    icon: "success",
                    title: "Signed in successfully",
                    timer: 2000
                }).then(() => {
                    window.location = "home.php";
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Sign In Failed!',
                    text: response,
                    confirmButtonColor: '#667eea',
                    confirmButtonText: 'Try Again'
                });
            }
        }
    }
    request.open("POST", "signInprocess.php", true);
    request.send(form);
}


function logOut() {
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {
            var response = request.responseText;
            if (response == "success") {
                window.location.reload();
            }
        }
    }
    request.open("GET", "logOutProcess.php", true);
    request.send();
}

//Home Page design
var modalOpening;
function forgotPassword() {
    var email = document.getElementById("lemail");

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;

            if (response == "Success") {
                alert("Verification code has sent successfully. Please check your Email.");
                var modal = document.getElementById("forgetPm");
                modalOpening = new bootstrap.Modal(modal);
                modalOpening.show();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: response

                });
            }

        }
    }

    request.open("GET", "forgotPassword.php?e=" + email.value, true);
    request.send();
}
//page eka load wenna kalin run wenna epa kiyala kiyanawa 
document.addEventListener('DOMContentLoaded', () => {

    const CCBtn = document.getElementById("copyCouponBtn");
    const code = " 5%SUNOFF";

    CCBtn.addEventListener('click', () => {
        navigator.clipboard.writeText(code)
            .then(() => {
                const originalTxt = CCBtn.innerHTML;
                CCBtn.innerHTML = "COPIED !";
                setTimeout(() => {
                    CCBtn.innerHTML = originalTxt;
                }, 1500);
            })
            .catch(err => {
                Swal.fire({
                    position: "top-end",
                    title: "Error",
                    showConfirmButton: false,
                    timer: 1500
                });
            });
    });
});


function copyPhoneNumber(text, elementId) {
    const element = document.getElementById(elementId);
    const confirmId = 'copyConfirm' + elementId.replace('phoneNumber', '');
    const confirmation = document.getElementById(confirmId);

    navigator.clipboard.writeText(text).then(function () {
        Swal.fire({
            position: "top-end",
            title: "Copied!",
            icon: "success",
            showConfirmButton: false,
            timer: 1500,
            toast: true
        });

        setTimeout(function () {
            confirmation.classList.add("d-none");
            element.classList.remove("text-success");
        }, 2000);
    }).catch(function (err) {
        alert("Copied: " + text);
    });
}

function startChat() {
    alert("Chat feature coming soon!");

}


//Home Page Design

// AddPRoduct.php 

function changeProductImage() {
    var image = document.getElementById("imageuploader");

    image.onchange = function () {
        var fileCount = image.files.length;

        if (fileCount <= 3) {

            for (var x = 0; x < fileCount; x++) {
                var file = this.files[x];
                var url = window.URL.createObjectURL(file);

                document.getElementById("i" + x).src = url;
            }
        } else {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: file_count + " files. You are proceed to upload only 3 or less than 3 files."

            });
        }
    }
}



function addProduct() {

    var Ptitle = document.getElementById("productTitle");
    var FoodCat = document.getElementById("foodCategory");
    var foodFlavour = document.getElementById("foodFlavour");
    var retailPrice = document.getElementById("retailPrice");
    var wholesalePrice = document.getElementById("wholesalePrice");
    var moq = document.getElementById("moq");
    var cmbfee = document.getElementById("colomboFee");
    var outcmbfee = document.getElementById("outcolomboFee");
    var paymentMethod = document.getElementById("paymentMethod");
    var Quantity = document.getElementById("Quantity");
    var desc = document.getElementById("productDescription");
    var imageuploader = document.getElementById("imageuploader");
    var saleType = document.getElementById("saleType");
    var min_qty = document.getElementById("min_qty");

    var form = new FormData();
    form.append("pt", Ptitle.value);
    form.append("fc", FoodCat.value);
    form.append("ff", foodFlavour.value);
    form.append("rp", retailPrice.value);
    form.append("wp", wholesalePrice.value);
    form.append("moq", moq.value);
    form.append("cmbfee", cmbfee.value);
    form.append("outcmbfee", outcmbfee.value);
    form.append("pm", paymentMethod.value);
    form.append("st", saleType.value);
    form.append("q", Quantity.value);
    form.append("desc", desc.value);
    form.append("mq", min_qty.value);
    // form.append("iu", imageuploader.value);


    var countF = imageuploader.files.length;

    for (var x = 0; x < countF; x++) {
        form.append("image" + x, imageuploader.files[x]);
    }

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {
            var response = request.responseText;

            if (response == "success") {

                Swal.fire({
                    icon: "success",
                    title: "DONE",
                    text: "sucessfully added",

                });

            } else {


                Swal.fire({
                    icon: "error",
                    title: "Failed to Upload...",
                    text: response,

                });
            }

        }
    }
    request.open("POST", "addProductProcess.php", true);
    request.send(form);

}



function changeProductStatus(id) {
    var pro_id = id;

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {
            var response = request.responseText.trim();

            if (response == "Activated") {
                Swal.fire({
                    icon: "success",
                    title: "Product Activated!",
                    text: "Product status changed successfully",
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });

            } else if (response == "Deactivated") {
                Swal.fire({
                    icon: "success",
                    title: "Product Deactivated!",
                    text: "Product status changed successfully",
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });

            } else {

                Swal.fire({
                    icon: "error",
                    title: "Failed!",
                    text: response
                });
            }

        }

    }

    request.open("GET", "changeProductStatusProcess.php?id=" + pro_id, true);
    request.send();
}


function clearPreviews() {
    var formDetails = document.getElementById("productForm");
    if (formDetails) {

        formDetails.reset();
        Swal.fire({
            title: "Form Reset Successfully",
            icon: "success",
            draggable: true
        });


    } else {

    }

}

function AddNewCat() {
    var catName = document.getElementById("catName");
    var AdminCode = document.getElementById("AdminCode");

    var form = new FormData();

    form.append("cn", catName.value);
    form.append("ac", AdminCode.value);

    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;

            if (response == "success") {
                Swal.fire({
                    title: "Category updated Sucessfully !",
                    icon: "success",
                });

            } else {
                Swal.fire({
                    title: response,
                    icon: "error",

                });

            }
        }
    }
    request.open("POST", "addNewCat.php", true);
    request.send(form);
}

function deleteProduct(id) {

    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {

        if (result.isConfirmed) {
            del_id = id;

            var request = new XMLHttpRequest();
            request.onreadystatechange = function () {
                if (request.status == 200 && request.readyState == 4) {
                    var response = request.responseText;
                    if (response == "Deleted") {
                        Swal.fire({
                            title: "Product Deleted Sucessfully !",
                            icon: "success",
                        });
                    } else {
                        alert(response);
                    }

                }
            }
            request.open("GET", "deletePro.php?id=" + del_id, true);
            request.send();
        }
    });
}

function updateProfile() {
    var fname = document.getElementById("firstName");
    var lname = document.getElementById("lastName");
    var mobile = document.getElementById("mobile");
    var line1 = document.getElementById("addressLine01");
    var line2 = document.getElementById("addressLine02");
    var province = document.getElementById("province");
    var district = document.getElementById("district");
    var city = document.getElementById("city");
    var pcode = document.getElementById("postalCode");
    var imageInput = document.getElementById("imageUpload");

    var form = new FormData();

    form.append("f", fname.value);
    form.append("l", lname.value);
    form.append("m", mobile.value);
    form.append("l1", line1.value);
    form.append("l2", line2.value);
    form.append("p", province.value);
    form.append("d", district.value);
    form.append("c", city.value);
    form.append("pc", pcode.value);
    form.append("i", imageInput.files[0]);


    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;

            if (response.trim() == "Updated" || response.trim() == "Saved") {
                Swal.fire({
                    title: "Profile updated successfully!",
                    icon: "success",
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                }).then(() => {
                    window.location.reload();
                });

            } else if (response == "You have not selected any image.") {
                Swal.fire({
                    title: "You have not selected any image.",
                    icon: "error",

                });
                window.location.reload();
            } else {
                Swal.fire({
                    title: response,
                    icon: "error",

                });
            }

        }
    }

    request.open("POST", "updateProfileProcess.php", true);
    request.send(form);

}


function clearProf() {
    var fname = document.getElementById("firstName");
    var lname = document.getElementById("lastName");
    var mobile = document.getElementById("mobile");
    var line1 = document.getElementById("addressLine01");
    var line2 = document.getElementById("addressLine02");
    var province = document.getElementById("province");
    var district = document.getElementById("district");
    var city = document.getElementById("city");
    var pcode = document.getElementById("postalCode");
    var imageInput = document.getElementById("imageUpload");

    fname.value = '';
    lname.value = '';
    mobile.value = '';
    line1.value = '';
    line2.value = '';
    province.value = '';
    district.value = '';
    city.value = '';
    pcode.value = '';
    imageInput.value = '';


    Swal.fire({
        title: "We clear your infomation for you !",
        icon: "success",
        draggable: true
    });

}


// PayNow Process
function buynow(id) {

    var qty = document.getElementById("qty_input").value;

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {

            var response = request.responseText;
            var obj;

            try {
                obj = JSON.parse(response);
            } catch (e) {
                swal("Error", "Unexpected server response.", "error");
                return;
            }

            if (obj.status === "1") {
                swal("Ooops", "Please Login First!", "error");
                window.location = "index.php";

            } else if (obj.status === "2") {
                swal("Ooops", "Your Address Not Complete!", "info");
                window.location = "userProfile.php";

            } else if (obj.status === "ok") {

                var mail = obj["umail"];
                var amount = obj["amount"];

                // ✅ FIX: onCompleted fires BEFORE PayHere closes the popup.
                // If return_url causes a redirect, it kills the XHR in saveInvoice.
                // Solution: keep return_url = current page, redirect manually AFTER save.
                payhere.onCompleted = function onCompleted(orderId) {
                    console.log("Payment completed. OrderID:" + orderId);
                    saveInvoice(orderId, id, mail, amount, qty);
                };

                payhere.onDismissed = function onDismissed() {
                    console.log("Payment dismissed");
                };

                payhere.onError = function onError(error) {
                    console.log("Error:" + error);
                    swal("Error", "Payment error: " + error, "error");
                };

                var payment = {
                    "sandbox": true,
                    "merchant_id": obj["mid"],
                    // ✅ KEY FIX: return_url pointed to singleProductViewer.php
                    // That redirect fired immediately after payment and killed
                    // the saveInvoice() XHR before it could complete.
                    // Now return_url = current page = no unwanted navigation.
                    "return_url": window.location.href,
                    "cancel_url": "http://localhost/sunfoods/singleProducViewer.php?id=" + id,
                    "notify_url": "http://sample.com/notify",
                    "order_id": obj["order_id"],
                    "items": obj["items"],
                    "amount": amount + ".00",
                    "currency": "LKR",
                    "hash": obj["hash"],
                    "first_name": obj["fname"],
                    "last_name": obj["lname"],
                    "email": mail,
                    "phone": obj["mobile"],
                    "address": obj["address"],
                    "city": obj["city"],
                    "country": "Sri Lanka",
                    "delivery_address": obj["address"],
                    "delivery_city": obj["city"],
                    "delivery_country": "Sri Lanka",
                    "custom_1": "",
                    "custom_2": ""
                };

                payhere.startPayment(payment);

            } else {
                swal("Error", "Unknown server response.", "error");
            }
        }
    };

    request.open("GET", "buyNowProcess.php?id=" + id + "&qty=" + qty, true);
    request.send();
}


function saveInvoice(orderId, id, mail, amount, qty) {

    var form = new FormData();
    form.append("o", orderId);
    form.append("i", id);
    form.append("m", mail);
    form.append("a", amount);
    form.append("q", qty);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {
            var response = request.responseText.trim();
            console.log("saveInvoice response: " + response);

            if (response === "success") {

                Swal.fire({
                    title: "Good job!",
                    text: "Payment Successful!",
                    icon: "success"
                }).then(function () {
                    window.location = "oInvoice.php?id=" + orderId;
                });
            } else {
                swal.fire("Invoice Error", "Payment received but order could not be saved. Contact support with Order ID: " + orderId, "error");
            }
        }
    };

    request.onerror = function () {
        swal("Network Error", "Payment received but order could not be saved. Contact support with Order ID: " + orderId, "error");
    };

    request.open("POST", "saveInvoiceProcess.php", true);
    request.send(form);
}
//CallBack Process
function callBack() {
    var callName = document.getElementById("callName");
    var callNo = document.getElementById("callNo");

    var form = new FormData();
    form.append("cn", callName.value);
    form.append("cno", callNo.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {
            var response = request.responseText;
            if (response == "success") {
                Swal.fire({
                    title: "We will be contact you soon as possible !",
                    icon: "success",
                    draggable: true
                });
            } else {
                Swal.fire({
                    title: response,
                    icon: "error",
                    draggable: true
                });
            }
        }
    }
    request.open("POST", "callBackProcess.php", true);
    request.send(form);
}

// AddPRoduct.php


//Contact Us Part Email Sneding




function contactus() {
    var sname = document.getElementById("sname").value;
    var email1 = document.getElementById("email").value;
    var subject1 = document.getElementById("subject").value;
    var msg1 = document.getElementById("message").value;

    var f = new FormData();
    f.append("sn", sname);
    f.append("e", email1);
    f.append("sub", subject1);
    f.append("m1", msg1);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {

        if (request.readyState == 4 && request.status == 200) {

            var response = request.responseText;
            alert(response);
        }
    };
    request.open("POST", "contactemailProcess.php", true);
    request.send(f);

}


function check_value(qty) {
    var input = document.getElementById("qty_input");

    if (input.value <= 0) {
        Swal.fire({
            title: "Products Adding Faliure",
            text: "Quantity must be 01 or more ",
            icon: "error"
        });
        input.value = 1;

    } else if (input.value > qty) {
        Swal.fire({
            title: "Products Adding Faliure",
            text: "Insufficient QUantity",
            icon: "error"
        });
    }


}

function CartAdd(id) {
    var request = new XMLHttpRequest();


    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            if (response == "Upadated") {
                window.location.reload();
            } else {
                alert(response);
            }
        }
    }

    request.open("GET", "addNewCartProcess.php?id=" + id, true);
    request.send();
}


function qty_inc(qty) {
    var input = document.getElementById("qty_input");

    if (input.value < qty) {
        var newValue = parseInt(input.value) + 1;
        input.value = newValue;
    } else {
        Swal.fire({
            title: "Products Adding Faliure",
            text: "Maximum quantity has archieved",
            icon: "error"
        });
        input.value = qty;
    }
}


function qty_dec() {
    var input = document.getElementById("qty_input");

    if (input.value > 1) {
        var newValue = parseInt(input.value) - 1;
        input.value = newValue;
    } else {
        Swal.fire({
            title: "Products Adding Faliure",
            text: "Minimum quantity has archieved",
            icon: "error"
        });
        input.value = 1;
    }
}

function CartAdding(id) {
    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            alert(response);

        }
    }
    request.open("GET", "CartAddingProcess.php?id=" + id, true);
    request.send();
}

// Wishlist

function Wishlist(id) {

    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {
            var response = request.responseText;
            if (response == "success") {
                Swal.fire({
                    title: "Product added successfully",
                    icon: "success",
                    draggable: true
                });
            } else {
                Swal.fire({
                    title: "Products Adding Faliure",
                    text: response,
                    icon: "error"
                });
            }
        }
    }
    request.open("GET", "WishlistAddingProcess.php?id=" + id, true);
    request.send();
}

function ClearList() {

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {
            var response = request.responseText;
            if (response == "all done") {
                alert("All products are removed from cart");
                window.location.reload();
            } else {
                alert(response);
            }
        }
    }
    request.open("GET", "Clearlist.php", true);
    request.send();
}


function removeFromCart(id) {
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            if (response == "Removed") {
                alert("Product Removed From cart");
                window.location.reload();
            } else {
                alert(response);
            }
        }
    }

    request.open("GET", "removeFromCart.php?id=" + id, true);
    request.send();
}




/**
     * directUpdate(id, maxQty)
     *
     * Called when the user manually types a new quantity in the
     * quantity input box (onchange event on the <input>).
     *
     * What it does:
     *   1. Reads the new qty value from the input field
     *   2. Validates: must be between 1 and maxQty (available stock)
     *   3. If valid   → sends AJAX GET to cartqtychange.php
     *   4. If invalid → shows SweetAlert error and does NOT update DB
     *
     * After a successful update the page reloads so PHP recalculates
     * the subtotal and grand total with the new quantity.
     *
**/
function directUpdate(id, maxQty) {

    // Read current value from the specific input for this cart row
    var cartQty = parseInt(document.getElementById("qty_no_" + id).value);

    // Validate: qty must be at least 1 and not exceed available stock
    if (isNaN(cartQty) || cartQty < 1 || cartQty > maxQty) {
        Swal.fire({
            icon: "error",
            title: "Invalid Quantity",
            text: "Please enter a quantity between 1 and " + maxQty,
            timer: 2500
        });
        // Reset the input back to 1 to prevent bad state
        document.getElementById("qty_no_" + id).value = 1;
        return; // Stop here — do NOT send AJAX request
    }

    // Build and send AJAX request to update quantity in DB
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText.trim();

            if (response == "Updated") {
                // Reload page so PHP recalculates item totals and subtotal
                window.location.reload();

            } else if (response == "Invalid Quantity") {
                Swal.fire({
                    icon: "error",
                    title: "Invalid Quantity",
                    text: "The quantity you entered is not available.",
                    timer: 2000
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Update Failed",
                    text: response,
                    timer: 2000
                });
            }
        }
    };

    // cartqtychange.php receives ?qty=X&id=Y and updates the cart table
    request.open("GET", "cartqtychange.php?qty=" + cartQty + "&id=" + id, true);
    request.send();
}



/**
 * removeFromCart(id)
 *
 * Called when the user clicks the trash icon on a cart item.
 *
 * What it does:
 *   1. Shows a SweetAlert confirmation dialog ("Are you sure?")
 *   2. If confirmed → sends AJAX GET to removeFromCart.php with
 *      the cart row ID
 *   3. On success → reloads the page (item disappears from table,
 *      subtotal recalculates automatically)
 *
 
 */
function removeFromCart(id) {
    Swal.fire({
        title: "Remove item?",
        text: "This item will be removed from your cart.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, remove it",
        cancelButtonText: "Cancel",
        confirmButtonColor: "#dc3545"
    }).then(function (result) {
        if (result.isConfirmed) {
            var request = new XMLHttpRequest();

            request.onreadystatechange = function () {
                if (request.readyState == 4 && request.status == 200) {
                    var response = request.responseText.trim();

                    if (response == "Removed") {

                        window.location.reload();
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: response
                        });
                    }
                }
            };


            request.open("GET", "removeFromCart.php?id=" + id, true);
            request.send();
        }
    });
}


/**
* clearCart()
*
* Called when the user clicks "Clear Cart" button.
*
* What it does:
*   1. Shows a SweetAlert confirmation ("Clear everything?")
*   2. If confirmed → sends AJAX GET to deleteAllCartProcess.php
*      (no ID needed — it deletes ALL rows for this user)
*   3. On success → reloads page (cart becomes empty, shows empty state)
*
* Effect: The cart table in the DB will have 0 rows for this user,
*         so $cart_num will be 0 and the empty cart view renders.
*/
function clearCart() {
    Swal.fire({
        title: "Clear entire cart?",
        text: "All items will be removed. This cannot be undone.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, clear it",
        cancelButtonText: "Cancel",
        confirmButtonColor: "#dc3545"
    }).then(function (result) {
        if (result.isConfirmed) {
            var request = new XMLHttpRequest();

            request.onreadystatechange = function () {
                if (request.readyState == 4 && request.status == 200) {
                    var response = request.responseText.trim();

                    if (response == "All Done") {
                        // Reload so PHP shows the empty cart view
                        window.location.reload();
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: response
                        });
                    }
                }
            };

            request.open("GET", "deleteAllCartProcess.php", true);
            request.send();
        }
    });
}




function clearCart() {
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {
            var response = request.responseText;
            if (response == "All Done") {
                window.location.reload();
            } else {
                alert(response);
            }
        }
    }
    request.open("GET", "deleteAllCartProcess.php", true);
    request.send();
}



//Basic Search  

function basicSearch(x) {
    var sTxt = document.getElementById("basicSearch");
    var sCat = document.getElementById("basic_search_cat");


    var form = new FormData();
    form.append("s", sTxt.value);
    form.append("c", sCat.value);
    form.append("page", x);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            document.getElementById("bSearch").innerHTML = response;
        }
    }

    request.open("POST", "basicSearchProcess.php", true);
    request.send(form);


}







// document.addEventListener('DOMContentLoaded', function () {

//     // Optional: Add a delay (e.g., 500ms) to let the user see the page first
//     setTimeout(() => {

//         // Use the SweetAlert2 fire() method to display the custom promotion box
//         Swal.fire({
//             title: '🔥 20% OFF Launch Promo! 🔥',
//             html: `
//                 <p>Enjoy **20% OFF** your first order of Chinese Rolls this week only!</p>
//                 <h3 style="color: #dc3545; font-weight: bold; margin-top: 10px;">
//                     Use Code: FROZEN20
//                 </h3>
//             `,
//             icon: 'success', // Displays a checkmark icon, use 'warning' or 'info' if you prefer
//             showCancelButton: true,
//             confirmButtonText: 'Shop Now',
//             cancelButtonText: 'No thanks, later',
//             customClass: {
//                 // Style the confirmation button to look like a primary CTA
//                 confirmButton: 'btn btn-success',
//                 cancelButton: 'btn btn-outline-secondary'
//             },
//             buttonsStyling: false, // Must be false to use your custom Bootstrap classes above
//             allowOutsideClick: true // Allows closing by clicking outside the box
//         }).then((result) => {
//             // This 'then' block handles the user's action (click)
//             if (result.isConfirmed) {
//                 // User clicked the "Shop Now" button
//                 window.location.href = '/products.php'; // Redirect to your products page
//             }
//         });

//     }, 500); // Popup appears after 0.5 seconds
// });



// window.addEventListener('load', function () {
//     Swal.fire({
//         title: '🎉 Special Offer!',
//         html: `
//                 <h4>Sun Foods Premium Quality</h4>
//                 <p>Restaurant-quality frozen foods at your doorstep</p>
//                 <div style="background-color: #fff3cd; padding: 12px; border-radius: 8px; margin-top: 15px;">
//                     <strong>🎁 15% OFF on orders above Rs. 2000</strong><br>
//                     <span style="font-size: 20px; color: #e74c3c;">Code: SAVE15</span>
//                 </div>
//             `,
//         icon: 'success',
//         confirmButtonText: 'Shop Now',
//         confirmButtonColor: '#007bff',
//         showCancelButton: true,
//         cancelButtonText: 'Close',
//         timer: 8000, // Auto close after 8 seconds
//         timerProgressBar: true
//     }).then((result) => {
//         if (result.isConfirmed) {
//             window.location.href = 'shop.php';
//         }
//     });
// });





//Admin Panel eka





function adminTrig() {

    var aName = document.getElementById("aName");
    var code = document.getElementById("code");


    var form = new FormData();

    form.append("aName", aName.value);
    form.append("code", code.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {
            var response = request.responseText.trim();

            if (response == "success") {
                Swal.fire({
                    title: response,
                    icon: "success",
                    draggable: true
                }).then(() => {
                    window.location = "adminHome.php";
                });
            } else {
                Swal.fire({
                    title: response,
                    icon: "error",
                    draggable: true
                });
            }
        }
    }

    request.open("POST", "adminloginProcess.php", true);
    request.send(form);
}


function adminLogout() {
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {
            var response = request.responseText.trim();

            if (response == "success") {

                window.location = "adminLogin.php";
            }
        }
    }
    request.open("POST", "adminLogoutProcess.php", true);
    request.send(null);
}


// ===== PRINT & PDF — User Management =====

// triggerPrint — shows hidden full table, fires browser print
function triggerPrint() {
    document.getElementById('printArea').style.display = 'block';
    window.print();
    setTimeout(() => {
        document.getElementById('printArea').style.display = 'none';
    }, 500);
}

// exportPDF — uses jsPDF + autoTable to download a real PDF file
function exportPDF() {
    // First make the table visible so jsPDF can read it
    document.getElementById('printArea').style.display = 'block';

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('l', 'mm', 'a4'); // landscape A4

    // Report title and date
    doc.setFontSize(16);
    doc.text('Customer Report', 14, 15);
    doc.setFontSize(10);
    doc.text('Generated: ' + new Date().toLocaleDateString(), 14, 22);

    // Convert the HTML table to PDF
    doc.autoTable({
        html: '#fullCustomersTable',
        startY: 28,
        styles: { fontSize: 9 },
        headStyles: { fillColor: [52, 58, 64] },
        alternateRowStyles: { fillColor: [245, 245, 245] }
    });

    doc.save('customers_report.pdf');

    // Hide the table again after export
    setTimeout(() => {
        document.getElementById('printArea').style.display = 'none';
    }, 500);
}












function triggerPrintStock() {
    document.getElementById('StockPrintArea').style.display = 'block';
    window.print();
    setTimeout(() => {
        document.getElementById('StockPrintArea').style.display = 'none';
    }, 500);
}

function exportPDFStock() {
    // First make the table visible so jsPDF can read it
    document.getElementById('StockPrintArea').style.display = 'block';

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('l', 'mm', 'a4'); // landscape A4

    // Report title and date
    doc.setFontSize(16);
    doc.text('Customer Report', 14, 15);
    doc.setFontSize(10);
    doc.text('Generated: ' + new Date().toLocaleDateString(), 14, 22);

    // Convert the HTML table to PDF
    doc.autoTable({
        html: '#fullStockDetailsTable',
        startY: 28,
        styles: { fontSize: 9 },
        headStyles: { fillColor: [52, 58, 64] },
        alternateRowStyles: { fillColor: [245, 245, 245] }
    });

    doc.save('Stock_Report.pdf');

    // Hide the table again after export
    setTimeout(() => {
        document.getElementById('StockPrintArea').style.display = 'none';
    }, 500);
}


// function searchStockAdmin(keyword) {
//     var request = new XMLHttpRequest();
//     request.open('GET', 'searchStockProcess.php?k=' + keyword, true);

//     request.onload = function () {
//         if (request.status === 200) {
//             document.getElementById('stockTableBody').innerHTML = request.responseText;

//         }

//     };


//     request.send();



// }