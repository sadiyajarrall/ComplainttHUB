document.addEventListener("DOMContentLoaded", function () {
    fetch("php/get_complaints.php")
        .then(res => res.json())
        .then(data => {
            const tbody = document.querySelector("tbody");
            tbody.innerHTML = "";

            data.forEach(c => {
                const row = document.createElement("tr");
                row.innerHTML = `
                    <td>${c.id}</td>
                    <td>${c.full_name}</td>
                    <td>${c.description}</td>
                    <td>
                        <select class="status" data-id="${c.id}">
                            <option value="Pending" ${c.status === 'Pending' ? 'selected' : ''}>Pending</option>
                            <option value="In Progress" ${c.status === 'In Progress' ? 'selected' : ''}>In Progress</option>
                            <option value="Resolved" ${c.status === 'Resolved' ? 'selected' : ''}>Resolved</option>
                        </select>
                    </td>
                    <td><button class="update-btn" data-id="${c.id}">Update</button></td>
                `;
                tbody.appendChild(row);
            });

            document.querySelectorAll(".update-btn").forEach(btn => {
                btn.addEventListener("click", function () {
                    const id = this.dataset.id;
                    const status = document.querySelector(select[data-id="${id}"]).value;

                    fetch("php/update_status.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded"
                        },
                        body: complaint_id=${id}&status=${status}
                    })
                    .then(res => res.text())
                    .then(response => {
                        alert("Status updated!");
                        location.reload();
                    });
                });
            });
        });
});