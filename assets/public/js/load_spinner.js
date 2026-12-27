function showDynamicSpinner(text = "Loading...") {
    const spinner = document.createElement("div");
    spinner.style.position = "fixed";
    spinner.style.top = "0";
    spinner.style.left = "0";
    spinner.style.width = "100%";
    spinner.style.height = "100%";
    spinner.style.background = "white";
    spinner.style.display = "flex";
    spinner.style.flexDirection = "column";
    spinner.style.alignItems = "center";
    spinner.style.justifyContent = "center";
    spinner.style.fontSize = "2rem";
    spinner.style.zIndex = "9999";

    const icon = document.createElement("i");
    icon.className = "fa-solid fa-spinner fa-spin"; 
    icon.style.fontSize = "3rem";
    icon.style.marginBottom = "10px";

    const span = document.createElement("span");
    span.innerText = text;
    span.style.fontSize = "1.2rem";

    spinner.appendChild(icon);
    spinner.appendChild(span);
    document.body.appendChild(spinner);

    function showSpinner() {
        spinner.style.display = "flex";
        document.body.classList.remove("show");
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", showSpinner);
    } else {
        showSpinner();
    }

    function hideSpinner() {
        if (spinner.parentNode) spinner.remove();
        document.body.classList.add("show"); 
    }

    if (document.readyState === "complete") {
        hideSpinner();
    } else {
        window.addEventListener("load", hideSpinner);
    }
}

showDynamicSpinner("Loading page...");
