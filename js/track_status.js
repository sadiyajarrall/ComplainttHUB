document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("trackForm");
    const resultDiv = document.getElementById("results");

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const cnic = document.getElementById("cnic").value;

        fetch("php/track_status.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "cnic=" + encodeURIComponent(cnic)
        })
        .then(res => res.json())
        .then(data => {
            resultDiv.innerHTML = "";
            if (data.length === 0) {
                resultDiv.innerHTML = "<p>No complaints found.</p>";
                return;
            }

            data.forEach(c => {
                const card = document.createElement("div");
                card.classList.add("complaint-card");
                card.innerHTML = `
                    <h3>Category: ${c.category}</h3>
                    <p><strong>Area:</strong> ${c.area}</p>
                    <p><strong>Status:</strong> ${c.status}</p>
                    <p><strong>Description:</strong> ${c.description}</p>
                    <p><em>Submitted on: ${new Date(c.created_at).toLocaleString()}</em></p>
                    <hr>
                `;
                resultDiv.appendChild(card);
            });
        });
    });
});