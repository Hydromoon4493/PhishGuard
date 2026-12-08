const form = document.getElementById("checkForm");
const button = document.getElementById("analyzeButton");
const input = document.getElementById("urlInput");
const result = document.getElementById("result");

form.addEventListener("submit", async (event) => {
    event.preventDefault();
    const url = input.value.trim();
    if (!url) return;

    const model = document.querySelector('input[name="model"]:checked').value;

    button.disabled = true;
    button.querySelector("span").textContent = "Analyzing...";
    result.classList.add("hidden");

    try {
        const response = await fetch("predict.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ url, model })
        });
        const data = await response.json();
        if (!response.ok || !data.success) {
            throw new Error(data.error || "The URL could not be analyzed.");
        }

        const phishing = data.prediction === "phishing";
        result.classList.toggle("phishing", phishing);
        document.getElementById("resultTitle").textContent =
            phishing ? "Potential phishing URL" : "Likely benign URL";
        document.getElementById("resultIcon").textContent = phishing ? "!" : "✓";
        document.getElementById("resultMessage").textContent = phishing
            ? "The " + data.model_label + " model classified this URL as phishing. Avoid entering passwords or personal information on this site."
            : "The " + data.model_label + " model classified this URL as benign based on the URL features it analyzed. This does not guarantee the website is safe.";
        // document.getElementById("resultWarning").innerHTML = phishing
        //     ? "<strong>⚠ Do not enter your password</strong> or any personal information on this site."
        //     : "<strong>⚠ Still don't enter your password</strong> unless you reached this site yourself and trust it. A benign result is not a guarantee.";
        document.getElementById("probability").textContent = data.phishing_probability + "%";
        document.getElementById("meterFill").style.width = data.phishing_probability + "%";
        document.getElementById("thresholdNote").textContent = data.model === "knn"
            ? "KNN compares this URL to its " + data.k + " most similar training URLs and flags phishing when " + data.threshold + "% or more of them are phishing."
            : "The model flags phishing at a probability of " + data.threshold + "% or higher.";
        document.getElementById("analyzedUrl").textContent = data.url;
        result.classList.remove("hidden");
        result.scrollIntoView({ behavior: "smooth", block: "nearest" });
    } catch (error) {
        alert(error.message);
    } finally {
        button.disabled = false;
        button.querySelector("span").textContent = "Analyze URL";
    }
});
