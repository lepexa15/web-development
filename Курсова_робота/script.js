//Керування слайдером на головній сторінці
let slideIndex = 1;
function plusSlide(n) {
    showSlides(slideIndex += n);
}
function currentSlide(n) {
    showSlides(slideIndex = n);
}
function showSlides(n) {
    let slides = document.querySelectorAll("#mainSlider .slide");
    let dots = document.querySelectorAll("#mainSlider .slider-dots_item");
    if (slides.length === 0) return;
    if (n > slides.length) slideIndex = 1;
    if (n < 1) slideIndex = slides.length;
    for (let i = 0; i < slides.length; i++) {
        slides[i].classList.remove("active");
    }
    for (let i = 0; i < dots.length; i++) {
        dots[i].classList.remove("active");
    }
    slides[slideIndex - 1].classList.add("active");
    if (dots.length > 0) {
        dots[slideIndex - 1].classList.add("active");
    }
}
//Перемикання вкладок входу та реєстрації
function switchAuthTab(formId, btn) {
    let loginForm = document.getElementById("loginForm");
    let registerForm = document.getElementById("registerForm");
    let tabButtons = document.querySelectorAll(".form-box .tab-btn");
    for (let i = 0; i < tabButtons.length; i++) {
        tabButtons[i].classList.remove("active");
    }
    btn.classList.add("active");
    if (formId === "loginForm") {
        loginForm.style.display = "block";
        registerForm.style.display = "none";
    } else {
        loginForm.style.display = "none";
        registerForm.style.display = "block";
    }
}
//Відображення помилок валідації полів
function setFieldError(rowId, isValid) {
    let row = document.getElementById(rowId);
    if (!row) return isValid;
    if (isValid) {
        row.classList.remove("has-error");
    } else {
        row.classList.add("has-error");
    }
    return isValid;
}