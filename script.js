// Contact Form Submit bina page reload kiye
const contactForm = document.querySelector("#contact form");

if (contactForm) {
    contactForm.addEventListener("submit", function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch("contact.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            if (data.includes("success")) {
                alert("Message was sent successfully! ❤️");
                contactForm.reset();
            } else {
                alert("Error: " + data);
            }
        })
        .catch(() => {
            alert("Server error! Please check XAMPP.");
        });
    });
}