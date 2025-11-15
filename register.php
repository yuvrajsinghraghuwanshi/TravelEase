<?php include("includes/header.php"); ?>

<div class="container">

    <h1 class="title">Travel Registration</h1>
    

    <form id="regForm">

        <input type="text" id="name" name="name" placeholder="Enter your name" required>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>
        <input type="tel" id="phone" name="phone" placeholder="Enter your phone" required>
        <input type="number" id="age" name="age" placeholder="Enter your age" required>
        <input type="text" id="gender" name="gender" placeholder="Enter your gender" required>

        
        <div class="custom-select">
    <input type="text" id="destination" name="destination" placeholder="Select destination" autocomplete="off">
    <div class="options" id="optionsList">
        <div class="option">Kota</div>
        <div class="option">Jaipur</div>
        <div class="option">Delhi</div>
        <div class="option">Mumbai</div>
        <div class="option">Indore</div>
        <div class="option">Bhopal</div>
        <div class="option">Udaipur</div>
        <div class="option">Chandigarh</div>
        <div class="option">Pune</div>
    </div>
</div>


        <textarea id="desc" name="desc" placeholder="Enter additional info"></textarea>

        <button type="button" id="payBtn" class="btn primary">Pay & Register (₹50)</button>

    </form>

</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
document.getElementById("payBtn").onclick = function () {

    let formData = {
        name: document.getElementById("name").value,
        email: document.getElementById("email").value,
        phone: document.getElementById("phone").value,
        age: document.getElementById("age").value,
        gender: document.getElementById("gender").value,
        destination: document.getElementById("destination").value,
        desc: document.getElementById("desc").value
    };

   
    for (let key in formData) {
        if (formData[key] === "") {
            alert("Please fill all fields.");
            return;
        }
    }

    var options = {
        "key": "rzp_test_Rg1o4RJS0c2Our",
        "amount": 5000,
        "currency": "INR",
        "name": "TravelEase",
        "description": "Travel Registration Payment",
        
        "handler": function (response) {
            formData.payment_id = response.razorpay_payment_id;

            fetch("save_registration.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(formData)
            })
            .then(res => res.text())
            .then(data => {
                alert("Registration Successful!");
                window.location.href = "thankyou.php";
            });
        }
    };
    
    var pay = new Razorpay(options);
    pay.open();
};
</script>
<script>
let input = document.getElementById("destination");
let optionsBox = document.getElementById("optionsList");
let options = document.querySelectorAll(".option");

input.addEventListener("focus", () => {
    optionsBox.style.display = "block";
});

input.addEventListener("input", () => {
    let filter = input.value.toLowerCase();
    options.forEach(opt => {
        opt.style.display = opt.textContent.toLowerCase().includes(filter) ? "block" : "none";
    });
});

options.forEach(option => {
    option.addEventListener("click", () => {
        input.value = option.textContent;
        optionsBox.style.display = "none";
    });
});

document.addEventListener("click", (e) => {
    if (!document.querySelector(".custom-select").contains(e.target)) {
        optionsBox.style.display = "none";
    }
});
</script>


<?php include("includes/footer.php"); ?>
