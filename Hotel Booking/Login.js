var wrapper = document.querySelector(".wrapper");
var signuplink = document.querySelector(".signup-link");
var loginlink = document.querySelector(".login-link");
signuplink.onclick = () => {
  wrapper.classList.add("active");
};
loginlink.onclick = () => {
  wrapper.classList.remove("active");
};

// Handle Sign-Up form submission | Sign-up successful!//
document
  .querySelector(".form-box.signup form")
  .addEventListener("submit", function (e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);
    const messageContainer = document.getElementById("signup-message");

    fetch("signup_process.php", {
      method: "POST",
      body: formData,
    })
      .then((res) => res.json())
      .then((data) => {
        messageContainer.style.textAlign = "center";
        messageContainer.style.borderRadius = "5px";
        messageContainer.style.padding = "10px";
        messageContainer.style.marginTop = "15px";
        messageContainer.style.fontWeight = "normal";
        messageContainer.style.fontSize = "16px";

        if (data.status === "success") {
          form.reset();
          messageContainer.innerText = "Sign-up successful!";
          messageContainer.style.border = "2px solid #28a745";
          messageContainer.style.color = "#28a745";
          messageContainer.style.backgroundColor = "#e6f9ed";
        } else {
          messageContainer.innerText = "Sign-up failed: " + data.message;
          messageContainer.style.border = "2px solid red";
          messageContainer.style.color = "red";
          messageContainer.style.backgroundColor = "#ffe6e6";
        }
      })
      .catch((error) => {
        messageContainer.innerText = "An error occurred: " + error.message;
        messageContainer.style.textAlign = "center";
        messageContainer.style.border = "2px solid red";
        messageContainer.style.color = "red";
        messageContainer.style.backgroundColor = "#ffe6e6";
        messageContainer.style.padding = "10px";
        messageContainer.style.marginTop = "15px";
        messageContainer.style.borderRadius = "5px";
        messageContainer.style.fontWeight = "bold";
        messageContainer.style.fontSize = "16px";
      });
  });

// Hide sign-up message when switching to Login
document.querySelector(".login-link").addEventListener("click", function () {
  const messageContainer = document.getElementById("signup-message");
  messageContainer.innerText = ""; // Clear text
  messageContainer.style.border = "none";
  messageContainer.style.backgroundColor = "transparent";
});
