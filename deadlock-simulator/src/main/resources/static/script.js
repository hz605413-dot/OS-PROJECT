async function checkStatus() {
    const result = document.getElementById("result");

    try {
        const response = await fetch("/api/status");
        if (!response.ok) {
            throw new Error("Request failed");
        }
        const message = await response.text();
        result.textContent = message;
        result.style.color = "green";

    } catch (error) {
        result.textContent = "Unable to connect to the backend.";
        result.style.color = "red";
    }
}