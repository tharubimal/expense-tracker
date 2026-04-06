let chart;
const form = document.getElementById("transactionForm");
const submitBtn = document.getElementById("submitBtn");
const themeToggleBtn = document.getElementById("themeToggle");

if (localStorage.getItem("theme") === "dark") {
    document.body.classList.add("dark");
}

updateThemeButtonLabel();

themeToggleBtn.addEventListener("click", () => {document.body.classList.toggle("dark");
    localStorage.setItem("theme", document.body.classList.contains("dark") ? "dark" : "light");
    updateThemeButtonLabel();
});

const dateInput = document.getElementById("date");
if (dateInput) {
    dateInput.value = dateInput.value || new Date().toISOString().split("T")[0];
}

loadExpenses();

function loadExpenses() {
    const monthYear = document.getElementById("filterMonth")?.value || "";
    const [year, month] = monthYear.split("-");
    const queryYear = year || String(new Date().getFullYear());
    const queryMonth = month || String(new Date().getMonth() + 1);

    fetch(`../Backend/fetch.php?month=${encodeURIComponent(queryMonth)}&year=${encodeURIComponent(queryYear)}`)
        .then((response) => response.json())
        .then((data) => {
            const table = document.getElementById("expenseTable");
            table.innerHTML = "";

            const totals = {};
            data.forEach((exp, index) => {
                const payload = encodeURIComponent(JSON.stringify(exp));
                table.innerHTML += `<tr>
                    <td data-label="Title" style="animation-delay:${index * 30}ms">${escapeHtml(exp.title)}</td>
                    <td data-label="Amount" style="animation-delay:${index * 30}ms">${Number(exp.amount).toFixed(2)}</td>
                    <td data-label="Currency" style="animation-delay:${index * 30}ms">${escapeHtml(exp.currency)}</td>
                    <td data-label="Category" style="animation-delay:${index * 30}ms">${escapeHtml(exp.category)}</td>
                    <td data-label="Date" style="animation-delay:${index * 30}ms">${escapeHtml(exp.expense_date)}</td>
                    <td data-label="Actions" style="animation-delay:${index * 30}ms">
                        <button type="button" onclick="editExpense('${payload}')">Edit</button>
                        <button type="button" onclick="deleteExpense(${exp.id})">Delete</button>
                    </td>
                </tr>`;

                const amount = parseFloat(exp.amount);
                if (Number.isFinite(amount)) {
                    totals[exp.category] = (totals[exp.category] || 0) + amount;
                }
            });

            updateStats(data, totals);
            drawChart(totals);
        })
        .catch(() => {
            updateStats([], {});
            drawChart({ "No Data": 1 });
        });
}

function deleteExpense(id) {
    if (!confirm("Are you sure you want to delete this transaction?")) return;

    fetch("../Backend/delete.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id })
    })
        .then((response) => response.json())
        .then(() => loadExpenses());
}

function editExpense(encoded) {
    const exp = JSON.parse(decodeURIComponent(encoded));

    document.getElementById("expenseId").value = exp.id || "";
    document.getElementById("title").value = exp.title || "";
    document.getElementById("amount").value = exp.amount || "";
    document.getElementById("currency").value = exp.currency || "USD";
    document.getElementById("category").value = exp.category || "Food";
    document.getElementById("date").value = exp.expense_date || "";

    const typeSelect = document.getElementById("type");
    if (typeSelect && exp.type) {
        typeSelect.value = exp.type;
    }

    if (form) {
        form.action = "../Backend/update.php";
    }
    if (submitBtn) {
        submitBtn.textContent = "Update Transaction";
    }
}

function drawChart(data) {
    const canvas = document.getElementById("chart");
    if (!canvas || typeof Chart === "undefined") return;

    if (chart) chart.destroy();

    const labels = Object.keys(data);
    const values = Object.values(data);

    chart = new Chart(canvas, {
        type: "pie",
        data: {
            labels,
            datasets: [{
                data: values,
                backgroundColor: generateColors(labels.length)
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: "bottom" }
            }
        }
    });
}

function generateColors(count) {
    const colors = [];
    for (let i = 0; i < count; i++) {
        colors.push(`hsl(${(i * 360) / Math.max(count, 1)}, 70%, 60%)`);
    }
    return colors;
}

function exportCSV() {
    const monthYear = document.getElementById("filterMonth")?.value || "";
    const [year, month] = monthYear.split("-");
    const queryYear = year || String(new Date().getFullYear());
    const queryMonth = month || String(new Date().getMonth() + 1);
    window.location.href = `../Backend/export.php?month=${encodeURIComponent
        (queryMonth)}&year=${encodeURIComponent(queryYear)}`;
}

function escapeHtml(value) {
    return String(value)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/\"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

function updateStats(data, totals) {
    const countEl = document.getElementById("statCount");
    const amountEl = document.getElementById("statAmount");
    const categoryEl = document.getElementById("statCategory");

    if (!countEl || !amountEl || !categoryEl) return;

    const totalAmount = data.reduce((sum, item) => {
        const value = parseFloat(item.amount);
        return Number.isFinite(value) ? sum + value : sum;
    }, 0);

    let topCategory = "-";
    let topValue = -1;
    Object.entries(totals).forEach(([category, value]) => {
        if (value > topValue) {
            topValue = value;
            topCategory = category;
        }
    });

    countEl.textContent = String(data.length);
    amountEl.textContent = totalAmount.toFixed(2);
    categoryEl.textContent = topCategory;
}

function updateThemeButtonLabel() {
    if (!themeToggleBtn) return;
    const isDark = document.body.classList.contains("dark");
    themeToggleBtn.textContent = isDark ? "Switch to Light" : "Switch to Dark";
}