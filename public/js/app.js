const themeBtn = document.getElementById("theme");
const html = document.querySelector("html");

themeBtn.addEventListener('click', () => {
    html.classList.toggle('dark')
});
